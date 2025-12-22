document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('proposal-form');
    if (!form) return;

    const message   = document.getElementById('proposal-message');
    const proposeUrl = form.dataset.proposeUrl;
    const csrfToken  = document.querySelector('meta[name="csrf-token"]')?.content;

    form.addEventListener('submit', e => {
        e.preventDefault();

        const formData = new FormData(form);

        fetch(proposeUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) throw data;
                return data;
            })
            .then(() => {
                message.className = 'text-sm text-green-600';
                message.textContent = 'Topic proposal submitted successfully!';
                message.classList.remove('hidden');
                form.reset();
            })
            .catch(err => {
                message.className = 'text-sm text-red-600';
                message.textContent = err?.errors
                    ? Object.values(err.errors)[0][0]
                    : 'Something went wrong.';
                message.classList.remove('hidden');
            });
    });
});


document.addEventListener('click', async e => {
    const csrfToken  = document.querySelector('meta[name="csrf-token"]')?.content;

    if (e.target.classList.contains('approve-btn') || e.target.classList.contains('reject-btn')) {
        const url = e.target.dataset.url;

        await fetch(url, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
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
                'X-CSRF-TOKEN':csrfToken,
                'Accept': 'application/json'
            }
        });

        if (res.ok) {
            document.getElementById(`tag-row-${tagId}`).remove();
        }
    }
});