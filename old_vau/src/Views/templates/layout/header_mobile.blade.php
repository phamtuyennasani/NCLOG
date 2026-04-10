<div class="wrap-header relative flex items-start justify-between pb-[10px] pt-[10px]">
    <div class="logo-aside-bar flex items-center justify-between gap-x-[10px] transition-all">
        <div class="logo-main w-[150px]">
            <a href="">
                @include('component.image', [
                    'class' => 'w-100',
                    'w' => $logoPhoto?->width ?? 10,
                    'h' => $logoPhoto?->height ?? 10,
                    'z' => 0,
                    'is_watermarks' => false,
                    'destination' => 'photo',
                    'image' => $logoPhoto->photo ?? '',
                    'alt' => $logoPhoto?->name ?? '',
                ])
            </a>
        </div>
    </div>
    <div class="header-info-right">
        <div class="xxl:gap-x-vw-[15] flex items-start justify-end gap-x-[15px]">
            <div class="setting-account text-black">
                <div class="xxl:gap-x-vw-[6] flex items-center justify-between gap-x-[6px]">
                    <div class="info-account">
                        <p class="mb-0 text-right text-[14px] font-semibold capitalize">
                            <a href="{{ url('user.info') }}"
                                class="!text-black no-underline">{{ \Auth::guard('admin')->user()->fullname }}</a>
                        </p>
                        <p class="xxl:gap-x-vw-[11] mb-0 flex items-center justify-end gap-x-[11px]">
                            <a href="{{ url('logout') }}" class="text-[0px]">
                                <span class="xxl:w-vw-[24] inline-block w-[24px]">
                                    <img class="w-full" src="{{ assets('assets/images/icon/logout.svg') }}"
                                        alt="Icon">
                                </span>
                            </a>
                            <span class="inline-block text-[12px] !text-[#8C8C8C]">
                                {{ \Auth::guard('admin')->user()->roles()->first()->short_name }}
                                {{ \Auth::guard('admin')->user()->code ? ' - ' . \Auth::guard('admin')->user()->code : '' }}
                            </span>
                        </p>
                    </div>
                    <div
                        class="avatar-account xxl:w-vw-[50] border-main-3 xxl:border-vw-[2] relative w-[50px] rounded-full border-[2px] border-solid bg-white">
                        <img src="{{ request()->userLogin()->avatar ? assets_photo('user', '50x50x2', request()->userLogin()->avatar, 'thumbs') : 'https://placehold.co/50x50' }}"
                            class="w-full rounded-full" alt="">
                        <span
                            class="xxl:w-vw-[10] xxl:h-vw-[10] absolute bottom-0 right-0 h-[10px] w-[10px] rounded-full bg-[#00B389]"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function searchTracking() {
            return {
                trackingCode: '',
                CheckTracking() {
                    if (this.trackingCode.trim() === '') {
                        alert('Vui lòng nhập mã vận đơn để theo dõi.');
                        return;
                    }
                    const trackingUrl = 'http://avnlogs.com/tracking/' + encodeURIComponent(this.trackingCode.trim());
                        const newWindow = window.open(trackingUrl, '_blank', 'noopener,noreferrer');
                        if (newWindow) newWindow.opener = null;
                },
            }
        }
        function clock() {
            return {
                date: '',
                time: '',
                init() {
                    this.updateTime();
                    setInterval(() => {
                        this.updateTime();
                    }, 1000);
                },
                updateTime() {
                    const now = new Date();
                    const year = now.getFullYear();
                    const month = ('0' + (now.getMonth() + 1)).slice(-2);
                    const day = ('0' + now.getDate()).slice(-2);
                    const daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                    const dayOfWeek = daysOfWeek[now.getDay()];
                    this.date = `${dayOfWeek}, ${day} - ${month} - ${year}`;
                    const hours = ('0' + now.getHours()).slice(-2);
                    const minutes = ('0' + now.getMinutes()).slice(-2);
                    const seconds = ('0' + now.getSeconds()).slice(-2);
                    const ampm = hours >= 12 ? 'PM' : 'AM';
                    const formattedHours = hours % 12 || 12;
                    this.time =
                        `${formattedHours<10?('0'+formattedHours):formattedHours} : ${minutes} : ${seconds} ${ampm}`;
                }
            }
        }
    </script>
@endpush
