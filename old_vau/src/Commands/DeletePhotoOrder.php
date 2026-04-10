<?php
namespace NINACORE\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Helper\ProgressBar;
use Carbon\Carbon;
use NINACORE\Core\Support\Facades\File;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use NINACORE\Models\OrdersModel;

class DeletePhotoOrder extends Command
{
    protected static $defaultName = 'order:delete-photo';
    protected static $defaultDescription = 'Xóa ảnh đơn hàng không còn sử dụng';
    protected function configure(){
        $this->setName('order:delete-photo')->setDescription('Xóa ảnh đơn hàng không còn sử dụng');
    }
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $timeDelete = Carbon::now()->subDays(30)->startOfDay();
        $orders = OrdersModel::where('created_at', '<', $timeDelete)
            ->where('bill_status', DA_GIAO)
            ->get();
        foreach ($orders as $item) {
            foreach($item->photos as $v){
                if(!empty($v->photo)){
                    File::delete(upload('order', $v->photo, true));
                }
                $v->delete();
            }
            foreach($item->photos_xuatkho as $v){
                if(!empty($v->photo)){
                    File::delete(upload('order', $v->photo, true));
                }
                $v->delete();
            }
            foreach($item->photos_thucte as $v){
                if(!empty($v->photo)){
                    File::delete(upload('order', $v->photo, true));
                }
                $v->delete();
            }
        }
        $output->writeln("✅ Phát hiện " . $orders->count() . " đơn hàng có ảnh cần xóa");
        return Command::SUCCESS;
    }
}
