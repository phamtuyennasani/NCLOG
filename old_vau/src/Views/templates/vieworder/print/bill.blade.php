<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Order Code {{ $dataBill->id_bill }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ assets('assets/css/print/bill.css') }}">
    <script src="{{ assets('assets/js/JsBarcode.all.min.js') }}"></script>
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>

<body class="xl65">
    <table border="0" cellpadding="0" cellspacing="0" style="width:100%;">
        <colgroup>
            <col width="56.90" span="2" class="xl65" style="mso-width-source:userset;mso-width-alt:2157;">
            <col width="114.60" class="xl65" style="mso-width-source:userset;mso-width-alt:4345;">
            <col width="56.90" class="xl65" style="mso-width-source:userset;mso-width-alt:2157;">
            <col width="123.80" class="xl65" style="mso-width-source:userset;mso-width-alt:4694;">
            <col width="56.90" class="xl65" style="mso-width-source:userset;mso-width-alt:2157;">
            <col width="96.25" class="xl65" style="mso-width-source:userset;mso-width-alt:3649;">
            <col width="56.90" span="2" class="xl65" style="mso-width-source:userset;mso-width-alt:2157;">
            <col width="168" class="xl65" style="mso-width-source:userset;mso-width-alt:6370;">
        </colgroup>
        <tbody>
            <tr height="20" class="xl65" style="height:20.00pt;mso-height-source:userset;mso-height-alt:400;">
                <td class="xl66" height="104.40" width="228.40" colspan="3" rowspan="3" style="height:104.40pt;width:228.40pt;border-right:.5pt solid black;border-bottom:.5pt solid black;">
                    <span style="display:inline-block">
                        <img src="{{ assets_photo('photo', '', $setting['photo']) }}" width="220px">
                    </span>
                </td>
                <td class="xl69" width="333.85" colspan="4" style="width:333.85pt;border-bottom:.5pt solid black;border-top: 1.0pt solid black;border-left:0px">
                    Date: {{ \Carbon\Carbon::parse($dataBill->created_at)->format('d - m - Y') }}</td>
                <td class="xl128" width="281.80" colspan="3" rowspan="3" style="width:281.80pt;border-right:1.0pt solid black;border-bottom: .5pt solid black;">Support:
                    <font class="font8">+84 987 235514</font>
                    <font class="font7"><br>Branch: </font>
                    <font class="font8">Ho Chi Minh</font>
                    <font class="font7"><br>Website: </font>
                    <font class="font8">www.vaupost.vn</font>
                </td>
            </tr>
            <tr height="20.40" class="xl65" style="height:20.40pt;">
                <td class="xl73" colspan="4" style="border-bottom:.5pt solid black;border-left:0px;letter-spacing: 5pt">
                    {{ $dataBill->id_bill }}</td>
            </tr>
            <tr height="64" class="xl65" style="height:64.00pt;mso-height-source:userset;mso-height-alt:1280;">
                <td class="xl76" colspan="4" style="border-right:none;border-bottom: .5pt solid black;">
                    <span style="display: block;"><svg id="barcode"></svg></span>
                </td>
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
                <td class="xl77" height="16.80" colspan="10" style="height:16.80pt;border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                    <font class="font4">Service: </font>
                    <font class="font35">{{ $dataBill->getdichvu->name }}</font>
                </td>
            </tr>
            <tr height="21" class="xl65" style="height:21.00pt;mso-height-source:userset;mso-height-alt:420;">
                <td class="xl79" height="21" colspan="3" style="height:21.00pt;border-right:none;border-bottom:none;">From (Shipper):</td>
                <td class="xl81" colspan="2" style="mso-ignore:colspan;"></td>
                <td class="xl136" colspan="3" style="border-right:none;border-bottom:none;">To
                    (Consignee):</td>
                <td class="xl81"></td>
                <td class="xl165"></td>
            </tr>
            <tr height="64" class="xl65" style="height:64.00pt;mso-height-source:userset;mso-height-alt:1280;">
                <td class="xl82" height="64" colspan="2" style="height:64.00pt;border-right:none;border-bottom:.5pt solid black;">Company name:<br>
                    <font class="font36">(Contact name)</font>
                </td>
                <td class="xl84" colspan="3" style="border-right:.5pt solid black;border-bottom:none;">
                    {{ $dataBill->info_sender['company'] }}<br>
                    <font class="font7">{{ $dataBill->info_sender['fullname'] }}</font>
                </td>
                <td class="xl138" colspan="2" style="border-right:.5pt solid black;border-bottom:none;">Company
                    name:<br>
                    <font class="font36">(Contact name)</font>
                </td>
                <td class="xl140" colspan="3" style="border-right:1.0pt solid black;border-bottom:none;">
                    {{ $dataBill->info_receiver['company'] }}<br>
                    <font class="font7">{{ $dataBill->info_receiver['tenlienhe'] }}</font>
                </td>
            </tr>
            <tr height="21" class="xl65" style="height:21.00pt;mso-height-source:userset;mso-height-alt:420;">
                <td class="xl86" height="21" colspan="2" style="height:21.00pt;border-right:none;border-bottom:none;">Phone/Tax No.:</td>
                <td class="xl87" colspan="3" style="border-right:.5pt solid black;border-bottom:.5pt solid black;">
                    {{ $dataBill->info_sender['phone'] }}
                </td>
                <td class="xl141" colspan="2" style="border-right:.5pt solid black;border-bottom:none;border-left:none">Phone/Fax
                    No:</td>
                <td class="xl85" colspan="3" style="border-right:1.0pt solid black;border-bottom:none;">
                    {{ $dataBill->info_receiver['mavung'] }} {{ $dataBill->info_receiver['phone'] }}</td>
            </tr>
            <tr height="47" class="xl65" style="height:47.00pt;mso-height-source:userset;mso-height-alt:940;">
                <td class="xl88" height="47" colspan="2" style="height:47.00pt;border-right:none;border-bottom:.5pt solid black;">
                    Adress:</td>
                <td class="xl90" colspan="3" style="border-right:.5pt solid black;border-bottom:.5pt solid black;">
                    {{ $dataBill->info_sender['address'] }}</td>
                <td class="xl143" colspan="2" style="border-right:.5pt solid black;border-bottom:.5pt solid black;">
                    Adress:</td>
                <td class="xl91" colspan="3" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                    {{ $dataBill->info_receiver['address'] }}, {{ $dataBill->info_receiver['city'] }}, {{ $dataBill->info_receiver['state'] }}, {{ $dataBill->country->options2['code'] }}, {{ $dataBill->info_receiver['postcode'] }}</td>
            </tr>
            <tr height="23" class="xl65" style="height:23.00pt;mso-height-source:userset;mso-height-alt:460;">
                <td class="xl86" height="23" colspan="2" style="height:23.00pt;border-right:none;border-bottom:none;">Country:</td>
                <td class="xl93" colspan="3" style="border-right:.5pt solid black;border-bottom:none;">VIET
                    NAM</td>
                <td class="xl129" colspan="2" style="border-right:.5pt solid black;border-bottom:none;border-left:none;">Country:
                </td>
                <td class="xl94" colspan="3" style="border-right:1.0pt solid black;border-bottom:none;">
                    {{ $dataBill->country->name }}</td>
            </tr>
            <tr height="22" class="xl65" style="height:22.00pt;mso-height-source:userset;mso-height-alt:440;">
                <td class="xl95" height="22" colspan="2" style="height:22.00pt;border-right:none;border-bottom:.5pt solid black;">
                    Email:</td>
                <td class="xl97" colspan="3" style="border-right:.5pt solid black;border-bottom:.5pt solid black;">
                    {{ $dataBill->info_sender['email'] }}</td>
                <td class="xl96" colspan="2" style="border-right:.5pt solid black;border-bottom:.5pt solid black;">Postal
                    code:</td>
                <td class="xl87" colspan="3" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;border-left:none">
                    {{ $dataBill->info_receiver['postcode'] }}</td>
            </tr>
            <tr height="23" class="xl65" style="height:23.00pt;mso-height-source:userset;mso-height-alt:460;">
                <td class="xl99" height="23" colspan="7" style="height:23.00pt;border-right:none;border-bottom:.5pt solid black;">
                    Description of goods:</td>
                <td class="xl147" colspan="3" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                    Value invoice:</td>
            </tr>
            <tr height="34" class="xl65" style="height:34.00pt;mso-height-source:userset;mso-height-alt:680;">
                <td class="xl101" height="34" colspan="7" style="height:34.00pt;border-right:none;border-bottom:.5pt solid black;white-space: normal;">
                    {!! $dataBill->dichvu['tensanpham'] !!}</td>
                <td class="xl148" colspan="3" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                    {{ number_format($dataBill->invoices->sum('total'), 2) }} USD</td>
            </tr>

            <tr height="26" class="xl65" style="height:26.00pt;mso-height-source:userset;mso-height-alt:520;">
                <td class="xl103" height="26" colspan="4" style="height:26.00pt;border-right:.5pt solid black;border-bottom:.5pt solid black;">Total number
                    of Packages</td>
                <td class="xl149" colspan="2" style="border-right:.5pt solid black;border-bottom:.5pt solid black;">
                    Gross weight</td>
                <td class="xl151" colspan="2" style="border-right:.5pt solid black;border-bottom:.5pt solid black;border-top:none">
                    Volume weight</td>
                <td class="xl104" colspan="2" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                    Chargeable weight</td>
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
                <td class="xl106" height="50.40" colspan="4" rowspan="3" style="height:50.40pt;border-right:.5pt solid black;border-bottom:none;">
                    {{ $dataBill->packageorder->count() }}
                </td>
                <td class="xl107" colspan="2" rowspan="3" style="border-right:.5pt solid black;border-bottom:none;">{{ $dataBill->cannangg }}</td>
                <td class="xl108" colspan="2" rowspan="3" style="border-right:.5pt solid black;border-bottom:none;">{{ $dataBill->cannangv }}</td>
                <td class="xl107" colspan="2" rowspan="3" style="border-right:1.0pt solid black;border-bottom:none;">{{ $dataBill->cannangc }}</td>
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
            </tr>
            <tr height="21" class="xl65" style="height:21.00pt;mso-height-source:userset;mso-height-alt:420;">
                <td class="xl109" height="21" colspan="4" style="height:21.00pt;border-right:.5pt solid black;border-bottom:.5pt solid black;">Dimension</td>
                <td class="xl154" colspan="2" style="border-right:.5pt solid black;border-bottom:.5pt solid black;">L
                    (Cm)</td>
                <td class="xl151" colspan="2" style="border-right:.5pt solid black;border-bottom:.5pt solid black;">W
                    (Cm)</td>
                <td class="xl110" colspan="2" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">H
                    (Cm)</td>
            </tr>
            @foreach ($dataBill->packageorder as $k => $v)
                <tr height="17.60" class="xl65" style="height:17.60pt;">
                    <td class="xl112" height="17.60" colspan="4" style="height:17.60pt;border-right:.5pt solid black;border-bottom:{{ $k + 1 == $dataBill->packageorder->count() ? 'none' : '.5pt solid black' }};">
                        1
                    </td>
                    <td class="xl113" colspan="2" style="border-right:.5pt solid black;border-bottom:{{ $k + 1 == $dataBill->packageorder->count() ? 'none' : '.5pt solid black' }};">
                        {{ $v->length }}
                    </td>
                    </td>
                    <td class="xl114" colspan="2" style="border-right:.5pt solid black;border-bottom:{{ $k + 1 == $dataBill->packageorder->count() ? 'none' : '.5pt solid black' }};">
                        {{ $v->width }}
                    </td>
                    <td class="xl113" colspan="2" style="border-right:1.0pt solid black;border-bottom:{{ $k + 1 == $dataBill->packageorder->count() ? 'none' : '.5pt solid black' }};">
                        {{ $v->height }}
                    </td>
                </tr>
            @endforeach
            <tr height="15" class="xl65" style="height:15.00pt;mso-height-source:userset;mso-height-alt:300;">
                <td class="xl115" height="15" colspan="5" style="height:15.00pt;border-right:.5pt solid black;border-bottom:.5pt solid black;">Chữ
                    ký người gửi (Shipper Signature)</td>
                <td class="xl116" colspan="5" style="border-right:.5pt solid black;border-bottom:none;border-left:0">
                    Nhân viên nhận hàng (Picked up by)</td>
            </tr>
            <tr height="21" class="xl65" style="height:21.00pt;mso-height-source:userset;mso-height-alt:420;">
                <td class="xl118" height="21" colspan="5" style="height:21.00pt;border-right:.5pt solid black;border-bottom:.5pt solid black;">Ngày, giờ
                    (Date /time): ...............................................</td>
                <td class="xl157" colspan="5" style="border-right:1.0pt solid black;border-bottom: .5pt solid black;">
                    Ngày, giờ (Date /time): ...............................................</td>
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
                <td class="xl121" height="101.55" colspan="5" rowspan="6" style="height:101.55pt;border-right:.5pt solid black;border-bottom:1.0pt solid black;border-top:0">
                </td>
                <td class="xl122" colspan="5" rowspan="6" style="border-right:1.0pt solid black;border-bottom:1.0pt solid black;"></td>
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
            </tr>
            <tr height="16.80" class="xl65" style="height:16.80pt;">
            </tr>
            <tr height="17.55" class="xl65" style="height:17.55pt;">
            </tr>
            <tr height="17.55">
                <td colspan="12"></td>
            </tr>
            <tr height="17.55">
                <td colspan="12"></td>
            </tr>
        </tbody>
    </table>
    <!-- <div style="page-break-after: always"></div>
    <table border="0" cellpadding="0" cellspacing="0" style="width:100%;font-family: Times New Roman, serif;">
        <tr height="12">
            <td></td>
        </tr>
        <tr>
            <td style="border: 1pt solid black;padding:4pt;font-size:10pt;line-height: 1.5;">
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">VAU Express không nhận vận chuyển các mặt hàng như
                        sau:</p>
                    - Các loại hàng hóa và tài liệu vi phạm quy định nhà nước như Ma túy , thuốc phiện, vũ khí , các
                    loại văn hóa phẩm đồi trụy hoặc các tài liệu mang tính chất đả kích, bôi nhọ danh dự quyền lợi của
                    cá nhân , tập thể, đất nước liên quan. <br>
                    - Những hàng hóa cấm lưu thông, cấm kinh doanh, và các vật phẩm hàng hóa nước nhận cấm nhập
                    khẩu.<br>
                    - Tuyệt đối không nhận vận chuyển tiền bạc, kim loại đá quý, bạch kim,…
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">2) Những mặt hàng thường xuyên được phép vận chuyển:
                    </p>
                    - Hàng quần áo, dụng cụ, máy móc, linh kiện, nội thất, thủ công mỹ nghệ… sản xuất tại việt nam.
                    Những nguồn gốc khác phải có chứng từ hợp lệ kèm theo.<br>
                    - Riêng Hàng hóa, bưu phẩm gửi VAU có tính chất nhạy cảm đối với nước đến như thực phẩm, chất lỏng,
                    liên quan đến an toàn vệ sinh của nước đến thì khách hàng phải khai báo rõ ràng chính xác để đội ngũ
                    nhân viên VAU tư vấn đầy đủ mọi thủ tục giúp hàng hóa đến tay người nhận nhanh chóng và an toàn.<br>
                    - Chất bột, chất lỏng phải được đóng gói an toàn, đảm bảo không gây hư hỏng ảnh hướng đến những bưu
                    phẩm bưu kiện khác chung chuyến bay, thực hiện đúng quy định hàng không quốc tế.<br>
                    - Thuốc tây, thuốc nam, mỹ phẩm thuộc hàng nhạy cảm, khách hàng phải có đầy đủ chứng từ liên quan,
                    hoặc khai báo rõ để VAU tư vấn dịch vụ gửi an toàn và thủ tực đơn giản nhất cho quý khách.
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">3) Trách nhiệm của người gửi: </p>
                    - Cần khai báo chính xác nội dung hàng hóa gửi lên bill của VAU. Cung cấp mọi chứng từ đính kèm với
                    hàng gửi, đảm bảo rằng người nhận có chức năng nhập khẩu tại nước đến.<br>
                    - Quy cách đóng gói đảm bảo an toàn cho hàng hóa trước khi giao cho VAU.<br>
                    - Thực hiện đúng pháp luật khi xuất hàng và thanh toán mọi chi phí phát sinh trong quá trình vận
                    chuyển. Chịu trách nhiệm trước pháp luật với nội dung hàng khi gửi.
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">4) Trách nhiệm của VAU Express khi nhận hàng và giải
                        quyết khiếu nại: </p>
                    - VAU được phép kiểm tra hàng hóa thực tế. Trong trường hợp phát hiện có dấu hiệu vi phạm pháp luật,
                    VAU sẽ từ chối phục vụ.<br>
                    - VAU có trách nhiệm đảm bảo an toàn bưu gửi kể từ khi nhận gửi đến khi phát hàng cho người nhận.
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">Công ty sẽ bồi thường thiệt hại vật chất theo mức
                        công ty công bố. Đối với các lô hàng không mua bảo hiểm:</p>
                    + VAU bồi thường tối đa đối với tài liệu chuyển phát nhanh trong nước Mức bồi thường bằng 04 lần mức
                    cước đã thu khi chấp nhận, tối thiểu 200.000 đồng/ 1 vận đơn . Riêng đối với các bưu gửi có nội dung
                    là tài liệu đặc biệt: (hồ sơ thầu, vé máy bay, hộ chiếu, sổ gốc hộ khẩu, bằng gốc đại học), bồi
                    thường chi phí làm lại giấy tờ, tối đa 1.000.000 đồng.<br>
                    + VAU bồi thường tối đa đối với tài liệu chuyển phát nhanh quốc tế là 200.000 đồng / 1 vận đơn tùy
                    theo giấy tờ và xem sét mức tối đa là 1.000.000 đồng/ 1 vận đơn.<br>
                    + VAU đền bù đối với hàng hóa quốc tế căn cứ theo dịch vụ chuyển phát nhanh quốc tế như
                    UPS,DHL,FEDEX,TNT kết nối.
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">VAU không hoàn lại cước và đền bù trong các trường
                        hợp sau:</p>
                    + Hàng hóa bị cơ quan nhà nước có thẩm quyền thu giữ hoặc gửi ra nước ngoài bị tịch thu, tiêu hủy,
                    hoàn về theo điều lệ của nước nhận.<br>
                    + Hàng hóa, vật phẩm bị hủy hại, hư hỏng do đặc tính của tự nhiên.<br>
                    + Các thiệt hại gián tiếp hoặc nguồn lợi không thực hiện do việc mất , chậm trễ, hư hỏng,…<br>
                    + Khiếu nại quá thời hiệu quy định.<br>
                    + Các trường hợp bất khả khán như: Động đất, chiến sự, cấm vận, rơi máy bay, bão lụt,…
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">5) Một số lưu ý thêm.</p>
                    - Thời gian khiếu nại trong vòng 30 ngày kể từ ngày gửi, nếu quá thời hạn không nhận được khiếu nại
                    xem như bill không có giá trị . Và hàng hóa xem như đã giao đến đúng nơi người nhận.<br>
                    - Hàng hóa chuyển hàng theo yêu cầu của khách hàng, do lỗi của người gửi hoặc do địa chỉ người nhận
                    không đúng, do không có người nhận ở nhà , do quá thời gian quy định của hãng kết nối mà người nhận
                    không đủ điều kiện nhập khẩu tại nước đến sẽ thu thêm phí bằng cước chính đối với bưu gửi trong nước
                    và theo cước thu về của hãng đối với bưu gửi quốc tế.<br>
                    - Lưu ý đối với các dịch vụ Chuyên Tuyến Air / Sea do VAU khai thác, sẽ có chính sách đền bù khác
                    nhau theo ghi chú lưu ý bảng giá. VAU sẽ áp dụng theo quy định đặt ra.
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">6) Lưu ý thêm về chính sách đền bù đối với các lô
                        hàng sử dụng dịch vụ Chuyên Tuyến do VAU khai thác.</p>
                    - Đối với trường hợp hải quan tịch thu hàng hóa : <br>
                    + Công ty đền cước : với những loại mặt hàng thông thường.<br>
                    ( khách hàng cần cung cấp hình ảnh + video ngay khi nhận được hàng hóa )<br>
                    + Công ty không đền cước: với những loại mặt hàng thịt, trứng, sữa, hàng hải sản khô, thuốc.
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">Đối với trường hợp mất hàng Trong quá trình vận
                        chuyển : </p>
                    Công ty đền 100% cước + giá trị hàng theo invoice nhưng không quá 100 usd / lô hàng ( shipment ) (
                    theo quy định hợp đồng ) , công ty chỉ đền bù trên kiện hàng , không đền bù cho nội dung hàng bên
                    trong kiện hàng ( trường hợp mất 1 vài món hàng bên trong kiện )
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 15px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">Đối với trường hợp hàng hỏng do đi lâu : </p>
                    Công ty giảm 10-20% cước tùy từng trường hợp ( không xử lý nếu thời gian đi lâu do hải quan giữ hàng
                    , vấn đề khách quan như dịch bệnh , backlog hàng do cuối năm, trường hợp đã báo trước cho khách hàng
                    về toàn trình có thể bị lâu hơn dự kiến )<br>
                    ( khách hàng cần cung cấp hình ảnh + video ngay khi nhận được hàng hóa )<br>
                    - Miễn khiếu nại đền bù đối với các mặt hàng khó bị phụ thu Hải Quan như, hàng fake, thịt, trứng,
                    sữa, gạo,...<br>
                    - Đối với trường hợp giao hàng đã update trạng thái giao hàng nhưng vì một số lý do mất hàng hoặc
                    người nhận vắng nhà, một số lý do khác mà không phải lỗi do VAU gây ra. VAU sẽ Claim và giải quyết
                    khiếu nại với mức đền bù cao nhất là 50% cước , và tiền hàng không quá $100 USD<br>
                    - Đối với trường hợp các lô hàng Fake, hàng khó,hàng không nhập khẩu được vào nước đến , bị bất kì
                    cơ quan tổ chức nào tại nước đến yêu cầu giữ hoặc bị mất hàng , mất ở đây không quan trọng là mất ở
                    khâu nào, VAU không giải quyết bất kì khiếu nại nào liên quan.<br>
                    - Đối với các lô hàng sử dụng dịch vụ chuyên tuyến do đóng gói hàng hóa không đảm bảo, các lô hàng
                    bị bể vỡ, chảy nước, cho nên bị hãng vận chuyển cuối cùng như Fedex Ground, Ups Ground, Aupost,
                    Aramex,... VAU sẽ đền bù theo chính sách tối đa 50% cước và hỗ trợ đền bù tiền hàng theo chính sách
                    Fedex, Ups , hãng cuối cùng thông thường là tối đa 100 USD/1 lô hàng.
                </div>
                <div style="font-family: Times New Roman, serif;margin-bottom: 0px;width:100%;white-space: normal;">
                    <p style="margin-bottom: 0;font-weight: bold;">Vui lòng lưu ý khi sử dụng dịch vụ đồng nghĩa với
                        việc khách hàng đã đồng ý các điều khoản nêu trên. </p>
                </div>
            </td>
        </tr>
    </table> -->
    @if ($cvck == 1)
        <div style="page-break-after: always"></div>
        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;padding:15pt;">
            <tr height="12">
                <td></td>
            </tr>
            <tr>
                <td>
                    <div style="width:100%;white-space: normal;text-align: center;font-size: 11pt;font-family: Times New Roman;">
                        <div style="line-height: 20px;font-size: 11pt;margin-bottom: 15pt;">
                            <p style="margin:0px">CỘNG HOÀ XÃ HỘI CHỦ NGHĨA VIỆT NAM</p>
                            <p style="margin:0px">Độc Lập – Tự Do – Hạnh Phúc</p>
                            <p style="margin:0px">---***---</p>
                        </div>
                        <div style="line-height: 20px;font-size: 11pt;">
                            <p style="margin:0px;font-weight: bold;">CÔNG VĂN CAM KẾT NỘI DUNG HÀNG XUẤT</p>
                            <p style="margin:2pt;font-weight: bold;">LETTER OF GUARANTEE</p>
                            <p style="margin:0px;font-size: 10pt">TP.HCM Ngày {{ date('d') }} tháng
                                {{ date('m') }} năm
                                {{ date('Y') }}</p>
                        </div>
                        <div style="line-height: 20px;font-size: 11pt;text-align: left;margin-top: 15pt;">
                            <p style="margin:0px">
                                <span style="display: inline-block;opacity: 1;">Kính gửi:</span>
                                <span> - Chi cục Hải Quan cửa khẩu Tân Sơn Nhất</span>
                            </p>
                            <p style="margin:0px">
                                <span style="display: inline-block;opacity: 0;">Kính gửi:</span>
                                <span> - Ban soi chiếu an ninh hàng không Tân Sơn Nhất</span>
                            </p>
                            <p style="margin:0px">
                                <span style="display: inline-block;opacity: 0;">Kính gửi:</span>
                                <span> - Công ty TNHH dịch vụ hàng hóa Tân Sơn Nhất (TCS)/ TECS).</span>
                            </p>
                            <p style="margin:0px">
                                <span style="display: inline-block;opacity: 0;">Kính gửi:</span>
                                <span> - Công ty TNHH dịch vụ hàng hóa Sài Gòn (SCSC)</span>
                            </p>
                            <p style="margin:0px">
                                <span style="display: inline-block;opacity: 0;">Kính gửi:</span>
                                <span> - Công Ty TNHH Xuất Nhập Khẩu VAU TRANS</span>
                            </p>
                        </div>
                        <div style="line-height: 20px;font-size: 11pt;text-align: left;margin-top: 15pt;">
                            <p style="margin:0px;margin-bottom: 5pt;">
                                <span style="display: inline-block;">Chúng tôi là/ <i>We’re</i>: </span>
                                <span>{{ $dataBill->ctv->fullname }}</span>
                            </p>
                            <p style="margin:0px;margin-bottom: 5pt;">
                                <span style="display: inline-block;">MST / CMND số: </span>
                                <span>{{ $dataBill->ctv->options['cccd'] }}</span>
                            </p>
                            <p style="margin:0px;margin-bottom: 5pt;">
                                <span style="display: inline-block;">Địa chỉ/ <i>Address</i>: </span>
                                <span>{{ $dataBill->ctv->options['address'] }}</span>
                            </p>
                            <p style="margin:0px;margin-bottom: 5pt;">
                                <span style="display: inline-block;">Có gửi đến/ <i>Shipment send to</i>: </span>
                                <span>{{ $dataBill->info_receiver['address'] }}</span>
                            </p>
                            <p style="margin:0px;margin-bottom: 5pt;">
                                <span style="display: inline-block;">Số bill/ <i>Consignment note No.</i>: </span>
                                <span>{{ $dataBill->id_bill }}</span>
                            </p>
                            <p style="margin:0px;margin-bottom: 5pt;">
                                <span style="display: inline-block;">Nội dung hàng gửi gồm/ <i>Content</i>: </span>
                                <span> {{ $dataBill->dichvu['tensanpham'] }}</span>
                            </p>
                            <p style="margin:0px;margin-bottom: 5pt;margin-left: 20pt;">
                                <span style="display: inline-block;">Số Kiện / <i>No pcs</i>: </span>
                                <span>{{ $dataBill->packageorder->count() }}</span>
                            </p>
                            <p style="margin:0px;margin-bottom: 5pt;margin-left: 20pt;">
                                <span style="display: inline-block;">Trọng lượng thực tế / <i>Grosweight</i>:
                                </span>
                                <span>{{ $dataBill->packageorder->sum('g_weight') }} KG</span>
                            </p>
                            <p style="margin:0px;margin-bottom: 5pt;margin-left: 20pt;">
                                <span style="display: inline-block;">Tên Hàng + số lượng/ <i>Descriptions of good +
                                        Quantity:</i>
                                </span>
                                <span></span>
                            </p>
                        </div>
                        <div>
                            <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; width:100%; table-layout: fixed;font-family: Times New Roman;">
                                <colgroup>
                                    <col style="width: 15%;">
                                    <col style="width: 45%;">
                                    <col style="width: 15%;">
                                    <col style="width: 15%;">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th style="border: 1pt solid #000;padding: 2pt;">STT</th>
                                        <th style="border: 1pt solid #000;padding: 2pt;">TÊN HÀNG</th>
                                        <th style="border: 1pt solid #000;padding: 2pt;">SỐ LƯỢNG</th>
                                        <th style="border: 1pt solid #000;padding: 2pt;">VALUE (USD)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dataBill->invoices as $k => $v)
                                        <tr>
                                            <td style="border: 1pt solid #000;padding: 2pt;text-align: center;font-weight: bold;font-size: 11pt;">
                                                {{ $k + 1 }}</td>
                                            <td style="border: 1pt solid #000;padding: 2pt;">
                                                <p style="margin: 0px;white-space: normal;font-size: 11pt;line-height: 15px;font-family: Times New Roman;">
                                                    {!! nl2br($v->tenhang) !!}
                                                </p>
                                            </td>
                                            <td style="border: 1pt solid #000;padding: 2pt;text-align: center;font-weight: bold;font-size: 11pt;">
                                                {{ $v->soluong }}</td>
                                            <td style="border: 1pt solid #000;padding: 2pt;text-align: center;font-weight: bold;font-size: 11pt;">
                                                {{ number_format($v->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="2"></td>
                                        <td style="border: 1pt solid #000;padding: 2pt;text-align: center;font-weight: bold;font-size: 11pt;">
                                            {{ $dataBill->invoices->sum('soluong') }}</td>
                                        <td style="border: 1pt solid #000;padding: 2pt;text-align: center;font-weight: bold;font-size: 11pt;">
                                            {{ number_format($dataBill->invoices->sum('total'), 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div style="white-space: normal;line-height: 20px;font-size: 11pt;text-align: left;margin-top: 15pt;">
                            <p style="margin:0px;margin-bottom: 5pt;">
                                Chúng tôi xin cam kết lô hàng này không phải là hàng nguy hiểm, độc hại, không chứa xăng
                                dầu, nhớt, khí gas, khí nén, từ tính, không phải hàng dễ cháy nổ theo phiên bản 55 của
                                IATA
                                DGR 2014, không có tiền chất ma tuý, không chứa ma tuý, không chất gây nghiện, không
                                phải
                                hàng quốc cấm, hàng cấm xuất khẩu. cam kết hàng đúng như khai báo; cam kết hàng vướng
                                thủ
                                tục hải quan nước đến không khiếu nại./ <i>We commit that the above shipment is not
                                    banned
                                    from
                                    export, it is non dangerous goods, no toxic, no flammable… according to IATA
                                    Regulations
                                    55th 2014 and poses no risk to environment & community</i>.
                            </p>
                        </div>
                        <div style="white-space: normal;line-height: 20px;font-size: 11pt;text-align: left;margin-top: 15pt;">
                            <p style="margin:0px;margin-bottom: 5pt;">
                                Vậy nên kính mong quý công ty, quý cơ quan tạo điều kiện cho lô hàng được xuất đi trong
                                thời
                                gian sớm nhất. Chúng tôi hoàn toàn chịu trách nhiệm về nội dung lô hàng xuất nói trên./
                                <i>I
                                    declare all the information contained in this letter to be true and correct</i>.
                            </p>
                        </div>
                        <div style="white-space: normal;line-height: 20px;font-size: 11pt;text-align: left;margin-top: 15pt;">
                            <p style="margin:0px;margin-bottom: 5pt;">
                                Trân trọng. <i>Best regards</i>,
                            </p>
                        </div>
                        <div style="white-space: normal;line-height: 20px;font-size: 11pt;text-align: left;margin-top: 15pt;width: 300px;text-align: center;">
                            <p style="margin:0px;font-weight: bold;">
                                Giám đốc/ <i style="font-weight: normal;display: inline-block">Director</i>
                            </p>
                            <p style="margin:0px">(Ký, đóng dấu ghi rõ họ tên và sđt)</p>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    @endif
    <script>
        JsBarcode("#barcode", '{{ $dataBill->id_bill }}', {
            format: "CODE128",
            width: 1.5,
            height: 50,
            displayValue: false,
            margin: 0,
        });
    </script>
</body>

</html>
