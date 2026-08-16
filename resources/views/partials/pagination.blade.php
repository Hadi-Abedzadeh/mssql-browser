@if($rows->hasPages())
    <div class="pagination-wrap">
        <div class="pagination-info">
            نمایش {{ $rows->firstItem() }} تا {{ $rows->lastItem() }}
            از {{ $rows->total() }} رکورد
            — صفحه {{ $rows->currentPage() }} از {{ $rows->lastPage() }}
        </div>

        <div class="pagination">
            @if($rows->onFirstPage())
                <span class="disabled">قبلی</span>
            @else
                <a href="{{ $rows->previousPageUrl() }}">قبلی</a>
            @endif

            @php
                $startPage = max(1, $rows->currentPage() - 3);
                $endPage = min($rows->lastPage(), $rows->currentPage() + 3);
            @endphp

            @if($startPage > 1)
                <a href="{{ $rows->url(1) }}">1</a>

                @if($startPage > 2)
                    <span class="disabled">…</span>
                @endif
            @endif

            @for($page = $startPage; $page <= $endPage; $page++)
                @if($page === $rows->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $rows->url($page) }}">{{ $page }}</a>
                @endif
            @endfor

            @if($endPage < $rows->lastPage())
                @if($endPage < $rows->lastPage() - 1)
                    <span class="disabled">…</span>
                @endif

                <a href="{{ $rows->url($rows->lastPage()) }}">{{ $rows->lastPage() }}</a>
            @endif

            @if($rows->hasMorePages())
                <a href="{{ $rows->nextPageUrl() }}">بعدی</a>
            @else
                <span class="disabled">بعدی</span>
            @endif
        </div>
    </div>
@endif
