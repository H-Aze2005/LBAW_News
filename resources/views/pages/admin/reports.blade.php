@extends('layouts.app')

@section('content')
<div class="mx-4 sm:mx-6 lg:mx-8 my-6">
    <h1 class="text-3xl font-bold mb-6">Report Management Dashboard</h1>

    <!-- Compact Statistics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-6">
        <!-- Reports Totals -->
        <div class="bg-white rounded-xl p-4 shadow-lg border">
            <h3 class="text-lg font-semibold mb-2">Reports</h3>
            <div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Total:</span>
                    <span class="text-lg font-bold">{{ $totalReports }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Pending:</span>
                    <span class="text-lg font-semibold text-green-700">{{ $pendingReports }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Approved:</span>
                    <span class="text-lg font-semibold text-red-700">{{ $approvedReports }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-md text-gray-600">Rejected:</span>
                    <span class="text-lg font-semibold text-gray-700">{{ $rejectedReports }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 shadow-lg border">
            <h3 class="text-lg font-semibold mb-2">Reports Growth (3 Months)</h3>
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
        <div class="bg-white rounded-xl p-4 shadow-lg border">
            <h3 class="text-lg font-semibold mb-2">Answer Ratio</h3>
            <div class="grid grid-cols-1 gap-3">
                <!-- Pending Donut -->
                <div>
                    <svg viewBox="0 0 100 120" class="w-full h-28">
                        <!-- Background circle -->
                        <circle cx="50" cy="50" r="50" fill="#fdb50b"/>
                        <circle cx="50" cy="50" r="25" fill="white"/>
                        <!-- Admin slice -->
                        <path d="{{ $pendingDonut }}" fill="#ec7d10"/>
                        <text x="50" y="115" text-anchor="middle" class="text-xs font-semibold">Pending/Answered</text>
                    </svg>
                    <div class="text-sm space-y-0.5 mt-1">
                        <div class="flex justify-between">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                <span>Answered</span>
                            </div>
                            <span class="font-semibold">{{ $answeredReports }}</span>
                        </div>
                        <div class="flex justify-between">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                                <span>Pending</span>
                            </div>
                            <span class="font-semibold">{{ $pendingReports}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Approved Donut -->
        <div class="bg-white rounded-xl p-4 shadow-lg border">
            <h3 class="text-lg font-semibold mb-2">Approved Ratio</h3>
            <div class="grid grid-cols-1 gap-3">
                <!-- Approved/Rejected Donut -->
                <div>
                    <svg viewBox="0 0 100 120" class="w-full h-28">
                        <!-- Background circle -->
                        <circle cx="50" cy="50" r="50" fill="#fdb50b"/>
                        <circle cx="50" cy="50" r="25" fill="white"/>
                        <!-- Approved slice -->
                        <path d="{{ $approvedDonut }}" fill="#ec7d10"/>
                        <text x="50" y="115" text-anchor="middle" class="text-xs font-semibold">Approved/Rejected</text>
                    </svg>
                    <div class="text-sm space-y-0.5 mt-1">
                        <div class="flex justify-between">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                <span>Approved</span>
                            </div>
                            <span class="font-semibold">{{ $approvedReports }}</span>
                        </div>
                        <div class="flex justify-between">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                                <span>Rejected</span>
                            </div>
                            <span class="font-semibold">{{ $rejectedReports }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border">
        <!-- Filters -->
        <div class="p-4">
            <div class="flex gap-4">
                <input
                    type="text"
                    id="searchReports"
                    placeholder="Search reports..."
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                >
    
                <select id="filterStatusReports" class="px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>
    
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reporter</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Summary</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Created At</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
    
                <tbody class="divide-y divide-gray-200">
                    @foreach($reports as $report)
                        <x-report-table-row :report="$report" />
                    @endforeach
                </tbody>
            </table>
        </div>
    
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $reports->links() }}
        </div>
    </div>
</div>
@endsection
