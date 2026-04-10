<div class="modal fade" id="UpdateXuatHangModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered !max-w-[23.073vw]">
        <div class="modal-content !rounded-[1.042vw]">
            <div class="modal-header !rounded-tl-[1.042vw] !rounded-tr-[1.042vw] bg-[#FCAC00]">
                <h5 class="modal-title flex items-center text-[1vw] font-bold !text-white" id="UpdateXuatHangModalLabel">
                    <span class="mr-[0.365vw] flex w-[1.042vw] items-center"><img src="@asset('assets/images/icon_alert.png')"
                            alt=""></span>
                    Xác nhận chuyển trạng thái xuất hàng
                </h5>
            </div>
            <div class="modal-body !p-[0.729vw]">
                <div class="flex items-center justify-between">
                    <p class="mb-0 flex-1 text-[0.833vw]">Bạn xác nhận Cập nhật tình trạng xuất hàng cho
                        các đơn hàng được chọn?</p>
                    <p class="mb-0 ml-[0.2vw] w-[3.281vw]"><img src="@asset('assets/images/icon_xacnhan.png')" alt="">
                    </p>
                </div>
            </div>
            <div class="modal-footer flex items-center !px-[1.406vw]">
                <button @click="UpdateStatusXuatHang()" type="button"
                    class="mr-[0.3vw] rounded-[0.521vw] bg-[#FCAC00] text-white">Có
                    tôi xác nhận</button>
                <a href="javascript:void(0)" class="!text-alert text-[0.8vw] no-underline"
                    data-bs-dismiss="modal">Hủy</a>
            </div>
        </div>
    </div>
</div>
