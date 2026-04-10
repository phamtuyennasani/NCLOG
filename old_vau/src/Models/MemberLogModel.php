<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.0
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Models;

use NINACORE\Database\Eloquent\Factories\HasFactory;
use NINACORE\Database\Eloquent\Model;

class MemberLogModel extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'member_log';
}
