<div class="wrap-sender-create xxl:rounded-vw-[5] rounded-[5px] bg-white p-[.625rem] py-[1.25rem]"
    x-data="{ open: true }">
    <div class="title-step xxl:mb-vw-[15] mb-[15px] flex items-center justify-between" :class="{ '!mb-0': !open }">
        <h2 class="text-main-1 !mb-0 !font-medium">Nội dung đính kèm</h2>
        <button type="button" class="xxl:w-vw-[30] xxl:h-vw-[30] flex h-[30px] w-[30px] items-center justify-center"
            @click="open=!open">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" width="100%" height="100%" viewBox="0 0 30 30"
                fill="none">
                <path opacity="0.1"
                    d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z"
                    class="fill-main-1" />
                <path d="M11.6667 15H18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M15 11.6667V18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round"
                    :class="{ 'hidden': open }" stroke-linejoin="round" />
                <path
                    d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z"
                    class="stroke-main-1" stroke-width="2" />
            </svg>
        </button>
    </div>
    <div class="body-step" x-show="open">
        <div class="order-info-sender space-y-[1rem]">
            <div class="wrap-input-form">
                <p class="mb-[.625rem]">Ghi chú đơn hàng <i>(nếu có)</i></p>
                <textarea name="data[ghichu]" id="ghichudonhang" placeholder="Nhập ghi chú đơn hàng tại đây" class=""></textarea>
            </div>
            <div class="wrap-input-check-photo flex items-start gap-[1.563rem]">
                <div class="add-photo flex flex-1 items-start">
                    <div class="mr-3">
                        <p>Ảnh đính kèm kiện hàng:</p>
                    </div>
                    <div class="group-photos-package flex items-center">
                        <input type="file" class="photo_order hidden" name="files">
                    </div>
                </div>
                <div class="saveinfosender col-span-full">
                    <label for="hangdevo">
                        <input type="checkbox" name="dichvu[hangdevo]" id="hangdevo" class="peer hidden" />
                        <i>
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10"
                                fill="none">
                                <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" class="stroke-main-1" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </i>
                        <span class="inline-block !text-[1rem]">Hàng dễ vỡ</span>
                    </label>
                </div>
            </div>
            {{-- <div class="wrap-input-form {{ request()->userLogin()->hasAnyRole([CTV])? 'hidden': '' }}">
                <p class="mb-[.625rem]">Ghi chú đơn hàng <i>của nội bộ (nếu có)</i></p>
                <textarea name="ghichu[noidung]" id="ghichunoibo" placeholder="Nhập ghi chú đơn hàng tại đây" class=""></textarea>
            </div> --}}
        </div>
    </div>
</div>
