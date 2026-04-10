<div class="wrap-sender-create xxl:rounded-vw-[5] rounded-[5px] bg-white p-[0.625rem] py-[1.25rem]" x-data="{ open: true }">
    <div class="title-step xxl:mb-vw-[15] mb-[15px] flex items-center justify-between" :class="{ '!mb-0': !open }">
        <h2 class="text-main-1 !mb-0 !font-medium">Dịch vụ</h2>
        <button type="button" class="xxl:w-vw-[30] xxl:h-vw-[30] flex h-[30px] w-[30px] items-center justify-center" @click="open=!open">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" width="100%" height="100%" viewBox="0 0 30 30" fill="none">
                <path opacity="0.1" d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="fill-main-1" />
                <path d="M11.6667 15H18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M15 11.6667V18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" :class="{ 'hidden': open }" stroke-linejoin="round" />
                <path d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="stroke-main-1" stroke-width="2" />
            </svg>
        </button>
    </div>
    <div class="body-step" x-show="open">
        <div class="order-info-sender grid grid-cols-3 gap-x-[0.75rem] gap-y-[1.563rem]">
            <div class="wrap-input-form wrap-block-step">
                <p>Dịch vụ <span>*</span></p>
                @component('component.tom.selectTemplate', [
                    'name' => 'dichvu[id_dichvu]',
                    'id' => 'id_dichvu',
                    'required' => 'required',
                    'class' => 'w-full',
                    'placeholder' => 'Chọn Dịch Vụ',
                    'attr' => 'data-template="0" x-on:change="checkPostcode()"',
                    'options' => array_merge(
                        [['value' => '', 'text' => 'Chọn Dịch Vụ']],
                        array_map(function ($dichVu) {
                            return [
                                'value' => $dichVu['id'],
                                'text' => $dichVu['namevi'],
                            ];
                        }, $listDichVu)),
                ])
                @endcomponent
            </div>
            <div class="wrap-input-form wrap-block-step">
                <p>Chi tiết dịch vụ</p>
                @component('component.tom.selectTemplate', [
                    'name' => 'dichvu[id_chitiet_dichvu]',
                    'id' => 'id_chitiet_dichvu',
                    'required' => '',
                    'class' => 'w-full',
                    'placeholder' => 'Chọn Chi Tiết Dịch Vụ',
                    'attr' => 'data-template="0" ',
                    'options' => !empty($dichvuChitiet)
                        ? array_merge(array_map(function ($dichVu) {
                                return [
                                    'value' => $dichVu['id'],
                                    'text' => $dichVu['namevi'],
                                ];
                            }, $dichvuChitiet))
                        : [['value' => '', 'text' => 'Chọn Chi Tiết Dịch Vụ']],
                ])
                @endcomponent
            </div>
            <div class="wrap-input-form wrap-block-step">
                <p>Chi nhánh nhận hàng</p>
                @component('component.tom.selectTemplate', [
                    'name' => 'dichvu[id_chinhanh_nhanhang]',
                    'id' => 'id_chinhanh_nhanhang',
                    'required' => '',
                    'class' => 'w-full',
                    'placeholder' => 'Chọn Chi Nhánh Nhận Hàng',
                    'attr' => 'data-template="0"',
                    'options' => !empty($chinhanhNhanhang)
                        ? array_merge(array_map(function ($chinhanh) {
                                return [
                                    'value' => $chinhanh['id'],
                                    'text' => $chinhanh['namevi'],
                                ];
                            }, $chinhanhNhanhang))
                        : [['value' => '', 'text' => 'Chọn Chi Nhánh Nhận Hàng']],
                ])
                @endcomponent
            </div>
            <div class="wrap-input-form col-span-full flex items-start">
                <p class="xxl:w-vw-[120] !mb-0 mr-5 w-[120px] !leading-6">Dịch vụ đi kèm:</p>
                <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-x-[1rem] gap-y-[.625rem]">
                    @foreach ($dataDichvu->where('type', 'dich-vu-di-kem')->values()->toArray() as $k => $dichvu)
                        <div class="group-radio flex items-center gap-[.313rem]">
                            <input type="checkbox" name="dichvu[dichvudikem][]" id="dich_vu_di_kem_{{ $dichvu['id'] }}" value="{{ $dichvu['id'] }}" class="h-[16px] w-[16px]" />
                            <label for="dich_vu_di_kem_{{ $dichvu['id'] }}" class="mb-0 cursor-pointer select-none">{{ $dichvu['namevi'] }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
