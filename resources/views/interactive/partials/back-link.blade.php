{{-- Mavzudan fan sahifasiga qaytish: o'quvchi ro'yxatda qaysi mavzuda turgan bo'lsa, o'sha joyga. --}}
<a href="{{ route('interactive.science', $topic->science()) }}#{{ $topic->value }}" class="{{ $class }}" id="topicBack"><i class="bi bi-arrow-left"></i> {{ $topic->science()->label() }}</a>
<script>
    document.getElementById('topicBack').addEventListener('click', (event) => {
        const cameFromList = document.referrer.split('#')[0] === event.currentTarget.href.split('#')[0];
        if (cameFromList && history.length > 1 && !event.ctrlKey && !event.metaKey && !event.shiftKey) {
            event.preventDefault();
            history.back();
        }
    });
</script>
