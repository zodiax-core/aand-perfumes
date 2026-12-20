@if ($paginator->hasPages())
  <nav class="pager">
    @for ($i = 1; $i <= $paginator->lastPage(); $i++)
      <a class="{{ $i === $paginator->currentPage() ? 'on' : '' }}" href="{{ $paginator->url($i) }}">{{ $i }}</a>
    @endfor
  </nav>
@endif
