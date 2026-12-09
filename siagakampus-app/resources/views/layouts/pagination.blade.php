@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-between gap-3">

        {{-- Mobile: Sebelumnya / Berikutnya --}}
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex cursor-not-allowed items-center rounded-lg bg-white px-3.5 py-2 text-sm font-medium text-gray-300 ring-1 ring-inset ring-gray-200">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center rounded-lg bg-white px-3.5 py-2 text-sm font-medium text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50">Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center rounded-lg bg-white px-3.5 py-2 text-sm font-medium text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50">Berikutnya</a>
            @else
                <span class="inline-flex cursor-not-allowed items-center rounded-lg bg-white px-3.5 py-2 text-sm font-medium text-gray-300 ring-1 ring-inset ring-gray-200">Berikutnya</span>
            @endif
        </div>

        {{-- Desktop: info + nomor halaman --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <p class="text-sm text-gray-500">
                Menampilkan
                <span class="font-medium text-gray-800">{{ $paginator->firstItem() }}</span>
                sampai
                <span class="font-medium text-gray-800">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-medium text-gray-800">{{ $paginator->total() }}</span>
                data
            </p>

            <div class="isolate inline-flex -space-x-px rounded-lg shadow-sm">
                {{-- Sebelumnya --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" class="inline-flex cursor-not-allowed items-center rounded-l-lg bg-white px-2.5 py-2 text-gray-300 ring-1 ring-inset ring-gray-200">
                        <span class="sr-only">Sebelumnya</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center rounded-l-lg bg-white px-2.5 py-2 text-gray-500 ring-1 ring-inset ring-gray-200 hover:bg-gray-50 focus:z-10">
                        <span class="sr-only">Sebelumnya</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                    </a>
                @endif

                {{-- Nomor halaman --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="inline-flex items-center bg-white px-3.5 py-2 text-sm font-medium text-gray-400 ring-1 ring-inset ring-gray-200">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="relative z-10 inline-flex items-center bg-indigo-100 px-3.5 py-2 text-sm font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="inline-flex items-center bg-white px-3.5 py-2 text-sm font-medium text-gray-600 ring-1 ring-inset ring-gray-200 hover:bg-gray-50 focus:z-10">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Berikutnya --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center rounded-r-lg bg-white px-2.5 py-2 text-gray-500 ring-1 ring-inset ring-gray-200 hover:bg-gray-50 focus:z-10">
                        <span class="sr-only">Berikutnya</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                @else
                    <span aria-disabled="true" class="inline-flex cursor-not-allowed items-center rounded-r-lg bg-white px-2.5 py-2 text-gray-300 ring-1 ring-inset ring-gray-200">
                        <span class="sr-only">Berikutnya</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif