# TÍNH NĂNG HỆ THỐNG CŨ (old_vau)

> Phân tích dựa trên source code tại `old_vau/` và `vau.sql`
> Phiên bản hệ thống: NINA Framework v2.0 (Laravel-like custom framework)
> Database: MySQL 8.4.7 — Database `vau`

---

## 1. PHÂN QUYỀN & TÀI KHOẢN

### 1.1 Các Role (8 vai trò)

| Role | Slug | Mã prefix | Mô tả |
|------|------|-----------|--------|
| Quản trị | `Admin` | - | Toàn quyền |
| Kế toán | `ketoan` | KT | Thu ngân, chốt công nợ |
| Sale | `sale` | SALE | Tạo đơn, quản lý CTV |
| OPS | `ops` | OPS | Vận hành, pickup, xuất kho |
| CSKH | `cs` | CS | Chăm sóc khách, tracking |
| Cộng tác viên | `ctv` | CTV | Tạo đơn khách cuối |
| Shipper | `shipper` | SHIP | Giao hàng, pickup |
| Quản lý | `manager` | MAN | Giám sát, duyệt đơn |

### 1.2 Cách gán role

Mỗi user trong `table_user` có `role = 1` (default). Role thực tế được xác định qua bảng `table_user_has_roles` (pivot) + `table_roles`. User có thể có **nhiều role** cùng lúc.

### 1.3 Quyền đăng nhập

- User phải có role thuộc `[Admin, CS, Manager, Sale, OPS, CTV, Ketoan, Shipper]` mới được đăng nhập hệ thống.
- Shipper sau khi login → redirect thẳng vào `/pickup.shipper` (trang pickup riêng).
- Các role khác → redirect vào `/manager` (trang quản lý đơn hàng).

### 1.4 Các bảng liên quan

```
table_roles          — danh sách role (id, name, short_name, color, status, numb)
table_permissions    — danh sách quyền (id, name)
table_role_has_permissions  — pivot: role ↔ permission
table_user_has_roles        — pivot: user ↔ role
table_user_has_permissions  — pivot: user ↔ permission (cấp quyền riêng cho user)
table_user             — tài khoản nội bộ (id, username, password, fullname, code, phone, email, avatar, options/JSON, id_province, id_ward, status)
table_user_log         — log đăng nhập (id_user, ip, login_session, lastlogin, device, user_agent, operation)
table_user_limit       — chống brute force (login_ip, login_attempts, attempt_time, locked_time)
table_user_online      — user đang online (session, time, ip)
```

---

## 2. QUY TRÌNH TẠO ĐƠN (ORDER)

### 2.1 Mã đơn hàng

```
AVN + YYMMDD + số thứ tự 3 chữ số
Ví dụ: AVN260410001
```

### 2.2 Form tạo đơn (multi-step)

**Bước 1 — Chọn CTV / Sale phụ trách**
- Tìm kiếm CTV theo Sale
- Load danh sách CTV của Sale đó (AJAX)
- Nếu là CTV đăng nhập → `id_ctv = user.id` tự động

**Bước 2 — Thông tin người gửi (info_sender)**
- Chọn CTV nội bộ (type=`ctv`) → gán `id_ctv`, lưu vào `table_user`
- Chọn khách lẻ (type=`sender`) → lưu vào `table_member`
- Các trường: `company`, `fullname`, `phone`, `email`, `province_id`, `ward_id`, `address`
- Checkbox "Lưu người gửi" → save vào DB
- Khi chọn CTV → tự động lấy `dim` từ `user.options['dim']` để tính cước

**Bước 3 — Thông tin người nhận (info_receiver)**
- Chọn quốc gia (từ `table_news type=country`)
- Nếu quốc gia = Việt Nam → chọn tỉnh/phường (từ `table_province`, `table_ward`)
- Nếu nước ngoài → nhập state/city/postcode
- Checkbox "Lưu người nhận" → lưu vào `table_member type=receiver`

**Bước 4 — Dịch vụ (dichvu - JSON)**

