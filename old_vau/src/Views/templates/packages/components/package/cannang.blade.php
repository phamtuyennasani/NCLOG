<div class="flex items-center justify-between">
    <p class="xxl:text-vw-[14] text-main-1 mb-0 text-left text-[14px] font-medium">
        {{ !empty($item->tongcannang) ? $item->tongcannang . ' KG' : '-' }}
    </p>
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
                    @if ($item->status != TAIHANG_HUY)
                        <p>
                            <a href="{{ url('taihang.detail', ['id' => $item->id]) }}"
                                class="group items-center justify-center">
                                <span class="inline-flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                        viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M18.9445 9.1875L14.9445 5.1875M18.9445 9.1875L13.946 14.1859C13.2873 14.8446 12.4878 15.3646 11.5699 15.5229C10.6431 15.6828 9.49294 15.736 8.94444 15.1875C8.39595 14.639 8.44915 13.4888 8.609 12.562C8.76731 11.6441 9.28735 10.8446 9.946 10.1859L14.9445 5.1875M18.9445 9.1875C18.9445 9.1875 21.9444 6.1875 19.9444 4.1875C17.9444 2.1875 14.9445 5.1875 14.9445 5.1875M20.5 12C20.5 18.5 18.5 20.5 12 20.5C5.5 20.5 3.5 18.5 3.5 12C3.5 5.5 5.5 3.5 12 3.5"
                                            class="group-hover:stroke-main-1 stroke-[#7c7c7c]" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span class="text-only inline-flex flex-1">Xem chi tiết</span>
                            </a>
                        </p>
                    @endif
                    @if (in_array($item->status, [TAIHANG_MOI_TAO, TAIHANG_DA_CAP_NHAT, TAIHANG_DA_XUAT_KHO]))
                        <p>
                            <a href="javascript:;"
                                @click="xListSelect=[],xListSelect.push({{ $item->id }}),openModal('HuyTaiHangModal')"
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
                                <span class="text-only inline-flex flex-1">Hủy tải</span>
                            </a>
                        </p>
                    @endif
                    @if (request()->userLogin()->hasRole(ADMIN) && $item->status == TAIHANG_HUY)
                        <p>
                            <a href="javascript:;"
                                @click="xListSelect=[],xListSelect.push({{ $item->id }}),openModal('XoaTaiHangModal')"
                                class="group items-center justify-center">
                                <span class="inline-flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                        viewBox="0 0 24 24" fill="none">
                                        <path d="M10 12V17" class="group-hover:stroke-main-1 stroke-[#7c7c7c]"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M14 12V17" class="group-hover:stroke-main-1 stroke-[#7c7c7c]"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M4 7H20" class="group-hover:stroke-main-1 stroke-[#7c7c7c]"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10"
                                            class="group-hover:stroke-main-1 stroke-[#7c7c7c]" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z"
                                            class="group-hover:stroke-main-1 stroke-[#7c7c7c]" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span class="text-only inline-flex flex-1">Xóa tải</span>
                            </a>
                        </p>
                    @endif
                </div>
            </template>
        </div>
    </div>
</div>
