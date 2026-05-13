@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
        <div>
            <p class="text-xs text-slate-500">
                Menampilkan
                <span class="font-medium text-slate-700">{{ $paginator->firstItem() }}</span>
                –
                <span class="font-medium text-slate-700">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-medium text-slate-700">{{ $paginator->total() }}</span>
                data
            </p>
        </div>

        <div>
            <span class="relative z-0 inline-flex gap-1">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span class="px-3 py-1.5 text-xs text-slate-300 bg-white border border-slate-200 rounded-md cursor-default">
                        &lsaquo; Prev
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}"
                       class="px-3 py-1.5 text-xs text-slate-600 bg-white border border-slate-200 rounded-md hover:bg-slate-50 transition-colors">
                        &lsaquo; Prev
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-3 py-1.5 text-xs text-slate-400 bg-white border border-slate-200 rounded-md cursor-default">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="px-3 py-1.5 text-xs text-white bg-primary border border-primary rounded-md font-medium">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="px-3 py-1.5 text-xs text-slate-600 bg-white border border-slate-200 rounded-md hover:bg-slate-50 transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}"
                       class="px-3 py-1.5 text-xs text-slate-600 bg-white border border-slate-200 rounded-md hover:bg-slate-50 transition-colors">
                        Next &rsaquo;
                    </a>
                @else
                    <span class="px-3 py-1.5 text-xs text-slate-300 bg-white border border-slate-200 rounded-md cursor-default">
                        Next &rsaquo;
                    </span>
                @endif
            </span>
        </div>
    </div>

    {{-- Mobile --}}
    <div class="flex justify-between sm:hidden w-full">
        @if ($paginator->onFirstPage())
            <span class="px-4 py-2 text-xs text-slate-400 bg-white border border-slate-200 rounded-md cursor-default">Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 text-xs text-slate-600 bg-white border border-slate-200 rounded-md hover:bg-slate-50">Prev</a>
        @endif

        <span class="text-xs text-slate-500 self-center">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-4 py-2 text-xs text-slate-600 bg-white border border-slate-200 rounded-md hover:bg-slate-50">Next</a>
        @else
            <span class="px-4 py-2 text-xs text-slate-400 bg-white border border-slate-200 rounded-md cursor-default">Next</span>
        @endif
    </div>
</nav>
@endif
