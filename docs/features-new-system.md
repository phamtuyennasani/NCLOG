# KẾ HOẠCH XÂY DỰNG HỆ THỐNG MỚI (new_vau)

> Dựa trên phân tích `features-old-system.md` và source code `old_vau/`
> Kiến trúc: Laravel 13 + Inertia.js (Vue 3 SSR) + Tailwind CSS v3
> Database: MySQL `vau` — tái sử dụng hoàn toàn từ hệ thống cũ (prefix `table_`)

---

## 1. KIẾN TRÚC HỆ THỐNG

### 1.1 Stack công nghệ

| Layer | Công nghệ | Ghi chú |
|-------|-----------|---------|
| Backend | Laravel 13 | PHP 8.2+ |
| Frontend | Inertia.js + Vue 3 (SSR) | Server-side rendering |
| UI Component | PrimeVue 4 | https://primevue.org/ |
| Styling | Tailwind CSS v3 | Custom config |
| Database | MySQL 8.4.7 (`vau`) | Prefix `table_` |
| Auth | Custom (plain-text password) | Plain-text password từ `table_user` |
| Phân quyền | Spatie Laravel Permission | Tích hợp với DB cũ, dùng `table_user_has_roles`, `table_roles` |
| Export | PhpSpreadsheet | Template `.xlsx` |
| Tracking | TrackingMore API | Multi-courier |

### 1.2 Cấu trúc thư mục chính

```
new_vau/
├── app/
│   ├── Enums/                    # Enum cho status, role
│   │   ├── BillStatus.php
│   │   ├── PaymentStatus.php
│   │   ├── PickupStatus.php
│   │   ├── KiemHangStatus.php
│   │   └── CongNoStatus.php
│   ├── Models/                  # 24 models hiện có
│   │   ├── User.php
│   │   ├── Order.php
│   │   ├── Member.php
│   │   └── ...
│   ├── Services/                 # Logic nghiệp vụ
│   │   ├── OrderCodeGenerator.php
│   │   ├── WeightCalculator.php
│   │   ├── PaymentCalculator.php
│   │   ├── TrackingService.php
│   │   └── CongNoService.php
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── OrderController.php
│   │   ├── PickupController.php
│   │   ├── CongNoController.php
│   │   ├── KiemHangController.php
│   │   ├── ReportController.php
│   │   └── Api/
│   │       ├── ProvinceController.php
│   │       ├── MemberController.php
│   │       └── TrackingController.php
│   ├── Http/Middleware/
│   │   └── RoleMiddleware.php
│   └── Policies/                 # Laravel Policy
│       ├── OrderPolicy.php
│       ├── CongNoPolicy.php
│       └── PickupPolicy.php
├── resources/js/
│   ├── layouts/
│   │   ├── AppLayout.vue         # Layout chính (sidebar + header)
│   │   └── ShipperLayout.vue     # Layout riêng cho Shipper
│   ├── pages/
│   │   ├── Auth/
│   │   │   └── Login.vue
│   │   ├── Dashboard.vue
│   │   ├── Orders/
│   │   │   ├── Index.vue         # Danh sách đơn hàng (DataTable)
│   │   │   ├── Create.vue       # Tạo đơn (multi-step)
│   │   │   └── [id]/
│   │   │       ├── Detail.vue    # Chi tiết đơn
│   │   │       └── Edit.vue      # Sửa đơn
│   │   ├── Pickups/
│   │   │   ├── Index.vue
│   │   │   ├── Shipper.vue       # Trang pickup riêng shipper
│   │   │   └── [id].vue
│   │   ├── CongNo/
│   │   │   ├── Index.vue
│   │   │   ├── Create.vue
│   │   │   └── [id].vue
│   │   ├── KiemHang/
│   │   │   ├── Index.vue
│   │   │   └── Scan.vue          # Quét barcode
│   │   ├── Reports/
│   │   │   └── Index.vue
│   │   ├── CTV/
│   │   │   ├── Index.vue
│   │   │   └── [id].vue
│   │   ├── Customer/
│   │   │   ├── Index.vue
│   │   │   └── Create.vue
│   │   └── Settings/
│   │       └── Index.vue
│   └── components/
│       ├── ui/                   # PrimeVue wrappers + custom
│       │   ├── Button.vue         # PrimeVue Button
│       │   ├── InputText.vue       # PrimeVue InputText
│       │   ├── Select.vue         # PrimeVue Select
│       │   ├── MultiSelect.vue     # PrimeVue MultiSelect
│       │   ├── Checkbox.vue       # PrimeVue Checkbox
│       │   ├── Badge.vue          # PrimeVue Badge
│       │   ├── Tag.vue             # PrimeVue Tag
│       │   ├── Dialog.vue          # PrimeVue Dialog
│       │   ├── Toast.vue           # PrimeVue Toast
│       │   ├── ConfirmDialog.vue   # PrimeVue ConfirmDialog
│       │   └── DataTable.vue       # PrimeVue DataTable
│       ├── orders/
│       │   ├── StepCtv.vue
│       │   ├── StepSender.vue
│       │   ├── StepReceiver.vue
│       │   ├── StepService.vue
│       │   ├── StepPackages.vue   # Tính DIM, v_weight, c_weight
│       │   ├── StepPayment.vue
│       │   └── StepConfirm.vue
│       └── shared/
│           ├── StatusBadge.vue     # PrimeVue Tag styled theo bill_status
│           └── OrderTable.vue      # PrimeVue DataTable wrapper cho đơn hàng
├── routes/
│   ├── web.php
│   └── api.php
└── config/
    └── tracking.php              # TrackingMore config
```

