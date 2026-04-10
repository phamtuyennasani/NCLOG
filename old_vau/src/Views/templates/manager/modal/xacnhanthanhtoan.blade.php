<div class="modal fade" id="UpdatePaymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered !max-w-[23.073vw]">
        <div class="modal-content !rounded-[1.042vw]">
            <div class="modal-header bg-update !rounded-tl-[1.042vw] !rounded-tr-[1.042vw]">
                <h5 class="modal-title flex items-center text-[1vw] font-bold !text-white" id="UpdatePaymentModalLabel">
                    <span class="mr-[0.365vw] flex w-[1.042vw] items-center"><img src="@asset('assets/images/icon_alert.png')"
                            alt=""></span>
                    Xác nhận cập nhật thanh toán
                </h5>
            </div>
            <div class="modal-body !p-[0.729vw]">
                <div class="flex items-center justify-between">
                    <p class="mb-0 flex-1 text-[0.833vw]">Bạn xác nhận Cập nhật tình trạng thanh toán cho
                        các đơn hàng được chọn?</p>
                    <p class="mb-0 ml-[0.2vw] w-[3.281vw]"><img src="@asset('assets/images/icon_xacnhan.png')" alt="">
                    </p>
                </div>
            </div>
            <div class="modal-footer flex items-center !px-[1.406vw]">
                <button @click="UpdateStatusPayment(x_payment)" type="button"
                    class="bg-update mr-[0.3vw] rounded-[0.521vw] text-white">Có
                    tôi xác nhận</button>
                <a href="javascript:void(0)" class="!text-alert text-[0.8vw] no-underline"
                    data-bs-dismiss="modal">Hủy</a>
            </div>
        </div>
    </div>
</div>
