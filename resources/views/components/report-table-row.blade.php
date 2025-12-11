@props(['report'])

<tr data-report-id="{{ $report->id }}">
    <!-- Reporter -->
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <img src="{{ $report->user && $report->user->profileImage ? asset($report->user->profileImage->file_path) : asset('fallback.jpg') }}"
                 alt="{{ $report->user->name ?? 'Unknown' }}"
                 class="w-8 h-8 rounded-full object-cover">
            <a href="/users/{{ $report->user->id ?? '#' }}" class="text-sm font-medium text-gray-900 hover:text-orange-600">
                {{ $report->user->name ?? 'Unknown User' }}
            </a>
        </div>
    </td>

    <!-- Summary -->
    <td class="px-6 py-4 text-sm text-gray-700">
        {{ Str::limit($report->summary, 80) }}
    </td>

    <!-- Status -->
    <td class="px-6 py-4 text-center">
        @php
            $statusColors = [
                'pending'  => 'bg-yellow-100 text-yellow-800',
                'approved' => 'bg-green-100 text-green-800',
                'rejected' => 'bg-red-100 text-red-800',
            ];
        @endphp

        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$report->status] ?? 'bg-gray-100 text-gray-800' }}">
            {{ ucfirst($report->status) }}
        </span>
    </td>

    <!-- Created At -->
    <td class="px-6 py-4 text-center text-sm text-gray-500">
        {{ $report->created_at->format('Y-m-d') }}
    </td>

    <!-- Actions -->
    <td class="px-6 py-4">
        <div class="flex justify-end gap-2">
            @if($report->status === 'pending')
                <button onclick="approveReport({{ $report->id }})"
                        class="px-3 py-1 text-xs font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">
                    Approve
                </button>

                <button onclick="rejectReport({{ $report->id }})"
                        class="px-3 py-1 text-xs font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                    Reject
                </button>
            @elseif($report->status === 'approved')
                <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-lg">
                    Approved
                </span>
            @elseif($report->status === 'rejected')
                <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-lg">
                    Rejected
                </span>
            @endif

            <button onclick="viewReport({{ $report->id }})"
                    class="px-3 py-1 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                View
            </button>
        </div>
    </td>
</tr>
