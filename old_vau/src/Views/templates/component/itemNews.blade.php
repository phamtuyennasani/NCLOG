<div class="news_item">
    <a href="{{ url('slugweb', ['slug' => $news[$sluglang]]) }}" class="group block border-[1px] border-solid border-[#e7e7e7] bg-white transition">
        <div class="scale-img hover-img">
            @include('component.image', [
                'class' => 'w-100',
                'w' => $news->width,
                'h' => $news->height,
                'z' => 1,
                'breakpoints' => [],
                'is_watermarks' => false,
                'destination' => 'news',
                'image' => $news['photo'] ?? '',
                'alt' => $news['name' . $lang] ?? '',
            ])
        </div>
        <div class="p-[10px]">
            <h3 class="mb-[5px] line-clamp-1 font-bold text-[#222] text-clamp-[15,18] group-hover:text-maincolor">{{ $news['name' . $lang] }}</h3>
            <div class="mb-[5px] text-xs text-[#737373] md:text-sm">{{ \Carbon\Carbon::parse($news['date_created'])->locale('vi')->isoFormat('D [th.] M, Y') }}</div>
            <div class="line-clamp-2 text-[#222]">{{ $news['desc' . $lang] }}</div>
        </div>
    </a>
</div>
