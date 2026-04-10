<div class="header-detail flex items-center" x-data="Export()">
    <div class="title-donhang">
        <h2>MÃ ĐƠN HÀNG: <span class="!text-main-3">{{ $item->id_bill }}</span></h2>
    </div>
    <div class="group-button-detail flex items-center">
        <button type="button" @click="PrintBill(`{{ url('print.bill', ['idbill' => $item->id_bill]) }}`)">
            <span class="xxl:w-vw-[30] xxl:h-vw-[30] h-[30px] w-[30px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                    <path d="M17 2H7C6.44772 2 6 2.44772 6 3V6C6 6.55228 6.44772 7 7 7H17C17.5523 7 18 6.55228 18 6V3C18 2.44772 17.5523 2 17 2Z" class="fill-main-1" />
                    <path d="M20 5H4C2.89543 5 2 5.89543 2 7V15C2 16.1046 2.89543 17 4 17H20C21.1046 17 22 16.1046 22 15V7C22 5.89543 21.1046 5 20 5Z" fill="white" />
                    <path
                        d="M17.0002 9.82001C16.9576 9.58705 16.8337 9.37677 16.6506 9.22661C16.4675 9.07645 16.237 8.99615 16.0002 9.00001H8.00021C7.76343 8.99615 7.53295 9.07645 7.34983 9.22661C7.1667 9.37677 7.04281 9.58705 7.00021 9.82001L5.00021 20.82C4.97312 20.9637 4.97789 21.1116 5.01417 21.2533C5.05046 21.395 5.11738 21.527 5.21021 21.64C5.30637 21.7555 5.42734 21.8479 5.56411 21.9102C5.70088 21.9725 5.84994 22.0032 6.00021 22H18.0002C18.1471 22.0002 18.2923 21.9681 18.4254 21.9059C18.5585 21.8437 18.6762 21.7529 18.7702 21.64C18.8631 21.527 18.93 21.395 18.9663 21.2533C19.0025 21.1116 19.0073 20.9637 18.9802 20.82L17.0002 9.82001Z"
                        class="fill-main-1" />
                </svg>
            </span>
            <span>Bill</span>
        </button>
        <button type="button" {{ $item->packageorder->isEmpty() ? 'disabled' : '' }} @click="$store.globalFunc.printBtn(`{{ url('print.label', ['idbill' => $item->id_bill]) }}`)">
            <span class="xxl:w-vw-[30] xxl:h-vw-[30] h-[30px] w-[30px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                    <path d="M17 2H7C6.44772 2 6 2.44772 6 3V6C6 6.55228 6.44772 7 7 7H17C17.5523 7 18 6.55228 18 6V3C18 2.44772 17.5523 2 17 2Z" class="fill-main-1" />
                    <path d="M20 5H4C2.89543 5 2 5.89543 2 7V15C2 16.1046 2.89543 17 4 17H20C21.1046 17 22 16.1046 22 15V7C22 5.89543 21.1046 5 20 5Z" fill="white" />
                    <path
                        d="M17.0002 9.82001C16.9576 9.58705 16.8337 9.37677 16.6506 9.22661C16.4675 9.07645 16.237 8.99615 16.0002 9.00001H8.00021C7.76343 8.99615 7.53295 9.07645 7.34983 9.22661C7.1667 9.37677 7.04281 9.58705 7.00021 9.82001L5.00021 20.82C4.97312 20.9637 4.97789 21.1116 5.01417 21.2533C5.05046 21.395 5.11738 21.527 5.21021 21.64C5.30637 21.7555 5.42734 21.8479 5.56411 21.9102C5.70088 21.9725 5.84994 22.0032 6.00021 22H18.0002C18.1471 22.0002 18.2923 21.9681 18.4254 21.9059C18.5585 21.8437 18.6762 21.7529 18.7702 21.64C18.8631 21.527 18.93 21.395 18.9663 21.2533C19.0025 21.1116 19.0073 20.9637 18.9802 20.82L17.0002 9.82001Z"
                        class="fill-main-1" />
                </svg>
            </span>
            <span>Shipping Mark</span>
        </button>
        @if (!request()->userLogin()->hasRole(OPS))
            <button type="button" @click="$store.globalFunc.dowloadInvoice({{ $item->id }}, `{{ $item->id_bill }}`, 'export-invoice')">
                <span class="xxl:w-vw-[30] xxl:h-vw-[30] h-[30px] w-[30px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                        <g clip-path="url(#clip0_5026_6259)">
                            <path d="M6 6H18V18H6V6Z" fill="white" />
                            <path
                                d="M6.99993 20.981C5.63398 20.8761 4.3361 20.3423 3.29159 19.4559C2.24709 18.5694 1.50937 17.3756 1.18379 16.0449C0.858208 14.7141 0.961403 13.3146 1.47864 12.046C1.99588 10.7774 2.90071 9.7047 4.06393 8.98101C4.31145 7.0511 5.25373 5.27751 6.71445 3.99217C8.17517 2.70682 10.0542 1.9978 11.9999 1.9978C13.9457 1.9978 15.8247 2.70682 17.2854 3.99217C18.7461 5.27751 19.6884 7.0511 19.9359 8.98101C21.0992 9.7047 22.004 10.7774 22.5212 12.046C23.0385 13.3146 23.1417 14.7141 22.8161 16.0449C22.4905 17.3756 21.7528 18.5694 20.7083 19.4559C19.6638 20.3423 18.3659 20.8761 16.9999 20.981V21H6.99993V20.981ZM12.9999 12V8.00001H10.9999V12H7.99993L11.9999 17L15.9999 12H12.9999Z"
                                class="fill-main-1" />
                        </g>
                        <defs>
                            <clipPath id="clip0_5026_6259">
                                <rect width="24" height="24" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <span>Invoice</span>
            </button>
        @endif
        @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, SALE, KETOAN]))
            <button type="button" @click="exportDebitCaNhan({{ $item->id }}, {{ $item->id_ctv }},'{{ !empty(@$item->ctv->fullname) ? $item->ctv->fullname : $item->info_sender['company'] }}')">
                <span class="xxl:w-vw-[30] xxl:h-vw-[30] h-[30px] w-[30px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                        <g clip-path="url(#clip0_5026_6269)">
                            <path d="M6 6H18V18H6V6Z" fill="white" />
                            <path
                                d="M6.99993 20.981C5.63398 20.8761 4.3361 20.3423 3.29159 19.4559C2.24709 18.5694 1.50937 17.3756 1.18379 16.0449C0.858208 14.7141 0.961403 13.3146 1.47864 12.046C1.99588 10.7774 2.90071 9.7047 4.06393 8.98101C4.31145 7.0511 5.25373 5.27751 6.71445 3.99217C8.17517 2.70682 10.0542 1.9978 11.9999 1.9978C13.9457 1.9978 15.8247 2.70682 17.2854 3.99217C18.7461 5.27751 19.6884 7.0511 19.9359 8.98101C21.0992 9.7047 22.004 10.7774 22.5212 12.046C23.0385 13.3146 23.1417 14.7141 22.8161 16.0449C22.4905 17.3756 21.7528 18.5694 20.7083 19.4559C19.6638 20.3423 18.3659 20.8761 16.9999 20.981V21H6.99993V20.981ZM12.9999 12V8.00001H10.9999V12H7.99993L11.9999 17L15.9999 12H12.9999Z"
                                class="fill-main-1" />
                        </g>
                        <defs>
                            <clipPath id="clip0_5026_6269">
                                <rect width="24" height="24" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <span>Debit</span>
            </button>
        @endif
        @if (request()->userLogin()->hasAnyRole([CS, ADMIN, MANAGER]))
            <button type="button">
                <span class="xxl:w-vw-[30] xxl:h-vw-[30] h-[30px] w-[30px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                        <g clip-path="url(#clip0_5026_6259)">
                            <path d="M6 6H18V18H6V6Z" fill="white" />
                            <path
                                d="M6.99993 20.981C5.63398 20.8761 4.3361 20.3423 3.29159 19.4559C2.24709 18.5694 1.50937 17.3756 1.18379 16.0449C0.858208 14.7141 0.961403 13.3146 1.47864 12.046C1.99588 10.7774 2.90071 9.7047 4.06393 8.98101C4.31145 7.0511 5.25373 5.27751 6.71445 3.99217C8.17517 2.70682 10.0542 1.9978 11.9999 1.9978C13.9457 1.9978 15.8247 2.70682 17.2854 3.99217C18.7461 5.27751 19.6884 7.0511 19.9359 8.98101C21.0992 9.7047 22.004 10.7774 22.5212 12.046C23.0385 13.3146 23.1417 14.7141 22.8161 16.0449C22.4905 17.3756 21.7528 18.5694 20.7083 19.4559C19.6638 20.3423 18.3659 20.8761 16.9999 20.981V21H6.99993V20.981ZM12.9999 12V8.00001H10.9999V12H7.99993L11.9999 17L15.9999 12H12.9999Z"
                                class="fill-main-1" />
                        </g>
                        <defs>
                            <clipPath id="clip0_5026_6259">
                                <rect width="24" height="24" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <span>Invoice NCC</span>
            </button>
        @endif

    </div>
    <div class="flex flex-1 justify-end gap-x-[1rem]">
        @if ($item->iscongno)
            <div class="title-donhang !mr-0">
                <h2>MÃ CÔNG NỢ: <span class="!text-main-1">{{ $item->congno->sohoadon }}</span>
                </h2>
            </div>
        @endif
        @if ($item->istaihang)
            <div class="title-donhang !mr-0">
                <h2>MÃ TẢI: <span class="!text-main-1">{{ $item->taihang->code }}</span>
                </h2>
            </div>
        @endif
    </div>
    <template x-teleport="body">
        <div class="modal fade" id="ModalCVCK" tabindex="-1" aria-labelledby="ModalCVCKLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="title-cvck flex items-center justify-between">
                            <h5 class="text-main-1">Vui lòng chọn</h5>
                            <button type="button" class="xxl:w-vw-[24] xxl:h-vw-[24] h-[24px] w-[24px]" data-bs-toggle="modal" data-bs-target="#ModalCVCK">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 14 14" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M0.29289 0.29289C0.68342 -0.09763 1.31658 -0.09763 1.70711 0.29289L7 5.5858L12.2929 0.29289C12.6834 -0.09763 13.3166 -0.09763 13.7071 0.29289C14.0976 0.68342 14.0976 1.31658 13.7071 1.70711L8.4142 7L13.7071 12.2929C14.0976 12.6834 14.0976 13.3166 13.7071 13.7071C13.3166 14.0976 12.6834 14.0976 12.2929 13.7071L7 8.4142L1.70711 13.7071C1.31658 14.0976 0.68342 14.0976 0.29289 13.7071C-0.09763 13.3166 -0.09763 12.6834 0.29289 12.2929L5.5858 7L0.29289 1.70711C-0.09763 1.31658 -0.09763 0.68342 0.29289 0.29289Z"
                                        fill="black" />
                                </svg>
                            </button>
                        </div>
                        <div class="select-cvck flex items-center gap-x-[.3125rem]">
                            <button type="button" @click="$store.globalFunc.printBtn(`{{ url('print.bill', ['idbill' => $item->id_bill], ['cvck' => 1]) }}`),modal.hide()">
                                <span>CÓ CVCK</span>
                            </button>
                            <button type="button" @click="$store.globalFunc.printBtn(`{{ url('print.bill', ['idbill' => $item->id_bill], ['cvck' => 0]) }}`),modal.hide()">
                                <span>KHÔNG</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function Export() {
        return {
            modal: null,
            async PrintBill(url) {
                this.modal = new bootstrap.Modal(document.getElementById('ModalCVCK', {
                    keyboard: false
                }));
                this.modal.show();
            },
            async exportDebitCaNhan(id_order, id_ctv, company) {
                const name_file = 'DEBT_' + company;
                try {
                    const blob = await this.$store.globalFunc.ExportExcel({
                        id_ctv: id_ctv,
                        id_order: id_order,
                    }, 'xuat-debit-ca-nhan');
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `${name_file}.xlsx`;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    window.URL.revokeObjectURL(url);
                } catch (error) {
                    console.error('Error exporting debit:', error);
                } finally {
                    holdonClose();
                }
            },
        }
    }
</script>