---

## 2. CÁC ENUM

### 2.1 Danh sách Enum

```php
// app/Enums/BillStatus.php
enum BillStatus: int {
    case MOI_TAO = 416;
    case DA_XAC_NHAN = 417;
    case DA_NHAN_HANG = 418;
    case DUYET_XUAT_HANG = 419;
    case DANG_PHAT_HANG = 420;
    case CAP_BEN = 421;
    case DA_GIAO = 422;
    case HUY = 423;
    case CANH_BAO = 424;
    case CUSTOM_RELEASING = 425;
    case RETURN_ORDER = 426;
}

// app/Enums/PaymentStatusKhachHang.php
enum PaymentStatusKhachHang: int {
    case CHUA_THANH_TOAN = 409;
    case DA_NHAP_CUOC_BAN = 410;
    case DA_CHOT_CUOC_BAN = 488;
    case DA_CHOT_CONG_NO = 411;
    case DA_THANH_TOAN = 412;
}

// app/Enums/PaymentStatusNCC.php
enum PaymentStatusNCC: int {
    case CHUA_THANH_TOAN = 407;
    case DA_THANH_TOAN = 408;
}

// app/Enums/PickupStatus.php
enum PickupStatus: int {
    case MOI_TAO = 413;
    case DANG_LAY_HANG = 453;
    case DA_LAY_HANG = 414;
}

// app/Enums/KiemHangStatus.php
enum KiemHangStatus: int {
    case CHUA_KIEM = 0;
    case DA_KIEM = 1;
    case DA_CHOT = 2;
}

// app/Enums/CongNoStatus.php
enum CongNoStatus: int {
    case MOI_TAO = 484;
    case DA_CHOT = 481;
    case DA_THANH_TOAN = 483;
    case HUY = 486;
    case QUA_HAN = 487;
}

// app/Enums/UserRole.php
enum UserRole: string {
    case ADMIN = 'Admin';
    case KETOAN = 'ketoan';
    case SALE = 'sale';
    case OPS = 'ops';
    case CS = 'cs';
    case CTV = 'ctv';
    case SHIPPER = 'shipper';
    case MANAGER = 'manager';
}
```

---

## 3. PHÂN QUYỀN & AUTH

### 3.1 Auth Flow

```
1. User POST /login (username + password)
2. Kiểm tra table_user: username tồn tại
3. So sánh password plain-text (setPasswordAttribute bypass hash)
4. Lấy roles từ table_user_has_roles
5. Kiểm tra: có role ∈ [Admin, Ketoan, Sale, OPS, CS, Manager, CTV, Shipper]?
   ✗ → redirect /login với error
   ✓ → tạo session
6. Redirect theo role:
   - Shipper → /pickup/shipper (ShipperLayout)
   - others  → /dashboard (AppLayout)
```

### 3.2 Role Permission Matrix

| Hành động | Admin | Ketoan | Sale | OPS | CS | CTV | Shipper | Manager |
|-----------|-------|--------|------|-----|----|----|---------|---------|
| Xem dashboard | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | — | ✓ |
| Tạo đơn hàng | ✓ | ✓ | ✓ | — | — | ✓ | — | ✓ |
| Sửa đơn hàng | ✓ | ✓ | own | — | — | own | — | ✓ |
| Xóa đơn hàng | ✓ | — | — | — | — | — | — | ✓ |
| Duyệt đơn hàng | ✓ | — | — | ✓ | — | — | — | ✓ |
| Nhập cước bản | ✓ | ✓ | — | — | — | — | — | — |
| Chốt công nợ | ✓ | ✓ | — | — | — | — | — | — |
| Thanh toán công nợ | ✓ | ✓ | — | — | — | — | — | — |
| Tạo pickup | ✓ | — | — | ✓ | — | — | ✓ | — |
| Cập nhật pickup | ✓ | — | — | ✓ | — | — | own | — |
| Kiểm hàng | ✓ | — | — | ✓ | — | — | — | — |
| Tải hàng (packages) | ✓ | — | — | ✓ | — | — | — | — |
| Tracking / CSKH | ✓ | — | — | — | ✓ | — | — | — |
| Xem báo cáo | ✓ | ✓ | ✓ | ✓ | ✓ | — | — | ✓ |
| Quản lý CTV | ✓ | — | ✓ | — | — | — | — | ✓ |
| Quản lý khách hàng | ✓ | — | ✓ | — | — | — | — | ✓ |

