@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-between gap-3" aria-label="Pagination">
        <p class="text-sm">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }} posts</p>
        <div class="join">
            @if ($paginator->previousPageUrl())
                <a class="btn join-item btn-sm" rel="prev" href="{{ $paginator->previousPageUrl() }}">Previous</a>
            @else
                <button class="btn join-item btn-sm" type="button" disabled>Previous</button>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="btn join-item btn-ghost btn-sm hidden sm:inline-flex" aria-hidden="true">{{ $element }}</span>
                @else
                    @foreach ($element as $number => $url)
                        @if ($paginator->currentPage() === $number)
                            <span class="btn join-item btn-primary btn-sm hidden sm:inline-flex" aria-current="page">{{ $number }}</span>
                        @else
                            <a class="btn join-item btn-sm hidden sm:inline-flex" href="{{ $url }}" aria-label="Page {{ $number }}">{{ $number }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->nextPageUrl())
                <a class="btn join-item btn-sm" rel="next" href="{{ $paginator->nextPageUrl() }}">Next</a>
            @else
                <button class="btn join-item btn-sm" type="button" disabled>Next</button>
            @endif
        </div>
    </nav>
@endif
