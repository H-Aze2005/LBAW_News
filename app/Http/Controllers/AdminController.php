<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
    public function users()
    {
        $this->ensureAdmin();
        // Get user statistics
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $blockedUsers = User::where('status', 'blocked')->count();
        $deletedUsers = User::where('status', 'deleted')->count();

        // Get users with role counts
        $users = User::with('roles', 'articles')
            ->withCount('articles')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get user growth data (last 12 months)
        $userGrowth = DB::table('users')
            ->select(DB::raw("DATE_TRUNC('month', created_at) as month"), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subYear())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get role distribution
        $roleDistribution = DB::table('user_role')
            ->join('role', 'user_role.role_id', '=', 'role.id')
            ->select('role.name', DB::raw('COUNT(*) as count'))
            ->groupBy('role.name')
            ->get();

        // Get top contributors (by article count)
        $topContributors = User::withCount('articles')
            ->orderBy('articles_count', 'desc')
            ->limit(10)
            ->get();

        // Get reputation distribution
        $reputationStats = [
            'average' => User::avg('reputation'),
            'highest' => User::max('reputation'),
            'lowest' => User::min('reputation'),
        ];

        return view('pages.admin.users', compact(
            'totalUsers',
            'activeUsers',
            'blockedUsers',
            'deletedUsers',
            'users',
            'userGrowth',
            'roleDistribution',
            'topContributors',
            'reputationStats'
        ));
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

        $user->update(['status' => 'blocked']);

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

        $user->update(['status' => 'active']);

        return response()->json([
            'success' => true,
            'message' => 'User unblocked successfully',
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
