{{-- Flash xabarlar va validatsiya xatolarini toast ko'rinishida chiqaradi. --}}
    <script>
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast-msg toast-${type}`;
            toast.innerHTML =
                `<i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'}"></i> <span>${message}</span>`;
            document.body.appendChild(toast);
            requestAnimationFrame(() => toast.classList.add('show'));
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        document.addEventListener('DOMContentLoaded', () => {
            let delay = 0;

            @if (session('success'))
                setTimeout(() => showToast(@json(session('success')), 'success'), delay);
                delay += 400;
            @endif

            @if (session('error'))
                setTimeout(() => showToast(@json(session('error')), 'error'), delay);
                delay += 400;
            @endif

            @if ($errors->any())
                setTimeout(() => showToast(@json($errors->first()), 'error'), delay);

                @foreach ($errors->keys() as $field)
                    document.querySelector('[name="{{ $field }}"]')?.classList.add('input-invalid');
                @endforeach
            @endif
        });
    </script>
