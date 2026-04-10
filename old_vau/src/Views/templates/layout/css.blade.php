<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
{!! cssminify()->set('css/animate.min.css');
cssminify()->set('css/style-tailwind.css');
cssminify()->set('bootstrap/bootstrap.css');
cssminify()->set('fontawesome640/all.css');
cssminify()->set('confirm/confirm.css');
cssminify()->set('sweetalert2/sweetalert2.min.css');
cssminify()->set('select2/select2.min.css');
cssminify()->set('select2/select2-bootstrap4.min.css');
cssminify()->set('fileuploader/dist/font/font-fileuploader.css');
cssminify()->set('fileuploader/dist/jquery.fileuploader.min.css');
cssminify()->set('fileuploader/dist/jquery.fileuploader-theme-dragdrop.css');
cssminify()->set('flatpickr/flatpickr.min.css');
cssminify()->set('css/fonts.css');
cssminify()->set('css/loader.css');
cssminify()->set('css/tom-select.css');
cssminify()->set('datatables/datatables.min.css');
cssminify()->set('datatables/dataTables.tailwindcss.css');
cssminify()->set('datatables/fixedColumns.dataTables.css');
cssminify()->set('css/toastify.css');
cssminify()->set('css/style.css');
cssminify()->set('css/main.css');
echo cssminify()->get() !!}
@stack('styles')

<link rel="preload" href="assets/holdon/HoldOn.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet" href="assets/holdon/HoldOn.css">
</noscript>
<link rel="preload" href="assets/holdon/HoldOn-style.css" as="style"
    onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet" href="assets/holdon/HoldOn-style.css">
</noscript>
<link rel="preload" href="assets/simplenotify/simple-notify.css" as="style"
    onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet" href="assets/simplenotify/simple-notify.css">
</noscript>
<link rel="preload" href="assets/fancybox5/fancybox.css" as="style"
    onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet" href="assets/fancybox5/fancybox.css">
</noscript>
<link rel="preload" href="assets/aos/aos.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet" href="assets/aos/aos.css">
</noscript>
<link rel="preload" href="assets/sweetalert2/sweetalert2.min.css" as="style"
    onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet" href="assets/sweetalert2/sweetalert2.min.css">
</noscript>
