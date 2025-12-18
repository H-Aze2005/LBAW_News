<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use App\Models\Role;
use App\Mail\AccountBlockedMail;
use App\Mail\AdminPromotionMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    /**
     * Check if current user is admin, abort if not.
     */
    private function ensureAdmin()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access required.');
        }
    }

    /**
     * Display the admin users management dashboard.
     */
    public function users(Request $request)
    {
        $this->ensureAdmin();
        
        // Get user statistics
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $blockedUsers = User::where('status', 'blocked')->count();
        $deletedUsers = User::where('status', 'deleted')->count();

        // Build query with filters
        $query = User::with('roles', 'articles', 'profileImage')
            ->withCount('articles');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('email', 'ILIKE', "%{$search}%")
                  ->orWhere('username', 'ILIKE', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get user growth data (last 3 months by day)
        $rawGrowth = User::selectRaw("DATE(created_at) as day, COUNT(*) as count")
            ->where('created_at', '>=', now()->subMonths(3))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // Fill in missing days and calculate cumulative growth
        $startDate = now()->subMonths(3);
        $endDate = now();
        $growthMap = $rawGrowth->keyBy('day');
        $allDays = [];
        $currentSum = 0;
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            if (isset($growthMap[$dateStr])) {
                $currentSum += $growthMap[$dateStr]->count;
            }
            $allDays[] = ['day' => $dateStr, 'cumulative' => $currentSum];
        }
        
        // Sample data to avoid overcrowding (max 30 points)
        $sampleRate = max(1, floor(count($allDays) / 30));
        $sampledDays = array_filter($allDays, fn($d, $i) => $i % $sampleRate === 0 || $i === count($allDays) - 1, ARRAY_FILTER_USE_BOTH);
        $sampledDays = array_values($sampledDays);
        
        // Calculate chart data
        $cumulative = array_column($sampledDays, 'cumulative');
        $chartData = null;
        
        if (count($cumulative) > 0) {
            $max = max($cumulative);
            $min = min($cumulative);
            $range = $max - $min ?: 1;
            $count = count($cumulative);
            $step = $range / 4;
            
            // Calculate grid values
            $gridValues = [
                round($min),
                round($min + $step),
                round($min + ($step * 2)),
                round($min + ($step * 3)),
                round($max)
            ];
            
            // Calculate SVG points
            $points = [];
            $pathData = "M 20,90";
            foreach($cumulative as $i => $val) {
                $x = 20 + (($i / max($count - 1, 1)) * 180);
                $y = 90 - (($val - $min) / $range * 80);
                $points[] = "$x,$y";
                $pathData .= " L $x,$y";
            }
            $pathData .= " L 200,90 Z";
            
            $chartData = [
                'points' => implode(' ', $points),
                'pathData' => $pathData,
                'gridValues' => $gridValues,
                'startDate' => $sampledDays[0]['day'],
                'endDate' => end($sampledDays)['day'],
                'total' => end($cumulative)
            ];
        }

        // Get role counts
        $adminCount = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->count();
        $contributorCount = User::whereHas('roles', fn($q) => $q->where('name', 'contributor'))->count();
        $userCount = $totalUsers - $adminCount;
        $nonContributorCount = $totalUsers - $contributorCount;
        
        // Calculate donut chart paths
        $adminPct = ($adminCount / max($totalUsers, 1)) * 100;
        $contribPct = ($contributorCount / max($totalUsers, 1)) * 100;
        
        $adminDonutPath = $this->createDonutPath($adminPct);
        $contributorDonutPath = $this->createDonutPath($contribPct);

        // Get reputation distribution
        $reputationStats = [
            'average' => User::avg('reputation'),
            'highest' => User::max('reputation'),
            'lowest' => User::min('reputation'),
        ];

        // Return HTML for AJAX requests
        if ($request->wantsJson() || $request->ajax()) {
            $html = '';
            foreach ($users as $user) {
                $html .= view('components.user-table-row', ['user' => $user])->render();
            }
            
            return response()->json([
                'html' => $html,
                'pagination' => $users->links()->render()
            ]);
        }

        return view('pages.admin.users', compact(
            'totalUsers',
            'activeUsers',
            'blockedUsers',
            'deletedUsers',
            'users',
            'chartData',
            'adminCount',
            'contributorCount',
            'userCount',
            'nonContributorCount',
            'adminDonutPath',
            'contributorDonutPath',
            'reputationStats'
        ));
    }

    /**
     * Create SVG path for donut chart
     */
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

    /**
     * Block a user.
     */
    public function blockUser(Request $request, $id)
    {
        $this->ensureAdmin();
        
        $user = User::findOrFail($id);

        if ($user->isAdmin()) {
            return response()->json(['error' => 'Cannot block an admin user'], 403);
        }

        $user->status = 'blocked';
        $user->save();

        // Send email notification
        Mail::to($user->email)->send(new AccountBlockedMail($user));

        return response()->json([
            'success' => true,
            'message' => 'User blocked successfully',
        ]);
    }

    /**
     * Unblock a user.
     */
    public function unblockUser(Request $request, $id)
    {
        $this->ensureAdmin();
        
        $user = User::findOrFail($id);

        $user->status = 'active';
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User unblocked successfully',
        ]);
    }

    /**
     * Soft-Delete a user.
     */
    public function deleteUser(Request $request, $id)
    {
        $this->ensureAdmin();
        
        $user = User::findOrFail($id);

        DB::select('SELECT soft_delete_user(?)', [$id]);

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully',
        ]);
    }

    /**
     * Promote a user to admin role.
     */
    public function promoteToAdmin(Request $request, $id)
    {
        $this->ensureAdmin();
        
        $user = User::findOrFail($id);
        $adminRole = Role::where('name', 'admin')->first();
        
        if (!$adminRole) {
            return response()->json(['error' => 'Admin role not found'], 500);
        }
        
        if ($user->hasRole('admin')) {
            return response()->json(['error' => 'User is already an admin'], 400);
        }
        
        $user->roles()->attach($adminRole->id);
        
        // Send email notification
        Mail::to($user->email)->send(new AdminPromotionMail($user));
        
        return response()->json([
            'success' => true,
            'message' => 'User promoted to admin successfully',
        ]);
    }

    /**
     * Get user statistics as JSON for charts.
     */
    public function userStats()
    {
        $this->ensureAdmin();
        $stats = [
            'total' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'blocked' => User::where('status', 'blocked')->count(),
            'deleted' => User::where('status', 'deleted')->count(),
            'byRole' => DB::table('user_role')
                ->join('role', 'user_role.role_id', '=', 'role.id')
                ->select('role.name', DB::raw('COUNT(*) as count'))
                ->groupBy('role.name')
                ->get(),
        ];

        return response()->json($stats);
    }
}
