<div class="wrap-data-kiemhang" x-data="initKiemHangInfo()">
    <div class="table-invoice-package">
        <table width="100%" class="table-bordered table-sm mb-0 table bg-white">
            <thead class="">
                <tr class="flex !border-none bg-[#808080]/[.15]">
                    @if((request()->userLogin()->hasAnyRole([ADMIN, MANAGER, OPS]) && !in_array($order->kiemhang_status, [KIEMHANG_DA_CHOT])) || request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                    <th class="flex w-[40px] items-center justify-center !border-0 text-center">
                        <button @click="addRow()" type="button" class="border-main-1 text-main-1 h-[28px] w-[28px] border-[1px] bg-white text-[15px]">
                            <i class="fa-light fa-circle-plus"></i>
                        </button>
                    </th>
                    @endif
                    <th class="text-title flex-1 !border-0 !px-[5px] !py-[5px] text-left text-[15px] font-medium">
                        Nội dung kiểm
                    </th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(item, index) in listData" :key="index">
                    <tr class="relative flex !border-t-0">
                        @if((request()->userLogin()->hasAnyRole([ADMIN, MANAGER, OPS]) && !in_array($order->kiemhang_status, [KIEMHANG_DA_CHOT])) || request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                        <td class="w-[40px] !border-r-0 align-middle">
                            <p class="mb-0 text-center">
                                <button @click="removeRow(index)" type="button" class="border-main-1 text-main-1 h-[28px] w-[28px] border-[1px] bg-white text-[15px]">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </p>
                        </td>
                        @endif
                        <td class="flex-1 ">
                            <div class="wrap-input-step !w-full">
                                <textarea x-model="item.ghichu" name="ghichu[]" class="border-[1px] w-full !p-[5px] border-solid border-black/[0.15] text-[15px] !leading-[22px] text-black" :id="`kiemhang_${index}`"></textarea>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    <div class="photos-package flex flex-1 items-center mt-[15px]">
        <div class="title-hinhanh">
            <p class="mb-0">Ảnh đính kèm:</p>
            <p class="mb-0 text-black/50">(.jpg|.png|.jpeg)</p>
        </div>
        <div class="group-photos-package flex items-center">
            <div class="photos-package flex items-center">
                <div class="fileuploader-theme-default">
                    <div class="fileuploader-items">
                        <ul class="fileuploader-items-list">
                            @foreach ($list_photo_kiem_hang as $v)
                                <li class="fileuploader-item fileuploader-item-{{ $v->id }} file-has-popup file-type-image file-ext-png upload-successful">
                                    <div class="columns">
                                        <div class="column-thumbnail !w-[40px] !h-[40px]">
                                            <div class="fileuploader-item-image">
                                                <img src="{{ assets_photo('kiemhang', '', $v->photo) }}" alt="Photo Order">
                                            </div>
                                            <span class="fileuploader-action-popup"></span>
                                        </div>
                                        @if((request()->userLogin()->hasAnyRole([ADMIN, MANAGER, OPS]) && !in_array($order->kiemhang_status, [KIEMHANG_DA_CHOT])) || request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                                            <div class="column-actions"><a @click="DeletePhoto({{ $v->id }})" class="fileuploader-action fileuploader-action-remove fileuploader-action-success" title="Xóa"><i></i></a></div>
                                        @else
                                            <div class="column-actions"><a data-fancybox="album_kiemhang" href="{{assets_photo('kiemhang','',$v->photo)}}" class="fileuploader-action " title="Xóa"><i></i></a></div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @if((request()->userLogin()->hasAnyRole([ADMIN, MANAGER, OPS]) && !in_array($order->kiemhang_status, [KIEMHANG_DA_CHOT])) || request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                <input type="file" class="photo_order hidden" name="files">
            @endif
        </div>
    </div>
</div>
<script>
    function initKiemHangInfo() {
        return{
            listData: {!! $list_danh_sach_kiem_hang !!},
            init(){
                this.$nextTick(() => {
                    $('input.photo_order[name="files"]').fileuploader({
                        limit: 5,
                        maxSize: 20,
                        addMore: true,
                        changeInput: '<button type="button" class="btn-package add-package"><svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewBox="0 0 21 20" fill="none"><path opacity="0.1" d="M3 10C3 3.82375 4.32375 2.5 10.5 2.5C16.6762 2.5 18 3.82375 18 10C18 16.1762 16.6762 17.5 10.5 17.5C4.32375 17.5 3 16.1762 3 10Z" fill="#C40C0C"/><path d="M8 10H13" stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.5 7.5V12.5" stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 10C3 3.82375 4.32375 2.5 10.5 2.5C16.6762 2.5 18 3.82375 18 10C18 16.1762 16.6762 17.5 10.5 17.5C4.32375 17.5 3 16.1762 3 10Z" stroke="#C40C0C" stroke-width="2"/></svg></button>',
                        upload: null,
                    });
                });
            },
            addRow() {
                this.listData.push({
                    ghichu: ''
                });
            },
            removeRow(index) {
                this.listData.splice(index, 1);
            },
            DeletePhoto(id_photo) {
                if (confirm('Bạn có chắc chắn muốn xóa ảnh này không?')) {
                    holdonCustomOpen();
                    fetch('{{ url('api.kiemhang', ['method' => 'delete-photo']) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id_photo: id_photo
                        })
                    }).then(res => res.json()).then(res => {
                        holdonClose();
                        $('.fileuploader-item-' + id_photo).remove();
                    }).catch(err => {
                        holdonClose();
                    });
                }
            }
        }
    }
</script>