<div class="wraper-create-order w-full" x-data="PaymentOrder()">
    <form action="" id="update_payment" @submit.prevent="submitForm('update_payment')" enctype="multipart/form-data">
        <input type="hidden" name="id" value="{{ $item->id }}">
        <input type="hidden" name="payment" x-model="JSON.stringify(payment)">
        <div class="body-detail grid grid-cols-3">
            <div class="col-span-full space-y-[.9375rem]">
                <div class="{{ request()->userLogin()->hasRole(KETOAN)? 'hidden': '' }}">
                    @include('vieworder.component.cuocban', [
                        'item' => $item,
                        'phuphimua' => $phuphimua,
                        'loaichiho' => $loaichiho,
                        'trangthaichiho' => $trangthaichiho,
                        'disabledCuocBan' => @$disabledCuocBan??false,
                    ])
                </div>
                <div class="{{ request()->userLogin()->hasRole(SALE) || ($typecongno=='khach-hang') ? 'hidden': '' }}">
                    @include('vieworder.component.cuocvon', [
                        'item' => $item,
                        'phuphimua' => $phuphimua,
                        'loaichiho' => $loaichiho,
                        'trangthaichiho' => $trangthaichiho,
                        'disabledCuocVon' => @$disabledCuocVon??false,
                    ])
                </div>
                <div class="{{ !request()->userLogin()->hasAnyRole([KETOAN, MANAGER, ADMIN]) || ($typecongno=='khach-hang') ? 'hidden': '' }}">
                    @include('vieworder.component.cuocvoncongty', [
                        'item' => $item,
                        'phuphimua' => $phuphimua,
                        'loaichiho' => $loaichiho,
                        'trangthaichiho' => $trangthaichiho,
                        'disabledCuocVon' => @$disabledCuocVon??false,
                    ])
                </div>
            </div>
        </div>
        <div class="detail-box detail-box-action-btn w-full p-3 pt-0">
            <div class="flex items-center justify-end gap-x-[0.313rem]">
                <button type='button' class="cus-btn btn-out !bg-alert/90 !border-alert/90 hover:!bg-alert hover:!border-alert" data-bs-dismiss="modal">Hủy</button>
                <button class="cus-btn btn-out !bg-main-1 !border-main-1 hover:!bg-update hover:!border-update">Cập nhật trị giá</button>
            </div>
        </div>
    </form>
    <script>
        function PaymentOrder() {
            return {
                payment: @json($payment),
                loaichiho: @json($loaichiho ?? '{}'),
                phuphimua: @json($phuphimua ?? '{}'),
                phuphiban: @json($phuphiban ?? '{}'),
                loaichihhkh: @json($loaichihhkh ?? '{}'),
                re_weight: '{{ $item->re_weight ?: 0 }}',
                init() {
                    this.$watch('payment.cuocvon', (value) => {
                        this.UpdateCuocVon();
                    });
                    this.$watch('payment.cuocvon.ppxd', (value) => {
                        this.cuocvoncongty.ppxd = value;
                    });
                    this.$watch('payment.cuocban', (value) => {
                        this.UpdateCuocBan();
                    });
                    this.$watch('payment.cuocvoncongty', (value) => {
                        this.UpdateCuocVonCongTy();
                    });
                    this.payment.cuocban.don_gia = this.formatVND(this.payment.cuocban.don_gia.toString());
                    this.payment.cuocvon.don_gia = this.formatVND(this.payment.cuocvon.don_gia.toString());
                    this.payment.cuocvoncongty.don_gia = this.formatVND(this.payment.cuocvoncongty.don_gia.toString());
                    for (let chi_phi of this.cuocban.chi_phi_khac) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocvon.chi_phi_khac) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocvon.phi_chi_ho) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocvoncongty.chi_phi_khac) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocban.hh_khach_hang) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                },
                get cuocvon() {
                    return this.payment.cuocvon;
                },
                get cuocvoncongty() {
                    return this.payment.cuocvoncongty;
                },
                get cuocban() {
                    return this.payment.cuocban;
                },
                loai_chi_ho(index) {
                    return this.loaichiho.find(x => x.id == index)?.namevi || '';
                },
                loai_chi_hhkh(index) {
                    return this.loaichihhkh.find(x => x.id == index)?.namevi || '';
                },
                phu_phi_mua(index) {
                    return this.phuphimua.find(x => x.id == index)?.namevi || '';
                },
                phu_phi_ban(index) {
                    return this.phuphiban.find(x => x.id == index)?.namevi || '';
                },
                UpdateCuocVonCongTy() {
                    const don_gia = this.formatNumber(this.cuocvoncongty.don_gia) || 0;
                    const vat = this.cuocvoncongty.vat ?? 0;
                    const ppxd = this.cuocvoncongty.ppxd ?? 0;
                    let pp_xd_calc = Math.round((don_gia * ppxd) / 100);
                    this.cuocvoncongty.ppxd_calc = pp_xd_calc;
                    let tong_vat = 0;
                    let vat_calc = Math.round((don_gia * vat) / 100);
                    this.cuocvoncongty.vat_calc = vat_calc;
                    tong_vat += vat_calc;
                    this.cuocvoncongty.tong_cuoc_von = don_gia + pp_xd_calc + vat_calc;
                    let cuoc_von_truoc_vat = don_gia;
                    let total_chi_phi_khac = 0;
                    for (let chi_phi of this.cuocvoncongty.chi_phi_khac) {
                        const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                        const vat_calc = Math.round((so_tien * vat) / 100);
                        chi_phi.vat = vat;
                        chi_phi.vat_calc = vat_calc;
                        chi_phi.tong_tien = so_tien + vat_calc;
                        tong_vat += vat_calc;
                        total_chi_phi_khac += so_tien;
                    }
                    this.cuocvoncongty.total_chi_phi_khac = total_chi_phi_khac;
                    this.cuocvoncongty.tong_cuoc_truoc_vat = cuoc_von_truoc_vat + total_chi_phi_khac;
                    this.cuocvoncongty.tong_vat = tong_vat;
                    this.cuocvoncongty.tong_cuoc = cuoc_von_truoc_vat + total_chi_phi_khac + tong_vat;
                    console.log('cuocvoncongty', this.cuocvoncongty);
                    this.updateNetSale();
                    this.updateLoiNhuan();
                },
                UpdateCuocVon() {
                    const don_gia = this.formatNumber(this.cuocvon.don_gia) || 0;
                    const vat = this.cuocvon.vat ?? 0;
                    const ppxd = this.cuocvon.ppxd ?? 0;
                    let pp_xd_calc = Math.round((don_gia * ppxd) / 100);
                    this.cuocvon.ppxd_calc = pp_xd_calc;
                    let tong_vat = 0;
                    let vat_calc = Math.round((don_gia * vat) / 100);
                    this.cuocvon.vat_calc = vat_calc;
                    tong_vat += vat_calc;
                    this.cuocvon.tong_cuoc_von = don_gia + pp_xd_calc + vat_calc;
                    let cuoc_von_truoc_vat = don_gia + pp_xd_calc;
                    let total_chi_phi_khac = 0;
                    for (let chi_phi of this.cuocvon.chi_phi_khac) {
                        const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                        const vat_calc = Math.round((so_tien * vat) / 100);
                        chi_phi.vat = vat;
                        chi_phi.vat_calc = vat_calc;
                        chi_phi.tong_tien = so_tien + vat_calc;
                        tong_vat += vat_calc;
                        total_chi_phi_khac += so_tien;
                    }
                    this.cuocvon.total_chi_phi_khac = total_chi_phi_khac;
                    this.cuocvon.tong_cuoc_truoc_vat = cuoc_von_truoc_vat + total_chi_phi_khac;
                    this.cuocvon.tong_vat = tong_vat;
                    this.cuocvon.tong_cuoc = cuoc_von_truoc_vat + total_chi_phi_khac + tong_vat;
                    //Tính NET SALE
                    this.updateNetSale();
                    this.updateLoiNhuan();
                },
                UpdateCuocBan() {
                    const don_gia = this.formatNumber(this.cuocban.don_gia) || 0;
                    const vat = this.cuocban.vat ?? 0;
                    const ppxd = this.cuocban.ppxd ?? 0;
                    let pp_xd_calc = Math.round((don_gia * ppxd) / 100);
                    this.cuocban.ppxd_calc = pp_xd_calc;
                    let tong_vat = 0;
                    let vat_calc = Math.round((don_gia * vat) / 100);
                    this.cuocban.vat_calc = vat_calc;
                    tong_vat += vat_calc;
                    let tong_cuoc_ban = don_gia + pp_xd_calc;
                    this.cuocban.tong_cuoc_ban_dau = tong_cuoc_ban;
                    this.cuocban.tong_cuoc_ban = tong_cuoc_ban + vat_calc;
                    let total_hhkh = 0;
                    let total_chi_phi_khac = 0;
                    for (let chi_phi of this.cuocban.chi_phi_khac) {
                        const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                        const vat = chi_phi.vat || 0;
                        const vat_calc = Math.round((so_tien * vat) / 100);
                        chi_phi.vat_calc = vat_calc;
                        chi_phi.tong_tien = so_tien + vat_calc;
                        tong_vat += vat_calc;
                        tong_cuoc_ban += so_tien;
                        total_chi_phi_khac += so_tien;
                    }
                    for (let chi_phi of this.cuocban.hh_khach_hang) {
                        const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                        total_hhkh += so_tien;
                    }
                    this.cuocban.total_chi_phi_khac = total_chi_phi_khac;
                    this.cuocban.total_hhkh = total_hhkh;
                    this.cuocban.tong_cuoc_truoc_vat = tong_cuoc_ban;
                    this.cuocban.tong_vat = tong_vat;
                    this.cuocban.tong_cuoc = tong_cuoc_ban + tong_vat;
                    //Tính NET SALE
                    this.updateNetSale();
                    this.updateLoiNhuan();
                },
                updateNetSale() {
                    const _cuoc_von = this.cuocvon.tong_cuoc_truoc_vat || 0;
                    const _ppxd = this.cuocban.ppxd_calc || 0;
                    const _cuoc_ban = this.cuocban.tong_cuoc_truoc_vat || 0;
                    const _total_hhkh = this.cuocban.total_hhkh || 0;
                    let net_sale = _cuoc_ban - _cuoc_von - _ppxd;
                    const present_sale = this.cuocvon.phantram_bonus_sale || 0;
                    let bonus_sale = Math.round((net_sale * present_sale) / 100) - _total_hhkh;
                    this.cuocvon.net_sale = net_sale;
                    this.cuocvon.bonus_sale = bonus_sale;

                },
                updateLoiNhuan() {
                    const _cuoc_ban = this.cuocban.tong_cuoc_truoc_vat || 0;
                    const _cuoc_von = this.cuocvoncongty.tong_cuoc_truoc_vat || 0;
                    const _bonus_sale = this.cuocvon.bonus_sale || 0;
                    let loi_nhuan = _cuoc_ban - _cuoc_von - _bonus_sale;
                    let loi_nhuan_tam_tinh = _cuoc_ban - _cuoc_von;
                    this.payment.loi_nhuan_tam_tinh = loi_nhuan_tam_tinh;
                    this.payment.loi_nhuan = loi_nhuan;
                    let ty_suat = 0;
                    if (_cuoc_ban > 0) {
                        ty_suat = (loi_nhuan / _cuoc_ban) * 100;
                    }
                    this.payment.ty_suat = Math.round(ty_suat * 100) / 100;
                },
                addPhiKhacCuocVon() {
                    this.payment.cuocvon.chi_phi_khac.push({
                        so_tien: 0,
                        vat: this.payment.cuocvon.vat || 0,
                        vat_calc: 0,
                        tong_tien: 0,
                        loai_chi_phi: {{ $phuphimua->first()->id }},
                        ghi_chu: '',
                    });
                },
                addPhiKhacCuocVonCongTy() {
                    this.payment.cuocvoncongty.chi_phi_khac.push({
                        so_tien: 0,
                        vat: this.payment.cuocvoncongty.vat || 0,
                        vat_calc: 0,
                        tong_tien: 0,
                        loai_chi_phi: {{ $phuphimua->first()->id }},
                        ghi_chu: '',
                    });
                },
                addHHKH() {
                    this.payment.cuocban.hh_khach_hang.push({
                        so_tien: 0,
                        loai_chi_phi: {{ $loaichihhkh->first()->id }},
                        ghi_chu: '',
                    });
                },
                addPhiChiHo() {
                    this.payment.cuocvon.phi_chi_ho.push({
                        so_tien: 0,
                        loai_chi_phi: {{ $loaichiho->first()->id }},
                        trang_thai_chi_phi: {{ $trangthaichiho->first()->id }},
                        ghi_chu: '',
                    });
                },
                addPhiKhacCuocBan() {
                    this.payment.cuocban.chi_phi_khac.push({
                        so_tien: 0,
                        vat: 0,
                        vat_calc: 0,
                        tong_tien: 0,
                        loai_chi_phi: {{ $phuphiban->first()->id }},
                        ghi_chu: '',
                    });
                },
                format_currency(value = 0) {
                    return new Intl.NumberFormat('vi-VN', {}).format(value)
                },
                sanitizeNumber(val) {
                    if (val === null || val === undefined) return '';
                    val = String(val).trim();
                    if (val === '') return '';
                    val = val.replace(/,/g, '.');
                    val = val.replace(/[^0-9.]/g, '');
                    if (val.startsWith('.')) val = '0' + val;
                    const parts = val.split('.');
                    if (parts.length > 1) {
                        val = parts[0] + '.' + parts.slice(1).join('');
                    }
                    if (/^0\.\d+$/.test(val)) return val;
                    if (/^0+$/.test(val)) return '0';
                    val = val.replace(/^0+/, '');
                    if (val === '') return '0';
                    return val;
                },
                formatVND(value) {
                    if (value == null || value === '' || value === 'NaN') return '0';
                    let cleaned = value.toString()
                        .trim()
                        .replace(/(?!^)-/g, '')
                        .replace(/[^0-9\-]/g, '');
                    let numericValue = parseFloat(cleaned);
                    if (isNaN(numericValue)) return '0';
                    return numericValue
                        .toString()
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                },
                formatNumber(value = 0) {
                    if (value === null || value === undefined || value === '') return 0;
                    const str = value.toString().trim();
                    const cleaned = str.replace(/^(-)?[^0-9]+/g, '').replace(/[^0-9]/g, '');
                    const numericValue = parseInt((str.startsWith('-') ? '-' : '') + cleaned, 10);
                    return isNaN(numericValue) ? 0 : numericValue;
                },
                submitForm(eml) {
                    const form = document.getElementById(eml);
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch('{{ url('api.order', ['method' => 'update-payment']) }}', {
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
                                    this.$dispatch('editpricesuccess');
                                });
                            } else {
                                holdonClose();
                            }
                        }).catch(err => {
                            holdonClose();
                        });
                    }
                }
            }
        }
    </script>
</div>