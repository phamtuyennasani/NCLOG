<div class="title-box-detail flex items-center justify-between">
    <h3>Trạng thái kiểm hàng</h3>
</div>
<div class="table-responsive" x-data="MmKiemHang()">
    <table class="w-full">
        <thead class="bg-[#F7F8FA]/[0.8]">
            <tr>
                <th>Kiện hàng</th>
                <th class="!text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($item->packages_thucte as $kienhang)
                <tr>
                    <td>
                        <p class="mb-0 text-[15px] xxl:text-[0.7vw]">#{{ $kienhang->code }}</p>
                    </td>
                    <td class="!text-right">
                        <button type="button" class="bg-main-1 text-white px-3 py-1 !rounded-[5px]" @click="packageActive={{$kienhang->id}};loadkiemhang({{ $kienhang->id }})">Xem</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <template x-teleport="body">
    <div class="modal fade parmodal-backdrop" id="modalKiemHang" tabindex="-1" aria-labelledby="modalKiemHangLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content !p-[10px] xxl:p-[0.5vw]">
                <div class="modal-body !p-0">
                    <form action="" class="" id="SubmitForm">
                        <input type="hidden" name="id_package" :value="packageActive">
                        <div id="load_kiemhang_modal" class="bg-white p-[10px]" x-ref="load_kiemhang_modal">
                        </div>
                        @if((request()->userLogin()->hasAnyRole([ADMIN, MANAGER, OPS]) && !in_array($item->kiemhang_status, [KIEMHANG_DA_CHOT])) || request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                        <div class="flex items-center justify-end group-button gap-x-[5px] mt-[15px] bg-white p-[10px]">
                            <button type="button" @click="SubmitForm('capnhat')" class="btn-main-1 !rounded-[5px] bg-main-1 text-white !py-[8px] !px-[15px] !text-[14px] font-medium">Cập Nhật</button>
                            <button type="button" @click="SubmitForm('chotbill')" class="btn-main-1 !rounded-[5px] bg-green-600 text-white !py-[8px] !px-[15px] !text-[14px] font-medium">Chốt Bill</button>
                            <a href="javascript:void(0)" data-bs-dismiss="modal" class="btn-main-1 !rounded-[5px] bg-red-600 text-white !py-[8px] !px-[15px] !text-[14px] font-medium">Thoát</a>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
    </template>
</div>
<script>
    function MmKiemHang() {
        return {
            modal:null,
            packageActive: null,
            async loadkiemhang(id) {
                const root = this;
                try {
                    holdonCustomOpen();
                    const response = await fetch('{{ url('api.kiemhang', ['method' => 'load-info-kiem-hang']) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: id
                        }),
                    });
                    root.$refs.load_kiemhang_modal.innerHTML = '';
                    const data = await response.json();
                    injectHTMLAndExecuteScripts(root.$refs.load_kiemhang_modal, data.html);
                    root.modal = new bootstrap.Modal(document.getElementById('modalKiemHang'));
                    root.modal.show();
                } catch (e) {
                    console.log(e);
                } finally {
                    holdonClose();
                }
            },
            async SubmitForm(action){
                try{
                    const formData = new FormData(document.getElementById('SubmitForm'));
                    formData.append('action', action);
                    holdonCustomOpen();
                    const response = await fetch('{{ url('api.kiemhang', ['method' => 'save-kiem-hang']) }}', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();
                    ToastifySuccess(data.message);
                    this.modal.hide();
                }catch(e){
                    console.log(e);
                } finally{
                    holdonClose();
                }
            },
        }
    }
</script>