<div class="wrap-sender-create xxl:rounded-vw-[5] rounded-[5px] bg-white p-[0.625rem] py-[1.25rem]" x-data="{ open: true, openCustomer: false }">
    <div class="title-step xxl:mb-vw-[15] mb-[15px] flex items-center justify-between">
        <h2 class="text-main-1 !mb-0 !font-medium">Người gửi (Shipper)</h2>
        <button type="button" class="xxl:w-vw-[30] xxl:h-vw-[30] flex h-[30px] w-[30px] items-center justify-center" @click="open=!open">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" width="100%" height="100%" viewBox="0 0 30 30" fill="none">
                <path opacity="0.1" d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="fill-main-1" />
                <path d="M11.6667 15H18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M15 11.6667V18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" :class="{ 'hidden': open }" stroke-linejoin="round" />
                <path d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="stroke-main-1" stroke-width="2" />
            </svg>
        </button>
    </div>
    <div class="body-step">
        <div class="wrap-block-step {{ request()->userLogin()->hasAnyRole([CTV])? 'hidden': '' }}">
            <label for="id_ctv" class="mb-0 block w-full">
                <span class="xxl:text-vw-[16] xxl:mb-vw-[5] text-main-1 mb-[5px] block text-[16px] font-medium">Người
                    gửi đã lưu sẵn</span>
                @component('component.tom.selectTemplate', [
                    'name' => 'data[id_ctv]',
                    'id' => 'id_ctv',
                    'required' => '',
                    'class' => 'w-full placeholder:italic placeholder:text-black/50',
                    'placeholder' => 'Tìm người gửi trong danh bạ lưu sẵn',
                    'attr' => 'x-model="idCtv" x-on:change="changeCTV()" data-template="1"',
                    'options' => [['value' => '0', 'text' => 'NGƯỜI GỬI MỚI']],
                ])
                @endcomponent
            </label>
        </div>
        <input type="hidden" name="sender[sender_id]" x-model="sender.id" />
        <input type="hidden" name="sender[type]" x-model="sender.type" />
        <div class="order-info-sender mt-[1.563rem] grid grid-cols-3 gap-x-[0.75rem] gap-y-[1.563rem]" x-show="open">
            <div class="wrap-input-form col-span-full">
                <p>Tên khách hàng <span>*</span></p>
                <div class="relative">
                    <div class="wrap-input-form relative">
                        <input type="text" x-model="sender.company" name="sender[company]" id="sender_company" placeholder="Nhập tên khách hàng" required class="w-full" />
                        <button type="button" x-show="collect(listCustomer).count()>0" x-cloak @click="openCustomer=!openCustomer" :class="{ 'rotate-180': openCustomer }"
                            class="xxl:w-vw-[20] xxl:h-vw-[20] absolute right-1 top-1/2 flex h-[20px] w-[20px] -translate-y-2/4 items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="8" viewBox="0 0 14 8" fill="none">
                                <path
                                    d="M1.03125 1.02246C0.856507 1.18809 0.856362 1.45653 1.03125 1.62207L6.69238 6.98047C6.86168 7.14033 7.1373 7.13943 7.30664 6.97656L7.30762 6.97754L12.9658 1.62012C13.0555 1.53839 13.0996 1.42803 13.0996 1.32031C13.0995 1.21104 13.0522 1.10241 12.9678 1.02246C12.7959 0.859802 12.5224 0.859802 12.3506 1.02246L6.99902 6.08594L1.64941 1.02246C1.47757 0.859802 1.2031 0.859802 1.03125 1.02246Z"
                                    fill="black" stroke="black" stroke-width="0.2" />
                            </svg>
                        </button>
                    </div>
                    <div class="show-customner wrap-block-step bg-white p-[0.5rem] shadow-md" x-cloak x-show="openCustomer" @click.outside="openCustomer=false">
                        @component('component.tom.selectTemplate', [
                            'name' => 'data[id_customer]',
                            'id' => 'id_customer',
                            'required' => '',
                            'class' => 'w-full placeholder:italic placeholder:text-black/50',
                            'placeholder' => 'Tìm người gửi trong danh bạ lưu sẵn',
                            'attr' => ' data-template="1" x-on:change="openCustomer=false,CustomerChange()"',
                        ])
                        @endcomponent
                    </div>
                </div>
            </div>
            <div class="wrap-input-form">
                <p>Tên người gửi <span>*</span></p>
                <input type="text" x-model="sender.fullname" name="sender[fullname]" id="sender_fullname" placeholder="Nhập tên người gửi" required class="w-full" />
            </div>
            <div class="wrap-input-form">
                <p>Số điện thoại <span>*</span></p>
                <input type="text" x-model="sender.phone" name="sender[phone]" id="sender_phone" placeholder="Nhập số điện thoại" required class="w-full" />
            </div>
            <div class="wrap-input-form">
                <p>Email </p>
                <input type="email" x-model="sender.email" name="sender[email]" id="sender_email" placeholder="Nhập email" class="w-full" />
            </div>
            <div class="wrap-input-form">
                <p>Quốc gia</p>
                <input type="text" value="VIET NAM" name="sender[country]" id="sender_country" placeholder="Nhập quốc gia" readonly class="w-full bg-[#D5D5D5]" />
            </div>
            <div class="wrap-input-form col-span-2">
                <p>Địa chỉ <span>*</span></p>
                <input type="text" x-model="sender.address" name="sender[address]" id="sender_address" placeholder="Nhập địa chỉ" required class="w-full" />
            </div>
            <div class="wrap-input-form wrap-block-step">
                <p>Tỉnh / Thành phố</p>
                @component('component.tom.selectTemplate', [
                    'name' => 'sender[province_id]',
                    'id' => 'province_id',
                    'required' => '',
                    'class' => 'w-full',
                    'placeholder' => 'Chọn Tỉnh / Thành Phố',
                    'attr' => 'x-model="sender.province_id" x-on:change="loadWard()" data-template="0"',
                    'options' => !empty($listCity)
                        ? array_merge(
                            [['value' => '', 'text' => 'Chọn Tỉnh / Thành Phố']],
                            array_map(function ($province) {
                                return ['value' => $province['id'], 'text' => $province['namevi']];
                            }, $listCity))
                        : [['value' => '', 'text' => 'Chọn Tỉnh / Thành Phố']],
                ])
                @endcomponent
            </div>
            <div class="wrap-input-form wrap-block-step">
                <p>Phường / Xã</p>
                @component('component.tom.selectTemplate', [
                    'name' => 'sender[ward_id]',
                    'id' => 'ward_id',
                    'required' => '',
                    'class' => 'w-full',
                    'placeholder' => 'Phường / Xã',
                    'attr' => 'x-model="sender.ward_id" data-template="0"',
                    'options' => !empty($listWard)
                        ? array_merge(
                            [['value' => '', 'text' => 'Chọn Phường / Xã']],
                            array_map(function ($ward) {
                                return ['value' => $ward['id'], 'text' => $ward['namevi']];
                            }, $listWard))
                        : [['value' => '', 'text' => 'Chọn Phường / Xã']],
                ])
                @endcomponent
            </div>
            <template x-if="idCtv>0">
                <div class="saveinfosender col-span-full">
                    <label for="saveinfosender">
                        <input type="checkbox" name="saveinfosender" id="saveinfosender" class="peer hidden" />
                        <i>
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" stroke="#39A9D5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </i>
                        <span>Lưu thông tin người gửi cho lần sau</span>
                    </label>
                </div>
            </template>
        </div>
    </div>
</div>
