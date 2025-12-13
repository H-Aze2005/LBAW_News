<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Article;

class ReportController extends Controller
{

    public function report(Request $request)
    {
        Gate::authorize('update-report');

        $totalReports = Report::count();
        $pendingReports = Report::pending()->count();
        $approvedReports = Report::approved()->count();
        $rejectedReports = Report::rejected()->count();

        $query = Report::with(['user']);

        // Search filter (summary or reporter fields)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('summary', 'ILIKE', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'ILIKE', "%{$search}%");
                  });
            });
            
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->orderBy('created_at', 'desc')->paginate(20);


        $rawGrowth = Report::selectRaw("DATE(created_at) as day, COUNT(*) as count")
        ->where('created_at', '>=', now()->subMonths(3))
        ->groupBy('day')
        ->orderBy('day')
        ->get();

        // 2. Create mappings for missing days
        $startDate = now()->subMonths(3);
        $endDate = now();
        $growthMap = $rawGrowth->keyBy('day');

        $allDays = [];
        $currentSum = 0;

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $day = $date->format('Y-m-d');

            if (isset($growthMap[$day])) {
                $currentSum += $growthMap[$day]->count;
            }

            $allDays[] = [
                'day' => $day,
                'cumulative' => $currentSum
            ];
        }

        // 3. Down-sample to max ~30 points
        $sampleRate = max(1, floor(count($allDays) / 30));
        $sampledDays = array_filter(
            $allDays,
            fn($d, $i) => $i % $sampleRate === 0 || $i === count($allDays) - 1,
            ARRAY_FILTER_USE_BOTH
        );
        $sampledDays = array_values($sampledDays);

        // 4. Build chart data
        $cumulative = array_column($sampledDays, 'cumulative');
        $chartData = null;

        if (count($cumulative) > 0) {

            $max = max($cumulative);
            $min = min($cumulative);
            $range = $max - $min ?: 1;
            $count = count($cumulative);
            $step = $range / 4;

            // Axis grid values
            $gridValues = [
                round($min),
                round($min + $step),
                round($min + ($step * 2)),
                round($min + ($step * 3)),
                round($max)
            ];

            // SVG points generation
            $points = [];
            $pathData = "M 20,90";

            foreach ($cumulative as $i => $value) {
                $x = 20 + (($i / max($count - 1, 1)) * 180);
                $y = 90 - (($value - $min) / $range * 80);

                $points[] = "$x,$y";
                $pathData .= " L $x,$y";
            }

            $pathData .= " L 200,90 Z";

            // Final payload
            $chartData = [
                'points' => implode(' ', $points),
                'pathData' => $pathData,
                'gridValues' => $gridValues,
                'startDate' => $sampledDays[0]['day'],
                'endDate' => end($sampledDays)['day'],
                'total' => end($cumulative)
            ];
        }
        $answeredReports = $totalReports-$pendingReports;
        
        $pendingPct = ($pendingReports / max($totalReports, 1)) * 100;
        $approvedPct = ($approvedReports / max($answeredReports, 1)) * 100;

        $pendingDonut = $this->createDonutPath($pendingPct);
        
        $approvedDonut = $this->createDonutPath($approvedPct);

        if ($request->wantsJson() || $request->ajax()) {
            $html = '';
            foreach ($reports as $report) {
                $html .= view('components.report-table-row', ['report' => $report])->render();
            }
        
            return response()->json([
                'html' => $html,
                'pagination' => $reports->links()->render()
            ]);
        }


        return view('pages.admin.reports', compact(
            'totalReports',
            'pendingReports',
            'approvedReports',
            'rejectedReports',
            'answeredReports',
            'chartData',
            'pendingDonut',
            'approvedDonut',
            'reports'
        ));
    }


    private function createDonutPath($percent, $radius = 50, $innerRadius = 25)
    {
        if ($percent <= 0) return '';
        if ($percent >= 100) {
            return "M 50," . (50 - $radius) . " A {$radius},{$radius} 0 1,1 50," . (50 + $radius) . " A {$radius},{$radius} 0 1,1 50," . (50 - $radius) . " Z M 50," . (50 - $innerRadius) . " A {$innerRadius},{$innerRadius} 0 1,0 50," . (50 + $innerRadius) . " A {$innerRadius},{$innerRadius} 0 1,0 50," . (50 - $innerRadius) . " Z";
        }
        
        $angle = ($percent / 100) * 360;
        $rad = deg2rad($angle);
        $x1 = 50 + ($radius * sin($rad));
        $y1 = 50 - ($radius * cos($rad));
        $x2 = 50 + ($innerRadius * sin($rad));
        $y2 = 50 - ($innerRadius * cos($rad));
        $large = $angle > 180 ? 1 : 0;
        
        return "M 50," . (50 - $radius) . " A {$radius},{$radius} 0 {$large},1 {$x1},{$y1} L {$x2},{$y2} A {$innerRadius},{$innerRadius} 0 {$large},0 50," . (50 - $innerRadius) . " Z";
    }


    public function create($id)
    {   
        Gate::authorize('create-report');

        $reportedArticle = Article::findOrFail($id);

        return view('pages.reports.create', compact('reportedArticle'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'summary' => 'required|string|min:10',
        'article_id' => 'required|exists:article,id',
    ]);

    
    Report::create([
        'user_id' => Auth::id(),
        'summary' => $validated['summary'],
        'status' => 'pending',
        'article_id' => $validated['article_id'],
        'created_at' => now(),
    ]);

    return redirect()
        ->route('articles.show', $validated['article_id'])
        ->with('success', 'Report created successfully!');
}

    public function show($id)
    {
        Gate::authorize('update-report');
        
        $report = Report::findOrFail($id);
        $article = Article::find($report->article_id);
        
        return view('pages.reports.show', compact('report', 'article'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('update', Report::class);
        
        $report = Report::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $report->update(['status' => $validated['status']]);
        
        return response()->json(['success' => true]);
    }
}
