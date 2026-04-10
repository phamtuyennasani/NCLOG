<?php
namespace NINACORE\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Helper\ProgressBar;
use Carbon\Carbon;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use NINACORE\Models\CongNoModel;

class CheckCongNoCommand extends Command
{
    protected static $defaultName = 'congno:check';
    protected static $defaultDescription = 'Cập nhật công nợ quá hạn mỗi ngày';
    protected function configure()
    {
        $this->setName('congno:check')
            ->setDescription('Cập nhật công nợ quá hạn mỗi ngày');
    }
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $count = CongNoModel::where('hanthanhtoan', '<', Carbon::now())->whereIn('status', [CONG_NO_MOI_TAO, CONG_NO_DA_CHOT])->update(['status'=>CONG_NO_QUA_HAN]);
        $output->writeln("✅ Đã cập nhật $count công nợ quá hạn vào lúc: " . Carbon::now()->format('d/m/Y H:i:s'));
        return Command::SUCCESS;
    }
}
