<div class="product_item">
    <a href="{{ url('slugweb', ['slug' => $product[$sluglang]]) }}" class="group relative block transition">
        <div class="scale-img hover-img">
            @include('component.image', [
                'class' => 'w-100',
                'w' => $product->width,
                'h' => $product->height,
                'z' => 1,
                'breakpoints' => [],
                'is_watermarks' => false,
                'destination' => 'product',
                'image' => $product['photo'] ?? '',
                'alt' => $product['name' . $lang] ?? '',
            ])
        </div>
        <div class="product_info">
            <h3 class="mb-[5px] line-clamp-1 text-[#222] text-clamp-[15,20]">{{ $product['name' . $lang] }}</h3>
            <div class="flex flex-wrap items-center justify-center gap-[10px]">
                @if (empty($product['sale_price']))
                    @if (empty($product['regular_price']))
                        <span class="font-bold text-red-500 text-clamp-[14,18]">Liên hệ</span>
                    @else
                        <span class="font-bold text-red-500 text-clamp-[14,18]">{{ Func::formatMoney($product['regular_price']) }}</span>
                    @endif
                @else
                    <span class="font-bold text-red-500 text-clamp-[14,18]">{{ Func::formatMoney($product['sale_price']) }}</span>
                    <span class="product__priceold">{{ Func::formatMoney($product['regular_price']) }}</span>
                    <span class="product__priceper">(-{{ $product['discount'] }}%)</span>
                @endif
            </div>
        </div>
    </a>
    {{-- <div class="mt-[10px] flex items-center justify-center gap-[15px]">
        <button class="addcart addnow inline-flex items-center justify-center bg-maincolor p-[8px_12px] text-white" data-id="{{ $product['id'] }}" data-action="addnow">Thêm vào giỏ</button>
        <button class="addcart buynow inline-flex items-center justify-center bg-maincolor p-[8px_12px] text-white" data-id="{{ $product['id'] }}" data-action="buynow">Mua ngay</button>
    </div> --}}
</div>
