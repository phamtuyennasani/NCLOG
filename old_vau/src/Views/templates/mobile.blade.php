@extends('master')
@section('contentmaster')
    @if (!\Auth::guard('admin')->check())
        @yield('content')
    @else
        <div class="!bg-[#F7F8FA]">
            <main class="!bg-[#F7F8FA] min-h-dvh max-w-[500px] mx-auto">
                <header class="w-full px-[10px] shadow-md">@include('layout.header_mobile')</header>
                <section class="flex-1 !px-[10px] mt-[15px]">
                    <div class="main-content-page]">
                        @yield('content')
                    </div>
                </section>
                <footer class="w-full px-[10px]">@include('layout.footer')</footer>
            </main>
        </div>
    @endif
@endsection
