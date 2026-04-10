<div class="wrap-sender-create xxl:rounded-vw-[5] rounded-[5px] bg-white p-[0.625rem] py-[1.25rem]" x-data="{ open: true }">
    <div class="title-step xxl:mb-vw-[15] mb-[15px] flex items-center justify-between">
        <h2 class="text-main-1 !mb-0 !font-medium">Người nhận (Receiver)</h2>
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
        <div class="wrap-block-step">
            <label for="id_receiver" class="mb-0 block w-full">
                <span class="xxl:text-vw-[16] xxl:mb-vw-[5] text-main-1 mb-[5px] block text-[16px] font-medium">Người
                    nhận đã lưu sẵn</span>
                @component('component.tom.selectTemplate', [
                    'name' => 'receiver[id]',
                    'id' => 'id_receiver',
                    'required' => '',
                    'class' => 'w-full placeholder:italic placeholder:text-black/50',
                    'placeholder' => 'Tìm người nhận trong danh bạ lưu sẵn',
                    'attr' => 'x-on:change="receiverChange()" x-model="receiver.id" data-template="1"',
                    'options' => [['value' => '0', 'text' => 'NGƯỜI NHẬN MỚI']],
                ])
                @endcomponent
            </label>
        </div>
        <div class="order-info-sender mt-[1.563rem] grid grid-cols-3 gap-x-[0.75rem] gap-y-[1.563rem]" x-show="open">
            <div class="wrap-input-form col-span-full">
                <p>Tên công ty nhận <span>*</span></p>
                <input type="text" x-model="receiver.company" name="receiver[company]" id="receiver_company" placeholder="Nhập tên công ty nhận" required class="w-full" />
            </div>
            <div class="wrap-input-form">
                <p>Tên người nhận <span>*</span></p>
                <input type="text" x-model="receiver.tenlienhe" name="receiver[tenlienhe]" id="receiver_fullname" placeholder="Nhập tên người nhận" required class="w-full" />
            </div>
            <div class="wrap-input-form">
                <p>Số điện thoại <span>*</span></p>
                <div class="grid grid-cols-12 gap-x-[0.75rem]">
                    <div class="wrap-input-form col-span-3">
                        <input type="text" x-model="receiver.mavung" placeholder="+84" id="mavung" name="receiver[mavung]" id="receiver_mavung" class="w-full" />
                    </div>
                    <div class="wrap-input-form col-span-9">
                        <input type="text" x-model="receiver.phone" name="receiver[phone]" id="receiver_phone" placeholder="Nhập số điện thoại" required class="w-full" />
                    </div>
                </div>
            </div>
            <div class="wrap-input-form">
                <p>Email </p>
                <input type="email" x-model="receiver.email" name="receiver[email]" id="receiver_email" placeholder="Nhập email" class="w-full" />
            </div>
            <div class="wrap-input-form wrap-block-step">
                <p>Quốc gia</p>
                @component('component.tom.selectTemplate', [
                    'name' => 'receiver[country_id]',
                    'id' => 'country_id',
                    'required' => '',
                    'class' => 'w-full',
                    'placeholder' => 'Chọn Quốc Gia',
                    'attr' => 'x-model="receiver.country_id" x-on:change="countryChange()" data-template="0"',
                    'options' => array_merge(
                        [['value' => '', 'text' => 'Chọn Quốc Gia']],
                        array_map(function ($province) {
                            return [
                                'value' => $province['id'],
                                'text' => $province['namevi'],
                                'mavung' => $province['options2']['mavung'],
                            ];
                        }, $listCountry)),
                ])
                @endcomponent
            </div>
            <div class="wrap-input-form col-span-2">
                <p>Địa chỉ <span>*</span></p>
                <input type="text" x-model="receiver.address" name="receiver[address]" id="receiver_address" placeholder="Nhập địa chỉ" required class="w-full" />
            </div>
            <div class="wrap-input-form">
                <p>Tỉnh / Bang </p>
                <input type="text" x-model="receiver.state" name="receiver[state]" id="receiver_state" placeholder="Nhập tỉnh / bang" class="w-full" />
            </div>
            <div class="wrap-input-form">
                <p>Thành phố </p>
                <input type="text" x-model="receiver.city" name="receiver[city]" id="receiver_city" placeholder="Nhập thành phố" class="w-full" />
            </div>
            <div class="wrap-input-form">
                <p>Postcode <span>*</span></p>
                <div class="wrap-input-form relative">
                    <input type="text" x-model="receiver.postcode" @keyup.debounce.500ms="checkPostcode" name="receiver[postcode]" id="receiver_postcode" placeholder="Nhập postcode" required class="w-full"
                        :class="{ '!border-red-500': isVSVX }" />
                    <template x-if="isVSVX">
                        <div class="box-show-vsvx">
                            <i>VSVX</i>
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                    <path
                                        d="M10 6V10M10 14H10.01M5.8 19H14.2C15.8802 19 16.7202 19 17.362 18.673C17.9265 18.3854 18.3854 17.9265 18.673 17.362C19 16.7202 19 15.8802 19 14.2V5.8C19 4.11984 19 3.27976 18.673 2.63803C18.3854 2.07354 17.9265 1.6146 17.362 1.32698C16.7202 1 15.8802 1 14.2 1H5.8C4.11984 1 3.27976 1 2.63803 1.32698C2.07354 1.6146 1.6146 2.07354 1.32698 2.63803C1 3.27976 1 4.11984 1 5.8V14.2C1 15.8802 1 16.7202 1.32698 17.362C1.6146 17.9265 2.07354 18.3854 2.63803 18.673C3.27976 19 4.11984 19 5.8 19Z"
                                        stroke="#FF0000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </div>
                    </template>
                </div>
            </div>
            <input type="hidden" name="receiver[vsvx]" x-bind:value="(isVSVX ? '1' : '0')" />
            <div class="saveinfosender col-span-full">
                <label for="saveinforeceiver">
                    <input type="checkbox" name="saveinforeceiver" id="saveinforeceiver" class="peer hidden" />
                    <i>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                            <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" stroke="#39A9D5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </i>
                    <span>Lưu thông tin người nhận cho lần sau</span>
                </label>
            </div>
        </div>
    </div>
</div>