| Trường | Nguồn dữ liệu |
|---------|---------------|
| `id_dichvu` | `table_news type=dich-vu` |
| `id_chitiet_dichvu` | `table_news type=dich-vu-chi-tiet` |
| `id_chinhanh_nhanhang` | `table_news type=chi-nhanh-nhan-hang` |
| `id_daily` | `table_news type=dai-ly` |
| `id_hangbay` | `table_news type=hang-bay` |
| `id_doitacchungchuyen` | `table_news type=doi-tac-chung-chuyen` |
| `dichvudikem[]` | `table_news type=dich-vu-di-kem` (multi-select) |
| `tinhtrangdon[]` | `table_news type=tinh-trang-don` (multi-select) |
| `loaibuugui` | `table_news type=loai-buu-gui` |
| `lydoguihang` | `table_news type=ly-do-gui-hang` |
| `hinhthucguihang` | `table_news type=hinh-thuc-gui-hang` |
| `deliveryterm` | `table_news type=delivery-term` |
| `hinhthucvanchuyen` | `table_news type=hinh-thuc-van-chuyen` |

**Bước 5 — Kiện hàng (order_package)**

- Thêm nhiều kiện: mỗi kiện có `length`, `width`, `height`, `g_weight` (cân nặng thực)
- Tính tự động:
  - `v_weight = (L × W × H) / dim` — khối lượng quy đổi
  - `c_weight = max(v_weight, g_weight)` — khối lượng tính cước
  - Nếu `c_weight < 21kg` → làm tròn lên 0.5kg (VD: 3.3kg → 3.5kg)
  - Nếu `c_weight >= 21kg` → ceil toàn phần (VD: 25.3kg → 26kg)
- Mỗi kiện được gán mã: `{id_bill}-{01, 02, 03...}`

**Bước 6 — Upload ảnh (order_photo)**
- Upload nhiều ảnh đơn hàng, lưu vào `table_order_photo`

**Bước 7 — Ghi chú (order_notes)**
- Lưu ghi chú vào `table_order_notes`

**Bước 8 — Thông tin thanh toán (payment - JSON)**

```
cuocban{}: don_gia, ppxd, ppxd_calc, vat, chi_phi_khac[], hh_khach_hang[], tong_cuoc_truoc_vat, tong_cuoc, tong_vat
cuocvon{}: don_gia, ppxd, phi_chi_ho[], tong_cuoc_von, net_sale, bonus_sale
cuocvoncongty{}: tong_cuoc
loi_nhuan, ty_suat
```

**Kết quả tạo đơn:**
- `id_bill` = mã tự sinh (AVN...)
- `bill_status = 417` (ĐÃ XÁC NHẬN) — tự động xác nhận ngay sau khi tạo
- Tạo 2 history record: "Tạo đơn" + "Đã xác nhận"
- Gán `id_create = user.id`

---

## 3. TRẠNG THÁI ĐƠN HÀNG

### 3.1 Bill Status (bill_status → table_news id)

| ID | Label |
|----|-------|
| 416 | Mới tạo (chờ duyệt) |
| 417 | Đã xác nhận |
| 418 | Đã nhận hàng |
| 419 | Duyệt xuất hàng |
| 420 | Đang phát hàng |
| 421 | Cập bến |
| 422 | Đã giao |
| 423 | Hủy |
| 424 | Cảnh báo |
| 425 | Custom releasing |
| 426 | Return order (trả lại) |

### 3.2 Pickup Status (pickup_status → table_news type=trang-thai-pickup)

| ID | Label |
|----|-------|
| 413 | Mới tạo |
| 453 | Đang lấy hàng |
| 414 | Đã lấy hàng |

### 3.3 Payment Status Khách (payment_status → table_news type=trang-thai-thanh-toan-khach-hang)

| ID | Label |
|----|-------|
| 409 | Chưa thanh toán |
| 410 | Đã nhập cước bản |
| 488 | Đã chốt cước bản |
| 411 | Đã chốt công nợ |
| 412 | Đã thanh toán |

### 3.4 Payment Status NCC (payment_status_ncc)

| ID | Label |
|----|-------|
| 407 | Chưa thanh toán NCC |
| 408 | Đã thanh toán NCC |

---

## 4. CÔNG NỢ (DEBT MANAGEMENT)

### 4.1 Các bảng

```
table_congno              — phiếu công nợ (sổ công nợ CTV)
table_congno_detail        — đơn hàng trong công nợ (id_congno, id_order)
table_congno_daily         — phiếu công nợ đại lý (thêm id_daily)
table_congno_daily_detail  — đơn trong công nợ đại lý
```

### 4.2 Status công nợ

| ID | Label |
|----|-------|
| 484 | Mới tạo |
| 481 | Đã chốt |
| 483 | Đã thanh toán |
| 486 | Hủy |
| 487 | Quá hạn |

