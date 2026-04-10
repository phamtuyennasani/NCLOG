@extends('layout')
@section('content')
<div class="page-package flex w-full flex-col ">
    <h1 class="xxl:!text-vw-[20] xxl:!mb-vw-[15] !mb-[.9375rem] !text-[1.25rem] !font-[600] !leading-[normal]">
        Kiểm hàng
    </h1>
    <div class="wrap-form-kiemhang rounded-[10px] bg-white p-[10px]" x-data="kiemhang()">
        <div class="grid grid-cols-1">
            <div class="wrap-input-form flex items-center gap-[0.625rem]">
                <p class="xxl:w-vw-[130px] w-[130px]">Chọn kiện hàng:</p>
                <div class="wrap-input-form flex-1">
                    <select x-model="packageActive" class="default w-full border-[#FFFFFF] !text-[16px] bg-[#FFFFFF] !py-[0.7rem] !text-black">
                        @foreach ($listPackages as $package)
                            <option value="{{ $package->id }}">{{ $package->code }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <form action="" class="" id="SubmitForm">
                <input type="hidden" name="id_package" :value="packageActive">
                <div id="load_info" x-ref="load_info" class="mt-[15px]">
                    <!-- Load thông tin kiện hàng ở đây -->
                </div>
                <hr>
                <div class="flex items-center justify-end group-button gap-x-[5px] mt-[15px]">
                    <button type="button" @click="SubmitForm('capnhat')" class="btn-main-1 !rounded-[5px] bg-main-1 text-white !py-[8px] !px-[15px] !text-[14px] font-medium">Cập Nhật</button>
                    <button type="button" @click="SubmitForm('chotbill')" class="btn-main-1 !rounded-[5px] bg-green-600 text-white !py-[8px] !px-[15px] !text-[14px] font-medium">Chốt Bill</button>
                    <a href="{{url('scan')}}" class="btn-main-1 !rounded-[5px] bg-red-600 text-white !py-[8px] !px-[15px] !text-[14px] font-medium">Thoát</a>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
    function kiemhang() {
        return {
            packageActive: {{ $listPackages->first()->id }},
            init() {
                this.loadInfoKienHang(this.packageActive);
                this.$watch('packageActive', (value) => {
                    this.loadInfoKienHang(value);
                });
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
                    ShowSuccessMessage(data.message);
                }catch(e){
                    console.log(e);
                } finally{
                    holdonClose();
                }
            },
            async loadInfoKienHang(id) {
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
                    this.$refs.load_info.innerHTML = '';
                    const data = await response.json();
                    injectHTMLAndExecuteScripts(document.querySelector('#load_info'), data.html);
                } catch (e) {
                    console.log(e);
                } finally {
                    holdonClose();
                }
            }
        }
    }
</script>
@endpush
@endsection
