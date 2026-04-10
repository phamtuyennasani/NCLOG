<div class="info-sale-bao space-y-[1.25rem]" x-data="UpdateGiaSale()">
    <div class="title-box-sale-bao flex items-center justify-between">
        <p class="!text-main-1">Chi tiết chi phí:</p>
        @if (request()->userLogin()->hasRole(KETOAN) && empty($disabledCuocBan))
            <button type="button" @click="openModal()">
                <svg width="100%" height="100%" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path opacity="0.1" d="M1 11C1 2.765 2.765 1 11 1C19.235 1 21 2.765 21 11C21 19.235 19.235 21 11 21C2.765 21 1 19.235 1 11Z" class="fill-main-1" />
                    <path d="M1 11C1 2.765 2.765 1 11 1C19.235 1 21 2.765 21 11C21 19.235 19.235 21 11 21C2.765 21 1 19.235 1 11Z" class="stroke-main-1" stroke-width="2" />
                    <path
                        d="M14.6436 8.18345L9.35497 13.4728C8.8827 13.9495 7.47033 14.1678 7.14954 13.8515C6.82875 13.5351 7.05598 12.1226 7.52825 11.6458L12.8168 6.35649C13.061 6.12389 13.3865 5.99599 13.7237 6.0001C14.0609 6.00421 14.3831 6.14001 14.6216 6.3785C14.86 6.61698 14.9958 6.93926 14.9999 7.2765C15.004 7.61374 14.8761 7.93922 14.6436 8.18345Z"
                        class="stroke-main-1" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M7 16H13.6667" class="stroke-main-1" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        @endif
    </div>
    <ul class="space-y-[1.25rem]">
        <li>
            <p>Tổng cân nặng tính phí:</p>
            <p>{{ $item->cannangc }} KG</p>
        </li>
        <li>
            <ul class="w-full !list-disc space-y-[1.25rem] !pl-3">
                <li class="flex justify-between">
                    <p> - Cước bán:</p>
                    <p>{{ !empty($item->cuocbanall['don_gia']) ? number_format($item->cuocbanall['don_gia'], 0, ',', '.') . ' VNĐ' : 'Chưa nhập' }}
                    </p>
                </li>
                @if (!empty($item->cuocbanall['chi_phi_khac']))
                    @foreach ($item->cuocbanall['chi_phi_khac'] as $chi_phi)
                        <li class="flex justify-between">
                            <p> - {{ \NINACORE\Models\NewsModel::find($chi_phi['loai_chi_phi'])->name }}:</p>
                            <p>{{ !empty($chi_phi['so_tien']) ? number_format($chi_phi['so_tien'], 0, ',', '.') . ' VNĐ' : 'Chưa nhập' }}
                            </p>
                        </li>
                    @endforeach
                @endif
                <li class="flex justify-between">
                    <p> - Tổng VAT:</p>
                    <p>{{ !empty($item->cuocbanall['tong_vat']) ? number_format($item->cuocbanall['tong_vat'], 0, ',', '.') . ' VNĐ' : 'Chưa nhập' }}
                    </p>
                </li>
            </ul>
        </li>
        <li>
            <p>Tổng cước (Bao gồm VAT):</p>
            <p class="!text-[#C40C0C]">
                {{ !empty($item->cuocbanall['tong_cuoc']) ? number_format($item->cuocbanall['tong_cuoc'], 0, ',', '.') . ' VNĐ' : 'Chưa nhập' }}
            </p>
        </li>
    </ul>
    <hr class="!my-[.625rem]">
    <div class="title-box-detail flex items-center justify-between">
        <h3>GHI CHÚ:</h3>
    </div>
    <div class="info-box-header mb-0 !space-y-[.5rem]">
        <p class="ghichu_donhang !mb-0 text-[1rem]">
            {{ !empty($item->ghichu) ? $item->ghichu : '' }}</p>
        @if ($item->notes()->orderBy('created_at', 'desc')->first())
            <div class="ghichu_noibo">
                <div class="mb-0 text-[1rem]">
                    <span class="font-bold uppercase">{{ $item->notes()->orderBy('created_at', 'desc')->first()->user->roles()->first()->name ?? 'N/A' }}:</span>
                    {!! $item->notes()->orderBy('created_at', 'desc')->first()->note !!}

                </div>
            </div>
        @endif
        <p class="mb-0 hidden items-center justify-end text-right">
            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#NotesModal" class="!text-main-1 flex items-center gap-[.25rem] text-[.75rem] no-underline">
                <span class="inline-flex w-[1rem] items-center justify-center">
                    <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M1 8C1 6.5 3.5 3 8 3C12.5 3 15 6.5 15 8C15 9.5 12.5 13 8 13C3.5 13 1 9.5 1 8ZM8 11.1667C8.83985 11.1667 9.64531 10.833 10.2392 10.2392C10.833 9.64531 11.1667 8.83985 11.1667 8C11.1667 7.16015 10.833 6.35469 10.2392 5.76083C9.64531 5.16696 8.83985 4.83333 8 4.83333C7.16015 4.83333 6.35469 5.16696 5.76083 5.76083C5.16696 6.35469 4.83333 7.16015 4.83333 8C4.83333 8.83985 5.16696 9.64531 5.76083 10.2392C6.35469 10.833 7.16015 11.1667 8 11.1667ZM9.8 8C9.8 8.47739 9.61036 8.93523 9.27279 9.27279C8.93523 9.61036 8.47739 9.8 8 9.8C7.52261 9.8 7.06477 9.61036 6.72721 9.27279C6.38964 8.93523 6.2 8.47739 6.2 8C6.2 7.52261 6.38964 7.06477 6.72721 6.72721C7.06477 6.38964 7.52261 6.2 8 6.2C8.47739 6.2 8.93523 6.38964 9.27279 6.72721C9.61036 7.06477 9.8 7.52261 9.8 8Z"
                            class="fill-main-1" />
                    </svg>
                </span>
                Xem tất cả
            </a>
        </p>
    </div>
    {{-- <div class="modal fade" id="exampleModalPaymentSale" tabindex="-1" aria-labelledby="exampleModalPaymentSaleLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    @include('vieworder.component.popupcuocban', ['item' => $item])
                </div>
                <div class="flex-footer-cannang flex items-center justify-end">
                    <div class="flex-1/2 max-w-[23.4375rem] rounded-[.3125rem] bg-white p-[.625rem]">
                        <div class="flex items-center justify-end gap-x-[.3125rem]">
                            <button type="button" class="cus-btn btn-out" @click="modal.hide()">Thoát</button>
                            <button type="button" @click="UpdateGiaSale"
                                class="cus-btn btn-create !border-[#008C25] !bg-[#008C25]">Cập
                                nhật cước bán</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <template x-teleport="body">
        <form action="" id="updateFormGhiChu" novalidate class="update-form" @submit.prevent="submitFormGhiChu">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id_order" value="{{ $item->id }}" />
            <div class="modal fade parmodal-backdrop" id="modalChangeGhiChu" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalChangeGhiChuLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="box-change-dichvu">
                            <div class="col-modal-title">
                                <h4>Cập nhật ghi chú nội bộ</h4>
                            </div>
                            <div>
                                <div class="wrap-input-form">
                                    <p class="mb-[.625rem]">Ghi chú đơn hàng <i>của nội bộ (nếu có)</i></p>
                                    <textarea name="ghichunoibo" x-model="ghuchu_noibo" id="ghichunoibo" placeholder="Nhập ghi chú đơn hàng tại đây" class=""></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="line"></div>
                        <div class="form-action-footer flex items-center justify-end">
                            <button type="button" class="cus-btn btn-out" @click="myModal.hide()">Thoát</button>
                            <button type="submit" :disabled="!ghuchu_noibo" :class="!ghuchu_noibo ? 'opacity-50 cursor-not-allowed' : ''" class="cus-btn btn-create !border-[#008C25] !bg-[#008C25]">Cập
                                nhật</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </template>
</div>

<div class="modal fade" id="NotesModal" tabindex="-1" aria-labelledby="NotesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body" id="view_notes_content">
                <div class="title-payment flex items-center justify-between">
                    <h6>Ghi chú đơn hàng</h6>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#NotesModal">
                        <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M20.7457 3.32854C20.3552 2.93801 19.722 2.93801 19.3315 3.32854L12.0371 10.6229L4.74275 3.32854C4.35223 2.93801 3.71906 2.93801 3.32854 3.32854C2.93801 3.71906 2.93801 4.35223 3.32854 4.74275L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74275C21.1362 4.35223 21.1362 3.71906 20.7457 3.32854Z"
                                fill="black" />
                        </svg>
                    </button>
                </div>
                <div class="danhsach_ghichu scrollbar-eml">
                    <ul class="m-0 space-y-[.625rem] p-0">
                        @foreach ($item->notes()->orderBy('created_at', 'desc')->get() as $note)
                            <li style="--color:{{ $note->user->role()->color }}">
                                <p class="title-note !mb-[.5rem] flex items-center gap-x-[.25rem]">
                                    <span class="inline-flex w-[1rem] items-center justify-center">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_4069_10189)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M4.83338 1.59192C5.69919 1.39951 6.74953 1.33337 8 1.33337C9.25047 1.33337 10.3008 1.39951 11.1666 1.59192C12.04 1.78602 12.7659 2.11737 13.3243 2.67576C13.8827 3.23415 14.214 3.96005 14.4081 4.83342C14.6005 5.69923 14.6667 6.74957 14.6667 8.00004C14.6667 9.25051 14.6005 10.3008 14.4081 11.1666C14.214 12.04 13.8827 12.7659 13.3243 13.3243C12.7659 13.8827 12.04 14.214 11.1666 14.4082C10.3008 14.6006 9.25047 14.6667 8 14.6667C6.74953 14.6667 5.69919 14.6006 4.83338 14.4082C3.96001 14.214 3.23411 13.8827 2.67572 13.3243C2.11733 12.7659 1.78598 12.04 1.59188 11.1666C1.39947 10.3008 1.33333 9.25051 1.33333 8.00004C1.33333 6.74957 1.39947 5.69923 1.59188 4.83342C1.78598 3.96005 2.11733 3.23415 2.67572 2.67576C3.23411 2.11737 3.96001 1.78602 4.83338 1.59192ZM8 4.00004C6.52724 4.00004 5.33333 5.19395 5.33333 6.66671C5.33333 8.13944 6.52724 9.33337 8 9.33337C9.47273 9.33337 10.6667 8.13944 10.6667 6.66671C10.6667 5.19395 9.47273 4.00004 8 4.00004ZM12.2517 11.5295C12.4869 11.913 12.4037 12.42 12.0246 12.6624C11.6799 12.8828 11.2772 13.0177 10.8773 13.1066C10.1548 13.2671 9.21993 13.3334 7.99987 13.3334C6.77987 13.3334 5.84496 13.2671 5.12254 13.1066C4.73011 13.0194 4.3347 12.888 3.99421 12.6747C3.60831 12.433 3.52349 11.9191 3.76449 11.5328C4.04202 11.0879 4.42451 10.7384 4.93921 10.4896C5.72015 10.1123 6.7438 10 7.99973 10C9.2514 10 10.2739 10.1032 11.0538 10.4698C11.5818 10.718 11.9715 11.0726 12.2517 11.5295Z"
                                                    fill="black" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_4069_10189">
                                                    <rect width="16" height="16" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>

                                    </span>
                                    <span class="title-user inline-block">
                                        @if (in_array($note->user->role()->name, [ADMIN, CS, OPS, SALE, KETOAN, MANAGER]))
                                            @if ($note->user->role()->name == ADMIN)
                                                Administrator
                                            @else
                                                {{ $note->user->role()->short_name }}:
                                                {{ $note->user->fullname }}
                                                (MSNV: {{ $note->user->code }})
                                            @endif
                                        @endif
                                    </span>
                                </p>
                                <div class="content-note">
                                    {!! $note->note !!}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function UpdateGiaSale() {
        return {
            payment: @json($payment),
            loaichiho: @json($loaichiho ?? '{}'),
            phuphimua: @json($phuphimua ?? '{}'),
            phuphiban: @json($phuphiban ?? '{}'),
            modal: null,
            ghuchu_noibo: '',
            myModal: null,
            init() {
                this.$nextTick(() => {
                    // this.modal = new bootstrap.Modal(document.getElementById('exampleModalPaymentSale'), {
                    //     keyboard: false
                    // });
                    // this.myModal = new bootstrap.Modal(document.getElementById('modalChangeGhiChu'), {
                    //     keyboard: false
                    // });
                });
                this.$watch('payment.cuocban', (value) => {
                    this.UpdateCuocBan();
                });
            },
            async openModal() {
                holdonCustomOpen();
                await this.FetchPaymentSale();
                this.$nextTick(() => {
                    this.modal.show();
                    holdonClose();
                });
            },
            UpdateCuocBan() {
                const cuoc_ban = this.formatNumber(this.cuocban.cuoc_ban) || 0;
                const vat_cuoc_ban = this.cuocban.vat_cuoc_ban ?? 0;
                let tong_vat = 0;
                let vat_cuoc_ban_calc = Math.round((cuoc_ban * vat_cuoc_ban) / 100);
                tong_vat += vat_cuoc_ban_calc;
                this.cuocban.vat_cuoc_ban_calc = vat_cuoc_ban_calc;
                let tong_cuoc_ban = cuoc_ban + vat_cuoc_ban_calc;
                this.payment.cuocban.tong_cuoc_ban = tong_cuoc_ban;
                for (let chi_phi of this.cuocban.chi_phi_khac) {
                    const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                    const vat = chi_phi.vat || 0;
                    const vat_so_tien = Math.round((so_tien * vat) / 100);
                    tong_vat += vat_so_tien;
                    chi_phi.vat_so_tien = vat_so_tien;
                    tong_cuoc_ban += so_tien + vat_so_tien;
                }

                this.cuocban.tong_chi_phi = tong_cuoc_ban;
                this.cuocban.tong_vat = tong_vat;
                this.updateLoiNhuan();
            },
            updateLoiNhuan() {
                const tong_cuoc_ban = this.cuocban.tong_chi_phi || 0;
                const tong_cuoc_von = this.cuocvon.tong_chi_phi || 0;
                const bonus_kh = this.formatNumber(this.cuocban.bonus_kh) || 0;
                const phi_noi_bo = this.formatNumber(this.cuocvon.phi_noi_bo) || 0;
                const vat_loi_nhuan = this.payment.vat_loi_nhuan || 0;
                const phantram_hhkd = this.payment.phantram_hhkd || 0;
                if (tong_cuoc_ban > 0) {
                    const loi_nhuan_bandau = tong_cuoc_ban - tong_cuoc_von - bonus_kh - phi_noi_bo;
                    this.payment.loi_nhuan_bandau = loi_nhuan_bandau;
                    this.payment.vat_loi_nhuan_calc = Math.round((loi_nhuan_bandau * vat_loi_nhuan) / 100);
                    this.payment.loi_nhuan_thuc_te = loi_nhuan_bandau - this.payment.vat_loi_nhuan_calc;
                    let phantram_hhkd_calc = Math.round((this.payment.loi_nhuan_thuc_te * phantram_hhkd) / 100);
                    if (tong_cuoc_von > 0) {
                        this.payment.tien_hhkd = phantram_hhkd_calc;
                    } else {
                        this.payment.tien_hhkd = 0;
                    }
                    this.payment.loi_nhuan_sau_cung = this.payment.loi_nhuan_thuc_te - phantram_hhkd_calc;
                    this.payment.ty_suat = Math.round((this.payment.loi_nhuan_sau_cung / tong_cuoc_ban) * 10000) / 100;
                }
            },
            async FetchPaymentSale() {
                const data = await fetch('{{ url('api.order', ['method' => 'fetch-gia-ban-sale']) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        order_id: {{ $item->id }},
                    })
                });
                const res = await data.json();
                if (res.status === 'success') {
                    this.payment = res.data.payment;
                    this.payment.cuocban.cuoc_ban = this.formatVND(this.payment.cuocban.cuoc_ban.toString());
                    this.payment.cuocban.bonus_kh = this.formatVND(this.payment.cuocban.bonus_kh.toString());
                    this.payment.cuocvon.cuoc_von = this.formatVND(this.payment.cuocvon.cuoc_von.toString());
                    this.payment.cuocvon.phi_noi_bo = this.formatVND(this.payment.cuocvon.phi_noi_bo.toString());
                    for (let chi_phi of this.cuocban.chi_phi_khac) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocvon.chi_phi_khac) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocvon.phi_chi_ho) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                } else {
                    holdonClose();
                    Swal.fire({
                        title: 'Có lỗi xảy ra',
                        text: res.message,
                        icon: 'error',
                        showCancelButton: false,
                        cancelButtonColor: "#d33",
                        confirmButtonColor: "#5AAE33",
                        confirmButtonText: "Đồng ý",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                    });
                }
            },
            async UpdateGiaSale() {
                //holdonCustomOpen();
                const data = await fetch('{{ url('api.order', ['method' => 'cap-nhat-gia-sale']) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        order_id: {{ $item->id }},
                        payment: JSON.stringify(this.payment),
                    })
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
            async submitFormGhiChu() {
                holdonCustomOpen();
                let form = document.getElementById('updateFormGhiChu');
                let formData = new FormData(form);
                try {
                    let response = await fetch('{{ url('api.order', ['method' => 'update-ghi-chu-noi-bo']) }}', {
                        method: 'POST',
                        body: formData
                    });
                    let result = await response.json();
                    holdonClose();
                    if (result.status) {
                        location.reload();
                    } else {
                        alert(result.message || 'Cập nhật thất bại, vui lòng thử lại sau!');
                        this.ghuchu_noibo = '';
                        this.myModal.hide();
                    }
                } catch (error) {
                    holdonClose();
                    alert('Cập nhật thất bại, vui lòng thử lại sau!');
                }
            }
        }
    }
</script>
