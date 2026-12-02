@if ($p->total() > 0)
<div class="pager">
    <span>Menampilkan {{ $p->firstItem() }}–{{ $p->lastItem() }} dari {{ $p->total() }} data</span>
    @if ($p->hasPages())
    <div class="pages">
        @if ($p->onFirstPage()) <span class="off">‹</span> @else <a href="{{ $p->previousPageUrl() }}">‹</a> @endif
        @foreach (range(max(1, $p->currentPage() - 2), min($p->lastPage(), $p->currentPage() + 2)) as $n)
            @if ($n == $p->currentPage()) <span class="on">{{ $n }}</span> @else <a href="{{ $p->url($n) }}">{{ $n }}</a> @endif
        @endforeach
        @if ($p->hasMorePages()) <a href="{{ $p->nextPageUrl() }}">›</a> @else <span class="off">›</span> @endif
    </div>
    @endif
</div>
@endif