### 4.3 Quy trình công nợ

1. **Kế toán tạo công nợ** → chọn CTV + khoảng ngày (từ ngày → đến ngày)
2. Hệ thống tự động lấy đơn trong khoảng ngày:
   - `bill_status != HỦY`
   - `payment_status != ĐÃ THANH TOÁN`
3. Kế toán nhập cước bản cho từng đơn trong trang Payment của Order
4. Kế toán "Chốt công nợ" → `status = ĐÃ CHỐT`, đặt hạn thanh toán, cập nhật `payment_status = ĐÃ CHỐT CƯỚC BẢN` cho tất cả đơn
5. (Cron) Nếu quá hạn → `status = QUÁ HẠN`
6. Khách thanh toán → Kế toán "Thanh toán công nợ" → `status = ĐÃ THANH TOÁN`, cập nhật `payment_status = ĐÃ THANH TOÁN`
7. Kế toán "Làm mới công nợ" → xóa chi tiết cũ, lấy lại đơn mới trong khoảng ngày

### 4.4 Các loại phí trong thanh toán đơn

- **Cước bản (giá bán cho khách)**: don_gia, ppxd (phí phát xa), chi_phi_khac[], hh_khach_hang[], VAT
- **Cước vốn (giá mua từ NCC)**: don_gia, phi_chi_ho[], net_sale, bonus_sale
- **Cước vốn công ty**: tong_cuoc
- **Lợi nhuận** = cước bản - cước vốn

---

## 5. PICKUP (LẤY HÀNG)

### 5.1 Quy trình

```
Tạo pickup → Mới tạo (413)
Shipper nhận → Đang lấy hàng (453)
Shipper đã lấy → Đã lấy hàng (414) + chụp ảnh
```

### 5.2 Thông tin pickup (info_pickup JSON)

```json
{
  "id_phuongtien": "xe máy/ô tô",
  "soluong_kien": 3,
  "can_nang": 5.5,
  "chinhanhnhanhang": "chi nhánh nhận hàng"
}
```

### 5.3 Bảng liên quan

```
table_pickup       — (id, code, id_user, id_shipper, id_status, id_ctv,
                     info_pickup/JSON, info_khachhang/JSON, price, ngayhen,
                     ngaynhanhang, ghichu, photo)
table_order_photo_pickup  — ảnh pickup cho đơn
```

---

## 6. KIỂM HÀNG

### 6.1 Status kiểm hàng

| ID | Label |
|----|-------|
| 0 | Chưa kiểm |
| 1 | Đã kiểm |
| 2 | Đã chốt |

### 6.2 Bảng liên quan

```
table_kiemhang         — (id, id_package, note, created_at)
table_kiemhang_photo   — (id, id_package, photo)
```

### 6.3 Quy trình

1. Scan barcode đơn → tìm order → hiển thị kiện hàng thực tế
2. Nhân viên nhập ghi chú kiểm hàng + upload ảnh
3. Nếu action=`capnhat` → `kiemhang_status = 1`
4. Nếu action=`chotbill` → `kiemhang_status = 2`

---

## 7. TẢI HÀNG (PACKAGES)

Gộp nhiều đơn hàng vào một lô vận chuyển.

### 7.1 Status tải hàng

| ID | Label |
|----|-------|
| 489 | Mới tạo |
| 490 | Đã cập nhật |
| 491 | Đã xuất kho |
| 492 | Đang phát hàng |
| 493 | Hủy |

### 7.2 Bảng liên quan

```
table_packages          — (id, code, photo_qr, photo_bar_code, ngayxuat,
                          id_ops, ngaychottai, status)
table_packages_detail    — pivot: (id_order, id_package)
table_order_package     — kiện hàng ban đầu (theo id_order)
table_order_package_thucte — kiện hàng thực tế tại kho (thêm tracking, tham chiếu)
table_order_package_daily — kiện hàng giao đại lý
```

---

## 8. HÓA ĐƠN & INVOICE

### 8.1 Bảng liên quan

```
table_package_invoices        — hóa đơn gửi CTV
table_package_invoices_daily — hóa đơn giao đại lý
```

### 8.2 Trường hóa đơn

`package_code`, `tenhang`, `chatlieu`, `xuatxu`, `hscode`, `soluong`, `loai`, `dongia`, `total`

### 8.3 Xuất Excel hóa đơn

