<div class="modal fade" id="RemoveOrderByPackageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered !max-w-[23.073vw]">
        <div class="modal-content !rounded-[1.042vw]">
            <div class="modal-header bg-alert !rounded-tl-[1.042vw] !rounded-tr-[1.042vw]">
                <h5 class="modal-title flex items-center text-[1vw] font-bold !text-white"
                    id="RemoveOrderByPackageModalLabel">
                    <span class="mr-[0.365vw] flex w-[1.042vw] items-center"><img src="@asset('assets/images/icon_alert.png')"
                            alt=""></span>
                    Xác nhận xóa đơn
                </h5>
            </div>
            <div class="modal-body !p-[0.729vw]">
                <div class="flex items-center justify-between">
                    <p class="mb-0 flex-1 text-[0.833vw]">
                        Bạn xác nhận xóa đơn hàng được chọn khỏi tải?
                    </p>
                    <p class="mb-0 ml-[0.2vw] w-[3.281vw]"><img src="@asset('assets/images/icon_xacnhan.png')" alt="">
                    </p>
                </div>
            </div>
            <div class="modal-footer flex items-center !px-[1.406vw]">
                <button @click="XoaDonHangKhoiTai()" type="button"
                    class="bg-alert mr-[0.3vw] rounded-[0.521vw] text-white">Có
                    tôi xác nhận</button>
                <a href="javascript:void(0)" class="text-[0.8vw] !text-blue-500 no-underline"
                    data-bs-dismiss="modal">Hủy</a>
            </div>
        </div>
    </div>
</div>
