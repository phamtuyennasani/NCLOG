@extends('layout')
@section('content')
    <div class="wraper-create-order w-full" x-data="PaymentOrder()">
        <form action="" id="update_payment" @submit.prevent="submitForm('update_payment')" enctype="multipart/form-data">
            <input type="hidden" name="id" value="{{ $item->id }}">
            <input type="hidden" name="payment" x-model="JSON.stringify(payment)">
            @include('vieworder.component.header', ['item' => $item])
            <div class="body-detail grid grid-cols-3">
                <div class="col-span-2 space-y-[.9375rem]">
                    <div class="{{ request()->userLogin()->hasRole(KETOAN)? 'hidden': '' }}">
                        @include('vieworder.component.cuocban', [
                            'item' => $item,
                            'phuphimua' => $phuphimua,
                            'loaichiho' => $loaichiho,
                            'trangthaichiho' => $trangthaichiho,
                            'disabledCuocBan' => $disabledCuocBan,
                        ])
                    </div>
                    <div class="{{ request()->userLogin()->hasRole(SALE)? 'hidden': '' }}">
                        @include('vieworder.component.cuocvon', [
                            'item' => $item,
                            'phuphimua' => $phuphimua,
                            'loaichiho' => $loaichiho,
                            'trangthaichiho' => $trangthaichiho,
                            'disabledCuocVon' => $disabledCuocVon,
                        ])
                    </div>
                    <div class="{{ !request()->userLogin()->hasAnyRole([KETOAN, MANAGER, ADMIN])? 'hidden': '' }}">
                        @include('vieworder.component.cuocvoncongty', [
                            'item' => $item,
                            'phuphimua' => $phuphimua,
                            'loaichiho' => $loaichiho,
                            'trangthaichiho' => $trangthaichiho,
                            'disabledCuocVon' => $disabledCuocVon,
                        ])
                    </div>
                </div>
                <div class="space-y-[.9375rem]">
                    <div class="sticky top-0 space-y-[.9375rem]">
                        <div class="w-full space-y-[.9375rem]">
                            <div class="detail-box {{ request()->userLogin()->hasRole(SALE)? 'hidden': '' }}">
                                <div class="title-box-detail !mb-0 flex items-center justify-between">
                                    <h3>Cước bán Sale báo</h3>
                                    <button type="button" class="!p-0">
                                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.1" d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="fill-main-1" />
                                            <path d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="stroke-main-1" stroke-width="2" />
                                            <path
                                                d="M15.4 18.3L19.9 12.3C19.9557 12.2257 19.9896 12.1374 19.998 12.0449C20.0063 11.9524 19.9887 11.8594 19.9472 11.7764C19.9057 11.6933 19.8419 11.6235 19.7629 11.5747C19.6839 11.5259 19.5929 11.5 19.5 11.5H10.5C10.4077 11.5003 10.3172 11.5261 10.2387 11.5747C10.1601 11.6232 10.0965 11.6925 10.055 11.775C10.0178 11.8549 10.0023 11.9432 10.0102 12.0311C10.0181 12.1189 10.0491 12.203 10.1 12.275L14.6 18.275C14.6466 18.3371 14.707 18.3875 14.7764 18.4222C14.8458 18.4569 14.9224 18.475 15 18.475C15.0776 18.475 15.1542 18.4569 15.2236 18.4222C15.293 18.3875 15.3534 18.3371 15.4 18.275V18.3Z"
                                                class="fill-main-1" />
                                        </svg>

                                    </button>
                                </div>
                                <hr class="!my-[.625rem]">
                                <div class="box-cuoc-sale-bao">
                                    @include('vieworder.component.cuocsalebao', [
                                        'item' => $item,
                                        'disabledCuocBan' => $disabledCuocBan,
                                    ])
                                </div>
                            </div>
                            @if (request()->userLogin()->hasRole(SALE))
                                <div class="detail-box !bg-main-2/30" x-data="{ openDetail: false }">
                                    @include('vieworder.component.thongtindoitac', ['item' => $item])
                                </div>
                                <div class="detail-box">
                                    <div class="title-box-detail flex items-center justify-between">
                                        <h3>Trạng thái đơn hàng</h3>
                                        @if (request()->userLogin()->hasAnyRole([ADMIN, CS, MANAGER]))
                                            <a href="{{ url('order.tracking', ['id' => $item->id]) }}">
                                                <button type="button">
                                                    <svg width="100%" height="100%" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.1" d="M1 11C1 2.765 2.765 1 11 1C19.235 1 21 2.765 21 11C21 19.235 19.235 21 11 21C2.765 21 1 19.235 1 11Z" class="fill-main-1" />
                                                        <path d="M1 11C1 2.765 2.765 1 11 1C19.235 1 21 2.765 21 11C21 19.235 19.235 21 11 21C2.765 21 1 19.235 1 11Z" class="stroke-main-1" stroke-width="2" />
                                                        <path
                                                            d="M14.6436 8.18345L9.35497 13.4728C8.8827 13.9495 7.47033 14.1678 7.14954 13.8515C6.82875 13.5351 7.05598 12.1226 7.52825 11.6458L12.8168 6.35649C13.061 6.12389 13.3865 5.99599 13.7237 6.0001C14.0609 6.00421 14.3831 6.14001 14.6216 6.3785C14.86 6.61698 14.9958 6.93926 14.9999 7.2765C15.004 7.61374 14.8761 7.93922 14.6436 8.18345Z"
                                                            class="stroke-main-1" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M7 16H13.6667" class="stroke-main-1" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </button>
                                            </a>
                                        @endif
                                    </div>
                                    <div class="body-trangthai">
                                        <div class="header-body-trangthai flex items-end justify-between">
                                            <div class="xxl:gap-x-vw-[14] flex items-center gap-x-[14px]">
                                                <span class="xxl:w-vw-[50] xxl:h-vw-[50] xxl:rounded-vw-[10] inline-flex h-[50px] w-[50px] rounded-[10px]">
                                                    <svg width="100%" height="100%" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                                        <rect width="50" height="50" rx="10" fill="#A2F0DD" />
                                                        <rect x="9" y="9" width="32" height="32" fill="url(#pattern0_3130_37605)" />
                                                        <defs>
                                                            <pattern id="pattern0_3130_37605" patternContentUnits="objectBoundingBox" width="1" height="1">
                                                                <use xlink:href="#image0_3130_37605" transform="scale(0.00195312)" />
                                                            </pattern>
                                                            <image id="image0_3130_37605" width="512" height="512" preserveAspectRatio="none"
                                                                xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAgAAAAIACAYAAAD0eNT6AAAACXBIWXMAAA7DAAAOwwHHb6hkAAAAGXRFWHRTb2Z0d2FyZQB3d3cuaW5rc2NhcGUub3Jnm+48GgAAHYxJREFUeJzt3Wms7OddH/DvY1/vduLEjnc7thMlIQSS2IY4tuP1er9eKLWqShRoSxxatUKVUE1RqbpQkajwhlJaF2iFVPEiXV4AIY59AwSTgJTFQTQgQRMnkNWJQ+LsxPavL+Zc5txz7zn3LDPzzPz/n490XlgzZ+br5dzz9TzP83tagB2pqncm+UqSg0ne1Vr7ROdIAMC8VdX763AfraqHq+qBqjqzdz4AYA6OUgDWe7aqPlBVb62q/VV1Yu+8AMAMHKMAbPTVqnqsqh6qqiurqvXODwDswg4LwEafraq3V9WDVXVh778XYLz83wjsUFW9P8lVM3q5j2WymfBgkkdaa1+Z0esCbEkBgB2acQFY79kkf5RpIfjd1tqzc3gfAAUAdmqOBWCjp5P8diZl4LHW2pMLeE9gJBQA2KEFFoCN1i8XvLu19sUOGYCBUABghzoWgPWeS/LhTAvB4621b/WNBKwSBQB2aEkKwEZfT/K+TAvBh1pr1TcSsMwUANihJS0AGz2V5D2ZlIF3ttb+snMeYMkoALBDK1IANlq/f+DR1tqXO+cBOlMAYIdWtACst/G44Xtaa9/uGwlYtON6BwAWbl+SK5M8lOSxJD/ZNw7QgwIA3NM7ALB4CgBwRVVd1DsEsFgKANDiUwAYHQUASJJ7ewcAFksBAJLkpqo6o3cIYHEUACBJTkpye+8QwOIoAMAh9gHAiCgAwCEHqmpf7xDAYigAwCEvTnJN7xDAYigAwHpOA8BIKADAevf3DgAshgIArPeyqvqO3iGA+VMAgI0sA8AIKADARgoAjIACAGx0dVWd1zsEMF8KALDRcUnu6h0CmC8FADgaUwFh4BQA4Ghuq6pTe4cA5kcBAI7m1CQ39w4BzI8CAGzGaQAYMAUA2My9VeXPCBgoP9zAZs5N8j29QwDzoQAAW3EaAAZKAQC2cl/vAMB8KADAVl5TVS/vHQKYPQUAOJYDvQMAs6cAAMdiHwAMkAIAHMv1VfWi3iGA2VIAgGPZl+TO3iGA2VIAgO0wFRAGRgEAtuPOqjqxdwhgdhQAYDtekOSG3iGA2VEAgO1yGgAGRAEAtuu+qmq9QwCzoQAA23VJku/uHQKYDQUA2Al3A8BAKADATtgHAAOhAAA7cWVVXdQ7BLB3CgCwEy0uB4JBUACAnTIVEAZAAQB26uaqOqN3CGBvFABgp05KclvvEMDeKADAbjgNACtOAQB240BV7esdAtg9BQDYjbOSvLF3CGD3FABgt5wGgBWmAAC7dX/vAMDuKQDAbr28ql7VOwSwOwoAsBeWAWBFKQDAXjgOCCtKAQD24pqqOrd3CGDnFABgL45LclfvEMDOKQDAXlkGgBWkAAB7dXtVndo7BLAzCgCwV6cmual3CGBnFABgFhwHhBWjAACzcE9Vtd4hgO1TAIBZOD/J9/QOAWyfAgDMitMAsEIUAGBW7AOAFaIAALPy3VV1We8QwPYoAMAs+RQAVoQCAMySfQCwIhQAYJaur6oX9Q4BHJsCAMzSCUnu6B0CODYFAJg1ywCwAhQAYNbuqqoTe4cAtqYAALP2wiTX9w4BbE0BAObBMgAsOQUAmIf7egcAtqYAAPPw0qr67t4hgM0pAMC8mAoIS0wBAOZFAYAlpgAA83JVVV3UOwRwdAoAMC8tyd29QwBHpwAA8+Q4ICwpBQCYp/1VdUbvEMCRFABgnk5KcmvvEMCRFABg3iwDwBJSAIB5u6eqju8dAjicAgDM21lJ3tg7BHA4BQBYBEOBYMkoAMAifF/vAMDhFABgEV5eVa/sHQKYUgCARbEMAEtEAQAWxXFAWCIKALAo11TV2b1DABMKALAox8flQLA0FABgkewDgCWhAACLdHtVndw7BKAAAIt1WpKbe4cAFABg8ZwGgCWgAACLdm9Vtd4hYOwUAGDRLkhyVe8QMHYKANCDZQDoTAEAenAcEDpTAIAeXltVl/UOAWOmAAC9HOgdAMZMAQB6sQwAHe3b6sGqeijJM0kOttb+fDGRgJG4oape2Fr7cu8gMEbH+gTgpiS/mOTPqurTVfX2qnqwqi5YQDZg2E5IcmfvEDBWO1kCOD/JA0keTvKpqvpIVb21qvab7Q3skuOA0MmWSwDH8Oq1r4eSfKOq3pvk4NrXE62152eQDxi2u6vqxNbaX/cOAmOzlwKw3ilJ9q99Jcnnq+p3MykD72qtfWJG7wMMywuTvCnJu3sHgbGZ1ymAl2S6XPDxqvpoVT1cVQ9U1Zlzek9gNVkGgA62vJCjqh5JcvuM3/O5JB/OdLng93z8xyqpqvfHLPtZ+kRr7dLeIWBseswBOD7JlZnsHXgsyRer6rGqeqiqrnRLGIzOS6vqu3qHgLGZ1R6AvTgth+8f+GxVPZ7JpwPvaK19qlsyYFHuTfLHvUPAmCzjJMDzMt0/8MkN+wfO6JwNmA9TAWHBlrEAbHR5kgeTvD3J56rq0ar651V1UedcwOxcVVXn9w4BY7IKBWC9U5LcmuRtSX6mcxZgdo6L0wCwUKtWANZ7oKpe0jsEMDMKACzQKheAk5L8QO8QwMzcWlWn9w4BY7HKBSBJHnRsEAbjpExPAwFztuoF4FWZjBEFhsFpAFiQVS8AyeSEADAMB6rq+N4hYAyGUAD+ts2AMBgvSXJ17xAwBkMoACcl+Xu9QwAz4zQALMAQCkBiMyAMyX29A8AYDKUAvDLJ9b1DADPxqqp6Re8QMHRDKQCJzYAwJE4DwJwNqQDYDAjDYR8AzNmQCsCJSX6wdwhgJq6tqrN7h4AhG1IBSJJ/ZDMgDMLxSe7qHQKGbGgF4GVJbugdApgJ+wBgjoZWAJLkLb0DADNxe1Wd3DsEDNUQC8DfqqpzeocA9uz0JDf1DgFDNcQCYDMgDIfTADAnQywASfKjNgPCINznZxnmY6gF4GVJbuwdAtizC5Jc0TsEDNFQC0BiMyAMhdMAMAdDLgDfZzMgDIICAHMw5AJwYpIf6h0C2LPXVdWlvUPA0Ay5ACTJW6pq6H+PMAYHegeAoRn6L8eXxTliGALLADBjQy8AiWuCYQhurKoze4eAIRlDAbjfZkBYeSckub13CBiSMRSAE5P8cO8QwJ6ZCggzNIYCkNgMCENwd1Wd0DsEDMVYfilenuTm3iGAPTkzyXW9Q8BQjKUAJDYDwhA4DQAzMqYCcH9Vnd87BLAn9/cOAEMxpgJwQkwGhFV3aVW9pncIGIIxFYAkebPNgLDyLAPADIztl+HlSW7pHQLYE8cBYQbGVgASmwFh1X2v/Tywd2MsAPdX1QW9QwC7dlxcDgR7NsYCsC82A8KqswwAezTGApDYDAirbn9VndY7BKyysf4SvCzJ/t4hgF07JX6GYU/GWgASmwFh1TkOCHsw5gJwn82AsNIOVNXxvUPAqhpzAdgX1wTDKjsnyRt6h4BVNeYCkCQ/YjMgrDSnAWCXxv7L77Ikt/YOAeyafQCwS2MvAInNgLDKXl1Vr+gdAlaRApDcazMgrDTLALALCsBkM+Df7x0C2DUFAHZBAZh40HEiWFnXVdXZvUPAqlEAJi6JzYCwqo5PcmfvELBqFIApmwFhdTkNADukAEzdU1UX9g4B7ModVXVy7xCwShSAKZsBYXWdnuTG3iFglSgAh7MZEFaX0wCwAwrA4S5OclvvEMCu3FdVrXcIWBUKwJFsBoTVdGGS1/cOAatCATjSAZsBYWU5DQDbpAAcaV+Sf9A7BLArCgBskwJwdG+2GRBW0uur6tLeIWAVKABHd3GS23uHAHbl7t4BYBUoAJt7S+8AwK44DgjboABs7u6quqR3CGDHbq6qM3uHgGWnAGzu+CS/VlX/pKpe1TsMsG0nxOVecEwKwNauTfIfk/xpVX2mqt5eVQ9W1UW9gwFbchoAjmFf7wAr5LwkD6x9pao+luTg2te7WmvPdMwGHO6uqtrXWnu2dxBYVj4B2L3LM5ka+PYkT1fVB6rqrVW1v6pO6JwNxu7FSa7rHQKWmQIwG/uSXJnkoSSPJfliVT1WVQ9V1ZV9o8FoWQaALSgA83F6kv1J3prkA1X16bX9Az9YVWd1zgZjcV/vALDMFIDFOD+TvQO/muSpDcsFJ3fOBkN1eVV9Z+8QsKwUgMU7LlssF1SVfycwO5YBYBN+2fR3StYtFyT53Lrjhpd2TQarz1RA2IRjgMvn7Gx+3PBga+2vOmaDVfOGqjqvtfbZ3kFg2fgEYPmtP274+Q37B07qnA2W3XFJDvQOActIAVgtx2fr/QOtbzxYSpYB4CgsAay2UzPZP7B/7a+fqqr3ZLJc8Ehr7S+6JYPlcWtVndpa+3rvILBMfAIwLOdksnfg4SSfqKqPVtXDVfWA29EYsUMbbYF1FIBhW79/4Asb9g+c2DkbLJJlANhgyzXjqnokye0LysJifS3JH2R6wuBDrbXqG2k1VNX7k1zVOwc78lSS81trz/cOAsvCHoDxOi2H7x/4bFU9nkkZeEdr7VPdksHsnZPkDZmUXiCWAJg6dN3xw0k+uWH/wAs6Z4NZsAwA6ygAbMZ1xwyNscCwjj0A7MZXk/xhptMJP9g5z0LZA7DSXtFa+/PeIWAZ+ASA3XDdMavKVEBYowAwC647ZlVYBoA1lgCYt28keW+mxw2fWPWjWJYAVtpzSc5trT3dOwj05hgg83ZoCtuh44ZfqKrfyaQMPNpa+3ivYIzS8UnuTPI/egeB3iwBsGiHrjt+OMmTG44bvqhzNsbBcUCIJQCWy3NJPpzpcsHjrbVv9Y10JEsAK++rSc5exv+2YJF8AsAycd0xi3B6kht7h4De7AFgmbnumHm5J8m7eoeAniwBsMo+lulywaOttS8v4k0tAQzCp5Jc7AIsxswSAKtsq3HFrjtmKxcmeV3vENCTAsBQ2D/AThkKxKgpAAzVoeuO35rkA0kOjSt+sKou7BuNJaEAMGo2ATIWh647fiBJqmr9/oF3tdae6ZiNPl5fVRe31v6ydxDowScAjJXrjmkxFIgRUwBg8knYpvsH+kZjzhQARssSABzp0HXH+5Okqj6TyVLBbyT57Y65mL2bquqM1tpXegeBRTMHAHbm+UxGFlsmGI4HWmv/q3cIWDRLALAzx8Uv/6FxGoBRUgCAsbu7qiyHMjoKADB2L05ybe8QsGgKAIDTAIyQAgCQ3N87ACyaAgCQvKyqXt07BCySAgAw4TQAo6IAAEzYB8CoKAAAE1dX1Xm9Q8CiKAAAE8cluat3CFgUBQBgyj4ARkMBAJi6rapO7R0CFkEBAJg6JcktvUPAIigAAIdzGoBRUAAADndvVfmzkcHzHznA4c5N8j29Q8C8KQAAR3IagMFTAACOpAAweAoAwJFeU1Uv7x0C5kkBADi6A70DwDwpAABHZxmAQVMAAI7u+qo6q3cImBcFAODojk9yR+8QMC8KAMDmTAVksBQAgM3dWVUn9g4B86AAAGzuBUlu6B0C5kEBANia0wAMkgIAsLV7q6r1DgGzpgAAbO2SJK/tHQJm7VgF4KNJnl1EEIAlZhmAwTnmx1pVdVqSNybZv/Z1xXa+D2BAPthau6p3CJilHf8ir6pzk1yfSRm4K8lFsw4FsGQqySWttU/2DgKzsuf/k6+qyzP9dOD2TI7NAAzNP26t/efeIWBWZvpRflWdlOSaTAvBlZmM0wRYdc8kOZjksSQHW2v/r3Me2JO5ruVX1elJrs7hhQBgCD6T5PczKQW/2Vr7dOc8sCML3cxXVecnuS6TMnAgyQWLfH+AOfqTJL+RSSH4/dbaNzvngS113c2/tn/gnkzKwHVJTu6ZB2BGvpHkvZmUgYNJnmitPd83EhxuaY7zVdUpSa7NdLng9TGoCBiGLyT5nUzKwKOttY/3jQNLVAA2qqqzk9yUSRm4LcmlXQMBzM7HMv104GBr7a8652GElrYAbLThuOEtSV7cNxHATDyX5MOZFoLHW2vf6huJMViZArBeVR2f5HWZFoI3JTmpayiA2fh6kvdlWgg+1FqrvpEYopUsAButjSu+IZMycGuS1/RNBDAzn8na7IFMlgs+0zkPAzGIArBRVZ2TaSG4I5PbvACGYP3+gUdba1/unIcVNcgCsNGG/QO3JXlh30QAM7Fx/8B7Wmvf7huJVTGKArDeUfYPXJ/kxK6hAGbjq0n+MNPlgg92zsMSG10B2Ogo1x0bVwwMxWeTPJ5JIXhHa+1TnfOwREZfADaqqvMyOVWwP8ndSS7smwhgZtbvH3iktfaVznnoSAE4hg37B+5IckbfRAAz8WySP0rym5ncYWBc8cgoADtQVfsyud3wQIwrBobl6SS/nbUrj1trT3bOw5wpAHuwYVzxrUku65sIYGbWLxe8u7X2xc55mDEFYIaMKwYGyrjiAVIA5sS4YmDAjCseAAVgQarq1CTXZFoIroh//sAwPJXkPZmeLviLznnYBr+AOtkwrvjOJBf3TQQwM+v3DzzWWvtS5zwchQKwJIwrBgZq4/6B32ut/XXfSCQKwFI6yv6BG5Kc0DUUwGx8LckfxP6B7hSAFVBVp2cyf8C4YmBojCvuRAFYQRvGFR9IckHfRAAzs37/wLtaa890zjNYCsAAGFcMDNShccWuO54DBWBgquqUJNdmWgiMKwaGYv11x7/RWvuTznlWmgIwcBvGFd+W5NKugQBmx7jiPVAARmbDcsH+JC/qmwhgJp5P8kSmheD3W2vf7BtpuSkAI2ZcMTBg30jy3kwLgeuON1AA+BvGFQMD9vkkv5vp6YJP9I3Tnz/c2ZRxxcCAjX5csQLAthlXDAzUKMcVKwDsSlXtS/LaGFcMDM8oxhUrAMyEccXAgH0uye9lUgZ+q7X2yc55ZkIBYC6q6vwk18W4YmB4BjGuWAFgIdb2D9yTSRm4LsnJfRMBzMTKjitWAFg444qBAVs/rvhga+2DnfNsSgGgu6p6SZJbMikDtya5pG8igJl5MpMy8OuZHDf8Vuc8f0MBYOlU1SsyKQL7M7nHwHFDYAieSfKOJP87k8uMuh41VABYasYVAwP1uST/JckvtNa+0COAAsBKWTtueGOmywWv7hoIYG++keS/J/m3rbXPLfKNFQBWmnHFwEB8LcnPJnlba+0bi3hDBYBBqarvyvTTgeuTnNY3EcCOfCLJg621R+f9RgoAg2VcMbCiKskvJflnrbWvz+tNFABGo6pelMmpgkMnDF7eNxHAlj6S5O+01j4yjxdXABitqro00zJwS5KzugYCONKXkzzQWnts1i+sAMCaqvrOTEYV749xxcDyeDbJj7XWfnGWL6oAwFGsjSt+U6b7B14b44qBvn6itfa2Wb2YAgDbUFVnZ7J/YH+S25Jc2jUQMFY/3lr7uVm8kAIAu7B2u+H+dV8v6psIGIlK8qOttf+61xdSAGCPjCsGFuz5JHe31h7Zy4soADBjVXVqkmsyLQRXxM8aMFtfTHJVa+3J3b6AP5RgzowrBubkw0mu3e2wIAUAFmzD/oHb4rpjYPd+rrX247v5RgUAOjrK/gHjioGdeD7Jda21P9jpNyoAsETWrju+OtNCcGXfRMAK+OMkV7bWvr2Tb1IAYIlV1Uszvd3w5iQv6ZsIWFI7ng+gAMAK2bB/4I4kZ/RNBCyJp5Nc3lp7ZrvfoADAilp33fE9mdxh8PoYVwxj9q9aa/9uu09WAGAg1sYV35zpDYeXdg0ELNqXklzWWvvSdp6sAMBAbVguuCXJi/smAhbgx1prP7+dJyoAMALGFcNo/GmS72yt1bGeqADACBlXDIN2XWvtvcd6kh94IFV1XqZl4NYkF/RNBOzBL7fW3nysJykAwBE27B+4NcmZfRMBO/CZJBceaxlAAQC2dJT9A9cnObFrKOBYrmitPbHVExQAYEeq6rQkb4z9A7DMfqq19tNbPcEPLbAnVXVxprMHbklyTt9EQJJ3t9b2b/UEBQCYqQ37B25P8oK+iWCUnm6tnb3VExQAYG7WjSs+VAhuTLKvZyYYkZe21v5iswcVAGBhquqsTMYVHyoEl/dNBIN2X2vt1zd7UBMHFqa19nSS/7n2ZVwxzNeWBdsnAMBSqKrjMrnR8FAhuC7JyV1DwWr7mdbaT272oAIALKWqOiXJtZkWAtcdw878t9baP9zsQQUAWAlVdW4mywSHjhxe1DcRLL3fbK3ds9mDCgCwkowrhmN6tLV2+2YPKgDAyjOuGI7qna21uzZ7UAEABqeqzshk5sCh5YLv6BoI+nhHa+3AZg8qAMDgVdVFmX46sD/JuX0TwUL8emvtvs0eVACA0TGumJFwCgBgM0cZV3xDkhO6hoLZ+DettX+92YMKAMA6VXV6kqszLQRX9k0Eu/bm1tovb/agAgCwhaq6LNOjhjcnOatvIti2O1trj2z2oAIAsE3GFbNiLmqtfWqzBxUAgF0yrpgl9snW2sVbPUEBAJiRqjo7yU2ZlIHbklzaNRBj9n9aa9+/1RMUAIA5qapXZvrpwE1JXtg3ESPyE621t231BAUAYAGOMq74TUlO6hqKIXtda+2PtnqCAgDQQVWdmuSaTAvBFfFnMrPxsdbay471pH2LSALA4VprX09ycO0rVXVOJkOI9ie5M8mWG7hgC2/fzpO0TYAlVFWvyfQyoxuSnNY3ESvke1tr7z/WkxQAgCVnXDE78ERr7YrtPFEBAFgxxhWzhR9urf3qdp6oAACsuKo6L5NTBfuTHEhyQd9EdPJUkpe21r65nScrAAADsjau+NBxw1szmVR4StdQLMpPtdZ+ertPVgAABmxt/8DVmXwyYFzxcH06yStaa1/b7jcoAAAjsmFc8a1JLuubiBnZ9tr/IQoAwIhV1eWZbia8JcmL+yZiFz6c5MrW2vM7+SYFAIAkfzOu+KpM5w+8McmJXUNxLN9Ocu12zv1vpAAAcFTGFa+Ef9la+/e7+Ub/IgHYlg3jiu9IcknfRKP3viTXt9ae2803KwAA7EpVvTrT5YIbk5zeNdC4fD7JG1prT+72BRQAAPbsKNcdXx/7B+blm0luaa29by8vogAAMHNVdVommwjtH5itSvIDrbVf2+sL+ZcBwNxV1SU5/LjhOX0TraRK8k9ba/9pFi+mAACwcBvmD9yR5Iy+iZbec0ne0lr7lVm9oAIAQFdVdXImdxasXy4wrnjq2SQ/NIuP/ddTAABYKlV1RianCg7dX3B510B9fSHJ322tHZz1CysAACy1EY8r/lCS72+tfXweL64AALAy1o4bXplpIbgmyUldQ83ec0l+Psm/aK19a15vogAAsLKq6pQcuX9glX+3fSTJj7TW/nDeb7TK/5AA4DBVdW6mZWB/kov6Jtq2LyX5D0l+trX214t4QwUAgMHasH/g1iRn9k10hK8l+YUkb2ut/dUi31gBAGAUqmpfkjdken/BG5Ls6xTnySS/nOSXWmuf7xFAAQBglNaOG96U6ScE3zHnt/xKkkeS/EqSx1prz8/5/bakAABAkqq6KJMi8KYk35tJITh+Dy/57SR/kuTdSX4ryeOLWt/fDgUAAI5i7ROCqzIpAhetfV2S6bXHJyY5LZMNfJ/N5Irep5L8WZInkvzfeR7jAwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAFqpV1Ud7hwAAFqtVVfUOAQAs1nG9AwAAi6cAAMAIKQAAMEIKAACMkAIAACOkAADACCkAADBCCgAAjJACAAAjpAAAwAgpAAAwQgoAAIyQAgAAI6QAAMAIKQAAMEIKAACMkAIAACOkAADACCkAADBCCgAAjJACAAAjpAAAwAgpAAAwQgoAAIyQAgAAI6QAAMAIKQAAMEIKAACMkAIAACOkAADACCkAADBCCgAAjJACAAAjpAAAwAgpAAAwQgoAAIyQAgAAI6QAAMAIKQAAMEIKAACMkAIAACOkAADACCkAADBCCgAAjJACAAAjpAAAwAgpAAAwQgoAAIyQAgAAI6QAAMAIKQAAMEIKAACM0P8HINM7Exr1bOsAAAAASUVORK5CYII=" />
                                                        </defs>
                                                    </svg>

                                                </span>
                                                <div>
                                                    <p class="xxl:text-vw-[14] !mb-[0.2rem] text-[14px] font-bold uppercase leading-[1.25rem]">
                                                        {{ $item->history->first()->trangthai }}</p>
                                                    <p class="xxl:text-vw-[14] mb-0 text-[14px] font-normal leading-[1.25rem]">
                                                        {{ $item->history->first()->diadiem }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="body-phanquyen body-cannang mt-[1.25rem]">
                                            @include('vieworder.component.orderaction', ['item' => $item])
                                        </div>
                                        <div class="body-phanquyen body-cannang mt-[1.25rem]">
                                            @include('vieworder.component.paymentstatus', ['item' => $item])
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (!request()->userLogin()->hasRole(SALE))
                                <div class="detail-box">
                                    <div class="title-box-detail flex items-center justify-between">
                                        <h3>Trạng thái thanh toán</h3>
                                    </div>
                                    <div class="body-phanquyen body-cannang !mb-0 mt-[1.25rem] space-y-[0.625rem]">
                                        @include('vieworder.component.paymentstatus', ['item' => $item])
                                        @include('vieworder.component.updatethanhtoan', [
                                            'item' => $item,
                                            'disabledCuocBan' => $disabledCuocBan,
                                            'disabledCuocVon' => $disabledCuocVon,
                                            'trangthaithanhtoan_ncc' => $trangthaithanhtoan_ncc,
                                            'trangthaithanhtoan_khachhang' => $trangthaithanhtoan_khachhang,
                                        ])
                                    </div>
                                </div>
                            @endif
                            <div class="detail-box">
                                <div class="body-phanquyen body-cannang ">
                                    @include('vieworder.component.kiemhang', ['item' => $item])
                                </div>
                            </div>
                        </div>
                        <div class="detail-box detail-box-action-btn w-full">
                            @if ($item->congnos->isNotEmpty())
                                <p class="mb-2 w-full text-right !text-[0.8rem] !font-normal italic !text-red-700">
                                    <strong>Lưu ý:</strong> Đơn hàng đã được thêm vào công nợ
                                </p>
                            @endif
                            <div class="flex items-center justify-end gap-x-[0.313rem]">
                                <a class="cus-btn btn-out !bg-alert/90 !border-alert/90 hover:!bg-alert hover:!border-alert" href="{{ url('order.view', ['id' => $item->id]) }}">Thoát</a>
                                @if ($item->payment_success == 0)
                                    <button type="button" @click="ChotGiaBan()" class="cus-btn btn-out !text-alert flex items-center gap-x-[.375rem] !border-[#FFF100] !bg-[#FFF100]">
                                        <span>
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M5.83301 8.35733C6.22586 8.33333 6.71017 8.33333 7.33301 8.33333H12.6663C13.2892 8.33333 13.7735 8.33333 14.1663 8.35733M5.83301 8.35733C5.34274 8.38725 4.99492 8.45458 4.69803 8.60583C4.22762 8.8455 3.84517 9.22792 3.60549 9.69833C3.33301 10.2332 3.33301 10.9332 3.33301 12.3333V13.5C3.33301 14.9002 3.33301 15.6002 3.60549 16.135C3.84517 16.6054 4.22762 16.9878 4.69803 17.2275C5.23281 17.5 5.93287 17.5 7.33301 17.5H12.6663C14.0665 17.5 14.7665 17.5 15.3013 17.2275C15.7718 16.9878 16.1542 16.6054 16.3938 16.135C16.6663 15.6002 16.6663 14.9002 16.6663 13.5V12.3333C16.6663 10.9332 16.6663 10.2332 16.3938 9.69833C16.1542 9.22792 15.7718 8.8455 15.3013 8.60583C15.0044 8.45458 14.6566 8.38725 14.1663 8.35733M5.83301 8.35733V6.66667C5.83301 4.36548 7.69849 2.5 9.99967 2.5C12.3008 2.5 14.1663 4.36548 14.1663 6.66667V8.35733"
                                                    stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>

                                        </span>
                                        Chốt cập nhật giá bán
                                    </button>
                                @endif
                                <button
                                    class="{{ request()->userLogin()->hasRole(KETOAN) &&$disabledCuocVon &&$disabledCuocBan? 'hidden': '' }} {{ request()->userLogin()->hasRole(SALE) && $disabledCuocBan? 'hidden': '' }} cus-btn btn-out !bg-main-1 !border-main-1 hover:!bg-update hover:!border-update">
                                    Cập nhật trị giá
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@push('scripts')
    <script>
        function PaymentOrder() {
            return {
                payment: @json($payment),
                loaichiho: @json($loaichiho ?? '{}'),
                phuphimua: @json($phuphimua ?? '{}'),
                phuphiban: @json($phuphiban ?? '{}'),
                loaichihhkh: @json($loaichihhkh ?? '{}'),
                re_weight: '{{ $item->re_weight ?: 0 }}',
                init() {
                    this.$watch('payment.cuocvon', (value) => {
                        this.UpdateCuocVon();
                    });
                    this.$watch('payment.cuocvon.ppxd', (value) => {
                        this.cuocvoncongty.ppxd = value;
                    });
                    this.$watch('payment.cuocban', (value) => {
                        this.UpdateCuocBan();
                    });
                    this.$watch('payment.cuocvoncongty', (value) => {
                        this.UpdateCuocVonCongTy();
                    });
                    this.payment.cuocban.don_gia = this.formatVND(this.payment.cuocban.don_gia.toString());
                    this.payment.cuocvon.don_gia = this.formatVND(this.payment.cuocvon.don_gia.toString());
                    this.payment.cuocvoncongty.don_gia = this.formatVND(this.payment.cuocvoncongty.don_gia.toString());
                    for (let chi_phi of this.cuocban.chi_phi_khac) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocvon.chi_phi_khac) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocvon.phi_chi_ho) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocvoncongty.chi_phi_khac) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                    for (let chi_phi of this.cuocban.hh_khach_hang) {
                        chi_phi.so_tien = this.formatVND(chi_phi.so_tien.toString());
                    }
                },
                get cuocvon() {
                    return this.payment.cuocvon;
                },
                get cuocvoncongty() {
                    return this.payment.cuocvoncongty;
                },
                get cuocban() {
                    return this.payment.cuocban;
                },
                loai_chi_ho(index) {
                    return this.loaichiho.find(x => x.id == index)?.namevi || '';
                },
                loai_chi_hhkh(index) {
                    return this.loaichihhkh.find(x => x.id == index)?.namevi || '';
                },
                phu_phi_mua(index) {
                    return this.phuphimua.find(x => x.id == index)?.namevi || '';
                },
                phu_phi_ban(index) {
                    return this.phuphiban.find(x => x.id == index)?.namevi || '';
                },
                UpdateCuocVonCongTy() {
                    const don_gia = this.formatNumber(this.cuocvoncongty.don_gia) || 0;
                    const vat = this.cuocvoncongty.vat ?? 0;
                    const ppxd = this.cuocvoncongty.ppxd ?? 0;
                    let pp_xd_calc = Math.round((don_gia * ppxd) / 100);
                    this.cuocvoncongty.ppxd_calc = pp_xd_calc;
                    let tong_vat = 0;
                    let vat_calc = Math.round((don_gia * vat) / 100);
                    this.cuocvoncongty.vat_calc = vat_calc;
                    tong_vat += vat_calc;
                    this.cuocvoncongty.tong_cuoc_von = don_gia + pp_xd_calc + vat_calc;
                    let cuoc_von_truoc_vat = don_gia;
                    let total_chi_phi_khac = 0;
                    for (let chi_phi of this.cuocvoncongty.chi_phi_khac) {
                        const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                        const vat_calc = Math.round((so_tien * vat) / 100);
                        chi_phi.vat = vat;
                        chi_phi.vat_calc = vat_calc;
                        chi_phi.tong_tien = so_tien + vat_calc;
                        tong_vat += vat_calc;
                        total_chi_phi_khac += so_tien;
                    }
                    this.cuocvoncongty.total_chi_phi_khac = total_chi_phi_khac;
                    this.cuocvoncongty.tong_cuoc_truoc_vat = cuoc_von_truoc_vat + total_chi_phi_khac;
                    this.cuocvoncongty.tong_vat = tong_vat;
                    this.cuocvoncongty.tong_cuoc = cuoc_von_truoc_vat + total_chi_phi_khac + tong_vat;
                    console.log('cuocvoncongty', this.cuocvoncongty);
                    this.updateNetSale();
                    this.updateLoiNhuan();
                },
                UpdateCuocVon() {
                    const don_gia = this.formatNumber(this.cuocvon.don_gia) || 0;
                    const vat = this.cuocvon.vat ?? 0;
                    const ppxd = this.cuocvon.ppxd ?? 0;
                    let pp_xd_calc = Math.round((don_gia * ppxd) / 100);
                    this.cuocvon.ppxd_calc = pp_xd_calc;
                    let tong_vat = 0;
                    let vat_calc = Math.round((don_gia * vat) / 100);
                    this.cuocvon.vat_calc = vat_calc;
                    tong_vat += vat_calc;
                    this.cuocvon.tong_cuoc_von = don_gia + pp_xd_calc + vat_calc;
                    let cuoc_von_truoc_vat = don_gia + pp_xd_calc;
                    let total_chi_phi_khac = 0;
                    for (let chi_phi of this.cuocvon.chi_phi_khac) {
                        const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                        const vat_calc = Math.round((so_tien * vat) / 100);
                        chi_phi.vat = vat;
                        chi_phi.vat_calc = vat_calc;
                        chi_phi.tong_tien = so_tien + vat_calc;
                        tong_vat += vat_calc;
                        total_chi_phi_khac += so_tien;
                    }
                    this.cuocvon.total_chi_phi_khac = total_chi_phi_khac;
                    this.cuocvon.tong_cuoc_truoc_vat = cuoc_von_truoc_vat + total_chi_phi_khac;
                    this.cuocvon.tong_vat = tong_vat;
                    this.cuocvon.tong_cuoc = cuoc_von_truoc_vat + total_chi_phi_khac + tong_vat;
                    //Tính NET SALE
                    this.updateNetSale();
                    this.updateLoiNhuan();
                },
                UpdateCuocBan() {
                    const don_gia = this.formatNumber(this.cuocban.don_gia) || 0;
                    const vat = this.cuocban.vat ?? 0;
                    const ppxd = this.cuocban.ppxd ?? 0;
                    let pp_xd_calc = Math.round((don_gia * ppxd) / 100);
                    this.cuocban.ppxd_calc = pp_xd_calc;
                    let tong_vat = 0;
                    let vat_calc = Math.round((don_gia * vat) / 100);
                    this.cuocban.vat_calc = vat_calc;
                    tong_vat += vat_calc;
                    let tong_cuoc_ban = don_gia + pp_xd_calc;
                    this.cuocban.tong_cuoc_ban_dau = tong_cuoc_ban;
                    this.cuocban.tong_cuoc_ban = tong_cuoc_ban + vat_calc;
                    let total_hhkh = 0;
                    let total_chi_phi_khac = 0;
                    for (let chi_phi of this.cuocban.chi_phi_khac) {
                        const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                        const vat = chi_phi.vat || 0;
                        const vat_calc = Math.round((so_tien * vat) / 100);
                        chi_phi.vat_calc = vat_calc;
                        chi_phi.tong_tien = so_tien + vat_calc;
                        tong_vat += vat_calc;
                        tong_cuoc_ban += so_tien;
                        total_chi_phi_khac += so_tien;
                    }
                    for (let chi_phi of this.cuocban.hh_khach_hang) {
                        const so_tien = this.formatNumber(chi_phi.so_tien) || 0;
                        total_hhkh += so_tien;
                    }
                    this.cuocban.total_chi_phi_khac = total_chi_phi_khac;
                    this.cuocban.total_hhkh = total_hhkh;
                    this.cuocban.tong_cuoc_truoc_vat = tong_cuoc_ban;
                    this.cuocban.tong_vat = tong_vat;
                    this.cuocban.tong_cuoc = tong_cuoc_ban + tong_vat;
                    //Tính NET SALE
                    this.updateNetSale();
                    this.updateLoiNhuan();
                },
                updateNetSale() {
                    const _cuoc_von = this.cuocvon.tong_cuoc_truoc_vat || 0;
                    const _ppxd = this.cuocban.ppxd_calc || 0;
                    const _cuoc_ban = this.cuocban.tong_cuoc_truoc_vat || 0;
                    const _total_hhkh = this.cuocban.total_hhkh || 0;
                    let net_sale = _cuoc_ban - _cuoc_von - _ppxd;
                    const present_sale = this.cuocvon.phantram_bonus_sale || 0;
                    let bonus_sale = Math.round((net_sale * present_sale) / 100) - _total_hhkh;
                    this.cuocvon.net_sale = net_sale;
                    this.cuocvon.bonus_sale = bonus_sale;

                },
                updateLoiNhuan() {
                    const _cuoc_ban = this.cuocban.tong_cuoc_truoc_vat || 0;
                    const _cuoc_von = this.cuocvoncongty.tong_cuoc_truoc_vat || 0;
                    const _bonus_sale = this.cuocvon.bonus_sale || 0;
                    let loi_nhuan = _cuoc_ban - _cuoc_von - _bonus_sale;
                    let loi_nhuan_tam_tinh = _cuoc_ban - _cuoc_von;
                    this.payment.loi_nhuan_tam_tinh = loi_nhuan_tam_tinh;
                    this.payment.loi_nhuan = loi_nhuan;
                    let ty_suat = 0;
                    if (_cuoc_ban > 0) {
                        ty_suat = (loi_nhuan / _cuoc_ban) * 100;
                    }
                    this.payment.ty_suat = Math.round(ty_suat * 100) / 100;
                },
                addPhiKhacCuocVon() {
                    this.payment.cuocvon.chi_phi_khac.push({
                        so_tien: 0,
                        vat: this.payment.cuocvon.vat || 0,
                        vat_calc: 0,
                        tong_tien: 0,
                        loai_chi_phi: {{ $phuphimua->first()->id }},
                        ghi_chu: '',
                    });
                },
                addPhiKhacCuocVonCongTy() {
                    this.payment.cuocvoncongty.chi_phi_khac.push({
                        so_tien: 0,
                        vat: this.payment.cuocvoncongty.vat || 0,
                        vat_calc: 0,
                        tong_tien: 0,
                        loai_chi_phi: {{ $phuphimua->first()->id }},
                        ghi_chu: '',
                    });
                },
                addHHKH() {
                    this.payment.cuocban.hh_khach_hang.push({
                        so_tien: 0,
                        loai_chi_phi: {{ $loaichihhkh->first()->id }},
                        ghi_chu: '',
                    });
                },
                addPhiChiHo() {
                    this.payment.cuocvon.phi_chi_ho.push({
                        so_tien: 0,
                        loai_chi_phi: {{ $loaichiho->first()->id }},
                        trang_thai_chi_phi: {{ $trangthaichiho->first()->id }},
                        ghi_chu: '',
                    });
                },
                addPhiKhacCuocBan() {
                    this.payment.cuocban.chi_phi_khac.push({
                        so_tien: 0,
                        vat: 0,
                        vat_calc: 0,
                        tong_tien: 0,
                        loai_chi_phi: {{ $phuphiban->first()->id }},
                        ghi_chu: '',
                    });
                },
                format_currency(value = 0) {
                    return new Intl.NumberFormat('vi-VN', {}).format(value)
                },
                sanitizeNumber(val) {
                    if (val === null || val === undefined) return '';
                    val = String(val).trim();
                    if (val === '') return '';
                    val = val.replace(/,/g, '.');
                    val = val.replace(/[^0-9.]/g, '');
                    if (val.startsWith('.')) val = '0' + val;
                    const parts = val.split('.');
                    if (parts.length > 1) {
                        val = parts[0] + '.' + parts.slice(1).join('');
                    }
                    if (/^0\.\d+$/.test(val)) return val;
                    if (/^0+$/.test(val)) return '0';
                    val = val.replace(/^0+/, '');
                    if (val === '') return '0';
                    return val;
                },
                formatVND(value) {
                    if (value == null || value === '' || value === 'NaN') return '0';
                    let cleaned = value.toString()
                        .trim()
                        .replace(/(?!^)-/g, '')
                        .replace(/[^0-9\-]/g, '');
                    let numericValue = parseFloat(cleaned);
                    if (isNaN(numericValue)) return '0';
                    return numericValue
                        .toString()
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                },
                formatNumber(value = 0) {
                    if (value === null || value === undefined || value === '') return 0;
                    const str = value.toString().trim();
                    const cleaned = str.replace(/^(-)?[^0-9]+/g, '').replace(/[^0-9]/g, '');
                    const numericValue = parseInt((str.startsWith('-') ? '-' : '') + cleaned, 10);
                    return isNaN(numericValue) ? 0 : numericValue;
                },
                submitForm(eml) {
                    const form = document.getElementById(eml);
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch('{{ url('api.order', ['method' => 'update-payment']) }}', {
                            method: 'POST',
                            body: formData
                        }).then(res => res.json()).then(res => {
                            if (res.status == 'success') {
                                holdonClose();
                                Swal.fire({
                                    title: 'Cập nhật thành công',
                                    text: res.message,
                                    icon: 'success',
                                    showCancelButton: false,
                                    cancelButtonColor: "#d33",
                                    confirmButtonColor: "#5AAE33",
                                    confirmButtonText: "Đồng ý",
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        location.reload();
                                    }
                                });
                            } else {
                                holdonClose();
                            }
                        }).catch(err => {
                            holdonClose();
                        });
                    }
                },
                async ChotGiaBan() {
                    holdonCustomOpen();
                    const data = fetch('{{ url('api.order', ['method' => 'chot-cuoc-ban']) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: '{{ $item->id }}',
                        })
                    });
                    const res = await data.then(res => res.json());
                    if (res.status == 'success') {
                        holdonClose();
                        Swal.fire({
                            title: 'Chốt giá thành công',
                            text: res.message,
                            icon: 'success',
                            showCancelButton: false,
                            cancelButtonColor: "#d33",
                            confirmButtonColor: "#5AAE33",
                            confirmButtonText: "Đồng ý",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else {
                        holdonClose();
                    }
                }
            }
        }
    </script>
@endpush