- Dùng `PhpSpreadsheet`
- Template: `upload('excel/template_invoice.xlsx')`
- Export 2 phiên bản: hóa đơn CTV và hóa đơn NCC

---

## 9. TRACKING & THEO DÕI

### 9.1 TrackingMore API Integration

- Tự động nhận diện hãng vận chuyển: `TrackingMore::courier()->detect()`
- Lấy lịch sử tracking: `TrackingMore::tracking()->getTrackingResults()`
- Lưu vào `table_id_tracking` (tracking_id, tracking_numbers, courier_code, id_order, id_package)

### 9.2 Bảng liên quan

```
table_id_tracking      — (id, id_order, id_package, tracking_id,
                          tracking_numbers, courier_code)
table_order_history   — lịch sử trạng thái (id_order, thoigian,
                          trangthai, diadiem, ghichu, main)
```

---

## 10. NHÂN SỰ & MEMBER

### 10.1 Nhân sự nội bộ (table_user)

- Quản lý: Admin, Kế toán, Sale, OPS, CS, Manager, Shipper, CTV
- Các role được gán qua `table_user_has_roles`
- Thông tin bổ sung lưu trong `options` (JSON): hoahong (%), dim, tenlienhe, cccd, masothue, address...

### 10.2 CTV (table_user với role=ctv)

- CTV có `options['dim']` — DIM riêng để tính cước
- CTV có `options['hoahong']` — % hoa hồng sale
- CTV được Sale phụ trách: `id_sale`

### 10.3 Khách hàng (table_member)

| Type | Ý nghĩa |
|------|----------|
| `sender` | Người gửi hàng |
| `receiver` | Người nhận hàng |

- Có thể gán `id_sale`, `id_ctv` (CTV phụ trách)
- Thông tin trong `options` (JSON): tenlienhe, address, cccd, masothue

---

## 11. CÁC DANH MỤC (table_news type=*)

| Type | Ý nghĩa |
|------|----------|
| `dich-vu` | Dịch vụ chuyển phát |
| `dich-vu-chi-tiet` | Chi tiết dịch vụ |
| `chi-nhanh-nhan-hang` | Chi nhánh nhận hàng |
| `dai-ly` | Đại lý |
| `hang-bay` | Hãng hàng không |
| `doi-tac-chung-chuyen` | Đối tác chuyển nhượng |
| `dich-vu-di-kem` | Dịch vụ đi kèm |
| `tinh-trang-don` | Tình trạng đơn |
| `loai-buu-gui` | Loại bưu gửi |
| `ly-do-gui-hang` | Lý do gửi hàng |
| `hinh-thuc-gui-hang` | Hình thức gửi hàng |
| `delivery-term` | Delivery term |
| `hinh-thuc-van-chuyen` | Hình thức vận chuyển |
| `country` | Quốc gia |
| `phuong-tien` | Phương tiện pickup |
| `trang-thai-xu-ly` | Trạng thái xử lý đơn |
| `trang-thai-pickup` | Trạng thái pickup |
| `trang-thai-thanh-toan-khach-hang` | TT thanh toán khách |
| `trang-thai-thanh-toan-ncc` | TT thanh toán NCC |
| `trang-thai-thanh-cong-no` | TT công nợ |
| `phu-phi-mua` | Phụ phí mua |
| `phu-phi-ban` | Phụ phí bán |
| `loai-chi-ho` | Loại chi hộ |
| `loai-chi-hhkh` | Loại chi hoa hồng KH |
| `trang-thai-chi-ho` | Trạng thái chi hộ |
| `ty-gia-tien-te` | Tỷ giá tiền tệ |
| `vsvx` | Vùng sửa vùng xử |

---

## 12. ĐỊA CHỈ

### 12.1 Cấu trúc

```
table_city     — Tỉnh/Thành phố (Việt Nam)
table_district — Quận/Huyện (id_city)
table_ward    — Phường/Xã (id_city, id_district)
table_province — Bảng tỉnh chung (dùng cho user, member)
```

### 12.2 Trong info_sender/receiver JSON

```json
{
  "province_id": 1,    // table_province.id
  "ward_id": 1,        // table_ward.id
  "address": "123 Lê Lợi..."
}
```

---

## 13. BÁO CÁO & XUẤT EXCEL

### 13.1 Các loại báo cáo theo role

