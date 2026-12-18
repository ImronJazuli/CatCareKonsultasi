@if ($paginator->hasPages())
  <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-between gap-3">
    <div class="flex flex-1 justify-between sm:hidden">
      @if ($paginator->onFirstPage())
        <span class="inline-flex items-center min-h-[40px] px-4 rounded-full text-xs font-semibold bg-[#e9e5ff]/60 text-[#55527a]/65 border border-[#232142]/10 cursor-not-allowed select-none">
          &laquo; Sebelumnya
        </span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
           class="inline-flex items-center min-h-[40px] px-4 rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#232142] border border-[#6e56cf]/25 hover:bg-[#d8cffc] transition">
          &laquo; Sebelumnya
        </a>
      @endif

      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
           class="inline-flex items-center min-h-[40px] px-4 rounded-full text-xs font-semibold bg-[#6e56cf] text-white hover:bg-[#4c35b0] transition">
          Berikutnya &raquo;
        </a>
      @else
        <span class="inline-flex items-center min-h-[40px] px-4 rounded-full text-xs font-semibold bg-[#e9e5ff]/60 text-[#55527a]/65 border border-[#232142]/10 cursor-not-allowed select-none">
          Berikutnya &raquo;
        </span>
      @endif
    </div>

    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between gap-4">
      <p class="text-xs text-[#55527a] tabular-nums">
        Menampilkan
        <span class="font-bold text-[#232142]">{{ $paginator->firstItem() }}</span>
        –
        <span class="font-bold text-[#232142]">{{ $paginator->lastItem() }}</span>
        dari
        <span class="font-bold text-[#232142]">{{ $paginator->total() }}</span>
        data
      </p>

      <span class="inline-flex items-center gap-1.5 p-1 rounded-full bg-[#e9e5ff] border border-[#6e56cf]/20">
        @if ($paginator->onFirstPage())
          <span aria-disabled="true" aria-label="Halaman sebelumnya"
                class="inline-flex items-center justify-center w-9 h-9 rounded-full text-sm font-semibold text-[#55527a]/55 cursor-not-allowed">
            &lsaquo;
          </span>
        @else
          <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
             class="inline-flex items-center justify-center w-9 h-9 rounded-full text-sm font-semibold text-[#232142] bg-white hover:bg-[#d8cffc] transition">
            &lsaquo;
          </a>
        @endif

        @foreach ($elements as $element)
          @if (is_string($element))
            <span aria-disabled="true" class="inline-flex items-center justify-center px-2 text-xs font-semibold text-[#55527a]">
              {{ $element }}
            </span>
          @endif

          @if (is_array($element))
            @foreach ($element as $page => $url)
              @if ($page == $paginator->currentPage())
                <span aria-current="page"
                      class="inline-flex items-center justify-center min-w-[36px] h-9 px-3 rounded-full text-xs font-bold bg-[#6e56cf] text-white tabular-nums shadow-sm">
                  {{ $page }}
                </span>
              @else
                <a href="{{ $url }}"
                   class="inline-flex items-center justify-center min-w-[36px] h-9 px-3 rounded-full text-xs font-semibold text-[#232142] bg-white/85 hover:bg-[#d8cffc] transition tabular-nums">
                  {{ $page }}
                </a>
              @endif
            @endforeach
          @endif
        @endforeach

        @if ($paginator->hasMorePages())
          <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
             class="inline-flex items-center justify-center w-9 h-9 rounded-full text-sm font-semibold text-[#232142] bg-white hover:bg-[#d8cffc] transition">
            &rsaquo;
          </a>
        @else
          <span aria-disabled="true" aria-label="Halaman berikutnya"
                class="inline-flex items-center justify-center w-9 h-9 rounded-full text-sm font-semibold text-[#55527a]/55 cursor-not-allowed">
            &rsaquo;
          </span>
        @endif
      </span>
    </div>
  </nav>
@endif