### 3.3 Spatie Laravel Permission

- Dùng Spatie thay vì hệ thống phân quyền custom cũ
- Tables: `table_roles`, `table_permissions`, `table_user_has_roles`, `table_user_has_permissions`, `table_role_has_permissions`
- User model dùng `HasRoles` trait của Spatie
- Override `getMorphClass()` = `'AppModelsUser'` để tương thích dữ liệu DB cũ
- `$user->hasRole()`, `$user->hasAnyRole()`, `$user->getRoleNames()`, `$user->givePermissionTo()`...
- `RoleMiddleware`: kiểm tra user có role được phép truy cập route không
- `OrderPolicy`: authorize theo vai trò + sở hữu đơn (CTV chỉ thấy đơn của mình, Sale thấy đơn mình + CTV)
- `CongNoPolicy`, `PickupPolicy` tương tự

---

## 4. DASHBOARD

### 4.1 Thống kê theo role

```
Admin / Ketoan / Manager:
  - Tổng đơn hàng (theo ngày / tháng)
  - Đơn theo trạng thái (chart trạng thái)
  - Doanh thu (cước bản - cước vốn)
  - Công nợ CTV chưa thanh toán
  - Đơn chờ pickup

Sale:
  - Đơn của mình + CTV phụ trách
  - Cước bán + hoa hồng

OPS:
  - Đơn chờ pickup
  - Đơn chờ xuất kho
  - Đơn đang phát

CS:
  - Đơn đang vận chuyển (tracking)
  - Khiếu nại / ghi chú gần đây

CTV:
  - Đơn của mình
  - Cước bán
```

---

## 5. MODULE ĐƠN HÀNG

### 5.1 Tạo đơn (multi-step Vue form)

```
Bước 1: Chọn CTV / Người gửi
  - Nếu CTV đăng nhập → tự gán id_ctv = user.id
  - Nếu Sale → tìm CTV (theo Sale), load danh sách CTV (API)
  - Nếu Admin/Ketoan → chọn CTV nội bộ hoặc khách lẻ
  - Khi chọn CTV → lấy dim từ user.options['dim'] để tính cước

Bước 2: Thông tin người gửi (info_sender JSON)
  - Lưu vào table_member (type=sender) hoặc table_user (CTV)
  - Fields: company, fullname, phone, email, province_id, ward_id, address
  - Checkbox "Lưu người gửi" → save to DB

Bước 3: Thông tin người nhận (info_receiver JSON)
  - Chọn quốc gia (table_news type=country)
  - Việt Nam → chọn tỉnh/phường (table_province, table_ward)
  - Nước ngoài → nhập state/city/postcode
  - Checkbox "Lưu người nhận" → save to DB

Bước 4: Dịch vụ (dichvu JSON)
  - Dịch vụ chuyển phát (table_news type=dich-vu)
  - Chi tiết dịch vụ (table_news type=dich-vu-chi-tiet)
  - Chi nhánh nhận hàng (table_news type=chi-nhanh-nhan-hang)
  - Đại lý (table_news type=dai-ly)
  - Hãng hàng không (table_news type=hang-bay)
  - Đối tác chuyển nhượng (table_news type=doi-tac-chung-chuyen)
  - Dịch vụ đi kèm (multi-select, table_news type=dich-vu-di-kem)
  - Tình trạng đơn (multi-select)
  - Loại bưu gửi, lý do gửi, hình thức gửi, delivery term, hình thức vận chuyển

Bước 5: Kiện hàng (order_package)
  - Thêm nhiều kiện: length, width, height, g_weight (cân thực)
  - Tính tự động:
    v_weight = (L × W × H) / dim_ctv
    c_weight = max(v_weight, g_weight)
    Nếu c_weight < 21kg → round up to 0.5kg
    Nếu c_weight >= 21kg → ceil toàn phần
  - Mã kiện: {id_bill}-{01, 02, 03...}

Bước 6: Upload ảnh
  - Upload nhiều ảnh đơn hàng → table_order_photo

Bước 7: Ghi chú
  - Lưu vào table_order_notes

Bước 8: Thông tin thanh toán (payment JSON)
  - Cước bản: don_gia, ppxd, chi_phi_khac[], hh_khach_hang[], VAT
  - Cước vốn: don_gia, phi_chi_ho[], net_sale, bonus_sale
  - Cước vốn công ty
  - Tính lợi nhuận = cước bản - cước vốn

Submit:
  - Tạo Order → bill_status = 417 (DA_XAC_NHAN)
  - Tạo 2 history record: "Tạo đơn" + "Đã xác nhận"
  - Mã đơn: AVN + YYMMDD + số thứ tự 3 chữ số
```

### 5.2 Service: OrderCodeGenerator