| Role | Báo cáo |
|------|----------|
| Admin | Full report (60+ cột: cước bản, cước vốn, lợi nhuận, VAT...) |
| Kế toán | Full report + cước đủ |
| Sale | Cước bán, đơn của mình và CTV |
| OPS | Đơn đã xuất kho, pickup |
| CS | Tracking, khiếu nại |

### 13.2 Template Excel

- `report_admin.xlsx`
- `report_sale.xlsx`
- `report_ketoan.xlsx`
- `report_manager.xlsx`
- `report_cs.xlsx`
- `report_ops.xlsx`
- `template_invoice.xlsx`
- `template_debit.xlsx` (bảng theo dõi công nợ chi tiết)

---

## 14. CÁC MODULE KHÁC

### 14.1 VSVX (Vùng sửa vùng xử)

```
table_vsvx — (id, id_dichvu, name, code)
```

### 14.2 Giao diện

- Admin: sử dụng layout chính có sidebar
- Mobile/Tablet: redirect sang `user.loginmobile`
- Photo: `table_photo` (type=social, type=banner, type=logo...)

### 14.3 Cấu hình hệ thống

```
table_setting — (id, namevi, nameen, options/JSON, addressvi,
                 addressen, analytics, email config, photo)
```

---

## 15. CÁC BẢNG TRONG DATABASE

| STT | Tên bảng | Mô tả |
|-----|----------|--------|
| 1 | `table_user` | Tài khoản nội bộ |
| 2 | `table_user_log` | Log đăng nhập |
| 3 | `table_user_limit` | Chống brute force |
| 4 | `table_user_online` | User online |
| 5 | `table_user_has_roles` | Pivot user↔role |
| 6 | `table_user_has_permissions` | Pivot user↔permission |
| 7 | `table_roles` | Danh sách role |
| 8 | `table_permissions` | Danh sách quyền |
| 9 | `table_role_has_permissions` | Pivot role↔permission |
| 10 | `table_orders` | Vận đơn |
| 11 | `table_order_package` | Kiện ban đầu |
| 12 | `table_order_package_thucte` | Kiện thực tế |
| 13 | `table_order_package_daily` | Kiện đại lý |
| 14 | `table_order_photo` | Ảnh đơn |
| 15 | `table_order_photo_pickup` | Ảnh pickup |
| 16 | `table_order_photo_thucte` | Ảnh thực tế |
| 17 | `table_order_photo_xuatkho` | Ảnh xuất kho |
| 18 | `table_order_history` | Lịch sử trạng thái |
| 19 | `table_order_notes` | Ghi chú đơn |
| 20 | `table_order_action` | Log hành động |
| 21 | `table_member` | Khách hàng/CTV |
| 22 | `table_pickup` | Pickup (lấy hàng) |
| 23 | `table_packages` | Tải hàng (lô vận chuyển) |
| 24 | `table_packages_detail` | Pivot order↔package |
| 25 | `table_congno` | Công nợ CTV |
| 26 | `table_congno_detail` | Đơn trong công nợ |
| 27 | `table_congno_daily` | Công nợ đại lý |
| 28 | `table_congno_daily_detail` | Đơn trong công nợ đại lý |
| 29 | `table_package_invoices` | Hóa đơn CTV |
| 30 | `table_package_invoices_daily` | Hóa đơn đại lý |
| 31 | `table_kiemhang` | Phiếu kiểm hàng |
| 32 | `table_kiemhang_photo` | Ảnh kiểm hàng |
| 33 | `table_id_tracking` | Tracking ID |
| 34 | `table_news` | Tất cả danh mục (type=slug) |
| 35 | `table_city` | Tỉnh/Thành |
| 36 | `table_district` | Quận/Huyện |
| 37 | `table_ward` | Phường/Xã |
| 38 | `table_province` | Tỉnh chung |
| 39 | `table_setting` | Cấu hình hệ thống |
| 40 | `table_vsvx` | Vùng sửa vùng xử |
| 41 | `table_photo` | Hình ảnh (logo, banner, social) |
| 42 | `table_contact` | Liên hệ |
| 43 | `table_seo` | SEO pages |
| 44 | `table_seopage` | SEO page config |
| 45 | `table_static` | Trang tĩnh |
| 46 | `table_slug` | URL slug |
| 47 | `table_gallery` | Gallery |
| 48 | `table_link` | Links |
| 49 | `table_counter` | Thống kê truy cập |
| 50 | `table_color` | Màu sắc |
| 51 | `table_excel` | Excel config |
