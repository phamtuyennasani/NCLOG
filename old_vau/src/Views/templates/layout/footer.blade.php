<div class="footer_wrap xxl:pt-vw-[10] xxl:pb-vw-[13] pb-[13px] pt-[10px]">
    <div class="content-footer flex items-center flex-wrap lg:flex-nowrap justify-center lg:justify-between">
        <ul class="xxl:gap-x-vw-[17] m-0 flex w-full lg:w-auto items-center justify-center lg:justify-between gap-x-[17px] p-0">
            <li>
                <a class="hover:!text-main-3 text-[0.85rem] font-medium !text-black/50" href="javascript:;" data-bs-toggle="modal" data-bs-target="#staticChinhSachDieuKhoan">Chính sách & Điều khoản</a>
            </li>
            <li>
                <a class="hover:!text-main-3 text-[0.85rem] font-medium !text-black/50" href="javascript:;" data-bs-toggle="modal" data-bs-target="#staticChinhSachBaoMat">Bảo
                    mật thông tin</a>
            </li>
        </ul>
        <div class="copy-right w-full lg:w-auto !text-center lg:!text-right ">
            <p class="mb-0 text-[0.85rem] font-medium !text-black/50">© {{ $setting->copyright }} @2025. All rights reserved.
            </p>
        </div>
    </div>
</div>
<div class="modal fade" id="staticChinhSachDieuKhoan" tabindex="-1" aria-labelledby="staticChinhSachDieuKhoanLabel" aria-hidden="true">
    <div class="modal-dialog xxl:!max-w-vw-[1200] modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-main-3 text-white">
                <p class="modal-title fs-6 font-semibold uppercase" id="staticChinhSachDieuKhoanLabel">Chính sách & điều
                    khoản</p>
                <button type="button" class="btn-close text-white !opacity-100 brightness-0 invert saturate-100 sepia-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="content-post">
                    {!! \NINACORE\Models\StaticModel::getContent('chinh-sach-dieu-khoan') !!}
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="staticChinhSachBaoMat" tabindex="-1" aria-labelledby="staticChinhSachBaoMatLabel" aria-hidden="true">
    <div class="modal-dialog xxl:!max-w-vw-[1200] modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-main-3 text-white">
                <p class="modal-title fs-6 font-semibold uppercase" id="staticChinhSachBaoMatLabel">Bảo mật thông tin
                </p>
                <button type="button" class="btn-close text-white !opacity-100 brightness-0 invert saturate-100 sepia-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="content-post">
                    {!! \NINACORE\Models\StaticModel::getContent('bao-mat-thong-tin') !!}
                </div>
            </div>
        </div>
    </div>
</div>
@if($thongbao->isNotEmpty() && session()->get('thongbao_viewed')!=true)
    @foreach ($thongbao as $k => $v)
    <div class="modal modal_thongbao fade" data-bs-backdrop="{{($k==0)?'true':'false'}}" id="staticChinhSachBaoMat{{$v->id}}" tabindex="-1" aria-labelledby="staticChinhSachBaoMatLabel{{$v->id}}" aria-hidden="true">
        <div class="modal-dialog xxl:!max-w-vw-[1200] modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-main-3 text-white">
                    <p class="modal-title fs-6 font-semibold uppercase" id="staticChinhSachBaoMatLabel{{$v->id}}">{{$v->name}}
                    </p>
                    <button type="button" class="btn-close text-white !opacity-100 brightness-0 invert saturate-100 sepia-0" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="content-post">
                        {!! $v->content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modals = document.querySelectorAll('.modal_thongbao');
            modals.forEach(modal => {
                const id = modal.getAttribute('id');
                const bootstrapModal = new bootstrap.Modal(modal);
                bootstrapModal.show();
            });
        });
    </script>
    @php
        session()->set('thongbao_viewed', true);
    @endphp
@endif