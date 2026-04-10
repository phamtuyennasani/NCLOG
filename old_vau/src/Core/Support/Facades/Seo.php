<?php /******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.1.1 
 * Date 18-09-2024
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Core\Support\Facades;

/**
 * @method static void set(string $key, string $value)
 * @method static mixin get(string $key)
 * @method static array setSeoData(array $data, string|null $path, string|null $table)
 */
class Seo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'seo';
    }
}