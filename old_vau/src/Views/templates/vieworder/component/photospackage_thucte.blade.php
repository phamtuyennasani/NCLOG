<div class="photos-package flex flex-1 items-center">
    <div class="title-hinhanh">
        <p class="mb-0">Ảnh đính kèm:</p>
        <p class="mb-0 text-black/50">(.jpg|.png|.jpeg)</p>
    </div>
    <div class="group-photos-package flex items-center">
        <div class="photos-package flex items-center">
            <div class="fileuploader-theme-default">
                <div class="fileuploader-items">
                    <ul class="fileuploader-items-list">
                        @foreach ($photos as $v)
                            <li class="fileuploader-item fileuploader-item-{{ $v->id }} file-has-popup file-type-image file-ext-png upload-successful">
                                <div class="columns">
                                    <div class="column-thumbnail">
                                        <div class="fileuploader-item-image">
                                            <img src="{{ assets_photo('order', '', $v->photo) }}" alt="Photo Order">
                                        </div>
                                        <span class="fileuploader-action-popup"></span>
                                    </div>
                                    @if (in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN]) ||
                                            request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                                        <div class="column-actions"><a @click="DeletePhoto({{ $v->id }},{{ $item->id }})" class="fileuploader-action fileuploader-action-remove fileuploader-action-success" title="Xóa"><i></i></a></div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @if (in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN]) ||
                request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
            <input type="file" class="photo_order_thucte hidden" name="files_thucte">
        @endif
    </div>
</div>
