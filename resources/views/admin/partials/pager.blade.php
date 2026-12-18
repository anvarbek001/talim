{{-- Admin ro'yxatlari ostidagi qator: nechta yozuvdan nechtasi ko'rinyapti va sahifa raqamlari. Parametr: $paginator --}}
<div class="admin-pager">
    <span class="admin-pager-info">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} / jami {{ number_format($paginator->total(), 0, '.', ' ') }} ta</span>
    {{ $paginator->onEachSide(1)->links() }}
</div>
