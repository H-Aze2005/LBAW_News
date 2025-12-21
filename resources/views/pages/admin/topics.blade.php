@extends('layouts.app')

@section('content')
<div class="mx-6 my-6">
    <h1 class="text-3xl font-bold mb-6">Topic Proposals</h1>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-8">

        <!-- Totals -->
        <div class="bg-white rounded-xl p-4 shadow border">
            <h3 class="font-semibold mb-2">Topics</h3>
            <div class="space-y-1 text-sm">
                <div class="flex justify-between"><span>Total</span><b>{{ $totalTopics }}</b></div>
                <div class="flex justify-between"><span>Pending</span><b>{{ $pendingTopics }}</b></div>
                <div class="flex justify-between"><span>Approved</span><b>{{ $approvedTopics }}</b></div>
                <div class="flex justify-between"><span>Rejected</span><b>{{ $rejectedTopics }}</b></div>
            </div>
        </div>

        <!-- Growth -->
        <div class="bg-white rounded-xl p-4 shadow border col-span-2">
            <h3 class="font-semibold mb-2">Growth (3 months)</h3>
        
            @if($chartData)
            <div class="h-36">
                <svg viewBox="0 0 220 100" class="w-full h-full">
                    @foreach([10, 30, 50, 70, 90] as $index => $y)
                        <line
                            x1="20"
                            y1="{{ $y }}"
                            x2="200"
                            y2="{{ $y }}"
                            stroke="#e5e7eb"
                            stroke-width="0.5"
                        />
                        <text
                            x="2"
                            y="{{ $y + 3 }}"
                            font-size="8"
                            class="text-gray-400"
                        >
                            {{ $chartData['gridValues'][4 - $index] }}
                        </text>
                    @endforeach
                    
                    <path d="{{ $chartData['pathData'] }}" fill="#fdb50b" opacity="0.1"/>
                    
                    <polyline
                        fill="none"
                        stroke="#ec7d10"
                        stroke-width="2"
                        points="{{ $chartData['points'] }}"
                    />
                </svg>
            </div>
        
            <div class="flex justify-between text-xs text-gray-500 mt-1">
                <span>{{ date('M d', strtotime($chartData['startDate'])) }}</span>
                <span>{{ date('M d', strtotime($chartData['endDate'])) }}</span>
            </div>
            @else
                <div class="h-36 flex items-center justify-center text-gray-400">
                    No data
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl p-4 shadow border">
            
            <h3 class="font-semibold mb-2">Topic Ratios</h3>

            <svg viewBox="0 0 100 120" class="w-full h-28">
                <circle cx="50" cy="50" r="50" fill="#fdb50b"/>
                <circle cx="50" cy="50" r="25" fill="white"/>
            
                <path d="{{ $pendingDonut }}" fill="#ec7d10"/>
            
                <text x="50" y="115" text-anchor="middle" class="text-xs font-semibold">
                    Pending / Total
                </text>
            </svg>
        
            <div class="text-sm space-y-0.5 mt-1">
                <div class="flex justify-between">
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                        <span>Pending</span>
                    </div>
                    <span class="font-semibold">{{ $pendingTopics }}</span>
                </div>
            
                <div class="flex justify-between">
                    <div class="flex items-center gap-1">
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <span>Answered</span>
                    </div>
                    <span class="font-semibold">{{ $answeredTopics }}</span>
                </div>
            </div>
        </div>

    </div>


    <div class="bg-white rounded-xl shadow-lg border overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs uppercase">Topic</th>
                    <th class="px-6 py-3 text-center text-xs uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs uppercase">Created</th>
                    <th class="px-6 py-3 text-right text-xs uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($proposals as $proposal)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $proposal->user->name ?? 'Unknown' }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="font-semibold">{{ $proposal->title }}</div>
                            <div class="text-xs text-gray-500">
                                {{ Str::limit($proposal->description, 80) }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="grid grid-cols-2 gap-2 items-center justify-items-center">
                                {{-- Status --}}
                                <span class="px-2 py-1 text-xs rounded-full
                                    @if($proposal->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($proposal->status === 'approved') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($proposal->status) }}
                                </span>
                        
                                {{-- Trust score needed --}}
                                @if($proposal->requires_trust_score)
                                    <span class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-800">
                                        Trust score: {{ $proposal->trust_score_needed }}
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                        No trust score
                                    </span>
                                @endif
                            </div>
                        </td>
                        

                        <td class="px-6 py-4 text-center text-sm text-gray-500">
                            {{ $proposal->created_at->format('Y-m-d') }}
                        </td>

                        <td class="px-6 py-4 text-right">
                            @if($proposal->isPending())
                                <div class="flex justify-end gap-2">
                                    <button
                                        class="approve-btn px-3 py-1 text-xs bg-green-600 text-white rounded"
                                        data-url="{{ route('topics.approve', $proposal->id) }}">
                                        Approve
                                    </button>

                                    <button
                                        class="reject-btn px-3 py-1 text-xs bg-red-600 text-white rounded"
                                        data-url="{{ route('topics.reject', $proposal->id) }}">
                                        Reject
                                    </button>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-4 border-t">
            {{ $proposals->links() }}
        </div>
    </div>
    <div class="mt-10">
        <h2 class="text-2xl font-bold mb-4">Existing Tags</h2>

        <div class="bg-white rounded-xl shadow-lg border overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs uppercase">Tag</th>
                        <th class="px-6 py-3 text-center text-xs uppercase">Articles</th>
                        <th class="px-6 py-3 text-right text-xs uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($tags as $tag)
                        <tr id="tag-row-{{ $tag->id }}">
                            <td class="px-6 py-4 font-medium">
                                {{ $tag->name }}
                            </td>

                            <td class="px-6 py-4 text-center text-sm text-gray-500">
                                {{ $tag->articles_count ?? $tag->articles()->count() }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <button
                                    class="delete-tag-btn px-3 py-1 text-xs bg-red-600 text-white rounded"
                                    data-id="{{ $tag->id }}"
                                    data-url="{{ route('admin.tags.delete', $tag->id) }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

<script>
document.addEventListener('click', async e => {
    if (e.target.classList.contains('approve-btn') || e.target.classList.contains('reject-btn')) {
        const url = e.target.dataset.url;

        await fetch(url, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        location.reload();
    }
    if (e.target.classList.contains('delete-tag-btn')) {
        if (!confirm('Delete this tag permanently?')) return;

        const url = e.target.dataset.url;
        const tagId = e.target.dataset.id;

        const res = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        if (res.ok) {
            document.getElementById(`tag-row-${tagId}`).remove();
        }
    }
});
</script>
