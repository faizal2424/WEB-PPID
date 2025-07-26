    async function fetchGuestToken() {
        try {
            const res = await fetch('/token');
            const json = await res.json();
            return json.token;
        } catch (e) {
            console.error('Gagal ambil token:', e);
            return null;
        }
    }

    document.addEventListener('DOMContentLoaded', async () => {
        const token = await fetchGuestToken();
        if (!token) return;

        fetch("{{ route('visitor.count') }}", {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        })
            .then(res => res.json())
            .then(data => {
                const formatted = new Intl.NumberFormat('id-ID').format(data.count || 0);
                const message = `{{ __('messages.visit_this_month', ['count' => ':count']) }}`.replace(':count', formatted);
                document.getElementById('visitorCount').innerHTML = message;
            })
            .catch(err => {
                console.error('Gagal ambil visitor count', err);
            });
    });

