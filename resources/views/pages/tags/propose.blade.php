@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-10">
    <h1 class="text-2xl font-bold mb-6">Propose a new topic</h1>

    <form id="proposal-form" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium">Title</label>
            <input name="title" required placeholder="Insert the tag name" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-medium">Description</label>
            <textarea name="description" placeholder="Describe your tag to admins" class="w-full border rounded p-2"></textarea>
        </div>

        <div class="flex items-center gap-2">
            <input type="hidden" name="requires_trust_score" value="0">
            <input type="checkbox" name="requires_trust_score" value="1">
            <label>Requires trust score</label>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Submit proposal
        </button>

        <p id="proposal-message" class="text-sm hidden"></p>
    </form>
</div>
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
        .then(data => {
            message.classList.remove('hidden', 'text-red-600');
            message.classList.add('text-green-600');
            message.textContent = 'Topic proposal submitted successfully !';

            form.reset();
        })
        .catch(err => {
            message.classList.remove('hidden', 'text-green-600');
            message.classList.add('text-red-600');

            if (err.errors) {
                message.textContent = Object.values(err.errors)[0][0];
            } else {
                message.textContent = 'Something went wrong.';
            }
        });
    });
});
</script>
@endpush