```php
// app/Services/OrderCodeGenerator.php
class OrderCodeGenerator {
    public function generate(): string {
        $prefix = 'AVN';
        $date = now()->format('ymd');
        $lastNumb = Order::where('numb', 'like', "{$prefix}{$date}%")
                        ->max('numb');
        $next = $lastNumb ? ((int)substr($lastNumb, -3)) + 1 : 1;
        return $prefix . $date . str_pad($next, 3, '0', STR_PAD_LEFT);
    }
}
```

### 5.3 Service: WeightCalculator

```php
// app/Services/WeightCalculator.php
class WeightCalculator {
    public function calculate(float $l, float $w, float $h, float $gWeight, float $dim): array {
        $vWeight = ($l * $w * $h) / $dim;
        $cWeight = max($vWeight, $gWeight);
        $cWeightRounded = $cWeight >= 21
            ? ceil($cWeight)
            : ceil($cWeight * 2) / 2; // round up to 0.5
        return [
            'v_weight' => round($vWeight, 2),
            'c_weight' => round($cWeight, 2),
            'c_weight_rounded' => round($cWeightRounded, 2),
        ];
    }
}
```

### 5.4 Service: PaymentCalculator

```php
// app/Services/PaymentCalculator.php
class PaymentCalculator {
    // Tính cước bản, cước vốn, lợi nhuận từ các kiện hàng + dichvu
}
```

### 5.5 Danh sách đơn hàng

- **DataTable server-side** (Laravel paginate)
- Filter theo: ngày, trạng thái, CTV, Sale, OPS phụ trách
- Role-based filter tự động:
  - CTV → chỉ thấy đơn của mình
  - Sale → thấy đơn mình + CTV phụ trách
  - Admin/Ketoan/OPS/Manager → thấy tất cả
- Cột hiển thị tùy role (theo báo cáo ở features-old-system.md)

### 5.6 Chi tiết đơn hàng

- **Tab Thông tin**: toàn bộ JSON fields (info_sender, info_receiver, dichvu)
- **Tab Thanh toán**: cước bản, cước vốn, phụ phí, VAT, lợi nhuận
- **Tab Lịch sử**: table_order_history
- **Tab Ảnh**: table_order_photo, table_order_photo_thucte, table_order_photo_xuatkho
- **Tab Kiện hàng**: table_order_package, table_order_package_thucte

---

## 6. MODULE CÔNG NỢ

### 6.1 Quy trình

```
1. Ketoan tạo công nợ → chọn CTV + khoảng ngày
2. Hệ thống tự động lấy đơn (bill_status != HUY, payment_status != DA THANH TOAN)
3. Ketoan nhập cước bản cho từng đơn trong trang Order → Payment
4. Ketoan "Chốt công nợ" → status=DA_CHOT, đặt hạn thanh toán, cập nhật payment_status
5. (Cron) Quá hạn → status=QUA_HAN
6. Khách thanh toán → Ketoan "Thanh toán công nợ" → status=DA THANH TOAN
7. Ketoan "Làm mới công nợ" → xóa chi tiết cũ, lấy lại đơn mới
```

### 6.2 Các bảng cần dùng

```
CongNo        — phiếu công nợ CTV
CongNoDetail  — đơn trong công nợ (id_congno, id_order)
CongNoDaily       — phiếu công nợ đại lý
CongNoDailyDetail — đơn trong công nợ đại lý
```

---

## 7. MODULE PICKUP

### 7.1 Quy trình

```
Tạo pickup → Mới tạo (413)
Shipper nhận pickup → Đang lấy hàng (453) + thông tin pickup (phương tiện, số kiện, cân nặng)
Shipper xác nhận lấy → Đã lấy hàng (414) + upload ảnh
```

### 7.2 Shipper Layout

- Route `/pickup/shipper` dùng `ShipperLayout.vue`
- Chỉ hiển thị pickup được giao cho shipper đó
- Không có sidebar, giao diện đơn giản cho mobile

---

## 8. MODULE KIỂM HÀNG

### 8.1 Quy trình

```
1. Scan barcode đơn → tìm order → hiển thị kiện hàng thực tế
2. OPS nhập ghi chú kiểm hàng + upload ảnh cho từng kiện
3. Action "Cập nhật" → kiemhang_status = 1 (DA_KIEM)
4. Action "Chốt bill" → kiemhang_status = 2 (DA_CHOT)
```

---

## 9. MODULE TẢI HÀNG (PACKAGES)

### 9.1 Quy trình

```
Tạo lô → Mới tạo (489)
Thêm đơn vào lô → Đã cập nhật (490)
Xuất kho → Đã xuất kho (491) + upload ảnh xuất kho
Đang phát hàng (492)
```

---

## 10. MODULE BÁO CÁO & EXPORT EXCEL

### 10.1 Các loại báo cáo

| Role | Báo cáo | Cột chính |
|------|---------|------------|
| Admin | Full report | 60+ cột: cước bản, cước vốn, lợi nhuận, VAT... |
| Ketoan | Full + cước đủ | |
| Sale | Cước bán, đơn của mình + CTV | |
| OPS | Đơn đã xuất kho, pickup | |
| CS | Tracking, khiếu nại | |
| Manager | Full report | |

