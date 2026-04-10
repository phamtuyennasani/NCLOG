<div class="menu">
    <div class="wrap-content">
        <ul class="menu-main menu_desktop">
            <li><a class="{{ $com == 'trang-chu' ? 'active' : '' }}" href="" title="{{ __('web.trangchu') }}">{{ __('web.trangchu') }}</a></li>
            <li><a class="{{ $com == 'gioi-thieu' ? 'active' : '' }}" href="gioi-thieu" title="{{ __('web.gioithieu') }}">{{ __('web.gioithieu') }}</a></li>
            <li class="menu_dmsp">
                <a class="{{ $com == 'san-pham' ? 'active' : '' }}" href="san-pham" title="{{ __('web.sanpham') }}">{{ __('web.sanpham') }}</a>
                <div class="menu_lvl menu_lvl2">
                    <ul>
                        @foreach ($productListMenu as $vlist)
                            <li><a class="transition" href="{{ url('slugweb', ['slug' => $vlist[$sluglang]]) }}" title="{{ $vlist['name' . $lang] }}">{{ $vlist['name' . $lang] }}</a>
                                @if ($vlist->getCategoryCats()->get()->isNotEmpty())
                                    <div class="menu_lvl menu_lvl3">
                                        <ul>
                                            @foreach ($vlist->getCategoryCats()->get() as $vcat)
                                                <li><a class="transition" href="{{ url('slugweb', ['slug' => $vcat[$sluglang]]) }}" title="{{ $vcat['name' . $lang] }}">{{ $vcat['name' . $lang] }}</a>
                                                    @if ($vcat->getCategoryItems()->get()->isNotEmpty())
                                                        <div class="menu_lvl menu_lvl4">
                                                            <ul>
                                                                @foreach ($vcat->getCategoryItems()->get() as $vitem)
                                                                    <li><a class="transition" href="{{ url('slugweb', ['slug' => $vitem[$sluglang]]) }}" title="{{ $vitem['name' . $lang] }}">{{ $vitem['name' . $lang] }}</a></li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </li>
            <li><a class="{{ $com == 'tin-tuc' ? 'active' : '' }}" href="tin-tuc" title="{{ __('web.tintuc') }}">{{ __('web.tintuc') }}</a></li>
            <li><a class="{{ $com == 'chi-nhanh' ? 'active' : '' }}" href="chi-nhanh" title="{{ __('web.chinhanh') }}">{{ __('web.chinhanh') }}</a></li>
            <li><a class="{{ $com == 'lien-he' ? 'active' : '' }}" href="lien-he" title="{{ __('web.lienhe') }}">{{ __('web.lienhe') }}</a></li>
        </ul>
    </div>
</div>
