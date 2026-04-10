@php
    $sotrangthai = \NINACORE\Models\NewsModel::where('type', 'so-trang-thai')->get();
    $soghichu = \NINACORE\Models\NewsModel::where('type', 'so-ghi-chu')->get();
@endphp
<div class="modal fade parmodal-backdrop" id="Modal_departed" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" x-data="updateTracking()">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="title-tab">
                <h5>Cập nhật Departed</h5>
            </div>
            <div class="body_tab">
                <div class="detail-box-payment">
                    <div class="add-history body-payment space-y-[.8rem]">
                        <div class="bottom-cuocvon grid grid-cols-12 gap-x-[.625rem]">
                            <div class="col-span-3">
                                <div class="col-input-payment">
                                    <p>Thời gian</p>
                                    <div class="grid !grid-cols-9 gap-x-[.625rem]">
                                        <div class="col-span-7">
                                            <div class="flex items-center justify-between gap-x-[.25rem]">
                                                <div class="group-input-payment flex-1">
                                                    <input type="text" x-model="timer" name="history[thoigian]" id="thoigian" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-2 flex items-center justify-center">
                                            <span class="inline-block w-[1.5rem]">
                                                <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M2.66699 11.3333H13.3337M13.3337 11.3333L10.667 14M13.3337 11.3333L10.667 8.66667M2.66699 4.66667H13.3337M2.66699 4.66667L5.33366 2M2.66699 4.66667L5.33366 7.33333"
                                                        stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-9">
                                <div class="col-input-payment" x-data="{ open: false }">
                                    <p class="flex items-center justify-between">
                                        Trạng thái
                                        <span @click="open = !open" class="text-main-1 inline-flex cursor-pointer items-center gap-x-[0.4rem] text-[.875rem]">
                                            Sổ trang thái lưu
                                            sẵn
                                            <i class="h-[.5rem] w-[.875rem]">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 14 8" fill="none">
                                                    <path
                                                        d="M1.03125 1.02246C0.856507 1.18809 0.856362 1.45653 1.03125 1.62207L6.69238 6.98047C6.86168 7.14033 7.1373 7.13943 7.30664 6.97656L7.30762 6.97754L12.9658 1.62012C13.0555 1.53839 13.0996 1.42803 13.0996 1.32031C13.0995 1.21104 13.0522 1.10241 12.9678 1.02246C12.7959 0.859802 12.5224 0.859802 12.3506 1.02246L6.99902 6.08594L1.64941 1.02246C1.47757 0.859802 1.2031 0.859802 1.03125 1.02246Z"
                                                        class="fill-main-1 stroke-main-1" stroke-width="0.2" />
                                                </svg>
                                            </i>
                                        </span>
                                    </p>
                                    <div class="group-input-payment relative flex-1" :class="(errors.trangthai) ? '!border-red-500' : ''">
                                        <input type="text" x-model="trangthai" name="history[trangthai]" value="">
                                        <div class="box-select z-10" x-cloak x-show="open" @click.outside="open = false">
                                            <select id="trangthai" class="tom-select" @change="trangthai = $event.target.value, open = false">
                                                <option value="">Chọn trạng thái từ danh sách có sẵn</option>
                                                @foreach ($sotrangthai as $v)
                                                    <option value="{{ $v->namevi }}">{{ $v->namevi }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bottom-cuocvon grid grid-cols-12 gap-x-[.625rem]">
                            <div class="col-span-3">
                                <div class="col-input-payment">
                                    <p>Địa điểm</p>
                                    <div class="grid !grid-cols-9 gap-x-[.625rem]">
                                        <div class="col-span-7">
                                            <div class="flex items-center justify-between gap-x-[.25rem]">
                                                <div class="group-input-payment flex-1" :class="(errors.diadiem) ? '!border-red-500' : ''">
                                                    <input type="text" x-model="diadiem" name="history[diadiem]" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-2 flex items-center justify-center">
                                            <span class="inline-block w-[1.5rem]">
                                                <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M2.66699 11.3333H13.3337M13.3337 11.3333L10.667 14M13.3337 11.3333L10.667 8.66667M2.66699 4.66667H13.3337M2.66699 4.66667L5.33366 2M2.66699 4.66667L5.33366 7.33333"
                                                        stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-9" x-data="{ open: false }">
                                <div class="col-input-payment">
                                    <p class="flex items-center justify-between">
                                        Ghi chú
                                        <span @click="open = !open" class="text-main-1 inline-flex cursor-pointer items-center gap-x-[0.4rem] text-[.875rem]">
                                            Ghi chú lưu sẵn
                                            <i class="h-[.5rem] w-[.875rem]">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 14 8" fill="none">
                                                    <path
                                                        d="M1.03125 1.02246C0.856507 1.18809 0.856362 1.45653 1.03125 1.62207L6.69238 6.98047C6.86168 7.14033 7.1373 7.13943 7.30664 6.97656L7.30762 6.97754L12.9658 1.62012C13.0555 1.53839 13.0996 1.42803 13.0996 1.32031C13.0995 1.21104 13.0522 1.10241 12.9678 1.02246C12.7959 0.859802 12.5224 0.859802 12.3506 1.02246L6.99902 6.08594L1.64941 1.02246C1.47757 0.859802 1.2031 0.859802 1.03125 1.02246Z"
                                                        class="fill-main-1 stroke-main-1" stroke-width="0.2" />
                                                </svg>
                                            </i>
                                        </span>
                                    </p>
                                    <div class="group-input-payment relative flex-1">
                                        <input type="text" x-model="ghichu" name="history[ghichu]" value="">
                                        <div class="box-select" x-cloak x-show="open" @click.outside="open = false">
                                            <select id="ghichu" class="tom-select" @change="ghichu = $event.target.value, open = false">
                                                <option value="">Chọn ghi chú từ danh sách có sẵn</option>
                                                @foreach ($soghichu as $v)
                                                    <option value="{{ $v->namevi }}">{{ $v->namevi }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="detail-box detail-box-action-btn mt-[1.25rem] w-full !px-0 !pb-0">
                        <div class="flex items-center justify-end gap-x-[0.313rem]">
                            <button type="button" @click="UpdateStatusTracking()" class="cus-btn btn-out !border-[#008C25] !bg-[#008C25]">
                                Cập nhật trạng thái vận chuyển
                            </button>
                            <a href="javascript:;" class="cus-btn btn-create" data-bs-dismiss="modal">Thoát</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateTracking() {
            return {
                timer: '{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}',
                diadiem: '',
                trangthai: '',
                ghichu: '',
                errors: {
                    'diadiem': false,
                    'trangthai': false,
                },
                init() {
                    flatpickr("#thoigian", {
                        dateFormat: "d/m/Y H:i:s",
                        enableTime: true,
                        enableSeconds: true,
                        defaultDate: '{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}',
                        formatDate: function(date, format) {
                            let day = ('0' + date.getDate()).slice(-2);
                            let month = ('0' + (date.getMonth() + 1)).slice(-2);
                            let year = date.getFullYear();
                            let hours = ('0' + date.getHours()).slice(-2);
                            let minutes = ('0' + date.getMinutes()).slice(-2);
                            let seconds = ('0' + date.getSeconds()).slice(-2);
                            return `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
                        },
                    });
                    this.$watch('diadiem', (value) => {
                        this.errors['diadiem'] = false;
                    });
                    this.$watch('trangthai', (value) => {
                        this.errors['trangthai'] = false;
                    });
                },
                get listID() {
                    return Alpine.$data(this.$el.parentElement).xListSelect;
                },
                UpdateStatusTracking() {
                    if (this.trangthai == '') {
                        this.errors['trangthai'] = true;
                    } else {
                        this.errors['trangthai'] = false;
                    }
                    if (this.diadiem == '') {
                        this.errors['diadiem'] = true;
                    } else {
                        this.errors['diadiem'] = false;
                    }
                    if (this.errors['diadiem'] || this.errors['trangthai']) {
                        return;
                    }
                    holdonCustomOpen();
                    const formData = new FormData();
                    formData.append('id_order', '{{ $item->id }}');
                    formData.append('thoigian', this.timer);
                    formData.append('diadiem', this.diadiem);
                    formData.append('trangthai', this.trangthai);
                    formData.append('ghichu', this.ghichu);
                    formData.append('listID', JSON.stringify(this.listID));
                    fetch('{{ url('api.order', ['method' => 'update-tracking-history']) }}', {
                        method: 'POST',
                        body: formData
                    }).then(res => res.json()).then(res => {
                        if (res.status == 'success') {
                            holdonClose();
                            Swal.fire({
                                title: 'Cập nhật thành công',
                                text: res.message,
                                icon: 'success',
                                showCancelButton: false,
                                cancelButtonColor: "#d33",
                                confirmButtonColor: "#5AAE33",
                                confirmButtonText: "Đồng ý",
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        } else {
                            holdonClose();
                        }
                    }).catch(err => {
                        holdonClose();
                    });
                },
            }
        }
    </script>
</div>