### 10.2 Template Excel

- Dùng PhpSpreadsheet
- Template: `storage/app/excel/templates/report_admin.xlsx`, `report_sale.xlsx`, `report_ketoan.xlsx`, `report_manager.xlsx`, `report_cs.xlsx`, `report_ops.xlsx`, `template_invoice.xlsx`, `template_debit.xlsx`
- Export từ controller → stream download

---

## 11. MODULE TRACKING (TrackingMore API)

### 11.1 Integration

```php
// app/Services/TrackingService.php
class TrackingService {
    // 1. Detect courier: TrackingMore::courier()->detect($trackingNumber)
    // 2. Get tracking history: TrackingMore::tracking()->getTrackingResults($tracking_id, $courier_code)
    // 3. Save vào table_id_tracking
    // 4. Update table_order_history với lịch sử mới
}
```

### 11.2 Bảng liên quan

```
table_id_tracking     — tracking_id, tracking_numbers, courier_code, id_order, id_package
table_order_history   — lịch sử trạng thái
```

---

## 12. MODULE NHÂN SỰ & KHÁCH HÀNG

### 12.1 Nhân sự nội bộ (table_user)

- CRUD tài khoản: username, password, fullname, code, phone, email
- Gán roles qua pivot `table_user_has_roles`
- Thông tin bổ sung trong `options` JSON: dim, hoahong, tenlienhe, cccd, masothue, address...
- CTV có `id_sale` để biết Sale phụ trách

### 12.2 Khách hàng (table_member)

- CRUD: type=`sender` hoặc `receiver`
- Có thể gán `id_sale`, `id_ctv` (CTV phụ trách)
- `options` JSON: tenlienhe, address, cccd, masothue

---

## 13. MODULE CATEGORIES (table_news)

### 13.1 Quản lý danh mục

```
Admin CRUD toàn bộ danh mục từ table_news:
  - dich-vu, dich-vu-chi-tiet, chi-nhanh-nhan-hang, dai-ly
  - hang-bay, doi-tac-chung-chuyen, dich-vu-di-kem
  - tinh-trang-don, loai-buu-gui, ly-do-gui-hang, hinh-thuc-gui-hang
  - delivery-term, hinh-thuc-van-chuyen, country
  - trang-thai-pickup, trang-thai-thanh-toan-khach-hang
  - trang-thai-thanh-toan-ncc, trang-thai-cong-no
  - phuong-tien, phu-phi-mua, phu-phi-ban
  - loai-chi-ho, loai-chi-hhkh, trang-thai-chi-ho
  - ty-gia-tien-te, vsvx
```

---

## 14. THỨ TỰ ƯU TIÊN XÂY DỰNG

```
GIAI ĐOẠN 1: Nền tảng
  1. Auth — Login, logout, role redirect
  2. Layouts — AppLayout, ShipperLayout
  3. Enums — BillStatus, PaymentStatus, PickupStatus, KiemHangStatus, CongNoStatus, UserRole
  4. Middleware — RoleMiddleware
  5. Policies — OrderPolicy, CongNoPolicy, PickupPolicy

GIAI ĐOẠN 2: Core Modules
  6. Dashboard — Stats cards theo role
  7. Order Create — Multi-step form (8 bước)
  8. Order List — DataTable server-side, filter theo role
  9. Order Detail — Tabs: info, payment, history, photos, packages

GIAI ĐOẠN 3: Operations
 10. Pickup — CRUD + workflow (413→453→414)
 11. KiemHang — Scan barcode + check packages
 12. Packages — Tải hàng, xuất kho

GIAI ĐOẠN 4: Business
 13. CongNo — CRUD + workflow (chốt → thanh toán)
 14. CTV Management — CRUD + link với Sale
 15. Customer Management — CRUD sender/receiver

GIAI ĐOẠN 5: Reports & Integrations
 16. Reports — Báo cáo Excel 6 role
 17. Tracking — TrackingMore API integration
 18. Categories CRUD — Quản lý table_news

GIAI ĐOẠN 6: Finishing
 19. Settings — Cấu hình hệ thống (table_setting)
 20. User Management — CRUD user + gán role
 21. Notifications — Thông báo realtime (Laravel Echo / SSE)
```

---

## 15. MODEL RELATIONSHIPS CẦN KHAI BÁO

