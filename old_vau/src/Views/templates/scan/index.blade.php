@extends('layout')
@section('content')
    <div class="page-package flex w-full flex-col justify-between">
        <h1 class="xxl:!text-vw-[20] xxl:!mb-vw-[15] !mb-[.9375rem] !text-[1.25rem] !font-[600] !leading-[normal]">
            Quét mã đơn hàng
        </h1>
        <div class="box-wrapper-packages box-wrapper-scan flex flex-1 items-center justify-center !bg-black md:!bg-gray-100">
            <div id="app">
                <div class="scanner-container">
                    <div class="stage position-relative mx-auto max-h-full" id="stage">
                        <div id="reader">
                            <img v-if="img.visible" :src="img.src" :style="img.style" class="absolute" style="z-index: 50" />
                        </div>
                    </div>
                </div>
                <div v-if="showModal">
                    <div class="modal parmodal-backdrop fade" tabindex="-1" id="UpdateCanNangThucTe" data-bs-backdrop="static" aria-labelledby="UpdateCanNangThucTe" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="" novalidate="" id="cannang_thucte" class="create-order-thucte update-form" @submit.prevent="submitForm($event)" enctype="multipart/form-data">
                                    <input type="hidden" name="id_order" v-model="OrderData.id" />
                                    <input type="hidden" name="type" value="update-cannang-thucte">
                                    <div class="title-tab">
                                        <h5>Cập nhật cân nặng thực tế</h5>
                                    </div>
                                    <div class="body_tab">
                                        <div class="order-info-sender space-y-[1.25rem]">
                                            <div class="grid grid-cols-12 gap-[0.625rem]">
                                                <div class="col-span-full lg:col-span-9">
                                                    <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                        <p class="xxl:w-vw-[130px] w-[130px]">Tên sản phẩm:</p>
                                                        <div class="wrap-input-form flex-1">
                                                            <input type="text" name="dichvu[tensanpham]" v-model="OrderData.ten_san_pham" id="tensanpham" placeholder="Nhập tên sản phẩm" required
                                                                class="w-full border-[#ffffff] bg-[#ffffff] !text-black" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-span-full lg:col-span-3">
                                                    <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                        <p class="w-[130px] md:w-auto">DIM:</p>
                                                        <div class="wrap-input-form flex-1">
                                                            <input type="text" name="data[dim_thucte]" v-model="OrderData.dim" id="dim_thucte" placeholder="Nhập DIM" required class="w-full border-[#ffffff] bg-[#ffffff] !text-black" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="space-y-[1.25rem]">
                                                <package-item v-for="(item, index) in listPackage" :key="index" :item="item" :index="index" :dim="OrderData.dim" @removeid="addRemoveID" @add="add()"
                                                    @remove="listPackage.splice(index, 1)"></package-item>
                                                <div class="wrap-input-form flex flex-wrap items-center gap-[0.625rem] md:flex-nowrap">
                                                    <p class="xxl:w-vw-[130px] w-full md:w-[130px]">Tổng số kiện:</p>
                                                    <div class="wrap-input-form flex flex-1 flex-wrap justify-between gap-[0.625rem] md:flex-nowrap">
                                                        <div class="wrap-input-form w-full md:w-[3.125rem]">
                                                            <input type="number" :value="countPackage" readonly disabled class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                        </div>
                                                        <div class="wrap-input-form flex w-full flex-wrap items-center justify-end gap-[0.625rem] md:w-auto md:flex-1 md:flex-nowrap">
                                                            <p class="w-full md:w-auto">Tổng cân nặng Quy đổi / Tính phí (Kg):</p>
                                                            <div class="wrap-input-form flex-1 md:w-[6.25rem] md:flex-auto">
                                                                <input type="text" value="0" readonly disabled v-model="sumV" class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                            </div>
                                                            <div class="wrap-input-form flex-1 md:w-[6.25rem] md:flex-auto">
                                                                <input type="text" value="0" readonly disabled v-model="sumC" class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-footer-cannang flex items-center justify-end">
                                                <div class="flex-1/2 max-w-[23.4375rem] rounded-[.3125rem] bg-white p-[.625rem]">
                                                    <div class="flex items-center justify-end gap-x-[.3125rem]">
                                                        <button type="button" class="cus-btn btn-out" @click="closeModal">Thoát</button>
                                                        <button type="submit" class="cus-btn btn-create !border-[#008C25] !bg-[#008C25]">Cập
                                                            nhật</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="removeID" :value="removeID.join(',')" />
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="modal parmodal-backdrop fade" tabindex="-1" id="UpdateCanNangXuatKho" data-bs-backdrop="static" aria-labelledby="UpdateCanNangXuatKho" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="" novalidate="" id="cannang_xuatkho" class="create-order-xuatkho update-form" @submit.prevent="submitFormXuatKho($event)" enctype="multipart/form-data">
                                    <input type="hidden" name="id_order" v-model="OrderData.id" />
                                    <input type="hidden" name="type" value="update-cannang-xuatkho">
                                    <div class="title-tab">
                                        <h5>Cập nhật cân nặng xuất kho</h5>
                                    </div>
                                    <div class="body_tab">
                                        <div class="order-info-sender space-y-[1.25rem]">
                                            <div class="grid grid-cols-12 gap-[0.625rem]">
                                                <div class="col-span-full lg:col-span-9">
                                                    <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                        <p class="xxl:w-vw-[130px] w-[130px]">Tên sản phẩm:</p>
                                                        <div class="wrap-input-form flex-1">
                                                            <input type="text" name="dichvu[tensanpham]" v-model="OrderData.ten_san_pham" id="tensanpham" placeholder="Nhập tên sản phẩm" required
                                                                class="w-full border-[#ffffff] bg-[#ffffff] !text-black" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-span-full lg:col-span-3">
                                                    <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                        <p class="w-[130px] md:w-auto">DIM:</p>
                                                        <div class="wrap-input-form flex-1">
                                                            <input type="text" name="data[dim_xuatkho]" v-model="OrderData.dim" id="dim_xuatkho" placeholder="Nhập DIM" required class="w-full border-[#ffffff] bg-[#ffffff] !text-black" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="space-y-[1.25rem]">
                                                <package-item v-for="(item, index) in listPackage" :key="index" :item="item" :index="index" :dim="OrderData.dim" @removeid="addRemoveID" @add="add()"
                                                    @remove="listPackage.splice(index, 1)"></package-item>
                                                <div class="wrap-input-form flex flex-wrap items-center gap-[0.625rem] md:flex-nowrap">
                                                    <p class="xxl:w-vw-[130px] w-full md:w-[130px]">Tổng số kiện:</p>
                                                    <div class="wrap-input-form flex flex-1 flex-wrap justify-between gap-[0.625rem] md:flex-nowrap">
                                                        <div class="wrap-input-form w-full md:w-[3.125rem]">
                                                            <input type="number" :value="countPackage" readonly disabled class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                        </div>
                                                        <div class="wrap-input-form flex w-full flex-wrap items-center justify-end gap-[0.625rem] md:w-auto md:flex-1 md:flex-nowrap">
                                                            <p class="w-full md:w-auto">Tổng cân nặng Quy đổi / Tính phí (Kg):</p>
                                                            <div class="wrap-input-form flex-1 md:w-[6.25rem] md:flex-auto">
                                                                <input type="text" value="0" readonly disabled v-model="sumV" class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                            </div>
                                                            <div class="wrap-input-form flex-1 md:w-[6.25rem] md:flex-auto">
                                                                <input type="text" value="0" readonly disabled v-model="sumC" class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-footer-cannang flex items-center justify-end">
                                                <div class="flex-1/2 max-w-[23.4375rem] rounded-[.3125rem] bg-white p-[.625rem]">
                                                    <div class="flex items-center justify-end gap-x-[.3125rem]">
                                                        <button type="button" class="cus-btn btn-out" @click="closeModal">Thoát</button>
                                                        <button type="submit" class="cus-btn btn-create !border-[#008C25] !bg-[#008C25]">Cập
                                                            nhật</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="removeID" :value="removeID.join(',')" />
                                </form>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    <script src="{{ assets('assets/js/quagga.min.js') }}"></script>
    <script>
        var lock = false;
        const {
            createApp,
            ref,
            reactive,
            onMounted,
            onBeforeUnmount,
            nextTick,
            computed
        } = Vue;
        const app = createApp({
            setup() {
                const detectedLock = ref(false);
                const listPackage = reactive([]);
                const showModal = ref(false);
                const baseUrl = "{{ url('scan.handle') }}";
                const mirror = ref(false);
                const sharp = ref(true);
                const cameras = ref([]);
                const removeID = ref([]);
                const selectedDeviceId = ref('');
                const OrderData = reactive({
                    id: '',
                    id_bill: '',
                    ten_san_pham: '',
                    dim: '',
                });
                const img = reactive({
                    src: '',
                    style: {
                        left: '0',
                        top: '0',
                        width: '100%',
                        height: '100%'
                    },
                    visible: false
                });
                async function restart() {
                    await start();
                    lock = false;
                    detectedLock.value = false;
                    img.visible = false;
                    showModal.value = false;
                    listPackage.splice(0, listPackage.length);
                    removeID.value = [];

                }
                const sumV = computed(() => {
                    const v = listPackage.reduce((a, b) => a + (parseFloat(b.v_weight) || 0), 0);
                    return v.toFixed(2);
                });
                const sumC = computed(() => {
                    const v = listPackage.reduce((a, b) => a + (parseFloat(b.c_weight) || 0), 0);
                    return v.toFixed(2);
                });
                const countPackage = computed(() => listPackage.length);

                function buildConstraints() {
                    const base = selectedDeviceId.value ? {
                        deviceId: {
                            exact: selectedDeviceId.value
                        }
                    } : {
                        facingMode: {
                            ideal: 'environment'
                        }
                    };
                    return Object.assign({}, base, {
                        width: {
                            ideal: 1920
                        },
                        height: {
                            ideal: 1080
                        }
                    });
                }
                async function enumerateCameras() {
                    try {
                        const devices = await Quagga.CameraAccess.enumerateVideoDevices();
                        cameras.value = devices.map((d, i) => ({
                            deviceId: d.deviceId,
                            label: d.label,
                            index: i
                        }));
                        if (!selectedDeviceId.value && cameras.value.length) {
                            const env = cameras.value.find(c => /back|rear|environment/i.test(c.label || ''));
                            selectedDeviceId.value = (env || cameras.value[0]).deviceId;
                        }
                    } catch (e) {
                        console.error('Không liệt kê được camera', e);
                        ShowErrorMessage('⚠️ Không liệt kê được camera. Hãy kiểm tra quyền camera hoặc dùng HTTPS.');
                    }
                }
                async function start() {
                    const constraints = buildConstraints();
                    const config = {
                        inputStream: {
                            name: 'Live',
                            type: 'LiveStream',
                            target: document.querySelector('#reader'),
                            constraints,
                        },
                        locator: {
                            patchSize: "large",
                            halfSample: true
                        },
                        numOfWorkers: navigator.hardwareConcurrency ? Math.max(1, Math.min(4, navigator.hardwareConcurrency - 1)) : 2,
                        frequency: 10,
                        decoder: {
                            readers: ['code_128_reader']
                        },
                        area: {
                            top: "0%",
                            right: "0%",
                            left: "0%",
                            bottom: "0%"
                        },
                        singleChannel: false,
                        locate: true
                    };
                    await new Promise((resolve, reject) => {
                        Quagga.init(config, (err) => {
                            if (err) {
                                console.error('Quagga init error:', err);
                                ShowErrorMessage('⚠️ Không khởi tạo được máy quét. Hãy kiểm tra quyền camera hoặc dùng HTTPS.');
                                return reject(err);
                            }
                            Quagga.start();
                            applyVideoSizing();
                            resolve();
                        });
                    });
                    Quagga.onProcessed(function(result) {
                        var drawingCtx = Quagga.canvas.ctx.overlay,
                            drawingCanvas = Quagga.canvas.dom.overlay;
                        if (result) {
                            if (result.boxes) {
                                drawingCtx.clearRect(0, 0, parseInt(drawingCanvas.getAttribute("width")), parseInt(drawingCanvas.getAttribute("height")));
                                result.boxes.filter(function(box) {
                                    return box !== result.box;
                                }).forEach(function(box) {
                                    Quagga.ImageDebug.drawPath(box, {
                                        x: 0,
                                        y: 1
                                    }, drawingCtx, {
                                        color: "green",
                                        lineWidth: 2
                                    });
                                });
                            }

                            if (result.box) {
                                Quagga.ImageDebug.drawPath(result.box, {
                                    x: 0,
                                    y: 1
                                }, drawingCtx, {
                                    color: "#00F",
                                    lineWidth: 2
                                });
                            }

                            if (result.codeResult && result.codeResult.code) {
                                Quagga.ImageDebug.drawPath(result.line, {
                                    x: 'x',
                                    y: 'y'
                                }, drawingCtx, {
                                    color: 'red',
                                    lineWidth: 3
                                });
                            }
                        }
                    });
                    Quagga.onDetected(async (result) => {
                        if (detectedLock.value == true) return;
                        try {
                            await new Audio("{{ assets('assets/audio/beep_short.ogg') }}").play();
                        } catch (e) {
                            console.error('Audio play error:', e.message);
                        }
                        detectedLock.value = true;
                        const code = result?.codeResult?.code || '';
                        if (!code) {
                            await restart();
                            return false;
                        }
                        img.src = await Quagga.canvas.dom.image.toDataURL();
                        img.visible = true;
                        if (detectedLock.value == false) return;
                        await Quagga.stop();
                        await handleBarCode(code);
                    });
                }
                async function handleBarCode(code) {
                    detectedLock.value = true;
                    if (lock) return;
                    lock = true;
                    if (detectedLock.value == false) {
                        ToastifyError('Quét lỗi, vui lòng thử lại!');
                        return;
                    }
                    try {
                        const response = await fetch(baseUrl + '/process-barcode', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                code: code
                            })
                        });
                        const data = await response.json();
                        if(data.status=='error'){
                            Swal.fire({
                                title: 'Quét mã thất bại!',
                                text: data.message,
                                icon: 'error',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                confirmButtonColor: "#f27474",
                                confirmButtonText: "Xác nhận",
                            }).then(async (kq) => {
                                await restart();
                            }).finally(() => {});
                        }
                        if(data.status=='success'){
                            switch(data.code){
                                case '09': //Xác nhận xuất kho
                                    await updateOrderXuatHang(data,code);
                                    break;
                                case '05': //Cập nhật cân nặng xuất kho
                                    Object.assign(OrderData, data.data || {});
                                    UpdateCanNangXuatKho(data,code);
                                    break;
                                case '01': //Cập nhật cân nặng nhập kho
                                    Object.assign(OrderData, data.data || {});
                                    UpdateCanNangNhapKho(data,code);
                                    break;
                                case '02':
                                    Object.assign(OrderData, data.data || {});
                                    await updateOrderNhapKho(data,code);
                                    break;
                                case '00': //Chọn thao tác xử lý
                                    Swal.fire({
                                        title: 'Quét mã thành công!',
                                        text: data.message,
                                        icon: 'success',
                                        showCancelButton: true,
                                        allowOutsideClick: false,
                                        allowEscapeKey: false,
                                        confirmButtonColor: "#5AAE33",
                                        confirmButtonText: "Kiểm hàng",
                                        cancelButtonColor: "#d33",
                                        cancelButtonText: "Quét tiếp",
                                    }).then(async (kq) => {
                                        if (kq.isConfirmed) {
                                            window.location.href = "{{ request()->root() }}/kiem-hang/" + code;
                                        }else{
                                            await restart();
                                        }
                                    }).finally(() => {});
                                    break;
                                default:
                                    Swal.fire({
                                        title: 'Quét mã thất bại!',
                                        text: `Có lỗi xảy ra trong quá trình xử lý mã ${code}. Vui lòng thử lại sau.`,
                                        icon: 'error',
                                        confirmButtonColor: "#f27474",
                                        confirmButtonText: "Đồng ý",
                                        allowOutsideClick: false,
                                        allowEscapeKey: false,
                                    }).then(async (kq) => {
                                        await restart();
                                    }).finally(() => {});
                                    break;
                            }
                        }
                    } catch (e) {
                        console.log('Mock API lỗi / demo popup', e);
                    }
                }
                //Cập nhật cân nặng nhập kho
                function UpdateCanNangNhapKho(data,code){
                    Swal.fire({
                        title: 'Quét mã thành công!',
                        text: data.message || `Mã ${code} đã được xử lý thành công.`,
                        icon: 'success',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        confirmButtonColor: "#5AAE33",
                        confirmButtonText: "Cập nhật cân nặng",
                        cancelButtonColor: "#d33",
                        cancelButtonText: "Hủy",
                    }).then(async (kq) => {
                        if (kq.isConfirmed) {
                            await FetchDataPackages(OrderData.id_bill);
                        }else{
                            await restart();
                        }
                    }).finally(() => {});
                }
                //Cập nhật cân nặng xuất kho
                function UpdateCanNangXuatKho(data,code){
                    Swal.fire({
                        title: 'Quét mã thành công!',
                        text: data.message || `Mã ${code} đã được xử lý thành công.`,
                        icon: 'success',
                        showDenyButton: true,
                        showCancelButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        denyButtonColor: "#fcac00",
                        denyButtonText: "Kiểm hàng",
                        confirmButtonColor: "#5AAE33",
                        confirmButtonText: "Cập nhật cân nặng",
                        cancelButtonColor: "#d33",
                        cancelButtonText: "Hủy",
                    }).then(async (kq) => {
                        if (kq.isConfirmed) {
                            await FetchDataPackagesXuatKho(OrderData.id_bill);
                        } else if (kq.isDenied) {
                            window.location.href = "{{ request()->root() }}/kiem-hang/" + code;
                        }else{
                            await restart();
                        }
                    }).finally(() => {});
                }
                //Cập nhật trang thái đơn hàng xuất hàng
                async function updateOrderXuatHang(data,code){
                    Swal.fire({
                        title: 'Quét mã thành công!',
                        text: data.message || `Mã ${code} đã được xử lý thành công.`,
                        icon: 'success',
                        showDenyButton: true,
                        showCancelButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        denyButtonColor: "#fcac00",
                        denyButtonText: "Kiểm hàng",
                        confirmButtonColor: "#5AAE33",
                        confirmButtonText: "Xuất hàng",
                        cancelButtonColor: "#d33",
                        cancelButtonText: "Hủy",
                    }).then(async (kq) => {
                        if (kq.isConfirmed) {
                            await UpdateStatusOrder(code);
                        } else if (kq.isDenied) {
                            window.location.href = "{{ request()->root() }}/kiem-hang/" + code;
                        }else{
                            await restart();
                        }
                    }).finally(() => {});
                }
                // Xác nhận nhập kho
                async function updateOrderNhapKho(data,code){
                    Swal.fire({
                        title: 'Quét mã thành công!',
                        text: data.message || `Mã ${code} đã được xử lý thành công.`,
                        icon: 'success',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        confirmButtonColor: "#5AAE33",
                        confirmButtonText: "Xác nhận",
                        cancelButtonColor: "#d33",
                        cancelButtonText: "Hủy",
                    }).then(async (kq) => {
                        if (kq.isConfirmed) {
                            await UpdateStatusOrder(code);
                        }else{
                            await restart();
                        }
                    }).finally(() => {});
                }
                //End kiểm hàng
                async function UpdateStatusOrder(code) {
                    try {
                        const response = await fetch(baseUrl + '/update-order-status', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                code: code
                            })
                        });
                        const data = await response.json();
                        Swal.fire({
                            title: 'Cập nhật thành công',
                            text: data.message,
                            icon: 'success',
                            showCancelButton: false,
                            confirmButtonColor: "#5AAE33",
                            confirmButtonText: "Đồng ý",
                        }).then(async (result) => {
                            if (result.isConfirmed) {
                                await restart();
                            }
                        });
                    } catch (e) {
                        console.error('Lỗi cập nhật trạng thái đơn hàng:', e);
                    }
                }
                async function FetchDataPackagesXuatKho(id_bill) {
                    try {
                        holdonCustomOpen();
                        showModal.value = true;
                        const response = await fetch(baseUrl + '/fetch-packages-xuat-kho', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_bill: id_bill
                            })
                        });
                        const data = await response.json();
                        if (data.status == 'success' && data.data.length) {
                            listPackage.splice(0, listPackage.length, ...data.data);
                        } else {
                            listPackage.splice(0, listPackage.length);
                            await add();
                        }
                        const modal = new bootstrap.Modal(document.getElementById("UpdateCanNangXuatKho"));
                        modal.show();
                    } catch (e) {
                        console.error('Lỗi lấy dữ liệu gói hàng:', e);
                    } finally {
                        holdonClose();
                    }
                }
                async function FetchDataPackages(id_bill) {
                    try {
                        holdonCustomOpen();
                        showModal.value = true;
                        const response = await fetch(baseUrl + '/fetch-packages', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_bill: id_bill
                            })
                        });
                        const data = await response.json();
                        if (data.status == 'success' && data.data.length) {
                            listPackage.splice(0, listPackage.length, ...data.data);
                        } else {
                            listPackage.splice(0, listPackage.length);
                            await add();
                        }
                        const modal = new bootstrap.Modal(document.getElementById("UpdateCanNangThucTe"));
                        modal.show();
                    } catch (e) {
                        console.error('Lỗi lấy dữ liệu gói hàng:', e);
                    } finally {
                        holdonClose();
                    }
                }
                const submitForm = (event) => {
                    const form = document.getElementById('cannang_thucte');
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch(baseUrl + '/update-package', {
                            method: 'POST',
                            body: formData
                        }).then(res => res.json()).then(res => {
                            if (res.status == 'success') {
                                window.location.href = "{{ request()->root() }}/view-order/" + OrderData.id;
                            } else {
                                holdonClose();
                            }
                        }).catch(err => {
                            holdonClose();
                        }).finally(() => {
                            holdonClose();
                        });
                    }
                };
                const submitFormXuatKho = (event) => {
                    const form = document.getElementById('cannang_xuatkho');
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch(baseUrl + '/update-package-xuatkho', {
                            method: 'POST',
                            body: formData
                        }).then(res => res.json()).then(async res => {
                            await restart();
                        }).catch(err => {
                            holdonClose();
                        }).finally(() => {
                            holdonClose();
                        });
                    }
                };

                function add() {
                    listPackage.push({
                        package_type: '{{ \NINACORE\Models\NewsModel::whereType('loai-kien')->orderBy('numb', 'asc')?->pluck('id')?->first() ?? 0 }}',
                        g_weight: '',
                        v_weight: 0,
                        c_weight: 0,
                        id: null,
                        length: '',
                        width: '',
                        height: '',
                        code: '',
                    });
                }

                function remove(i) {
                    listPackage.splice(i, 1);
                }
                function closeModal() {
                    const modalEl = document.getElementById("UpdateCanNangThucTe");
                    const modalEl1 = document.getElementById("UpdateCanNangXuatKho");
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    const modal1 = bootstrap.Modal.getInstance(modalEl1);
                    if (modal) {
                        modal.hide();
                    }
                    if (modal1) {
                        modal1.hide();
                    }
                    showModal.value = false;
                    restart();
                }
                function applyVideoSizing() {
                    const reader = document.getElementById('reader');
                    const v = document.querySelector('#reader video');
                    if (!reader || !v) return;
                    const vw = v.videoWidth || v.clientWidth;
                    const vh = v.videoHeight || v.clientHeight;
                    if (!vw || !vh) return;
                    const ratio = vh / vw;
                    const container = reader.parentElement || reader;
                    const containerRect = container.getBoundingClientRect();
                    const containerWidth = Math.max(0, containerRect.width || window.innerWidth);
                    let targetWidthCss = Math.min(window.innerWidth, containerWidth);
                    if (sharp.value) {
                        const maxCss = cssPixelsFromVideoPixels(vw);
                        targetWidthCss = Math.min(targetWidthCss, maxCss);
                    }
                    const targetHeightCss = Math.min(Math.round(targetWidthCss * ratio), Math.round(window.innerHeight * 0.9));
                    reader.style.width = targetWidthCss + 'px';
                    reader.style.height = targetHeightCss + 'px';
                }

                function cssPixelsFromVideoPixels(px) {
                    const dpr = window.devicePixelRatio || 1;
                    return Math.round(px / dpr);
                }

                function isSecureContext() {
                    return location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1';
                }
                function addRemoveID(id) {
                    if(id=='' || id==null || typeof id === 'undefined') return;
                    removeID.value.push(id);
                }
                onMounted(async () => {
                    if (!isSecureContext()) {
                        ShowErrorMessage('⚠️Khuyến nghị chạy trên HTTPS hoặc localhost để truy cập camera.');
                    }
                    holdonCustomOpen();
                    await enumerateCameras();
                    await start();
                    window.addEventListener('resize', applyVideoSizing);
                    holdonClose();
                });
                onBeforeUnmount(async () => {
                    await stop();
                    window.removeEventListener('resize', applyVideoSizing);
                });
                return {
                    listPackage,
                    showModal,
                    OrderData,
                    img,
                    detectedLock,
                    restart,
                    closeModal,
                    submitForm,
                    add,
                    remove,
                    sumV,
                    sumC,
                    countPackage,
                    removeID,
                    addRemoveID,
                    submitFormXuatKho,
                };
            }

        });
        app.component('package-item', {
            props: {
                item: {
                    type: Object,
                    required: true
                },
                index: {
                    type: Number,
                    required: true
                },
                dim: {
                    type: [Number, String],
                    default: 0
                }
            },
            methods: {
                toNumber(v) {
                    const s = String(v ?? '').replace(',', '.');
                    const n = parseFloat(s);
                    return Number.isFinite(n) ? n : 0;
                },
                roundChargeable(val) {
                    if (val < 21) {
                        const base = Math.floor(val);
                        const dec = val - base;
                        if (dec === 0) return base;
                        if (dec <= 0.5) return base + 0.5;
                        return base + 1;
                    }
                    return Math.ceil(val);
                },
                recalc() {
                    const L = this.toNumber(this.item.length);
                    const W = this.toNumber(this.item.width);
                    const H = this.toNumber(this.item.height);
                    const G = this.toNumber(this.item.g_weight);
                    const DIM = this.toNumber(this.dim);
                    let v = 0;
                    if (L && W && H && DIM > 0) v = (L * W * H) / DIM;
                    this.item.v_weight = +v.toFixed(2);
                    let c = Math.max(this.item.v_weight || 0, G || 0);
                    c = this.roundChargeable(c);
                    this.item.c_weight = +Number(c).toFixed(2);
                }
            },
            watch: {
                item: {
                    deep: true,
                    handler() {
                        this.recalc();
                    }
                },
                dim() {
                    this.recalc();
                }
            },
            mounted() {
                this.recalc();
            },
            template: `
                <div class="wrap-input-form flex flex-wrap md:flex-nowrap items-center gap-[0.625rem]">
                    <input type="hidden" v-model="item.id" />
                    <input type="hidden" v-model="item.code" />
                    <p class="xxl:w-vw-[130px] w-full md:w-[130px]">Kích thước (Cm):</p>
                    <div class="wrap-input-form grid grid-cols-12 md:flex w-full md:w-auto md:flex-1 justify-between gap-[0.625rem]">
                        <div class="wrap-input-form col-span-3 md:w-[3.125rem]">
                            <input type="number" :value="index + 1" readonly disabled class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black" />
                        </div>
                        <div class="wrap-input-form col-span-9 md:w-[6.25rem]">
                            <select :name="'package[' + index + '][package_type]'" v-model="item.package_type" required class="default w-full border-[#FFFFFF] bg-[#FFFFFF] !py-[0.7rem] !text-black">
                                @foreach (\NINACORE\Models\NewsModel::whereType('loai-kien')->orderBy('numb', 'asc')->get() as $loaiKien)
                                    <option value="{{ $loaiKien->id }}">
                                        {{ $loaiKien->namevi }}</option>
                                @endforeach
                            </select>
                        </div>   
                        <div class="wrap-input-form col-span-4 md:w-[6.25rem]">
                            <input type="number" :name="'package[' + index + '][length]'" v-model="item.length" min="0" v-sanitize-number="{ decimals: 1 }" step="0.1" placeholder="Dài" required class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                        </div>
                        <div class="wrap-input-form col-span-4 md:w-[6.25rem]">
                            <input type="number" v-model="item.width" :name="'package[' + index + '][width]'" v-sanitize-number="{ decimals: 1 }" min="0" step="0.1" placeholder="Rộng" required class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black"
                                class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                        </div>
                        <div class="wrap-input-form col-span-4 md:w-[6.25rem]">
                            <input type="number" v-model="item.height" :name="'package[' + index + '][height]'" min="0" v-sanitize-number="{ decimals: 1 }" step="0.1" placeholder="Cao" required
                                class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                        </div>
                        <div class="wrap-input-form col-span-11 md:w-[6.25rem]">
                            <input type="number" v-model="item.g_weight" :name="'package[' + index + '][g_weight]'" min="0" v-sanitize-number="{ decimals: 1 }" step="0.1" placeholder="Cân nặng (Kg)" required class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                        </div>
                        <div class="wrap-input-form flex col-span-1 md:w-[1.25rem] items-center">
                            <button type="button" class="flex h-[1.25rem] w-full items-center justify-center" v-if="index === 0" @click="$emit('add')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                    <g clip-path="url(#clip0_4129_16719)">
                                        <path
                                            d="M10.0001 6.66675V13.3334M6.66675 10.0001H13.3334M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z"
                                            stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_4129_16719">
                                            <rect width="20" height="20" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                            <button type="button" class="flex h-[1.25rem] w-full items-center justify-center" v-if="index > 0" @click="$emit('remove'), $emit('removeid', item.id);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                    <g clip-path="url(#clip0_4129_16791)">
                                        <path
                                            d="M10.0001 10.0001H13.3334H6.66675M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z"
                                            stroke="#7C7C7C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_4129_16791">
                                            <rect width="20" height="20" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            `
        });
        app.directive("debounce", {
            mounted(el, binding) {
                let delay = binding.arg ? parseInt(binding.arg) : 300;
                let timeout;
                el.addEventListener("click", () => {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        binding.value();
                    }, delay);
                });
            }
        });
        app.directive("sanitize-number", {
            mounted(el, binding) {
                const opts = binding.value || {};
                const handle = (e) => {
                    const before = e.target.value;
                    const after = sanitizeValue(before, opts);
                    if (after !== before) {
                        const start = e.target.selectionStart;
                        e.target.value = after;
                        e.target.dispatchEvent(new Event("input", {
                            bubbles: true
                        }));
                        requestAnimationFrame(() => {
                            try {
                                e.target.setSelectionRange(start, start);
                            } catch {}
                        });
                    }
                };
                el.__vSanitizeNumber__ = handle;
                el.addEventListener("input", handle);
                el.addEventListener("blur", handle);
            },
            unmounted(el) {
                const h = el.__vSanitizeNumber__;
                if (h) {
                    el.removeEventListener("input", h);
                    el.removeEventListener("blur", h);
                    delete el.__vSanitizeNumber__;
                }
            },
        });
        app.mount('#app');
    </script>
@endpush
