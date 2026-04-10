<div class="wrap-photo-pickup">
    <div class="photos-package flex flex-1 items-center">
        <div class="group-photos-package flex items-center">
            <div class="photos-package flex items-center">
                <div class="fileuploader-theme-default">
                    <div class="fileuploader-items">
                        <ul class="fileuploader-items-list">
                            @foreach ($item->photos_pickup as $v)
                                <li
                                    class="fileuploader-item fileuploader-item-{{ $v->id }} file-has-popup file-type-image file-ext-png upload-successful">
                                    <div class="columns">
                                        <div class="column-thumbnail">
                                            <div class="fileuploader-item-image">
                                                <img src="{{ assets_photo('order', '', $v->photo) }}" alt="Photo Order">
                                            </div>
                                            <span class="fileuploader-action-popup"></span>
                                        </div>
                                        <div class="column-actions flex items-center justify-center gap-x-[0.4rem]">
                                            <a data-fancybox="" href="{{ assets_photo('order', '', $v->photo) }}"
                                                class="view-photo">
                                                <svg width="22" height="16" viewBox="0 0 22 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M2.5981 7.7663C3.89784 4.39171 7.17084 2 11 2V0C6.31641 0 2.31889 2.92667 0.731748 7.0474L2.5981 7.7663ZM11 2C14.8291 2 18.1021 4.39172 19.4018 7.7663L21.2682 7.0474C19.681 2.92668 15.6835 0 11 0V2ZM19.4018 8.2337C18.1021 11.6083 14.8291 14 11 14V16C15.6835 16 19.681 13.0733 21.2682 8.9526L19.4018 8.2337ZM11 14C7.17084 14 3.89784 11.6083 2.5981 8.2337L0.731748 8.9526C2.31889 13.0733 6.31641 16 11 16V14ZM19.4018 7.7663C19.4597 7.9165 19.4597 8.0835 19.4018 8.2337L21.2682 8.9526C21.5043 8.3396 21.5043 7.6604 21.2682 7.0474L19.4018 7.7663ZM0.731748 7.0474C0.495668 7.6604 0.495668 8.3396 0.731748 8.9526L2.5981 8.2337C2.54022 8.0835 2.54022 7.9165 2.5981 7.7663L0.731748 7.0474Z"
                                                        fill="white" />
                                                    <path
                                                        d="M11 11C12.6569 11 14 9.65685 14 8C14 6.34315 12.6569 5 11 5C9.34315 5 8 6.34315 8 8C8 9.65685 9.34315 11 11 11Z"
                                                        stroke="white" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>

                                            </a>
                                            <a @click="DeletePhoto({{ $v->id }},{{ $item->id }})"
                                                class="fileuploader-action fileuploader-action-remove"
                                                title="Xóa"><i></i>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <input type="file" class="photo_pickup hidden" name="files">
        </div>
    </div>
</div>
