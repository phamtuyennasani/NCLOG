{{-- @if (device() == 'mobile')
    @php
        $bottom = $val['mobile']['bottom'] ?? '';
        $left = !empty($val['mobile']['left']) ? $val['mobile']['left'] . 'px' : '';
        $right = !empty($val['mobile']['right']) ? $val['mobile']['right'] . 'px' : '';
    @endphp
@else
    @php
        $bottom = $val['destop']['bottom'] ?? '';
        $left = !empty($val['destop']['left']) ? $val['destop']['left'] . 'px' : '';
        $right = !empty($val['destop']['right']) ? $val['destop']['right'] . 'px' : '';
    @endphp
@endif

@php
    $background = $val['background'] ?? '';
    $backgroundText = $val['background-text'] ?? '';
    $color = $val['color'] ?? '';
    $location = !empty($left) ? 'left' : 'right';
    $destop = !empty($val['destop']['device']) && device() == 'destop' ? true : false;
    $mobile = !empty($val['mobile']['device']) && device() == 'mobile' ? true : false;
@endphp

@if (!empty($destop) || !empty($mobile))
    <div id="social" style="
    --background: #{{ $background }};
    --bottom: {{ $bottom }}px;
    --left: {{ $left }};
    --right: {{ $right }};">
        <a class="btn-frame text-decoration-none" href="gio-hang">
            <div class="pulsation"></div>
            <div class="pulsation"></div>
            <i><img onerror="this.src='assets/images/noimage.png';" src="assets/images/shopping-cart.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}" /></i>
            <span class="count-cart">{{ Cart::count() }}</span>
        </a>
        @foreach ($mxh as $mxh)
            <a class="btn-frame text-decoration-none" href="{{ $mxh['link'] }}">
                <div class="pulsation"></div>
                <div class="pulsation"></div>
                <i><img onerror="this.src='assets/images/noimage.png';" src="{{ upload('photo', $mxh['photo']) }}" alt="{{ $mxh['namevi'] }}" title="{{ $mxh['namevi'] }}" width="35" /></i>
            </a>
        @endforeach
    </div>
    @push('styles')
        <link href="assets/css/social.css" rel="stylesheet">
    @endpush
    @push('scripts')
        <script type="text/javascript">
            $('#social').show(500);
        </script>
    @endpush
@endif --}}


<div id="contact_btn"></div>
@push('styles')
    <link href="assets/css/social.css" rel="stylesheet">
    <link href="assets/contactus/contactus.css" rel="stylesheet">
@endpush
@push('scripts')
    <script src="assets/contactus/contactus.js"></script>
    <script>
        var arCuMessages = ["Xin chào!", "Bạn cần hỗ trợ ?"];
        var arCuPromptClosed = false;
        var arCuDelayFirst = 500;
        var _arCuTimeOut = null;
        var arCuDelayFirst = 2000;
        var arCuTypingTime = 2000;
        var arCuMessageTime = 4000;
        var arCuCloseLastMessage = false;
        var arCuLoop = false;

        function arCuShowMessage(index) {
            if (arCuPromptClosed) {
                return false;
            }
            if (typeof arCuMessages[index] !== 'undefined') {
                jQuery('#contact_btn').contactUs('showPromptTyping');
                _arCuTimeOut = setTimeout(function() {
                    if (arCuPromptClosed) {
                        return false;
                    }
                    jQuery('#contact_btn').contactUs('showPrompt', {
                        content: arCuMessages[index]
                    });
                    index++;
                    _arCuTimeOut = setTimeout(function() {
                        if (arCuPromptClosed) {
                            return false;
                        }
                        arCuShowMessage(index);
                    }, arCuMessageTime);
                }, arCuTypingTime);
            } else {
                if (arCuCloseLastMessage) {
                    jQuery('#contact_btn').contactUs('hidePrompt');
                }
                if (arCuLoop) {
                    arCuShowMessage(0);
                }
            }
        };

        function arCuShowMessages() {
            setTimeout(function() {
                clearTimeout(_arCuTimeOut);
                arCuShowMessage(0);
            }, arCuDelayFirst);
        }
        window.addEventListener('load', function() {
            $('#contact_btn').on('arcontactus.init', function() {
                $('#contact_btn').addClass('arcuAnimated').addClass('flipInY');
                setTimeout(function() {
                    $('#contact_btn').removeClass('flipInY');
                }, 1000);
                arCuShowMessages();
            });
            $('#contact_btn').contactUs({
                drag: false,
                //mode: 'callback',
                align: 'right',
                reCaptcha: false,
                menuSize: 'small',
                buttonSize: 'small',
                buttonText: false, //'contact<br/>us',
                iconsAnimationSpeed: 1000,
                menuHeaderText: 'LIÊN HỆ VỚI CHÚNG TÔI',
                itemsIconType: 'rounded',
                countdown: 0,
                showMenuHeader: true,
                showHeaderCloseBtn: true,
                headerCloseBtnColor: '#ffffff',
                headerCloseBtnBgColor: 'var(--maincolor)',
                promptPosition: 'side',
                theme: 'var(--maincolor)',
                items: [
                    @foreach ($mxh as $index => $supp)
                        @if ($index != 0)
                            ,
                        @endif {
                            title: '{{ $supp['name' . $lang] }}',
                            icon: '<img src="{{ assets_photo('photo', '50x50x2', $supp['photo'], 'thumbs') }}" alt="{{ $supp['name' . $lang] }}">',
                            href: '{{ $supp['link'] }}',
                            target: '_blank',
                        }
                    @endforeach
                ]
            });
        });
    </script>
@endpush
