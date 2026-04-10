<script>
    var NN_FRAMEWORK = NN_FRAMEWORK || {};
    var ASSET = '{{ assets('assets/') }}';
    var BASE = '{{ assets() }}';
    var DEVICE = '{{ device() }}';
    var CSRF_TOKEN = '{{ csrf_token() }}';
    var WEBSITE_NAME = '{{ !empty($setting['name' . $lang]) ? addslashes($setting['name' . $lang]) : '' }}';
    var RECAPTCHA_ACTIVE = {{ !empty(config('app.recaptcha.active')) ? 'true' : 'false' }};
    var RECAPTCHA_SITEKEY = '{{ config('app.recaptcha.sitekey') }}';
    var GOTOP = ASSET + 'images/top.png';
    var CART_URL = {
        'ADD_CART': '{{ url('cart', ['action' => 'add-to-cart']) }}',
        'UPDATE_CART': '{{ url('cart', ['action' => 'update-cart']) }}',
        'DELETE_CART': '{{ url('cart', ['action' => 'delete-cart']) }}',
        'DELETE_ALL_CART': '{{ url('cart', ['action' => 'delete-all-cart']) }}',
        'PAGE_CART': '{{ url('giohang') }}',
    };
</script>
@php
    jsminify()->set('js/jquery.min.js');
    jsminify()->set('bootstrap/bootstrap.js');
    jsminify()->set('holdon/HoldOn.js');
    jsminify()->set('fancybox5/fancybox.umd.js');
    jsminify()->set('splide/splide.min.js');
    jsminify()->set('aos/aos.js');
    jsminify()->set('js/shiner.js');
    jsminify()->set('js/functions.js');
    jsminify()->set('js/popper.min.js');
    jsminify()->set('confirm/confirm.js');
    jsminify()->set('flatpickr/flatpickr.js');
    jsminify()->set('sweetalert2/sweetalert2.min.js');
    jsminify()->set('select2/select2.min.js');
    jsminify()->set('js/tippy-bundle.umd.min.js');
    jsminify()->set('admin/js/priceFormat.js');
    jsminify()->set('ckeditor/ckeditor.js');
    jsminify()->set('js/jquery.mask.js');
    jsminify()->set('js/collect.min.js');
    jsminify()->set('fileuploader/dist/jquery.fileuploader.min.js');
    jsminify()->set('js/tom-select.complete.min.js');
    jsminify()->set('datatables/datatables.js');
    jsminify()->set('datatables/dataTables.tailwindcss.js');
    jsminify()->set('datatables/dataTables.fixedColumns.js');
    jsminify()->set('jscolor/jscolor.js');
    jsminify()->set('js/apps.js');
    jsminify()->set('js/toastify.js');
    // jsminify()->set('js/detect-devtools.js');
    echo jsminify()->get();
@endphp

@stack('scripts')
@if (!Func::isGoogleSpeed())
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/anchor@3.x.x/dist/cdn.min.js"></script>
    <script defer src="assets/js/alpinejs.js"></script>
    {{-- <script src="@asset('assets/js/alpinejs.min.js')" defer></script> --}}
    {!! Func::decodeHtmlChars($setting['bodyjs']) !!}
@endif
