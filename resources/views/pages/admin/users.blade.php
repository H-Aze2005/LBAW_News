@extends('layouts.app')

@section('content')
<div class="mx-4 sm:mx-6 lg:mx-8 my-6">
    <h1 class="text-3xl font-bold mb-6">User Management Dashboard</h1>

    <!-- Compact Statistics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-6">
        <!-- User Totals -->
        <div class="bg-white rounded-xl p-4 shadow-lg border">
            <h3 class="text-lg font-semibold mb-2">Users</h3>
            <div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Total:</span>
                    <span class="text-lg font-bold">{{ $totalUsers }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Active:</span>
                    <span class="text-lg font-semibold text-green-700">{{ $activeUsers }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Blocked:</span>
                    <span class="text-lg font-semibold text-red-700">{{ $blockedUsers }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Deleted:</span>
                    <span class="text-lg font-semibold text-gray-700">{{ $deletedUsers }}</span>
                </div>
            </div>
        </div>

        <!-- User Growth (Last 3 Months) -->
        <div class="bg-white rounded-xl p-4 shadow-lg border">
            <h3 class="text-lg font-semibold mb-2">User Growth (3 Months)</h3>
            @if($chartData)
            <div class="h-36">
                <svg viewBox="0 0 220 100" class="w-full h-full">
                    <!-- Grid lines with labels -->
                    @foreach([10, 30, 50, 70, 90] as $index => $yPos)
                        <line x1="20" y1="{{ $yPos }}" x2="200" y2="{{ $yPos }}" stroke="#e5e7eb" stroke-width="0.5"/>
                        <text x="2" y="{{ $yPos + 3 }}" class="text-xs text-gray-400" font-size="8">{{ $chartData['gridValues'][4 - $index] }}</text>
                    @endforeach
                    
                    <!-- Area under curve -->
                    <path d="{{ $chartData['pathData'] }}" fill="#fdb50b" opacity="0.1"/>
                    
                    <!-- Line graph -->
                    <polyline fill="none" stroke="#ec7d10" stroke-width="2" points="{{ $chartData['points'] }}"/>
                </svg>
            </div>
            <div class="flex justify-between text-xs text-gray-500 mt-1">
                <span>{{ date('M d', strtotime($chartData['startDate'])) }}</span>
                <span>{{ date('M d', strtotime($chartData['endDate'])) }}</span>
            </div>
            @else
            <div class="h-36 flex items-center justify-center text-gray-400">
                <span>No data available</span>
            </div>
            @endif
        </div>

        <!-- Role Distribution -->
        <div class="bg-white rounded-xl p-4 shadow-lg border">
            <h3 class="text-lg font-semibold mb-2">Role Distribution</h3>
            <div class="grid grid-cols-2 gap-3">
                <!-- User/Admin Donut -->
                <div>
                    <svg viewBox="0 0 100 120" class="w-full h-28">
                        <!-- Background circle -->
                        <circle cx="50" cy="50" r="50" fill="#fdb50b"/>
                        <circle cx="50" cy="50" r="25" fill="white"/>
                        <!-- Admin slice -->
                        <path d="{{ $adminDonutPath }}" fill="#ec7d10"/>
                        <text x="50" y="115" text-anchor="middle" class="text-xs font-semibold">User/Admin</text>
                    </svg>
                    <div class="text-sm space-y-0.5 mt-1">
                        <div class="flex justify-between">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                <span>User</span>
                            </div>
                            <span class="font-semibold">{{ $userCount }}</span>
                        </div>
                        <div class="flex justify-between">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                                <span>Admin</span>
                            </div>
                            <span class="font-semibold">{{ $adminCount }}</span>
                        </div>
                    </div>
                </div>

                <!-- Contributor Donut -->
                <div>
                    <svg viewBox="0 0 100 120" class="w-full h-28">
                        <!-- Background circle -->
                        <circle cx="50" cy="50" r="50" fill="#fdb50b"/>
                        <circle cx="50" cy="50" r="25" fill="white"/>
                        <!-- Contributor slice -->
                        <path d="{{ $contributorDonutPath }}" fill="#ec7d10"/>
                        <text x="50" y="115" text-anchor="middle" class="text-xs font-semibold">Contributors</text>
                    </svg>
                    <div class="text-sm space-y-0.5 mt-1">
                        <div class="flex justify-between">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                <span>Regular</span>
                            </div>
                            <span class="font-semibold">{{ $nonContributorCount }}</span>
                        </div>
                        <div class="flex justify-between">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                                <span>Contributor</span>
                            </div>
                            <span class="font-semibold">{{ $contributorCount }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reputation -->
        <div class="bg-white rounded-xl p-4 shadow-lg border">
            <h3 class="text-lg font-semibold mb-2">Reputation</h3>
            <div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Average:</span>
                    <span class="text-lg font-semibold">{{ round($reputationStats['average'], 1) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Highest:</span>
                    <span class="text-lg font-semibold text-green-700">{{ $reputationStats['highest'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Lowest:</span>
                    <span class="text-lg font-semibold text-red-700">{{ $reputationStats['lowest'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border">
        <div class="p-4">
            <div class="flex gap-4">
                <input type="text" id="searchUsers" placeholder="Search users..." class="flex-1 px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                <select id="filterStatus" class="px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="blocked">Blocked</option>
                    <option value="deleted">Deleted</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Roles</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Articles</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Reputation</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Joined</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($users as $user)
                        <x-user-table-row :user="$user" />
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Confirmation and Toast components -->
<x-confirm-modal />
<x-toast />

<script src="{{ asset('js/admin.js') }}"></script>
@endsection
