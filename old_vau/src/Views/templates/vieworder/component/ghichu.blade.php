<div class="title-box-detail flex items-center justify-between" :class="{ 'mb-0': openDetail }">
    <h3>Ghi chú đơn hàng:</h3>
    <button type="button" class="!p-0" @click="openDetail = !openDetail">
        <svg width="100%" height="100%" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path opacity="0.1" d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="fill-main-1" />
            <path d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="stroke-main-1" stroke-width="2" />
            <path
                d="M14.6 11.7L10.1 17.7C10.0443 17.7743 10.0104 17.8626 10.002 17.9551C9.99368 18.0476 10.0113 18.1406 10.0528 18.2236C10.0943 18.3067 10.1581 18.3765 10.2371 18.4253C10.3161 18.4741 10.4071 18.5 10.5 18.5H19.5C19.5923 18.4997 19.6828 18.4739 19.7613 18.4253C19.8399 18.3768 19.9035 18.3075 19.945 18.225C19.9822 18.1451 19.9977 18.0568 19.9898 17.9689C19.9819 17.8811 19.9509 17.797 19.9 17.725L15.4 11.725C15.3534 11.6629 15.293 11.6125 15.2236 11.5778C15.1542 11.5431 15.0776 11.525 15 11.525C14.9224 11.525 14.8458 11.5431 14.7764 11.5778C14.707 11.6125 14.6466 11.6629 14.6 11.725V11.7Z"
                class="fill-main-1" />
        </svg>
    </button>
</div>
<div x-show="!openDetail">
    <div class="ghichudonhang">
        <p class="title-ghichudonhang">1. Ghi chú Khách hàng</p>
        <div class="ghichu-content">
            {!! $item->ghichu ? nl2br(e($item->ghichu)) : '' !!}
        </div>
    </div>

</div>
<div class="modal fade" id="NotesModal" tabindex="-1" aria-labelledby="NotesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body" id="view_notes_content">
                <div class="title-payment flex items-center justify-between">
                    <h6>Ghi chú đơn hàng</h6>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#NotesModal">
                        <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M20.7457 3.32854C20.3552 2.93801 19.722 2.93801 19.3315 3.32854L12.0371 10.6229L4.74275 3.32854C4.35223 2.93801 3.71906 2.93801 3.32854 3.32854C2.93801 3.71906 2.93801 4.35223 3.32854 4.74275L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74275C21.1362 4.35223 21.1362 3.71906 20.7457 3.32854Z"
                                fill="black" />
                        </svg>
                    </button>
                </div>
                <div class="danhsach_ghichu scrollbar-eml">
                    <ul class="m-0 space-y-[.625rem] p-0">
                        @foreach ($item->notes()->orderBy('created_at', 'desc')->get() as $note)
                            <li style="--color:{{ $note->user->role()->color }}">
                                <p class="title-note !mb-[.5rem] flex items-center gap-x-[.25rem]">
                                    <span class="inline-flex w-[1rem] items-center justify-center">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_4069_10189)">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M4.83338 1.59192C5.69919 1.39951 6.74953 1.33337 8 1.33337C9.25047 1.33337 10.3008 1.39951 11.1666 1.59192C12.04 1.78602 12.7659 2.11737 13.3243 2.67576C13.8827 3.23415 14.214 3.96005 14.4081 4.83342C14.6005 5.69923 14.6667 6.74957 14.6667 8.00004C14.6667 9.25051 14.6005 10.3008 14.4081 11.1666C14.214 12.04 13.8827 12.7659 13.3243 13.3243C12.7659 13.8827 12.04 14.214 11.1666 14.4082C10.3008 14.6006 9.25047 14.6667 8 14.6667C6.74953 14.6667 5.69919 14.6006 4.83338 14.4082C3.96001 14.214 3.23411 13.8827 2.67572 13.3243C2.11733 12.7659 1.78598 12.04 1.59188 11.1666C1.39947 10.3008 1.33333 9.25051 1.33333 8.00004C1.33333 6.74957 1.39947 5.69923 1.59188 4.83342C1.78598 3.96005 2.11733 3.23415 2.67572 2.67576C3.23411 2.11737 3.96001 1.78602 4.83338 1.59192ZM8 4.00004C6.52724 4.00004 5.33333 5.19395 5.33333 6.66671C5.33333 8.13944 6.52724 9.33337 8 9.33337C9.47273 9.33337 10.6667 8.13944 10.6667 6.66671C10.6667 5.19395 9.47273 4.00004 8 4.00004ZM12.2517 11.5295C12.4869 11.913 12.4037 12.42 12.0246 12.6624C11.6799 12.8828 11.2772 13.0177 10.8773 13.1066C10.1548 13.2671 9.21993 13.3334 7.99987 13.3334C6.77987 13.3334 5.84496 13.2671 5.12254 13.1066C4.73011 13.0194 4.3347 12.888 3.99421 12.6747C3.60831 12.433 3.52349 11.9191 3.76449 11.5328C4.04202 11.0879 4.42451 10.7384 4.93921 10.4896C5.72015 10.1123 6.7438 10 7.99973 10C9.2514 10 10.2739 10.1032 11.0538 10.4698C11.5818 10.718 11.9715 11.0726 12.2517 11.5295Z"
                                                    fill="black" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_4069_10189">
                                                    <rect width="16" height="16" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>

                                    </span>
                                    <span class="title-user inline-block">
                                        @if (in_array($note->user->role()->name, [ADMIN, CS, OPS, SALE, KETOAN, MANAGER]))
                                            @if ($note->user->role()->name == ADMIN)
                                                Administrator
                                            @else
                                                {{ $note->user->role()->short_name }}:
                                                {{ $note->user->fullname }}
                                                (MSNV: {{ $note->user->code }})
                                            @endif
                                        @endif
                                    </span>
                                </p>
                                <div class="content-note">
                                    {!! $note->note !!}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
