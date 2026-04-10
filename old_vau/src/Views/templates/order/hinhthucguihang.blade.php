<div class="wrap-sender-create xxl:rounded-vw-[5] rounded-[5px] bg-white p-[.625rem] py-[1.25rem]" x-data="{ open: true }">
    <div class="title-step xxl:mb-vw-[15] mb-[15px] flex items-center justify-between" :class="{ '!mb-0': !open }">
        <h2 class="text-main-1 !mb-0 !font-medium">Hình thức gửi hàng</h2>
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
        <div class="order-info-sender space-y-[.625rem]">
            <div class="wrap-input-form flex items-start">
                <p class="xxl:w-vw-[161] mr-1 w-[161px]">Loại bưu gửi: <span>*</span></p>
                <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-[1rem]">
                    @foreach ($dataDichvu->where('type', 'loai-buu-gui')->values()->toArray() as $k => $loaiBuuGui)
                        <div class="group-radio flex items-center gap-[.313rem]">
                            <input type="radio" name="dichvu[loaibuugui]" {{ $k == 0 ? 'checked' : '' }} id="loai_buu_gui_{{ $loaiBuuGui['id'] }}" value="{{ $loaiBuuGui['id'] }}" class="h-[16px] w-[16px]" />
                            <label for="loai_buu_gui_{{ $loaiBuuGui['id'] }}" class="mb-0 cursor-pointer select-none">{{ $loaiBuuGui['namevi'] }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="wrap-input-form flex items-start">
                <p class="xxl:w-vw-[161] mr-1 w-[161px]">Lý do gửi hàng: <span>*</span></p>
                <div class="wrap-input-form flex-wrap items-center flex flex-1 gap-[1rem]">
                    @foreach ($dataDichvu->where('type', 'ly-do-gui-hang')->values()->toArray() as $k => $lyDoGuiHang)
                        <div class="group-radio flex items-center gap-[.313rem]">
                            <input type="radio" name="dichvu[lydoguihang]" id="ly_do_gui_hang_{{ $lyDoGuiHang['id'] }}" {{ $k == 0 ? 'checked' : '' }} value="{{ $lyDoGuiHang['id'] }}" class="h-[16px] w-[16px]" />
                            <label for="ly_do_gui_hang_{{ $lyDoGuiHang['id'] }}" class="mb-0 cursor-pointer select-none">{{ $lyDoGuiHang['namevi'] }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="wrap-input-form flex items-start">
                <p class="xxl:w-vw-[161] mr-1 w-[161px]">Hình thức gửi hàng: <span>*</span></p>
                <div class="wrap-input-form flex-wrap items-center flex flex-1 gap-[1rem]">
                    @foreach ($dataDichvu->where('type', 'hinh-thuc-gui-hang')->values()->toArray() as $k => $hinhThucGuiHang)
                        <div class="group-radio flex items-center gap-[.313rem]">
                            <input type="radio" name="dichvu[hinhthucguihang]" {{ $k == 0 ? 'checked' : '' }} id="hinh_thuc_gui_hang_{{ $hinhThucGuiHang['id'] }}" value="{{ $hinhThucGuiHang['id'] }}" class="h-[16px] w-[16px]" />
                            <label for="hinh_thuc_gui_hang_{{ $hinhThucGuiHang['id'] }}" class="mb-0 cursor-pointer select-none">{{ $hinhThucGuiHang['namevi'] }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="wrap-input-form flex items-start">
                <p class="xxl:w-vw-[161] mr-1 w-[161px]">Delivery Term: <span>*</span></p>
                <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-[1rem]">
                    @foreach ($dataDichvu->where('type', 'delivery-term')->values()->toArray() as $k => $deliveryTerm)
                        <div class="group-radio flex items-center gap-[.313rem]">
                            <input type="radio" name="dichvu[deliveryterm]" {{ $k == 0 ? 'checked' : '' }} id="delivery_term_{{ $deliveryTerm['id'] }}" value="{{ $deliveryTerm['id'] }}" class="h-[16px] w-[16px]" />
                            <label for="delivery_term_{{ $deliveryTerm['id'] }}" class="mb-0 cursor-pointer select-none">{{ $deliveryTerm['namevi'] }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