```php
// app/Models/Order.php
class Order extends Model {
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'id_create'); }
    public function sale(): BelongsTo { return $this->belongsTo(User::class, 'id_sale'); }
    public function ctv(): BelongsTo { return $this->belongsTo(User::class, 'id_ctv'); }
    public function ketoan(): BelongsTo { return $this->belongsTo(User::class, 'id_ketoan'); }
    public function ops(): BelongsTo { return $this->belongsTo(User::class, 'id_ops'); }
    public function manager(): BelongsTo { return $this->belongsTo(User::class, 'id_manager'); }
    public function cs(): BelongsTo { return $this->belongsTo(User::class, 'id_cs'); }
    public function shipper(): BelongsTo { return $this->belongsTo(User::class, 'id_shipper'); }
    public function status(): BelongsTo { return $this->belongsTo(News::class, 'bill_status'); }
    public function pickup(): HasOne { return $this->hasOne(Pickup::class, 'id_order'); }
    public function packages(): HasMany { return $this->hasMany(OrderPackage::class, 'id_order'); }
    public function packagesThucte(): HasMany { return $this->hasMany(OrderPackageThucte::class, 'id_order'); }
    public function history(): HasMany { return $this->hasMany(OrderHistory::class, 'id_order'); }
    public function notes(): HasMany { return $this->hasMany(OrderNote::class, 'id_order'); }
    public function photos(): HasMany { return $this->hasMany(OrderPhoto::class, 'id_order'); }
    public function congnos(): HasMany { return $this->belongsToMany(CongNo::class, 'congno_detail', 'id_order', 'id_congno'); }
    public function congnosDaily(): HasMany { return $this->belongsToMany(CongNoDaily::class, 'congno_daily_detail', 'id_order', 'id_congno'); }
    public function tracking(): HasMany { return $this->hasMany(IdTracking::class, 'id_order'); }
}

// app/Models/User.php
class User extends Model {
    public function roles(): BelongsToMany { return $this->belongsToMany(Role::class, 'user_has_roles', 'id_user', 'id_role'); }
    public function permissions(): BelongsToMany { return $this->belongsToMany(Permission::class, 'user_has_permissions', 'id_user', 'id_permission'); }
    public function ctvs(): HasMany { return $this->hasMany(User::class, 'id_sale')->whereRole('ctv'); }
    public function orders(): HasMany { return $this->hasMany(Order::class, 'id_sale'); }
}

// app/Models/Member.php
class Member extends Model {
    public function sale(): BelongsTo { return $this->belongsTo(User::class, 'id_sale'); }
    public function ctv(): BelongsTo { return $this->belongsTo(User::class, 'id_ctv'); }
}
```

---

## 16. API ENDPOINTS (Internal)

```
GET  /api/provinces              — Danh sách tỉnh/thành
GET  /api/districts?province_id= — Danh sách quận/huyện
GET  /api/wards?district_id=     — Danh sách phường/xã

GET  /api/ctvs                   — Danh sách CTV
GET  /api/ctvs?sale_id=          — CTV theo Sale

GET  /api/members?type=sender    — Người gửi
GET  /api/members?type=receiver  — Người nhận
GET  /api/members?ctv_id=        — Khách theo CTV

GET  /api/categories?type=dich-vu           — Dịch vụ
GET  /api/categories?type=chi-nhanh-nhan-hang
GET  /api/categories?type=dai-ly
GET  /api/categories?type=hang-bay
GET  /api/categories?type=dich-vu-di-kem
GET  /api/categories?type=tinh-trang-don
GET  /api/categories?type=loai-buu-gui
GET  /api/categories?type=country
... (tất cả các type trong table_news)

GET  /api/tracking/detect?number= — Detect hãng vận chuyển
GET  /api/tracking/history?id=    — Lịch sử tracking

POST /api/orders/:id/payment     — Cập nhật thanh toán đơn
```

---

## 17. CẤU HÌNH & CONSTANTS

```php
// config/vau.php
return [
    'order_prefix' => 'AVN',
    'dim_default' => 5000,        // DIM mặc định
    'weight_round_threshold' => 21, // Ngưỡng làm tròn cân nặng
    'trackingmore_api_key' => env('TRACKINGMORE_API_KEY'),
    'invoice_templates_path' => storage_path('app/excel/templates'),
];
```

---

## 18. LARAVEL POLICIES

```php
// app/Policies/OrderPolicy.php
public function viewAny(User $user): bool { return true; }
public function view(User $user, Order $order): bool {
    if ($user->hasRole('Admin') || $user->hasRole('Ketoan') || $user->hasRole('OPS') || $user->hasRole('Manager')) return true;
    if ($user->hasRole('CTV')) return $order->id_ctv === $user->id;
    if ($user->hasRole('Sale')) return $order->id_sale === $user->id || $order->ctv?->id_sale === $user->id;
    return false;
}
public function create(User $user): bool { return in_array($user->primaryRole, ['Admin','Ketoan','Sale','Manager','CTV']); }
public function update(User $user, Order $order): bool { /* same as view + check ownership */ }
public function delete(User $user, Order $order): bool { return $user->hasRole('Admin'); }
public function updatePayment(User $user, Order $order): bool { return $user->hasRole('Admin') || $user->hasRole('Ketoan'); }
```

---

## 19. CRON JOBS CẦN THIẾT

```php
// app/Console/Commands/CheckCongNoOverdue.php
// Chạy mỗi ngày: kiểm tra công nợ quá hạn → status = QUA_HAN

// app/Console/Commands/SyncTrackingMore.php
// Chạy mỗi giờ: cập nhật tracking từ TrackingMore API cho các đơn đang vận chuyển

// app/Console/Kernel.php
$schedule->command('vau:check-congno-overdue')->daily();
// $schedule->command('vau:sync-tracking')->hourly();
```

