<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Order Code {{ $dataBill->id_bill }}</title>
    <link rel="stylesheet" href="{{ assets('assets/css/print/label.css') }}">
    <style>
        @media print {
            @page {
                size: A5 portrait;
                margin: 10mm 1.25mm 10mm 1.25mm;
            }
        }
    </style>
    <script src="{{ assets('assets/js/JsBarcode.all.min.js') }}"></script>
    <script src="{{ assets('assets/js/qrcode.min.js') }}"></script>
</head>

<body link="blue" vlink="purple" class="xl65">
    @foreach ($dataBill->packageorder as $key => $package)
        <table width="808.80" border="0" cellpadding="0" cellspacing="0" style="width:404.40pt;border-collapse:collapse;table-layout:fixed;">
            <colgroup>
                <col width="97.80" span="2" class="xl65" style="mso-width-source:userset;mso-width-alt:2384;">
                <col width="122.20" class="xl65" style="mso-width-source:userset;mso-width-alt:2979;">
                <col width="97.80" span="2" class="xl65" style="mso-width-source:userset;mso-width-alt:2384;">
                <col width="295.40" class="xl65" style="mso-width-source:userset;mso-width-alt:7201;">
                <col width="97.80" span="16335" class="xl65" style="mso-width-source:userset;mso-width-alt:2384;">
            </colgroup>
            <tbody>
                <tr height="29" class="xl65" style="height:14.50pt;">
                    <td class="xl66" height="239" width="513.40" colspan="5" rowspan="6" style="height:119.50pt;width:256.70pt;border-right:.5pt solid black;border-bottom:none;">
                        <span style="display:inline-block">
                            <img src="{{ $photo }}" height="140px">
                        </span>
                    </td>
                    <td class="xl69" width="295.40" rowspan="6" style="width:147.70pt;border-right:1.0pt solid black;border-bottom:none;">
                        <div style="text-align: center;">
                            <div id="qrcode_{{ $key }}" class="qrcode_qr" style="display: inline-block"></div>
                        </div>
                    </td>
                </tr>
                <tr height="29" class="xl65" style="height:14.50pt;">
                </tr>
                <tr height="29" class="xl65" style="height:14.50pt;">
                </tr>
                <tr height="29" class="xl65" style="height:14.50pt;">
                </tr>
                <tr height="29" class="xl65" style="height:14.50pt;">
                </tr>
                <tr height="94" class="xl65" style="height:47.00pt;">
                </tr>
                <tr height="54" class="xl65" style="height:27.00pt;">
                    <td class="xl75" height="54" style="height:27.00pt;">From:</td>
                    <td class="xl76" colspan="3" style="mso-ignore:colspan;"></td>
                    <td class="xl77"></td>
                    <td class="xl78">
                        <font class="font3">Date: </font>
                        <font class="font2">{{ $dataBill->created_at->format('d/m/Y') }}</font>
                    </td>
                </tr>
                <tr height="80" class="xl65" style="height:40.00pt;">
                    <td class="xl79" height="80" colspan="3" style="height:40.00pt;border-right:.5pt solid black;border-bottom:none;">
                        <font class="font4">Company name:<br></font>
                        <font class="font34">(Shipper name)</font>
                    </td>
                    <td class="xl82" colspan="3" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                        <font class="font5">{{ $dataBill->info_sender['company'] }}</font>
                        <font class="font6"><br>{{ $dataBill->info_sender['fullname'] }}</font>
                    </td>
                </tr>
                <tr height="70" class="xl65" style="height:35.00pt;">
                    <td class="xl85" height="70" colspan="3" style="height:35.00pt;border-right:.5pt solid black;border-bottom:none;">Phone
                        Number:</td>
                    <td class="xl88" colspan="3" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                        {{ $dataBill->info_sender['phone'] }}</td>
                </tr>
                <tr height="44" class="xl65" style="height:22.00pt;">
                    <td class="xl89" height="44" colspan="6" style="height:22.00pt;border-right:1.0pt solid black;border-bottom:none;">To:
                    </td>
                </tr>
                <tr height="80" class="xl65" style="height:40.00pt;">
                    <td class="xl85" height="80" colspan="3" style="height:40.00pt;border-right:.5pt solid black;border-bottom:none;">
                        <font class="font4">Contact Name:<br></font>
                        <font class="font34">(Consignee name)</font>
                    </td>
                    <td class="xl94" colspan="3" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;border-top: .5pt solid black;">
                        <font class="font5">{{ $dataBill->info_receiver['company'] }}</font>
                        <font class="font6"><br>{{ $dataBill->info_receiver['tenlienhe'] }}</font>
                    </td>
                </tr>
                <tr height="70" class="xl65" style="height:35.00pt;">
                    <td class="xl97" height="70" colspan="3" style="height:35.00pt;border-right:.5pt solid black;border-bottom:.5pt solid black;">Phone
                        Number:
                    </td>
                    <td class="xl95" colspan="3" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                        {{ $dataBill->info_receiver['mavung'] }} {{ $dataBill->info_receiver['phone'] }}</td>
                </tr>
                <tr height="100" class="xl65" style="height:50.00pt;">
                    <td class="xl100" height="100" colspan="3" style="height:50.00pt;border-right:.5pt solid black;border-bottom:none;">
                        Address:</td>
                    <td class="xl88" colspan="3" style="border-right:1.0pt solid black;border-bottom:none;">
                        {{ $dataBill->info_receiver['address'] }}, {{ $dataBill->info_receiver['city'] }}, {{ $dataBill->info_receiver['state'] }}, {{ $dataBill->country->options2['code'] }}, {{ $dataBill->info_receiver['postcode'] }}</td>
                </tr>
                <tr height="44" class="xl65" style="height:22.00pt;">
                    <td class="xl105" height="44" colspan="6" style="height:22.00pt;border-right:1.0pt solid black;border-bottom:none;">
                        Service:</td>
                </tr>
                <tr height="90" class="xl65" style="height:45.00pt;">
                    <td class="xl110" height="90" colspan="6" style="height:45.00pt;border-right:1.0pt solid black;border-bottom:none;">
                        {{ $dataBill->getdichvu->name }}</td>
                </tr>
                <tr height="48" class="xl65" style="height:24.00pt;">
                    <td class="xl114" height="48" colspan="3" style="height:24.00pt;border-right:none;border-bottom:none;">Origin:</td>
                    <td class="xl115" colspan="3" style="border-right:1.0pt solid black;border-bottom:none;">
                        Destination:</td>
                </tr>
                <tr height="90" class="xl65" style="height:45.00pt;">
                    <td class="xl117" height="90" colspan="3" style="height:45.00pt;border-right:1.0pt solid black;border-bottom:none;">VIET
                        NAM</td>
                    <td class="xl119" colspan="3" style="border-right:1.0pt solid black;border-bottom:none;">
                        {{ $dataBill->country->name }} - {{ $dataBill->country->options2['code'] }}</td>
                </tr>
                <tr class="xl65" style="">
                    <td class="xl66" colspan="6" style="border-right:1.0pt solid black;border-bottom:none;">
                        <span style="display: block;padding:5px 0">
                            <svg id="barcode_{{ $key }}" class="barcode" title="{{ $dataBill->id_bill }}"></svg>
                        </span>
                    </td>
                </tr>
                <tr height="70" class="xl65" style="height:35.00pt;">
                    <td class="xl120" height="70" colspan="4" style="height:35.00pt;border-right:1.0pt solid black;border-bottom:.5pt solid black;">Reference
                        code:</td>
                    <td class="xl123" colspan="2" rowspan="4" style="border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                        No.{{ $key + 1 }}/{{ $dataBill->packageorder->count() }}</td>
                </tr>
                <tr height="70" class="xl65" style="height:35.00pt;">
                    <td class="xl125" height="70" colspan="4" style="height:35.00pt;border-right:1.0pt solid black;border-bottom:none;">
                        {{ $dataBill->id_bill }}</td>
                </tr>
                <tr height="70" class="xl65" style="height:35.00pt;">
                    <td class="xl130" height="70" colspan="4" style="height:35.00pt;border-right:1.0pt solid black;border-bottom:none;">
                        Total Pcs:</td>
                </tr>
                <tr height="70" class="xl65" style="height:35.00pt;">
                    <td class="xl133" height="70" colspan="4" style="height:35.00pt;border-right:1.0pt solid black;border-bottom:.5pt solid black;">
                        {{ $dataBill->packageorder->count() }}</td>
                </tr>
                <tr height="70" class="xl65" style="height:35.00pt;">
                    <td class="xl139" height="70" colspan="6" style="height:35.00pt;border-right:1.0pt solid black;border-bottom:1.0pt solid black;">
                        Dimension:
                        <font class="font13">{{ $package->length }} x {{ $package->width }} x {{ $package->height }}
                        </font>
                    </td>
                </tr>
            </tbody>
        </table>
        <div style="page-break-after: always;"></div>
    @endforeach
    <script>
        document.querySelectorAll(".qrcode_qr").forEach(function(element) {
            const id = element.getAttribute("id");
            new QRCode(document.getElementById(id), {
                text: "https://avnlogs.com/tracking/{{ $dataBill->id_bill }}",
                width: 130,
                height: 130,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        });
        document.querySelectorAll(".barcode").forEach(function(element) {
            const id = element.getAttribute("id");
            const barcode = element.getAttribute("title");
            JsBarcode("#" + id, barcode, {
                format: "CODE128",
                width: 3,
                height: 90,
                displayValue: false,
                margin: 0,
            });
        });
    </script>
</body>

</html>
