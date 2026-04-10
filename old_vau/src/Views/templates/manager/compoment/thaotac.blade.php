<div>
    <div class="mb-0 flex items-center justify-center" x-data="{ open: false }" @click.outside="open = false">
        <button @click="open = ! open" x-ref="button" type="button" class="group h-[1.1875rem] w-[.3125rem]">
            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none"
                viewBox="0 0 5 19" fill="none">
                <circle cx="2.5" cy="2.5" r="2.5" class="group-hover:fill-main-1 fill-[#8C8C8C]" />
                <circle cx="2.5" cy="9.5" r="2.5" class="group-hover:fill-main-1 fill-[#8C8C8C]" />
                <circle cx="2.5" cy="16.5" r="2.5" class="group-hover:fill-main-1 fill-[#8C8C8C]" />
            </svg>
        </button>
        <template x-teleport="body">
            <div x-show="open" x-anchor.bottom-end="$refs.button" class="popup-thaotac">
                <p>
                    <a href="{{ url('order.view', ['id' => $item->id]) }}" class="group items-center justify-center">
                        <span class="inline-flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24"
                                fill="none">
                                <path
                                    d="M18.9445 9.1875L14.9445 5.1875M18.9445 9.1875L13.946 14.1859C13.2873 14.8446 12.4878 15.3646 11.5699 15.5229C10.6431 15.6828 9.49294 15.736 8.94444 15.1875C8.39595 14.639 8.44915 13.4888 8.609 12.562C8.76731 11.6441 9.28735 10.8446 9.946 10.1859L14.9445 5.1875M18.9445 9.1875C18.9445 9.1875 21.9444 6.1875 19.9444 4.1875C17.9444 2.1875 14.9445 5.1875 14.9445 5.1875M20.5 12C20.5 18.5 18.5 20.5 12 20.5C5.5 20.5 3.5 18.5 3.5 12C3.5 5.5 5.5 3.5 12 3.5"
                                    class="group-hover:stroke-main-1 stroke-black" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="text-only inline-flex flex-1">Xem đơn hàng</span>
                    </a>
                </p>
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS, MANAGER]))
                    <p>
                        <a href="{{ url('order.tracking', ['id' => $item->id]) }}"
                            class="group items-center justify-center">
                            <span class="inline-flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M5.36719 12.0613C4.01472 11.5801 3.33848 11.3394 3.137 10.9745C2.9624 10.6582 2.95423 10.2763 3.11515 9.95291C3.30085 9.57966 3.96619 9.31035 5.29686 8.77175L17.8395 3.69497C19.15 3.1645 19.8053 2.89927 20.2193 3.03526C20.5786 3.1533 20.8604 3.43511 20.9785 3.79443C21.1145 4.2084 20.8492 4.86368 20.3188 6.17424L15.242 18.7168C14.7034 20.0475 14.4341 20.7129 14.0608 20.8986C13.7374 21.0595 13.3555 21.0513 13.0392 20.8767C12.6743 20.6752 12.4336 19.999 11.9524 18.6465L10.479 14.5057C10.3854 14.2426 10.3386 14.111 10.2621 14.0012C10.1944 13.9038 10.1099 13.8193 10.0125 13.7516C9.90267 13.6751 9.7711 13.6283 9.50798 13.5347L5.36719 12.0613Z"
                                        class="group-hover:stroke-main-1 stroke-black" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="text-only inline-flex flex-1">Theo dõi đơn hàng</span>
                        </a>
                    </p>
                @endif
                <p>
                    <a href="javascript:;"
                        @click="xListSelect=[],xListSelect.push('{{ $item->id_bill }}'),openModal('ModalCVCK')"
                        class="group items-center justify-center">
                        <span class="inline-flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24"
                                fill="none">
                                <path
                                    d="M18 13.5H18.5C19.4428 13.5 19.9142 13.5 20.2071 13.2071C20.5 12.9142 20.5 12.4428 20.5 11.5V10.5C20.5 8.61438 20.5 7.67157 19.9142 7.08579C19.3284 6.5 18.3856 6.5 16.5 6.5H7.5C5.61438 6.5 4.67157 6.5 4.08579 7.08579C3.5 7.67157 3.5 8.61438 3.5 10.5V12.5C3.5 12.9714 3.5 13.2071 3.64645 13.3536C3.79289 13.5 4.0286 13.5 4.5 13.5H6"
                                    class="group-hover:stroke-main-1 stroke-black" stroke-width="1.5" />
                                <path
                                    d="M6.5 19.8063V11.5C6.5 10.5572 6.5 10.0858 6.79289 9.79289C7.08579 9.5 7.55719 9.5 8.5 9.5H15.5C16.4428 9.5 16.9142 9.5 17.2071 9.79289C17.5 10.0858 17.5 10.5572 17.5 11.5V19.8063C17.5 20.1228 17.5 20.2811 17.3962 20.356C17.2924 20.4308 17.1422 20.3807 16.8419 20.2806L14.6738 19.5579C14.5878 19.5293 14.5448 19.5149 14.5005 19.5162C14.4561 19.5175 14.4141 19.5344 14.3299 19.568L12.1857 20.4257C12.094 20.4624 12.0481 20.4807 12 20.4807C11.9519 20.4807 11.906 20.4624 11.8143 20.4257L9.67005 19.568C9.58592 19.5344 9.54385 19.5175 9.49952 19.5162C9.45519 19.5149 9.41221 19.5293 9.32625 19.5579L7.15811 20.2806C6.8578 20.3807 6.70764 20.4308 6.60382 20.356C6.5 20.2811 6.5 20.1228 6.5 19.8063Z"
                                    class="group-hover:stroke-main-1 stroke-black" stroke-width="1.5" />
                                <path d="M9.5 13.5H13.5" class="group-hover:stroke-main-1 stroke-black"
                                    stroke-width="1.5" stroke-linecap="round" />
                                <path d="M9.5 16.5H14.5" class="group-hover:stroke-main-1 stroke-black"
                                    stroke-width="1.5" stroke-linecap="round" />
                                <path
                                    d="M17.5 6.5V6.1C17.5 4.40294 17.5 3.55442 16.9728 3.02721C16.4456 2.5 15.5971 2.5 13.9 2.5H10.1C8.40294 2.5 7.55442 2.5 7.02721 3.02721C6.5 3.55442 6.5 4.40294 6.5 6.1V6.5"
                                    class="group-hover:stroke-main-1 stroke-black" stroke-width="1.5" />
                            </svg>
                        </span>
                        <span class="text-only inline-flex flex-1">In bill</span>
                    </a>
                </p>
                @if (in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN]) &&
                        request()->userLogin()->hasAnyRole([ADMIN, CS, SALE, CTV]))
                    <p>
                        <a href="javascript:;"
                            @click="xListSelect=[],xListSelect.push({{ $item->id }}),openModal('HuyDonHangModal')"
                            class="group items-center justify-center">
                            <span class="inline-flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                    viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M20 14V7C20 5.34315 18.6569 4 17 4H12M20 14L13.5 20M20 14H15.5C14.3954 14 13.5 14.8954 13.5 16V20M13.5 20H7C5.34315 20 4 18.6569 4 17V12"
                                        class="group-hover:stroke-main-1 stroke-black" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M4 4L6.5 6.5M6.5 6.5L9 9M6.5 6.5L9 4M6.5 6.5L4 9"
                                        class="group-hover:stroke-main-1 stroke-black" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="text-only inline-flex flex-1">Hủy đơn hàng</span>
                        </a>
                    </p>
                @endif

                @if (request()->userLogin()->hasRole(ADMIN))
                    <p>
                        <a href="javascript:;"
                            @click="xListSelect=[],xListSelect.push({{ $item->id }}),openModal('XoaDonHangModal')"
                            class="group items-center justify-center">
                            <span class="inline-flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                    viewBox="0 0 24 24" fill="none">
                                    <path d="M10 12V17" class="group-hover:stroke-main-1 stroke-black"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M14 12V17" class="group-hover:stroke-main-1 stroke-black"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M4 7H20" class="group-hover:stroke-main-1 stroke-black" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10"
                                        class="group-hover:stroke-main-1 stroke-black" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z"
                                        class="group-hover:stroke-main-1 stroke-black" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="text-only inline-flex flex-1">Xóa đơn hàng</span>
                        </a>
                    </p>
                @endif
            </div>
        </template>
    </div>
</div>