---

## 20. LƯU Ý KỸ THUẬT QUAN TRỌNG

1. **Plain-text password**: `table_user.password` lưu không hash. Override `setPasswordAttribute` trong User model để so sánh trực tiếp.
2. **JSON columns**: Cast `info_sender`, `info_receiver`, `dichvu`, `payment`, `info_ctv` trong model để truy cập như object.
3. **Prefix `table_`**: Database connection MySQL đã set `'prefix' => 'table_'`. Models chỉ dùng tên bảng không prefix.
4. **Status as INT**: Không dùng enum string cho status trong DB — dùng ID số từ `table_news`.
5. **HasTable guards**: Tất cả migrations giữ nguyên `hasTable()`/`hasColumn()` để an toàn khi tái sử dụng DB cũ.
6. **Mã đơn tự sinh**: Dùng mutex lock (`Cache::lock`) khi generate mã để tránh race condition.
7. **DIM từ CTV**: Mỗi CTV có DIM riêng trong `user.options['dim']`, dùng để tính v_weight.
8. **Multi-role users**: Một user có thể có nhiều role — dùng `primaryRole` (role đầu tiên) để xác định redirect sau login.
9. **Spatie morphClass**: DB cũ lưu `model_type = 'AppModelsUser'` (không có `\`). Override `getMorphClass()` trong User model.
10. **Guard name**: Thêm `guard_name = 'web'` vào `table_roles` và `table_permissions` để tương thích Spatie.

---

## 21. PRIMEFLEX & PRIMEVUE USAGE GUIDE

### 21.1 Cài đặt

```bash
npm install primevue @primevue/themes primeicons
```

### 21.2 Setup trong Inertia (resources/js/app.js)

```js
import { createInertiaApp } from '@inertiajs/vue3'
import { createApp } from 'vue'
import PrimeVue from 'primevue/config'
import Aura from '@primevue/themes/aura'

createInertiaApp({
  resolve: name => {
    const pages = import.meta.glob('Pages/**/*.vue', { eager: true })
    return pages[`./Pages/${name}.vue`]
  },
  setup({ el, App, props, plugin }) {
    return createApp({ render: () => h(App, props) })
      .use(plugin)
      .use(PrimeVue, {
        theme: {
          preset: Aura,
          options: {
            darkModeSelector: '.dark-mode',
            cssLayer: false
          }
        }
      })
      .mount(el)
  }
})
```

### 21.3 Quy ước sử dụng PrimeVue Components

#### Layout: dùng CSS Grid / Flex (không dùng PrimeFlex để tránh conflict với Tailwind)

```
┌──────────────────────────────────────────┐
│  Sidebar (240px) │  Main Content          │
│  (fixed)         │  (flex-1, overflow)    │
└──────────────────────────────────────────┘
```

#### DataTable cho Orders (Index.vue)
```vue
<DataTable
  :value="orders"
  :paginator="true"
  :rows="20"
  :rowsPerPageOptions="[20, 50, 100]"
  v-model:filters="filters"
  v-model:selection="selectedOrders"
  dataKey="id"
  removableSort
  :loading="loading"
  paginatorTemplate="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown"
>
  <Column field="numb" header="Mã đơn" sortable />
  <Column field="bill_status" header="Trạng thái">
    <template #body="{ data }">
      <StatusBadge :status="data.bill_status" />
    </template>
  </Column>
  <Column field="info_sender.fullname" header="Người gửi" />
  <Column field="info_receiver.fullname" header="Người nhận" />
  <Column field="created_at" header="Ngày tạo" sortable />
  <Column header="Thao tác">
    <template #body="{ data }">
      <Button icon="pi pi-eye" severity="info" text rounded @click="viewOrder(data)" />
      <Button icon="pi pi-pencil" severity="warning" text rounded @click="editOrder(data)" />
    </template>
  </Column>
</DataTable>
```

#### Form inputs cho multi-step Order Create
```vue
<!-- Step 1: Chọn CTV -->
<Select
  v-model="form.ctv_id"
  :options="ctvOptions"
  optionLabel="fullname"
  optionValue="id"
  placeholder="Chọn Cộng tác viên"
  filter
  class="w-full"
/>

<!-- Step 5: Kiện hàng -->
<InputNumber
  v-model="package.length"
  mode="decimal"
  :minFractionDigits="1"
  :maxFractionDigits="2"
  suffix=" cm"
/>

<!-- MultiSelect dịch vụ đi kèm -->
<MultiSelect
  v-model="form.dichvu.dichvudikem"
  :options="categories.dichvuDikem"
  optionLabel="namevi"
  optionValue="id"
  placeholder="Chọn dịch vụ đi kèm"
  class="w-full"
  display="chip"
/>

<!-- Checkbox lưu người gửi -->
<Checkbox v-model="form.save_sender" binary inputId="save_sender" />
<label for="save_sender" class="ml-2">Lưu người gửi</label>

<!-- File upload ảnh đơn hàng -->
<FileUpload
  mode="basic"
  accept="image/*"
  :maxFileSize="5000000"
  chooseLabel="Chọn ảnh"
  @select="onPhotoSelect"
  :multiple="true"
/>
```

#### Dialog cho confirm actions
```vue
<Dialog v-model:visible="showConfirmDialog" header="Xác nhận" :modal="true">
  <p>Bạn có chắc chắn muốn xác nhận đơn hàng này?</p>
  <template #footer>
    <Button label="Hủy" severity="secondary" @click="showConfirmDialog = false" />
    <Button label="Xác nhận" @click="confirmOrder" />
  </template>
</Dialog>

<ConfirmDialog />
<Toast />
<Toast position="top-right" />
```

#### Badge trạng thái đơn hàng
```vue
<!-- StatusBadge.vue -->
<script setup>
import Badge from 'primevue/badge'
import Tag from 'primevue/tag'

const statusColors = {
  416: { sev: 'info', label: 'Mới tạo' },
  417: { sev: 'success', label: 'Đã xác nhận' },
  418: { sev: 'success', label: 'Đã nhận hàng' },
  419: { sev: 'warn', label: 'Duyệt xuất' },
  420: { sev: 'warn', label: 'Đang phát' },
  421: { sev: 'warn', label: 'Cập bến' },
  422: { sev: 'success', label: 'Đã giao' },
  423: { sev: 'danger', label: 'Hủy' },
  424: { sev: 'danger', label: 'Cảnh báo' },
}
</script>
<template>
  <Tag :value="statusColors[status]?.label ?? status" :severity="statusColors[status]?.sev ?? 'secondary'" />
</template>
```

#### Stepper cho Order Create
```vue
<Steps :model="steps" :activeIndex="currentStep" :readonly="false" />
```

### 21.4 Danh sách PrimeVue components sử dụng

| Component | Module | Ghi chú |
|----------|--------|---------|
| `DataTable` | Orders, Pickups, CongNo, KiemHang | Server-side paginate |
| `Column` | Tất cả DataTable | sortable, filter |
| `Paginator` | DataTable tùy chỉnh | |
| `InputText` | Forms | |
| `InputNumber` | Packages, Payment | mode="decimal" |
| `Textarea` | Notes, Ghi chú | |
| `Select` | CTV, Province, Category dropdowns | filter=true |
| `MultiSelect` | Dịch vụ đi kèm, Tình trạng đơn | display="chip" |
| `Checkbox` | Lưu người gửi/nhận | binary |
| `RadioButton` | Chọn loại khách hàng | |
| `FileUpload` | Upload ảnh đơn, pickup, kiểm hàng | |
| `Dialog` | Confirm, Chi tiết nhanh | header, footer slots |
| `Toast` + `ConfirmDialog` | Thông báo, Xác nhận action | |
| `Badge` / `Tag` | StatusBadge | severity map |
| `Steps` | Order Create multi-step | |
| `Skeleton` | Loading state | |
| `ProgressSpinner` | Full page loading | |
| `Menu` | Context menu đơn hàng | |
| `Toolbar` | Page header | |
| `Card` | Dashboard stats, Order Detail | |
| `Divider` | Section separator | |
| `OverlayPanel` | Dropdown filters | |

### 21.5 PrimeVue v4 Theme Config (Aura preset)

```js
// resources/js/presets/aura-vau.js
// Override Aura preset với màu brand của hệ thống
// Màu chính: theo role colors trong table_roles
export const vauPreset = {
  semantic: {
    primary: {
      50: '{indigo.50}',
      100: '{indigo.100}',
      // ...
    },
    colorScheme: {
      light: {
        surface: {
          0: '#ffffff',
          50: '#f8fafc',
          // ...
        }
      },
      dark: {
        surface: {
          0: '#0f172a',
          // ...
        }
      }
    }
  }
}
```

### 21.6 Lưu ý khi dùng PrimeVue với Inertia

1. **Không dùng PrimeFlex**: Dùng Tailwind CSS grid/flex thay vì PrimeFlex để tránh conflict specificity. Chỉ dùng PrimeVue components (Button, DataTable, Form elements).
2. **Tunnel `h()`**: Khi dùng `<component :is="h(PrimevueComponent)">` trong Inertia page, truyền props trực tiếp không qua `attrs`.
3. **i18n labels**: PrimeVue v4 hỗ trợ `locale` — dùng tiếng Việt cho labels: `{ noResultsText: 'Không tìm thấy', ... }`.
4. **Dark mode**: Toggle `.dark-mode` class trên `<html>` để switch PrimeVue theme.
5. **Form validation**: Dùng `vee-validate` hoặc `@vee-validate/rules` cho form validation, không dùng PrimeVue validation vì form tồn tại qua nhiều step.

