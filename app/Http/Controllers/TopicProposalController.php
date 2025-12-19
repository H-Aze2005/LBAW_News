<?php

namespace App\Http\Controllers;

use App\Models\TopicProposal;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TopicProposalController extends Controller
{
    
    public function index(Request $request)
    {
        Gate::authorize('view-topic-proposals');

        $query = TopicProposal::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $proposals = $query->paginate(20);

        $stats = $this->getStats();
        $chartData = $this->getGrowthChart();
        [$pendingDonut, $approvedDonut, $answeredTopics] = $this->getDonuts($stats);

        $tags = Tag::orderBy('name')->get();

        return view('pages.admin.topics', compact(
            'proposals',
            'tags',
            'chartData',
            'pendingDonut',
            'approvedDonut',
            'answeredTopics'
        ) + $stats);
    }


    private function getStats(): array
    {
        return [
            'totalTopics'    => TopicProposal::count(),
            'pendingTopics'  => TopicProposal::where('status', 'pending')->count(),
            'approvedTopics' => TopicProposal::where('status', 'approved')->count(),
            'rejectedTopics' => TopicProposal::where('status', 'rejected')->count(),
        ];
    }

    public function approve($id)
    {
        $proposal = TopicProposal::findOrFail($id);

        Gate::authorize('approve-topic-proposal', $proposal);

        DB::statement('SELECT approve_topic_proposal(?)', [$proposal->id]);

        return response()->json(['success' => true]);
    }


    public function reject($id)
    {
        $proposal = TopicProposal::findOrFail($id);

        Gate::authorize('reject-topic-proposal', $proposal);

        if ($proposal->status !== 'pending') {
            return response()->json(['error' => 'Already decided'], 422);
        }

        $proposal->update([
            'status' => 'rejected',
            'decision_date' => now(),
        ]);

        return response()->json(['success' => true]);
    }



    public function deleteTag($id)
    {
        $tag = Tag::findOrFail($id);

        Gate::authorize('delete-tag', $tag);

        $tag->delete();

        return response()->json(['success' => true]);
    }




    private function getGrowthChart(): ?array
    {
        $rawGrowth = TopicProposal::selectRaw("
                DATE(created_at) as day,
                COUNT(*) as count
            ")
            ->where('created_at', '>=', now()->subMonths(3))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        if ($rawGrowth->isEmpty()) {
            return null;
        }

        $startDate = now()->subMonths(3);
        $endDate = now();
        $growthMap = $rawGrowth->keyBy('day');

        $days = [];
        $sum = 0;

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $day = $date->format('Y-m-d');

            if (isset($growthMap[$day])) {
                $sum += $growthMap[$day]->count;
            }

            $days[] = ['day' => $day, 'value' => $sum];
        }

        $values = array_column($days, 'value');
        $min = min($values);
        $max = max($values);
        $range = $max - $min ?: 1;

        $points = [];
        $path = 'M 20,90';

        foreach ($values as $i => $v) {
            $x = 20 + ($i / max(count($values) - 1, 1)) * 180;
            $y = 90 - (($v - $min) / $range * 80);

            $points[] = "$x,$y";
            $path .= " L $x,$y";
        }

        $path .= " L 200,90 Z";
        $step = $range / 4;

        $gridValues = [
            round($min),
            round($min + $step),
            round($min + $step * 2),
            round($min + $step * 3),
            round($max),
        ];

        return [
            'points' => implode(' ', $points),
            'pathData' => $path,
            'gridValues' => $gridValues,
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
        ];
    }


    private function getDonuts(array $stats): array
    {
        $answered = $stats['totalTopics'] - $stats['pendingTopics'];

        $pendingPct = ($stats['pendingTopics'] / max($stats['totalTopics'], 1)) * 100;
        $approvedPct = ($stats['approvedTopics'] / max($answered, 1)) * 100;

        return [
            $this->createDonutPath($pendingPct),
            $this->createDonutPath($approvedPct),
            $answered
        ];
    }


    private function createDonutPath($percent, $radius = 50, $innerRadius = 25)
    {
        if ($percent <= 0) return '';

        $angle = ($percent / 100) * 360;
        $rad = deg2rad($angle);
        $x1 = 50 + ($radius * sin($rad));
        $y1 = 50 - ($radius * cos($rad));
        $x2 = 50 + ($innerRadius * sin($rad));
        $y2 = 50 - ($innerRadius * cos($rad));
        $large = $angle > 180 ? 1 : 0;

        return "M 50," . (50 - $radius) .
            " A {$radius},{$radius} 0 {$large},1 {$x1},{$y1}
              L {$x2},{$y2}
              A {$innerRadius},{$innerRadius} 0 {$large},0 50," . (50 - $innerRadius) . " Z";
    }
}
