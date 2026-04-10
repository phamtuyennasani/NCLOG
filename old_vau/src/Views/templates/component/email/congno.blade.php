<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Email Nhắc Thanh Toán Công Nợ {macongno}</title>
    <style>
        body {
            background: #f4f6f8;
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #374151;
        }

        .container {
            max-width: 640px;
            margin: 20px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08)
        }

        .header {
            background: linear-gradient(90deg, #A2F0DD, #00B389);
            padding: 20px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center
        }

        .header img {
            height: 42px
        }

        .header .meta {
            font-size: 14px;
            text-align: right;
            line-height: 1.5
        }

        .content {
            padding: 28px
        }

        h1 {
            font-size: 22px;
            margin-top: 0;
            color: #111827;
            font-weight: 700
        }

        h3 {
            margin-top: 32px;
            font-size: 16px;
            color: #111827
        }

        p {
            margin: 8px 0;
            font-size: 14px;
            line-height: 22px
        }

        .info-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
            font-size: 14px
        }

        .info-box p {
            margin: 6px 0
        }

        .highlight {
            font-weight: 600;
            color: #111827
        }

        .footer {
            background: #f9fafb;
            padding: 20px;
            font-size: 12px;
            color: #6b7280;
            text-align: center;
            line-height: 1.6
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div style="width:70%">
                <img src="{{ assets('assets/images/logo-email.png') }}">
            </div>
            <div class="meta" style="text-align:right; width:30%">
                Mã KH: <b>{{ $makhachhang ?: '-' }}</b><br>Ngày gửi:<?= date('d/m/Y', time()) ?>
            </div>
        </div>
        <div class="content">
            <h1>Thông báo nhắc thanh toán công nợ</h1>
            <p>Kính gửi <b>{{ $hotenkhachhang }}</b>,</p>
            <p>Đây là thông báo nhắc thanh toán công nợ với <b> {{ $company }}</b>. Ngày đến hạn:
                <b>{{ $hanthanhtoan }}</b>.
            </p>
            <div class="info-box">
                <p><span class="highlight">Mã công nợ:</span> {{ $macongno }}</p>
                <p><span class="highlight">Ngày tạo công nợ:</span> {{ $ngaytaocongno }}</p>
                <p><span class="highlight">Giá trị công nợ:</span> {{ $giatricongno }}</p>
                <p><span class="highlight">Đã thanh toán:</span> {{ $giatri_dathanhtoan }}</p>
                <p><span class="highlight">Còn lại:</span> {{ $giatri_conlai }}</p>
                <p><span class="highlight">Trạng thái:</span> Chưa thanh toán</p>
            </div>
            <p>Vui lòng thanh toán trước hoặc vào ngày <b>{{ $ngaydenhan }}</b> để tránh phát sinh phí chậm thanh
                toán.</p>
            <h3>THÔNG TIN TÀI KHOẢN CÁ NHÂN:</h3>
            <p>
                <b>Chủ tài khoản:</b> MAI DANG ANH DUNG<br>
                <b>Số tài khoản:</b> 9039017141011<br>
                <b>Ngân hàng:</b> Ngân Hàng Thương Mại Cổ Phần Kỹ Thương Việt Nam (Techcombank ) <br>
            </p>
            <h3>THÔNG TIN TÀI KHOẢN CÔNG TY: </h3>
            <p>
                <b>Chủ tài khoản:</b> CÔNG TY TNHH XUẤT NHẬP KHẨU VAU TRANS<br>
                <b>Số tài khoản:</b> 1506739999<br>
                <b>Ngân hàng:</b> Ngân Hàng Thương Mại Cổ Phần Kỹ Thương Việt Nam (Techcombank )  <br>
            </p>
        </div>
        <div class="footer">
            Công Ty TNHH Xuất Nhập Khẩu VAU TRANS<br>
            MST: 0 3 1 9 2 2 0 4 2 6 · Website: <a href="https://vaupost.vn" target="_blank"
                style="color:#00B389;text-decoration:none">www.vaupost.vn</a>
            <p
                style="text-align:center;font-size: 12px;margin-bottom:0px;margin-top: 0px;color: black;opacity: 0.3;font-style: italic;">
                Lưu ý: Đây là email thông báo tự động, vui lòng không phản hồi.
            </p>
        </div>
    </div>
</body>

</html>
