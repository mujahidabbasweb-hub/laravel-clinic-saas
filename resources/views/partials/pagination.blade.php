@if ($paginator->hasPages())
<nav class="mt-5 flex items-center justify-between text-sm print:hidden" aria-label="Pagination">
  <span class="text-stone-500">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
  <div class="flex gap-2">
    @if ($paginator->onFirstPage())
      <span class="btn btn-ghost btn-sm opacity-40">Previous</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-ghost btn-sm">Previous</a>
    @endif
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-ghost btn-sm">Next</a>
    @else
      <span class="btn btn-ghost btn-sm opacity-40">Next</span>
    @endif
  </div>
</nav>
@endif
