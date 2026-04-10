<div class="wrap-sender-create xxl:rounded-vw-[5] rounded-[5px] bg-white p-[.625rem] py-[1.25rem]" x-data="{ open: true }">
    <div class="title-step xxl:mb-vw-[15] mb-[15px] flex items-center justify-between" :class="{ '!mb-0': !open }">
        <h2 class="text-main-1 !mb-0 !font-medium">Yêu cầu xử lý</h2>
        <button type="button" class="xxl:w-vw-[30] xxl:h-vw-[30] flex h-[30px] w-[30px] items-center justify-center" @click="open=!open">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" width="100%" height="100%" viewBox="0 0 30 30" fill="none">
                <path opacity="0.1" d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="fill-main-1" />
                <path d="M11.6667 15H18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M15 11.6667V18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" :class="{ 'hidden': open }" stroke-linejoin="round" />
                <path d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="stroke-main-1" stroke-width="2" />
            </svg>
        </button>
    </div>
    <div class="body-step" x-show="open">
        <div class="order-info-sender grid grid-cols-3 gap-[0.75rem]">
            @if (request()->userLogin()->hasAnyRole([ADMIN, CS, SALE]))
                <div class="wrap-input-form wrap-block-step">
                    <p>Chọn đại lý (nếu có)</p>
                    @component('component.tom.selectTemplate', [
                        'name' => 'dichvu[id_daily]',
                        'id' => 'id_daily',
                        'required' => '',
                        'class' => 'w-full',
                        'placeholder' => 'Chọn Đại Lý',
                        'attr' => 'data-template="0"',
                        'options' => array_merge(
                            [['value' => '', 'text' => 'Chọn Đại Lý']],
                            array_map(function ($daily) {
                                return [
                                    'value' => $daily['id'],
                                    'text' => $daily['namevi'],
                                ];
                            }, $daily)),
                    ])
                    @endcomponent
                </div>
                <div class="wrap-input-form wrap-block-step">
                    <p>Hãng bay</p>
                    @component('component.tom.selectTemplate', [
                        'name' => 'dichvu[id_hangbay]',
                        'id' => 'id_hangbay',
                        'required' => '',
                        'class' => 'w-full',
                        'placeholder' => 'Chọn Hãng Bay',
                        'attr' => 'data-template="0"',
                        'options' => array_merge(
                            [['value' => '', 'text' => 'Chọn Hãng Bay']],
                            array_map(function ($hangbay) {
                                return [
                                    'value' => $hangbay['id'],
                                    'text' => $hangbay['namevi'],
                                ];
                            }, $hangbay)),
                    ])
                    @endcomponent
                </div>
                <div class="wrap-input-form wrap-block-step">
                    <p>Đối tác chung chuyển</p>
                    @component('component.tom.selectTemplate', [
                        'name' => 'dichvu[id_doitacchungchuyen]',
                        'id' => 'id_doitacchungchuyen',
                        'required' => '',
                        'class' => 'w-full',
                        'placeholder' => 'Chọn Đối Tác',
                        'attr' => 'data-template="0"',
                        'options' => array_merge(
                            [['value' => '', 'text' => 'Chọn Đối Tác']],
                            array_map(function ($doitacchungchuyen) {
                                return [
                                    'value' => $doitacchungchuyen['id'],
                                    'text' => $doitacchungchuyen['namevi'],
                                ];
                            }, $doitacchungchuyen)),
                    ])
                    @endcomponent
                </div>
            @endif
            <div class="wrap-input-form col-span-full flex items-start">
                <p class="!mb-0 mr-5 !leading-6">Tình trạng đơn:</p>
                <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-[1rem]">
                    @foreach ($dataDichvu->where('type', 'tinh-trang-don')->values()->toArray() as $k => $tinhtrangdon)
                        <div class="group-radio flex items-center gap-[.313rem]">
                            <input type="checkbox" name="dichvu[tinhtrangdon][]" id="delivery_term_{{ $tinhtrangdon['id'] }}" value="{{ $tinhtrangdon['id'] }}" class="h-[16px] w-[16px]" />
                            <label for="delivery_term_{{ $tinhtrangdon['id'] }}" class="mb-0 cursor-pointer select-none">{{ $tinhtrangdon['namevi'] }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
