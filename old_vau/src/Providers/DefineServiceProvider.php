<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */
namespace NINACORE\Providers;
use NINACORE\Core\ServiceProvider;
use NINACORE\Helpers\Nina;
use Carbon\Carbon;
class DefineServiceProvider extends ServiceProvider
{
    protected $defer = true;
    public function register(): void
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        Carbon::setLocale('vi');
        define('MOI_TAO', 416);
        define('DA_XAC_NHAN', 417);
        define('DA_NHAN_HANG', 418);
        define('DUYET_XUAT_HANG', 419);
        define('DANG_PHAT_HANG', 420);
        define('CAP_BEN', 421);
        define('DA_GIAO', 422);
        define('HUY', 423);
        define('CAUTION', 424);
        define('CUSTOM_RELEASING', 425);
        define('RETURN_ORDER', 426);
        //Thanh toán khách hàng
        define('CHUA_THANH_TOAN', 409);
        define('DA_NHAP_CUOC_BAN', 410);
        define('DA_CHOT_CUOC_BAN', 488);
        define('DA_CHOT_CONG_NO', 411);
        define('DA_THANH_TOAN', 412);
        // Thanh toán NCC
        define('CHUA_THANH_TOAN_NCC', 407);
        define('DA_THANH_TOAN_NCC', 408);
        //Tải hàng
        define('TAIHANG_MOI_TAO', 489);
        define('TAIHANG_DA_CAP_NHAT', 490);
        define('TAIHANG_DA_XUAT_KHO', 491);
        define('TAIHANG_DANG_PHAT_HANG', 492);
        define('TAIHANG_HUY', 493);
        //Công nợ
        define('CONG_NO_MOI_TAO', 484);
        define('CONG_NO_DA_CHOT', 481);
        define('CONG_NO_DA_THANH_TOAN', 483);
        define('CONG_NO_HUY', 486);
        define('CONG_NO_QUA_HAN', 487);
        //Phân quyền
        define('ADMIN', 'Admin');
        define('SALE', 'sale');
        define('KETOAN', 'ketoan');
        define('OPS', 'ops');
        define('CS', 'cs');
        define('MANAGER', 'manager');
        define('CTV', 'ctv');
        define('SHIPPER', 'shipper');
        // PickUp
        define('PICKUP_MOI_TAO', 413);
        define('PICKUP_DANG_LAY_HANG', 453);
        define('PICKUP_DA_LAY_HANG', 414);
        // Kiểm hàng
        define('KIEMHANG_CHUA_KIEM', 0);
        define('KIEMHANG_DA_KIEM', 1);
        define('KIEMHANG_DA_CHOT', 2);
    }
}