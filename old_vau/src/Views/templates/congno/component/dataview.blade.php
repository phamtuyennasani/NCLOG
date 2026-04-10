@if (!request()->userLogin()->hasRole(CTV))
    <div class="info-data-view w-[18.75rem]">
        <p>Tên khách hàng:</p>
        <div class="!space-y-[0.3rem]">
            <p class="!font-bold">{{ $item->ctv->fullname }}</p>
            <p class="!font-medium">{{ $item->ctv->options['tenlienhe'] }} ({{ $item->ctv->phone }})</p>
        </div>
    </div>
@endif
<div class="info-data-view">
    <p>Tổng đơn hàng:</p>
    <div>
        <p>{{ $item->orders->count() }}</p>
    </div>
</div>
<div class="info-data-view">
    <p>Tổng cân nặng:</p>
    <div>
        <p>{{ $item->sumCanNangThucTe }} KG</p>
    </div>
</div>

<div class="info-data-view w-[24.5rem]">
    <p>Ghi chú:</p>
    <div>
        <p class="whitespace-normal">{{ $item->ghichu }}</p>
    </div>
</div>
@if (!request()->userLogin()->hasRole(CTV))
    <div class="info-data-view">
        <button type="button" class="group" @click="exportExcelDebit({{ $item->id }},'{{ $item->sohoadon }}')">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M18 6.00001V6.75001H18.75V6.00001H18ZM5.07107 6.75001H18V5.25001H5.07107V6.75001ZM18.75 6.00001V4.30603H17.25V6.00001H18.75ZM15.6111 1.58367L4.81353 3.12618L5.02566 4.6111L15.8232 3.06859L15.6111 1.58367ZM4.81353 3.12618C3.91638 3.25434 3.25 4.02269 3.25 4.92894H4.75C4.75 4.76916 4.86749 4.6337 5.02566 4.6111L4.81353 3.12618ZM18.75 4.30603C18.75 2.63252 17.2678 1.347 15.6111 1.58367L15.8232 3.06859C16.5763 2.96102 17.25 3.54534 17.25 4.30603H18.75ZM5.07107 5.25001C4.89375 5.25001 4.75 5.10626 4.75 4.92894H3.25C3.25 5.93469 4.06532 6.75001 5.07107 6.75001V5.25001Z"
                        class="fill-main-1 group-active:fill-white" />
                    <path d="M8 12H16" class="stroke-main-1 group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" />
                    <path d="M8 15.5H13.5" class="stroke-main-1 group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" />
                    <path d="M4 6V19C4 20.6569 5.34315 22 7 22H17C18.6569 22 20 20.6569 20 19V14M4 6V5M4 6H17C18.6569 6 20 7.34315 20 9V10" class="stroke-main-1 group-active:stroke-white" />
                </svg>
            </span>
            Xuất file excel debit
        </button>
    </div>
@endif
