@extends('layouts.app')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Propose a New Topic
            </h1>
            <p class="text-gray-600">
                Suggest a new tag for the community. Our admins will review it.
            </p>
        </div>

        <form id="proposal-form" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Title
                </label>
                <input
                    name="title"
                    required
                    placeholder="e.g. Artificial Intelligence"
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-orange-500
                           focus:border-orange-500 transition"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Description
                </label>
                <textarea
                    name="description"
                    rows="4"
                    placeholder="Briefly describe why this topic should exist"
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-orange-500
                           focus:border-orange-500 transition resize-none"
                ></textarea>
            </div>

            <div class="flex items-center gap-2">
                <input
                    id="requires_trust_score"
                    type="checkbox"
                    name="requires_trust_score"
                    value="1"
                    class="h-4 w-4 rounded border-gray-300
                           accent-orange-500
                           focus:ring-orange-500">
                <label for="requires_trust_score" class="text-sm text-gray-700">
                    This topic requires trust score coverage
                </label>
            </div>
            

            <div class="flex flex-col items-center gap-3">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2
                           bg-orange-500 hover:bg-orange-600
                           text-white font-semibold
                           px-6 py-2.5 rounded-full
                           transition-colors shadow-md"
                >
                    Submit Proposal
                </button>
            
                <p id="proposal-message" class="text-sm hidden"></p>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('proposal-form');
    const message = document.getElementById('proposal-message');

    form.addEventListener('submit', e => {
        e.preventDefault();

        const formData = new FormData(form);

        fetch("{{ route('tags.propose') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) throw data;
            return data;
        })
        .then(() => {
            message.className = "text-sm text-green-600";
            message.textContent = "Topic proposal submitted successfully!";
            message.classList.remove('hidden');
            form.reset();
        })
        .catch(err => {
            message.className = "text-sm text-red-600";
            message.textContent = err?.errors
                ? Object.values(err.errors)[0][0]
                : "Something went wrong.";
            message.classList.remove('hidden');
        });
    });
});

</script>
@endpush
