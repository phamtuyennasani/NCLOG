@extends('layout')
@section('content')
    <div class="wrap-main">
        <div class="title-main">
            <h1>{{ $static['name' . $lang] }}</h1>
        </div>
        @if (!empty($static['content' . $lang]))
            <div class="box-meta-toc">
                <div class="meta-toc">
                    <div class="box-readmore">
                        <ul class="toc-list" data-toc="article" data-toc-headings="h2, h3, h4"></ul>
                    </div>
                </div>
                <div class="meta-toc-clone"></div>
            </div>
        @endif
        <div class="content-main w-clear" id="toc-content">
            @if (!empty($static['content' . $lang]))
                {!! Func::decodeHtmlChars($static['content' . $lang]) !!}
            @else
                <div class="alert alert-warning w-100" role="alert">
                    <strong>Đang cập nhật nội dung...</strong>
                </div>
            @endif
        </div>
        <div class="share">
            <b>Chia sẻ:</b>
            <div class="social-plugin w-clear">
                @component('component.share')
                @endcomponent
            </div>
        </div>
        {{-- @if ($news->count() > 0)
            <div class="wrap-similar">
                <div class="title-main">
                    <h2>Tin tức liên quan</h2>
                </div>
                <ul class="list-news-other">
                    @foreach ($news as $v)
                        <li><a class="text-decoration-none" href="{{ url('slugweb', ['slug' => $v['slug' . $lang]]) }}" title="{{ $v['name' . $lang] }}"><i class="fa fa-chevron-circle-right mr-2"></i> {{ $v['name' . $lang] }} - {{ \Carbon\Carbon::parse($v['created_at'])->format('d/m/Y') }}</a></li>
                    @endforeach
                </ul>
                {!! $news->links() !!}
            </div>
        @endif --}}
    </div>
@endsection
@pushOnce('scripts')
    <script src="@asset('assets/js/toc.js')"></script>
@endPushOnce
