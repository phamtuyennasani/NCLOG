@extends('master')
@section('contentmaster')
    @if (!\Auth::guard('admin')->check())
        @yield('content')
    @else
        <main class="!bg-body/70 min-h-dvh] flex">
            <aside class="xxl:w-vw-[250] fixed left-0 top-0 z-50 min-h-dvh w-[250px] bg-white transition-all" x-data :class="!$store.globalFunc.openSidebar ? '-translate-x-full' : ''">
                @include('layout.sidebar')
            </aside>
            <section class="xxl:pl-vw-[265] flex-1 pl-[265px] transition-all" x-data :class="$store.globalFunc.openSidebar ? 'xxl:pl-vw-[265] pl-[265px]' : '!pl-[20px] xxl:!pl-vw-[20]'">
                <header class="xxl:pr-vw-[20] pr-[20px]">@include('layout.header')</header>
                <div class="main-content-page xxl:pr-vw-[20] pr-[20px]">
                    @yield('content')
                </div>
                <footer class="xxl:pr-vw-[20] pr-[20px]">@include('layout.footer')</footer>
            </section>
        </main>
    @endif
@endsection
