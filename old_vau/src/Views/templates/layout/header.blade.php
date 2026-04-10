<div class="wrap-header xxl:pt-vw-[18] xxl:pb-vw-[12] relative flex items-start justify-between pb-[12px] pt-[18px]">
    <div x-cloak x-data :class="($store.globalFunc.openSidebar) ? '-translate-x-[200%]' : ''"
        class="logo-aside-bar xxl:w-vw-[213] xxl:gap-x-vw-[10] xxl:top-vw-[11] xxl:rounded-vw-[10] absolute top-[11px] flex w-[213px] items-center justify-between gap-x-[10px] transition-all">
        @include('component.header_sidebar')
    </div>
    <div class="header-tracking-search xxl:w-vw-[304] w-[304px] transition-all" x-data
        :class="(!$store.globalFunc.openSidebar) ? 'translate-x-[16rem]' : ''">
        <div x-data="searchTracking()"
            class="border-main-1 flex items-center justify-between gap-x-[0.2rem] rounded-full border-[1px] border-solid px-2.5 py-2">
            <input type="text" x-model="trackingCode"
                class="!ounline-none placeholder:text-main-1 text-main-1 flex-1 !border-none !text-[0.9rem] leading-normal shadow-none"
                placeholder="Theo dõi vận đơn của bạn">
            <button type="button" class="xxl:w-vw-[21] w-[21px]" @click="CheckTracking()">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none"
                    viewBox="0 0 21 21" fill="none">
                    <path
                        d="M3.36719 10.0613C2.01472 9.58013 1.33848 9.33943 1.137 8.97453C0.962397 8.65823 0.954227 8.27633 1.11515 7.95291C1.30085 7.57966 1.96619 7.31035 3.29686 6.77175L15.8395 1.69497C17.15 1.1645 17.8053 0.899272 18.2193 1.03526C18.5786 1.1533 18.8604 1.43511 18.9785 1.79443C19.1145 2.2084 18.8492 2.86368 18.3188 4.17424L13.242 16.7168C12.7034 18.0475 12.4341 18.7129 12.0608 18.8986C11.7374 19.0595 11.3555 19.0513 11.0392 18.8767C10.6743 18.6752 10.4336 17.999 9.95241 16.6465L8.47901 12.5057C8.38541 12.2426 8.33861 12.111 8.26211 12.0012C8.19441 11.9038 8.10991 11.8193 8.01251 11.7516C7.90267 11.6751 7.7711 11.6283 7.50798 11.5347L3.36719 10.0613Z"
                        class="stroke-main-1 fill-body/70" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
    <div class="header-info-right">
        <div class="xxl:gap-x-vw-[15] flex items-start justify-end gap-x-[15px]">
            <div class="time-clock">
                <p class="xxl:text-vw-[14] xxl:gap-x-vw-[5] mb-0 flex items-center gap-x-[5px] text-[14px]">
                    <span class="xxl:w-vw-[30] w-[30px]">
                        <img class="w-full" src="{{ assets('assets/images/icon/date-calendar.svg') }}" alt="Icon">
                    </span>
                    <span>{{ \Carbon\Carbon::now()->format('D, d - m - Y') }}</span>
                </p>
            </div>
            <div class="time-clock min-w-[140px]" x-data="clock()">
                <p class="xxl:text-vw-[14] xxl:gap-x-vw-[5] mb-0 flex items-center gap-x-[5px] text-[14px]">
                    <span class="xxl:w-vw-[30] w-[30px]">
                        <img class="w-full" src="{{ assets('assets/images/icon/time-calendar.svg') }}" alt="Icon">
                    </span>
                    <span id="time-clock" x-text="time">{{ \Carbon\Carbon::now()->format('H:i:s A') }}</span>
                </p>
            </div>
            <div class="notyfiations">
                <p class="relative mb-0">
                    <a href="{{ url('viewNotification') }}" class="relative block">
                        <span class="xxl:w-vw-[30] block w-[30px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/notif.svg') }}" alt="Icon">
                        </span>
                        <span
                            class="bg-main-1 xxl:w-vw-[14] xxl:h-vw-[14] absolute right-0 top-0 flex h-[14px] w-[14px] items-center justify-center rounded-full">
                            <i class="xxl:text-vw-[8] text-[8px] not-italic text-white">
                                {{ \NINACORE\Models\NewsModel::whereType('thong-bao')
                                        ->when(request()->userLogin()->hasAnyRole([MANAGER,SALE,OPS,KETOAN,CS]), function ($query) {
                                            $query->where('noibo', 1);
                                        })
                                        ->when(request()->userLogin()->hasRole(CTV), function ($query) {
                                            $query->where('khachhang', 1);
                                        })
                                        ->count() 
                                }}
                            </i>
                        </span>
                    </a>
                </p>
            </div>
            <div class="setting-account text-black">
                <div class="xxl:gap-x-vw-[6] flex items-center justify-between gap-x-[6px]">
                    <div class="info-account">
                        <p class="xxl:text-vw-[16] mb-0 text-right text-[16px] font-semibold capitalize">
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
                            <span class="xxl:text-vw-[14] inline-block text-[14px] !text-[#8C8C8C]">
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
