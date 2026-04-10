@extends('layout')
@section('content')
    <div class="page-package w-full" x-data="TaiHang()">
        <h1 class="xxl:!text-vw-[20] xxl:!mb-vw-[15] !mb-[.9375rem] !text-[1.25rem] !font-[600] !leading-[normal]">
            Quản lý tải
        </h1>
        <div class="dashboard-package grid grid-cols-12 gap-x-[.625rem]">
            <div class="list-packages col-span-7">
                @include('packages.components.packages')
            </div>
            <div class="list-orders col-span-5">
                @include('packages.components.orders')
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function TaiHang() {
            return {

            }
        }
    </script>
@endpush
