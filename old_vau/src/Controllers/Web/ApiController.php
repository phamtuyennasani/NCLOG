<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NINACORE\Controllers\Web;

use Illuminate\Http\Request;
use NINACORE\Controllers\Controller;
use NINACORE\Models\PhotoModel;
use NINACORE\Models\SettingModel;
use NINACORE\Models\NewsModel;
use NINACORE\Models\ProductModel;
use NINACORE\Models\NewslettersModel;
use NINACORE\Models\StaticModel;
use NINACORE\Core\Container;
use NINACORE\Core\Support\Facades\View;
use NINACORE\Core\Support\Facades\Func;
use NINACORE\Core\Support\Facades\File;
use NINACORE\Core\Support\Facades\Email;
use NINACORE\Models\MemberModel;
use NINACORE\Models\OrdersModel;
use NINACORE\Traits\TraitSave;
use NINACORE\Models\VSVXModel;
use NINACORE\Models\UserModel;
use NINACORE\Models\CongNoModel;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use NINACORE\DatabaseCore\Capsule\Manager as DB;
use NINACORE\Helpers\TrackingMore\Facade\TrackingMore;
use DateTime;
class ApiController
{
    use TraitSave;
    public function index(Request $request, $method = '')
    {
        match ($method) {
            'change-numb' => $this->changeNumb($request),
            'check-code' => $this->checkCode($request),
            'check-username' => $this->checkUsername($request),
            'get-ctv-by-sale' => $this->getCtvBySale($request),
            'get-khachhang-by-ctv' => $this->getKhachHangByCtv($request),
            'update-vsvx' => $this->updateVSVX($request),
            'delete-vsvx' => $this->deleteVSVX($request),
            'load-popup' => $this->loadPopup($request),
            'xuat-report' => $this->xuatReport($request),
            'xuat-debit' => $this->xuatDebit($request),
            'xuat-cong-no-debit' => $this->xuatCongNoDebit($request),
            'xuat-debit-ca-nhan' => $this->xuatDebitCaNhan($request),
            'gui-email-debit' => $this->guiEmailDebit($request),
            'export-invoice' => $this->exportInvoice($request),
            'export-invoice-ncc' => $this->exportInvoiceNCC($request),
            'detect-courier' => $this->detectCourier($request),
            default => json_encode(['status' => 'error', 'message' => 'Method không tồn tại']),
        };
    }
    public function detectCourier(Request $request){
        $tracking_number = $request->input('tracking_number',null);
        if(empty($tracking_number)){
            return response()->json(['status' => 'error', 'message' => 'Thiếu tracking number. Vui lòng thử lại']);
        }
        $courier = TrackingMore::courier()->detect(['tracking_number' => $tracking_number]);
        if(empty($courier) || $courier['meta']['code'] != 200){
            return response()->json(['status' => 'error', 'message' => 'Không tìm thấy đơn vị vận chuyển. Vui lòng thử lại']);
        }

        return response()->json(['status' => 'success', 'data' => $courier['data']]);
    }
    public function exportInvoice(Request $request){
        $id_order = $request->input('id_order',null);
        $order = OrdersModel::find($id_order);
        $id_ctv = $order->id_ctv?:0;
        if(!empty($id_ctv)){
            $info_ctv = UserModel::find($id_ctv);
            $dataSender['company'] = $info_ctv->fullname ?? '';
            $dataSender['tenlienhe'] = $info_ctv->options['tenlienhe'] ?? '';
            $dataSender['address'] = $info_ctv->options['address'] ?? '';
            $dataSender['masothue'] = $info_ctv->options['cccd'] ?? '';
            $dataSender['phone'] = $info_ctv->phone ?? '';
            $dataSender['email'] = $info_ctv->email ?? '';
            $dataSender['city'] = $info_ctv?->city?->namevi ?? '';
            $dataSender['ward'] = $info_ctv?->ward?->namevi ?? '';
        }else{
            $dataSender['company'] = $order->info_sender['company'] ?? '';
            $dataSender['tenlienhe'] = $order->info_sender['fullname'] ?? '';
            $dataSender['address'] = $order->info_sender['address'] ?? '';
            $dataSender['phone'] = $order->info_sender['phone'] ?? '';
            $dataSender['email'] = $order->info_sender['email'] ?? '';
            $dataSender['city'] = $order->city?->namevi ?? '';
            $dataSender['ward'] = $order->ward?->namevi ?? '';
            $dataSender['masothue'] = '';
        }

        $templatePath = upload_path('excel/template_invoice.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        //Shipper Info
        $sheet->setCellValue('D3', $dataSender['company']);
        $sheet->setCellValue('D4', $dataSender['masothue']);
        $sheet->setCellValue('D5', $dataSender['address']);
        $sheet->setCellValue('D6', $dataSender['ward'].', '.$dataSender['city']);
        $sheet->setCellValue('D7', 'VIET NAM');
        $sheet->setCellValue('D8', $dataSender['tenlienhe']);
        $sheet->setCellValue('D9', $dataSender['phone']);
        $sheet->setCellValue('D10', $dataSender['email']);
        //Receiver Info
        $sheet->setCellValue('D13', $order->info_receiver['company'] ?? '');
        $sheet->setCellValue('D14', $order->info_receiver['address'] ?? '');
        $sheet->setCellValue('D15', $order->info_receiver['postcode'] ?? '');
        $sheet->setCellValue('D16', ($order->info_receiver['state'] ?? '').', '.($order->country->name ?? ''));
        $sheet->setCellValue('D17', $order->info_receiver['tenlienhe'] ?? '');
        $sheet->setCellValue('D18', $order->info_receiver['mavung'].' '.($order->info_receiver['phone'] ?? ''));
        $sheet->setCellValue('D19', $order->info_receiver['email'] ?? '');
        //Info Order
        $sheet->setCellValue('J3', '=TODAY()'); 
        $sheet->getStyle('J3')->getNumberFormat()->setFormatCode('dd/mm/yyyy');     
        $sheet->setCellValue('J4', $order->id_bill ?? '');
        $sheet->setCellValue('J5', $order->getdichvu->name ?? '');
        $sheet->setCellValue('J6', $order->packageorder->count() ?? 0);
        $sheet->setCellValue('J7', $order->cannangg ?? 0);
        $rowStartDimensionsX = 8;
        $rowEndDimensionsX = 20;
        $staticRow = 22;
        $startRow = 22;
        $endStaticRow = 23;
        if ($order->packageorder->count() > 12) {
            $sheet->insertNewRowBefore($rowEndDimensionsX, intval($order->packageorder->count() - 12));
            $staticRow +=intval($order->packageorder->count() - 12);
            $startRow +=intval($order->packageorder->count() - 12);
            $endStaticRow +=intval($order->packageorder->count() - 12);
        }
        foreach ($order->packageorder as $k => $v) {
            $dimensions = ($v->length ?: 0) . ' x ' . ($v->width ?: 0) . ' x ' . ($v->height ?: 0);
            $sheet->setCellValue('J' . $rowStartDimensionsX, $dimensions);
            $sheet->getStyle('J' . $rowStartDimensionsX)->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('J' . $rowStartDimensionsX)->getFont()->setName('Times New Roman')->setSize(12)->setBold(false);
            $rowStartDimensionsX+=1;
        }
        $addRow = $order->invoices->count() ?? 0;
        $currentRow = $staticRow;
        $rowsNeeded = $addRow - 1;
        if ($rowsNeeded > 0) {
            $sheet->insertNewRowBefore($endStaticRow, $rowsNeeded);
            $endStaticRow += $rowsNeeded;
        }
        foreach ($order->invoices as $k => $v) {
            $currentRow++;
            $sheet->getRowDimension($currentRow)->setRowHeight(30);
            $sheet->setCellValue('B' . $currentRow, $k + 1);
            $sheet->setCellValue('C' . $currentRow, $v['tenhang']);
            $sheet->setCellValue('F' . $currentRow, $v['hscode']);
            $sheet->setCellValue('G' . $currentRow, $v['xuatxu']);
            $sheet->setCellValue('H' . $currentRow, $v['soluong'] . ' ' . (NewsModel::find($v['loai'])->namevi));
            $sheet->setCellValue('I' . $currentRow, $v['dongia']);
            $sheet->setCellValue('J' . $currentRow, $v['total']);
            $sheet->mergeCells('C' . $currentRow . ':E' . $currentRow);
            $sheet->getStyle('C' . $currentRow)->getAlignment()->setWrapText(true);
            $sheet->getStyle('I' . $currentRow)->getNumberFormat()->setFormatCode('0.00 "USD"');
            $sheet->getStyle('J' . $currentRow)->getNumberFormat()->setFormatCode('0.00 "USD"');
            $range = 'B' . $startRow . ':J' . $currentRow;
            $sheet->getStyle($range)->getAlignment()->setWrapText(true);
            $sheet->getStyle($range)->getFont()->setName('Times New Roman')->setSize(12)->setBold(false);
            $sheet->getStyle($range)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($range)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('C' . $startRow . ':C' . $currentRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('C' . $startRow . ':C' . $currentRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        }
        $sheet->setCellValue('J' . ($currentRow + 1), '=SUM(J' . ($startRow + 1) . ':J' . $currentRow . ')');
        $sheet->getStyle('J' . ($currentRow + 1))->getNumberFormat()->setFormatCode('0.00 "USD"');
        $sheet->setCellValue('C' . ($currentRow + 3), $order->lydoguihang->namevi);
        $sheet->setCellValue('C' . ($currentRow + 6), $dataSender['tenlienhe']);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="invoice_'.$order->id_bill.'.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        return false;
        exit();
    }
    public function exportInvoiceNCC(Request $request){
        $id_order = $request->input('id_order',null);
        $order = OrdersModel::find($id_order);
        $id_ctv = $order->id_ctv?:0;
        if(!empty($id_ctv)){
            $info_ctv = UserModel::find($id_ctv);
            $dataSender['company'] = $info_ctv->fullname ?? '';
            $dataSender['tenlienhe'] = $info_ctv->options['tenlienhe'] ?? '';
            $dataSender['address'] = $info_ctv->options['address'] ?? '';
            $dataSender['masothue'] = $info_ctv->options['cccd'] ?? '';
            $dataSender['phone'] = $info_ctv->phone ?? '';
            $dataSender['email'] = $info_ctv->email ?? '';
            $dataSender['city'] = $info_ctv?->city?->namevi ?? '';
            $dataSender['ward'] = $info_ctv?->ward?->namevi ?? '';
        }else{
            $dataSender['company'] = $order->info_sender['company'] ?? '';
            $dataSender['tenlienhe'] = $order->info_sender['fullname'] ?? '';
            $dataSender['address'] = $order->info_sender['address'] ?? '';
            $dataSender['phone'] = $order->info_sender['phone'] ?? '';
            $dataSender['email'] = $order->info_sender['email'] ?? '';
            $dataSender['city'] = $order->city?->namevi ?? '';
            $dataSender['ward'] = $order->ward?->namevi ?? '';
            $dataSender['masothue'] = '';
        }

        $templatePath = upload_path('excel/template_invoice.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        //Shipper Info
        $sheet->setCellValue('D3', $dataSender['company']);
        $sheet->setCellValue('D4', $dataSender['masothue']);
        $sheet->setCellValue('D5', $dataSender['address']);
        $sheet->setCellValue('D6', $dataSender['ward'].', '.$dataSender['city']);
        $sheet->setCellValue('D7', 'VIET NAM');
        $sheet->setCellValue('D8', $dataSender['tenlienhe']);
        $sheet->setCellValue('D9', $dataSender['phone']);
        $sheet->setCellValue('D10', $dataSender['email']);
        //Receiver Info
        $sheet->setCellValue('D13', $order->info_receiver['company'] ?? '');
        $sheet->setCellValue('D14', $order->info_receiver['address'] ?? '');
        $sheet->setCellValue('D15', $order->info_receiver['postcode'] ?? '');
        $sheet->setCellValue('D16', ($order->info_receiver['state'] ?? '').', '.($order->country->name ?? ''));
        $sheet->setCellValue('D17', $order->info_receiver['tenlienhe'] ?? '');
        $sheet->setCellValue('D18', $order->info_receiver['mavung'].' '.($order->info_receiver['phone'] ?? ''));
        $sheet->setCellValue('D19', $order->info_receiver['email'] ?? '');
        //Info Order
        $sheet->setCellValue('J3', '=TODAY()'); 
        $sheet->getStyle('J3')->getNumberFormat()->setFormatCode('dd/mm/yyyy');     
        $sheet->setCellValue('J4', $order->id_bill ?? '');
        $sheet->setCellValue('J5', $order->getdichvu->name ?? '');
        $sheet->setCellValue('J6', $order->packages_daily->count() ?? 0);
        $sheet->setCellValue('J7', $order->cannangg ?? 0);
        $rowStartDimensionsX = 8;
        $rowEndDimensionsX = 20;
        $staticRow = 22;
        $startRow = 22;
        $endStaticRow = 23;
        if ($order->packageorder->count() > 12) {
            $sheet->insertNewRowBefore($rowEndDimensionsX, intval($order->packageorder->count() - 12));
            $staticRow +=intval($order->packageorder->count() - 12);
            $startRow +=intval($order->packageorder->count() - 12);
            $endStaticRow +=intval($order->packageorder->count() - 12);
        }
        foreach ($order->packageorder as $k => $v) {
            $dimensions = ($v->length ?: 0) . ' x ' . ($v->width ?: 0) . ' x ' . ($v->height ?: 0);
            $sheet->setCellValue('J' . $rowStartDimensionsX, $dimensions);
            $sheet->getStyle('J' . $rowStartDimensionsX)->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('J' . $rowStartDimensionsX)->getFont()->setName('Times New Roman')->setSize(12)->setBold(false);
            $rowStartDimensionsX+=1;
        }
        $addRow = $order->invoices->count() ?? 0;
        $currentRow = $staticRow;
        $rowsNeeded = $addRow - 1;
        if ($rowsNeeded > 0) {
            $sheet->insertNewRowBefore($endStaticRow, $rowsNeeded);
            $endStaticRow += $rowsNeeded;
        }
        foreach ($order->invoices_daily as $k => $v) {
            $currentRow++;
            $sheet->getRowDimension($currentRow)->setRowHeight(30);
            $sheet->setCellValue('B' . $currentRow, $k + 1);
            $sheet->setCellValue('C' . $currentRow, $v['tenhang']);
            $sheet->setCellValue('F' . $currentRow, $v['hscode']);
            $sheet->setCellValue('G' . $currentRow, $v['xuatxu']);
            $sheet->setCellValue('H' . $currentRow, $v['soluong'] . ' ' . (NewsModel::find($v['loai'])->namevi));
            $sheet->setCellValue('I' . $currentRow, $v['dongia']);
            $sheet->setCellValue('J' . $currentRow, $v['total']);
            $sheet->mergeCells('C' . $currentRow . ':E' . $currentRow);
            $sheet->getStyle('C' . $currentRow)->getAlignment()->setWrapText(true);
            $sheet->getStyle('I' . $currentRow)->getNumberFormat()->setFormatCode('0.00 "USD"');
            $sheet->getStyle('J' . $currentRow)->getNumberFormat()->setFormatCode('0.00 "USD"');
            $range = 'B' . $startRow . ':J' . $currentRow;
            $sheet->getStyle($range)->getAlignment()->setWrapText(true);
            $sheet->getStyle($range)->getFont()->setName('Times New Roman')->setSize(12)->setBold(false);
            $sheet->getStyle($range)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($range)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('C' . $startRow . ':C' . $currentRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('C' . $startRow . ':C' . $currentRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        }
        $sheet->setCellValue('J' . ($currentRow + 1), '=SUM(J' . ($startRow + 1) . ':J' . $currentRow . ')');
        $sheet->getStyle('J' . ($currentRow + 1))->getNumberFormat()->setFormatCode('0.00 "USD"');
        $sheet->setCellValue('C' . ($currentRow + 3), $order->lydoguihang->namevi);
        $sheet->setCellValue('C' . ($currentRow + 6), $dataSender['tenlienhe']);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="invoice_'.$order->id_bill.'.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        return false;
        exit();
    }
    public function guiEmailDebit(Request $request){
        $id_cong_no = $request->input('id_cong_no',null);
        $setting = \NINACORE\Models\SettingModel::first();
        $item = CongNoModel::find($id_cong_no);
        if(!empty($item->id_ctv)){
            $info_ctv = UserModel::find($item->id_ctv)->toArray();
            $makhachhang = $info_ctv['code'] ?? '';
            $company = $info_ctv['fullname'] ?? '';
            $hotenkhachhang = $info_ctv['options']['tenlienhe'] ?? '';
            $email_ctv = $info_ctv['email'] ?? '';
        }else{
            $makhachhang = '';
            $company = $item->info_sender['company'] ?? '';
            $hotenkhachhang = $item->info_sender['fullname'] ?? '';
            $email_ctv = $item->info_sender['email'] ?? '';
        }
        $template = View::render('component.email.congno', [
            'makhachhang' => $makhachhang,
            'hotenkhachhang' => $hotenkhachhang,
            'company' => $company,
            'macongno' => $item->sohoadon ?? '',
            'ngaytaocongno' => Carbon::parse($item->ngaytaohoadon)->format('d/m/Y'),
            'hanthanhtoan' => Carbon::parse($item->hanthanhtoan)->format('d/m/Y'),
            'giatricongno' => (!empty($item->tongcuoc)) ? number_format($item->tongcuoc,0,',','.') . ' VND' : '-',
            'giatri_dathanhtoan' => (!empty($item->tongcuocdathanhtoan)) ? number_format($item->tongcuocdathanhtoan,0,',','.') . ' VND' : '-',
            'giatri_conlai' => (!empty($item->tongcuocchuathanhtoan)) ? number_format($item->tongcuocchuathanhtoan,0,',','.') . ' VND' : '-',
        ]);
        $subject = "[V/v] Thông báo nhắc thanh toán công nợ mã: " . $item->sohoadon ?? '';
        $arrayEmail = array(
            array(
                "name" => $hotenkhachhang,
                "email" => $email_ctv
            )
        );
        if (!empty($email_ctv)) {
            $configMail = config('type.mail');
            $configMail['email'] = $setting->options['email'];
            Email::send("customer", $arrayEmail, $subject, $template, '', $configMail, $setting);
            return response()->json(['status' => 'success', 'message' => 'Gửi email nhắc thanh toán công nợ thành công!']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Khách hàng chưa có email! Vui lòng cập nhật email trước khi gửi.']);
        }
    }
    public function xuatDebitCaNhan(Request $request){
        $id_ctv = $request->input('id_ctv',null);
        $id_order = $request->input('id_order',null);
        $tygia = request()->tygia_macdinh();
        $items = OrdersModel::query()
            ->where('id', $id_order)
            ->orderBy('created_at', 'asc')->get();
        if(!empty($id_ctv)){
            $info_ctv = UserModel::find($id_ctv)->toArray();
        }else{
            $info_ctv['fullname'] = $items->first()->info_sender['company'] ?? '';
            $info_ctv['options']['address'] = $items->first()->info_sender['address'] ?? '';
            $info_ctv['options']['fullname'] = $items->first()->info_sender['fullname'] ?? '';
            $info_ctv['phone'] = $items->first()->info_sender['phone'] ?? '';
            $info_ctv['email'] = $items->first()->info_sender['email'] ?? '';
        }

        $templatePath = upload_path('excel/template_debit.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('B2', 'BẢNG THEO DÕI CHI TIẾT CÔNG NỢ');
        $sheet->setCellValue('D3',$info_ctv['fullname'] ?? '');
        $sheet->setCellValue('D4',$info_ctv['options']['address'] ?? '');
        $sheet->setCellValue('D5',$info_ctv['phone'] ?? '');
        $sheet->setCellValue('D6',$info_ctv['email'] ?? '');
        
        $currentRow = 9;
        $addRow = $items->count() ?? 0;
        $startRow = 8;
        $endStaticRow = 9;
        $rowsNeeded = $addRow - 1;
        if ($rowsNeeded > 0) {
            $sheet->insertNewRowBefore($endStaticRow, $rowsNeeded);
            $endStaticRow += $rowsNeeded;
        }
        foreach($items as $k => $v){
            $sheet->getRowDimension($currentRow)->setRowHeight(20);
            $sheet->setCellValue('B' . $currentRow, $k + 1);
            $sheet->setCellValue('C' . $currentRow, Date::PHPToExcel(Carbon::parse($v->created_at)));
            $sheet->getStyle('C' . $currentRow)->getNumberFormat()->setFormatCode('d/m/yyyy');
            $sheet->setCellValue('D' . $currentRow, $v->id_bill ?? '');
            $sheet->setCellValue('E' . $currentRow, $v->getdichvu->name ?? '');
            $sheet->setCellValue('F' . $currentRow, $v->info_receiver['company'] ?? '');
            $sheet->setCellValue('G' . $currentRow, $v->country->name ?: '');
            $sheet->setCellValue('H' . $currentRow, $v->packageorder->count() ?: '');
            $sheet->setCellValue('I' . $currentRow, @$v->cannangc ?: '');
            $sheet->setCellValue('J' . $currentRow, ((@$v->cuocbanall['don_gia'] ?: 0) + (@$v->cuocbanall['ppxd_calc'] ?: 0)));
            $sheet->setCellValue('K' . $currentRow, @$v->phuphicuocban ?: '');
            $sheet->setCellValue('L' . $currentRow, @$v->cuocbanall['tong_cuoc_truoc_vat'] ?: '');
            $ghi_chu_sale_cuocban='';
            if(!empty($v->cuocbanall['chi_phi_khac'])){
                $count = count($v->cuocbanall['chi_phi_khac']);
                foreach($v->cuocbanall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_sale_cuocban .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_sale_cuocban .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('M' . $currentRow, $ghi_chu_sale_cuocban);
            $sheet->setCellValue('N' . $currentRow, $v->info_receiver['state'] ?? '');
            $sheet->setCellValue('O' . $currentRow, $v->info_receiver['postcode'] ?? '');
            $sheet->getStyle('A'.$currentRow.':O'.$currentRow)->applyFromArray([
                'font' => [
                    'name' => 'Calibri',
                    'bold' => false,
                    'size' => 12,
                    'color' => ['argb' => 'FF000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFFFFFFF'], 
                ],
            ]);
            $sheet->getStyle('J' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $sheet->getStyle('K' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $sheet->getStyle('L' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $currentRow++;
        }
        $sheet->setCellValue('L' . $currentRow, '=ROUND(SUM(L'.$startRow.':L'.($currentRow-1).'),0)');

        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    public function xuatCongNoDebit(Request $request){
        $id_congno = $request->input('id',null);
        $congno = CongNoModel::find($id_congno);
        $tygia = request()->tygia_macdinh();
        $info_ctv = $congno->ctv;
        $items = $congno->orders()->orderBy('created_at','asc')->get();
        $templatePath = upload_path('excel/template_debit.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 14;
        $title = 'BẢNG KÊ CHI TIẾT CƯỚC CHUYỂN PHÁT TỪ' .((!empty($items->first())) ? ' '.Carbon::parse($items->first()->created_at)->format('d/m/Y') : '').' ĐẾN NGÀY '.((!empty($items->last())) ? Carbon::parse($items->last()->created_at)->format('d/m/Y') : '');
        $sheet->setCellValue('B2', $title);
        $sheet->setCellValue('D3',$info_ctv['fullname'] ?? '');
        $sheet->setCellValue('D4',$info_ctv['options']['address'] ?? '');
        $sheet->setCellValue('D5',$info_ctv['phone'] ?? '');
        $sheet->setCellValue('D6',$info_ctv['email'] ?? '');
        
        $currentRow = 9;
        $addRow = $items->count() ?? 0;
        $startRow = 8;
        $endStaticRow = 9;
        $rowsNeeded = $addRow - 1;
        if ($rowsNeeded > 0) {
            $sheet->insertNewRowBefore($endStaticRow, $rowsNeeded);
            $endStaticRow += $rowsNeeded;
        }
        foreach($items as $k => $v){
            $sheet->getRowDimension($currentRow)->setRowHeight(20);
            $sheet->setCellValue('B' . $currentRow, $k + 1);
            $sheet->setCellValue('C' . $currentRow, Date::PHPToExcel(Carbon::parse($v->created_at)));
            $sheet->getStyle('C' . $currentRow)->getNumberFormat()->setFormatCode('d/m/yyyy');
            $sheet->setCellValue('D' . $currentRow, $v->id_bill ?? '');
            $sheet->setCellValue('E' . $currentRow, $v->getdichvu->name ?? '');
            $sheet->setCellValue('F' . $currentRow, $v->info_receiver['company'] ?? '');
            $sheet->setCellValue('G' . $currentRow, $v->country->name ?: '');
            $sheet->setCellValue('H' . $currentRow, $v->packageorder->count() ?: '');
            $sheet->setCellValue('I' . $currentRow, $v->cannangc ?: '');
            $sheet->setCellValue('J' . $currentRow, ((@$v->cuocbanall['don_gia'] ?: 0) + (@$v->cuocbanall['ppxd_calc'] ?: 0)));
            $sheet->setCellValue('K' . $currentRow, @$v->phuphicuocban ?: '');
            $sheet->setCellValue('L' . $currentRow, @$v->cuocbanall['tong_cuoc_truoc_vat'] ?: '');
            $ghi_chu_sale_cuocban='';
            if(!empty($v->cuocbanall['chi_phi_khac'])){
                $count = count($v->cuocbanall['chi_phi_khac']);
                foreach($v->cuocbanall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_sale_cuocban .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_sale_cuocban .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('M' . $currentRow, $ghi_chu_sale_cuocban);
            $sheet->setCellValue('N' . $currentRow, $v->info_receiver['state'] ?? '');
            $sheet->setCellValue('O' . $currentRow, $v->info_receiver['postcode'] ?? '');

            $sheet->getStyle('A'.$currentRow.':O'.$currentRow)->applyFromArray([
                'font' => [
                    'name' => 'Calibri',
                    'bold' => false,
                    'size' => 12,
                    'color' => ['argb' => 'FF000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFFFFFFF'], 
                ],
            ]);

            $sheet->getStyle('J' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $sheet->getStyle('K' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $sheet->getStyle('L' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $currentRow++;
        }
        $sheet->setCellValue('L' . $currentRow, '=ROUND(SUM(L'.$startRow.':L'.($currentRow-1).'),0)');

        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    public function xuatDebit(Request $request){
        $id_ctv = $request->input('id_ctv',null);
        $list_id_orders = $request->input('list_id',null);
        $tygia = request()->tygia_macdinh();
        $info_ctv = UserModel::find($id_ctv);
        $items = OrdersModel::query()
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            })
            ->when(!empty($list_id_orders), function($q) use ($list_id_orders){
                $q->whereIn('id', $list_id_orders);
            })->orderBy('created_at', 'asc')->get();
        $templatePath = upload_path('excel/template_debit.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 14;
        $title = 'BẢNG KÊ CHI TIẾT CƯỚC CHUYỂN PHÁT TỪ' .((!empty($items->first())) ? ' '.Carbon::parse($items->first()->created_at)->format('d/m/Y') : '').' ĐẾN NGÀY '.((!empty($items->last())) ? Carbon::parse($items->last()->created_at)->format('d/m/Y') : '');
        $sheet->setCellValue('B2', $title);
        $sheet->setCellValue('D3',$info_ctv['fullname'] ?? '');
        $sheet->setCellValue('D4',$info_ctv['options']['address'] ?? '');
        $sheet->setCellValue('D5',$info_ctv['phone'] ?? '');
        $sheet->setCellValue('D6',$info_ctv['email'] ?? '');
        
        $currentRow = 9;
        $addRow = $items->count() ?? 0;
        $startRow = 8;
        $endStaticRow = 9;
        $rowsNeeded = $addRow - 1;
        if ($rowsNeeded > 0) {
            $sheet->insertNewRowBefore($endStaticRow, $rowsNeeded);
            $endStaticRow += $rowsNeeded;
        }
        foreach($items as $k => $v){
            $sheet->getRowDimension($currentRow)->setRowHeight(20);
            $sheet->setCellValue('B' . $currentRow, $k + 1);
            $sheet->setCellValue('C' . $currentRow, Date::PHPToExcel(Carbon::parse($v->created_at)));
            $sheet->getStyle('C' . $currentRow)->getNumberFormat()->setFormatCode('d/m/yyyy');
            $sheet->setCellValue('D' . $currentRow, $v->id_bill ?? '');
            $sheet->setCellValue('E' . $currentRow, $v->getdichvu->name ?? '');
            $sheet->setCellValue('F' . $currentRow, $v->info_receiver['company'] ?? '');
            $sheet->setCellValue('G' . $currentRow, $v->country->name ?: '');
            $sheet->setCellValue('H' . $currentRow, $v->packageorder->count() ?: '');
            $sheet->setCellValue('I' . $currentRow, $v->cannangc ?: '');
            $sheet->setCellValue('J' . $currentRow, ((@$v->cuocbanall['don_gia'] ?: 0) + (@$v->cuocbanall['ppxd_calc'] ?: 0)));
            $sheet->setCellValue('K' . $currentRow, @$v->phuphicuocban ?: '');
            $sheet->setCellValue('L' . $currentRow, @$v->cuocbanall['tong_cuoc_truoc_vat'] ?: '');
            $ghi_chu_sale_cuocban='';
            if(!empty($v->cuocbanall['chi_phi_khac'])){
                $count = count($v->cuocbanall['chi_phi_khac']);
                foreach($v->cuocbanall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_sale_cuocban .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_sale_cuocban .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('M' . $currentRow, $ghi_chu_sale_cuocban);
            $sheet->setCellValue('N' . $currentRow, $v->info_receiver['state'] ?? '');
            $sheet->setCellValue('O' . $currentRow, $v->info_receiver['postcode'] ?? '');

            $sheet->getStyle('A'.$currentRow.':O'.$currentRow)->applyFromArray([
                'font' => [
                    'name' => 'Calibri',
                    'bold' => false,
                    'size' => 12,
                    'color' => ['argb' => 'FF000000'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFFFFFFF'], 
                ],
            ]);

            $sheet->getStyle('J' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $sheet->getStyle('K' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $sheet->getStyle('L' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
            $currentRow++;
        }
        $sheet->setCellValue('L' . $currentRow, '=ROUND(SUM(L'.$startRow.':L'.($currentRow-1).'),0)');

        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    public function xuatReport(Request $request){
        $role = request()->userLogin()->role()->name;
        ini_set('memory_limit', -1);
        ini_set('max_execution_time', '300');
        match ($role) {
            ADMIN => $this->ReportAdmin($request),
            SALE => $this->ReportSale($request),
            MANAGER => $this->ReportManager($request),
            KETOAN => $this->ReportKetoan($request),
            OPS => $this->ReportOps($request),
            CS => $this->ReportCs($request),
            default => json_encode(['status' => 'error', 'message' => 'Phân quyền không tồn tại']),
        };
    }
    protected function ReportAdmin(Request $request){
        $fromDate = $request->input('fromDate',null);
        $toDate = $request->input('toDate',null);
        $billstatus = $request->input('billstatus',null);
        $id_chinhanh = $request->input('id_chinhanh',null);
        $id_daily = $request->input('id_daily',null);
        $id_dichvu = $request->input('id_dichvu',null);
        $id_sale = $request->input('id_sale',null);
        $id_ctv = $request->input('id_ctv',null);
        $payment_khachhang = $request->input('payment_khachhang',null);
        $payment_ncc = $request->input('payment_ncc',null);
        $items = OrdersModel::query()
            ->when(!empty($fromDate), function($q) use ($fromDate){
                $q->where('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromDate)->startOfDay());
            })
            ->when(!empty($toDate), function($q) use ($toDate){
                $q->where('created_at','<=',Carbon::createFromFormat('d/m/Y',$toDate)->endOfDay());
            })
            ->when(!empty($billstatus), function($q) use ($billstatus){
                $q->where('bill_status', $billstatus);
            })
            ->when(!empty($id_dichvu), function($q) use ($id_dichvu){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_dichvu') = ?", [$id_dichvu]);
            })->when(!empty($id_daily), function($q) use ($id_daily){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_hangbay') = ?", [$id_daily]);
            })->when(!empty($id_chinhanh), function($q) use ($id_chinhanh){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$id_chinhanh]);
            })
            ->when(!empty($payment_khachhang), function($q) use ($payment_khachhang){
                $q->where('payment_status', $payment_khachhang);
            })
             ->when(!empty($payment_ncc), function($q) use ($payment_ncc){
                $q->where('payment_status_ncc', $payment_ncc);
            })
            ->when(!empty($id_sale), function($q) use ($id_sale){
                $q->where('id_sale', $id_sale);
            })
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            })->get();
        $templatePath = upload_path('excel/report_admin.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 1;
        foreach ($items as $index => $item) {
            $currentRow++;
            $sheet->getRowDimension($currentRow)->setRowHeight(25);
            $sheet->setCellValue('A' . $currentRow, $item?->ctv?->code ?? '');
            $sheet->setCellValue('B' . $currentRow, $item?->ctv?->fullname ?? ($item?->info_sender['company'] ?? ''));
            $sheet->setCellValue('C' . $currentRow, $item?->info_sender['company'] ?? '');
            $sheet->setCellValue('D' . $currentRow, Carbon::parse($item->created_at)->format('d/m/Y'));
            $sheet->setCellValue('E' . $currentRow, (!empty($item->ngayxuathang)) ? Carbon::parse($item->ngayxuathang)->format('d/m/Y') : '');
            $sheet->setCellValue('F' . $currentRow, @$item?->id_bill ?? '');
            $sheet->setCellValue('G' . $currentRow, @$item?->ma_daily ?? '');
            $sheet->setCellValue('H' . $currentRow, @$item?->ref_code ?? '');
            $sheet->setCellValue('I' . $currentRow, @$item?->info_receiver['company'] ?? '');
            $sheet->setCellValue('J' . $currentRow, $item?->country?->name ?? '');
            $sheet->setCellValue('K' . $currentRow, $item?->getdichvu?->name ?? '');
            $sheet->setCellValue('L' . $currentRow, $item?->loaibuugui?->name ?? '');
            $sheet->setCellValue('M' . $currentRow, $item?->cannangg ?: '');
            $sheet->setCellValue('N' . $currentRow, $item?->cannangv ?: '');
            $sheet->setCellValue('O' . $currentRow, $item?->cannangc ?: '');
            $sheet->setCellValue('P' . $currentRow, $item->re_weight ?: 0);
            $sheet->setCellValue('Q' . $currentRow, @$item?->cuocbanall['don_gia'] ?: 0);
            $sheet->setCellValue('R' . $currentRow, @$item?->cuocbanall['ppxd_calc'] ?: 0);
            $sheet->setCellValue('S' . $currentRow, @$item?->tongphuphicuocban ?: 0);
            $ghi_chu_cuocban='';
            if(!empty($item->cuocbanall['chi_phi_khac'])){
                $count = count($item->cuocbanall['chi_phi_khac']);
                foreach($item->cuocbanall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuocban .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuocban .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('T' . $currentRow, $ghi_chu_cuocban);
            $sheet->setCellValue('U' . $currentRow, @$item?->cuocbanall['vat'] ?: 0);
            $sheet->setCellValue('V' . $currentRow, @$item?->cuocbanall['vat_calc'] ?: 0);
            $sheet->setCellValue('W' . $currentRow, @$item?->cuocbanall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('X' . $currentRow, @$item?->cuocbanall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('Y' . $currentRow, ((@$item?->cuocvonall['don_gia'] ?: 0)+(@$item?->cuocvonall['ppxd_calc'] ?: 0)));
            $sheet->setCellValue('Z' . $currentRow, @$item?->phuphicuocvon ?: 0);
            $ghi_chu_cuoc_von='';
            if(!empty($item->cuocvonall['chi_phi_khac'])){
                $count = count($item->cuocvonall['chi_phi_khac']);
                foreach($item->cuocvonall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuoc_von .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuoc_von .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('AA' . $currentRow, $ghi_chu_cuoc_von);
            $sheet->setCellValue('AB' . $currentRow, @$item?->cuocvonall['vat'] ?: 0);
            $sheet->setCellValue('AC' . $currentRow, @$item?->cuocvonall['tong_vat'] ?: 0);
            $sheet->setCellValue('AD' . $currentRow, @$item?->cuocvonall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('AE' . $currentRow, @$item?->cuocvonall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('AF' . $currentRow, @$item?->cuocvonall['net_sale'] ?: 0);
            $sheet->setCellValue('AG' . $currentRow, @$item?->cuocbanall['total_hhkh'] ?: 0);
            $sheet->setCellValue('AH' . $currentRow, @$item?->cuocvonall['phantram_bonus_sale'] ?: 0);
            $sheet->setCellValue('AI' . $currentRow, @$item?->cuocvonall['bonus_sale'] ?: 0);
            $sheet->setCellValue('AJ' . $currentRow, @$item?->cuocvoncongtyall['don_gia'] ?: 0);
            $sheet->setCellValue('AK' . $currentRow, @$item?->phuphicuocvoncongty ?: 0);
            $ghi_chu_cuoc_von_cong_ty='';
            if(!empty($item->cuocvoncongtyall['chi_phi_khac'])){
                $count = count($item->cuocvoncongtyall['chi_phi_khac']);
                foreach($item->cuocvoncongtyall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuoc_von_cong_ty .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuoc_von_cong_ty .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('AL' . $currentRow, $ghi_chu_cuoc_von_cong_ty);
            $sheet->setCellValue('AM' . $currentRow, @$item?->cuocvoncongtyall['vat'] ?: 0);
            $sheet->setCellValue('AN' . $currentRow, @$item?->cuocvoncongtyall['tong_vat'] ?: 0);
            $sheet->setCellValue('AO' . $currentRow, @$item?->cuocvoncongtyall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('AP' . $currentRow, @$item?->cuocvoncongtyall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('AQ' . $currentRow, @$item?->payment['loi_nhuan'] ?: 0);
            $sheet->setCellValue('AR' . $currentRow, @$item?->payment['ty_suat'] ?: 0);
            $sheet->setCellValue('AS' . $currentRow, ((!empty($item?->info_receiver['vsvx'])) ? 'Có' : 'Không'));
            $sheet->setCellValue('AT' . $currentRow, @$item?->info_receiver['postcode'] ?? '');
            $sheet->setCellValue('AU' . $currentRow, (!empty($item->congno->id))?@$item?->congno?->sohoadon??'' : '');
            $sheet->setCellValue('AV' . $currentRow, (!empty($item->taihang->id))?@$item?->taihang?->code??'' : '');
            $sheet->setCellValue('AW' . $currentRow, @$item?->daily?->name ?? '');
            $sheet->setCellValue('AX' . $currentRow, @$item->payment_khachhang->name ?: '');
            $sheet->setCellValue('AY' . $currentRow, @$item->payment_ncc->name ?: '');
            $sheet->setCellValue('AZ' . $currentRow, @$item->hoadon_khachhang ?: '');
            $sheet->setCellValue('BA' . $currentRow, '');
            $sheet->setCellValue('BB' . $currentRow, '');
            $sheet->setCellValue('BC' . $currentRow, $item->status->name ?: '');
            $sheet->setCellValue('BD' . $currentRow, (!empty($item->sale->id)) ? ($item->sale->fullname.' - '.$item->sale->code) : '');
            $sheet->setCellValue('BE' . $currentRow, (!empty($item->ops->id)) ? ($item->ops->fullname.' - '.$item->ops->code) : '');
            $sheet->setCellValue('BF' . $currentRow, (!empty($item->cs->id)) ? ($item->cs->fullname.' - '.$item->cs->code) : '');
            $sheet->setCellValue('BG' . $currentRow, $item->packageorder->count() ?: '');
            $sheet->setCellValue('BH' . $currentRow, $item?->chinhanhnhanhang?->name ?: '');
            $sheet->setCellValue('BI' . $currentRow, $item?->ghichu ?? '');
            $sheet->setCellValue('BJ' . $currentRow, $item?->cuocbanall['ghichu_cuocban'] ?? '');
            $sheet->setCellValue('BK' . $currentRow, $item?->cuocvonall['ghichu_cuocvon'] ?? '');
            $sheet->setCellValue('BL' . $currentRow, $item?->cuocvoncongtyall['ghichu_cuocvoncongty'] ?? '');
        }
        $sheet->getStyle('Q2:S' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('V2:Z' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AC2:AG' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AI2:AK' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AN2:AQ' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');

        $sheet->getStyle('AR2:AR' . $currentRow)->getNumberFormat()->setFormatCode('0.00 "%"');
        $sheet->getStyle('A2:BL' . $currentRow)->getFont()->setBold(false)->setSize(11);
        $sheet->getStyle('A2:BL' . $currentRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
        $sheet->getStyle('A2:BL' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A2:BL' . $currentRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:BL' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A2:BL' . $currentRow)->getAlignment()->setWrapText(true);
        $sheet->freezePane('Q2');
        foreach (range('A', 'Q') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    protected function ReportManager(Request $request){
        $fromDate = $request->input('fromDate',null);
        $toDate = $request->input('toDate',null);
        $billstatus = $request->input('billstatus',null);
        $pickup = $request->input('pickup',null);
        $id_chinhanh = $request->input('id_chinhanh',null);
        $id_daily = $request->input('id_daily',null);
        $id_dichvu = $request->input('id_dichvu',null);
        $id_sale = $request->input('id_sale',null);
        $id_ctv = $request->input('id_ctv',null);
        $payment_khachhang = $request->input('payment_khachhang',null);
        $payment_ncc = $request->input('payment_ncc',null);
        $items = OrdersModel::query()
            ->when(!empty($fromDate), function($q) use ($fromDate){
                $q->where('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromDate)->startOfDay());
            })
            ->when(!empty($toDate), function($q) use ($toDate){
                $q->where('created_at','<=',Carbon::createFromFormat('d/m/Y',$toDate)->endOfDay());
            })
            ->when(!empty($pickup), function($q) use ($pickup){
                $q->where('pickup_status', $pickup);
            })
            ->when(!empty($billstatus), function($q) use ($billstatus){
                $q->where('bill_status', $billstatus);
            })
            ->when(!empty($id_dichvu), function($q) use ($id_dichvu){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_dichvu') = ?", [$id_dichvu]);
            })->when(!empty($id_daily), function($q) use ($id_daily){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_hangbay') = ?", [$id_daily]);
            })->when(!empty($id_chinhanh), function($q) use ($id_chinhanh){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$id_chinhanh]);
            })
            ->when(!empty($payment_khachhang), function($q) use ($payment_khachhang){
                $q->where('payment_status', $payment_khachhang);
            })
             ->when(!empty($payment_ncc), function($q) use ($payment_ncc){
                $q->where('payment_status_ncc', $payment_ncc);
            })
            ->when(!empty($id_sale), function($q) use ($id_sale){
                $q->where('id_sale', $id_sale);
            })
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            })->get();
        $templatePath = upload_path('excel/report_manager.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 1;
        foreach ($items as $index => $item) {
            $currentRow++;
            $sheet->getRowDimension($currentRow)->setRowHeight(25);
            $sheet->setCellValue('A' . $currentRow, $item?->ctv?->code ?? '');
            $sheet->setCellValue('B' . $currentRow, $item?->ctv?->fullname ?? ($item?->info_sender['company'] ?? ''));
            $sheet->setCellValue('C' . $currentRow, $item?->info_sender['company'] ?? '');
            $sheet->setCellValue('D' . $currentRow, Carbon::parse($item->created_at)->format('d/m/Y'));
            $sheet->setCellValue('E' . $currentRow, (!empty($item->ngayxuathang)) ? Carbon::parse($item->ngayxuathang)->format('d/m/Y') : '');
            $sheet->setCellValue('F' . $currentRow, @$item?->id_bill ?? '');
            $sheet->setCellValue('G' . $currentRow, @$item?->ref_code ?? '');
            $sheet->setCellValue('H' . $currentRow, @$item?->info_receiver['company'] ?? '');
            $sheet->setCellValue('I' . $currentRow, $item?->country?->name ?? '');
            $sheet->setCellValue('J' . $currentRow, $item?->getdichvu?->name ?? '');
            $sheet->setCellValue('K' . $currentRow, $item?->loaibuugui?->name ?? '');
            $sheet->setCellValue('L' . $currentRow, $item?->cannangg ?: '');
            $sheet->setCellValue('M' . $currentRow, $item?->cannangv ?: '');
            $sheet->setCellValue('N' . $currentRow, $item?->cannangc ?: '');
            $sheet->setCellValue('O' . $currentRow, $item->re_weight ?: 0);
            $sheet->setCellValue('P' . $currentRow, $item?->cuocbanall['don_gia'] ?: 0);
            $sheet->setCellValue('Q' . $currentRow, $item?->cuocbanall['ppxd_calc'] ?: 0);
            $sheet->setCellValue('R' . $currentRow, $item?->tongphuphicuocban ?: 0);
            $ghi_chu_cuocban='';
            if(!empty($item->cuocbanall['chi_phi_khac'])){
                $count = count($item->cuocbanall['chi_phi_khac']);
                foreach($item->cuocbanall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuocban .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuocban .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('S' . $currentRow, $ghi_chu_cuocban);
            $sheet->setCellValue('T' . $currentRow, @$item?->cuocbanall['vat'] ?: 0);
            $sheet->setCellValue('U' . $currentRow, @$item?->cuocbanall['vat_calc'] ?: 0);
            $sheet->setCellValue('V' . $currentRow, @$item?->cuocbanall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('W' . $currentRow, @$item?->cuocbanall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('X' . $currentRow, (($item?->cuocvonall['don_gia'] ?: 0)+($item?->cuocvonall['ppxd_calc'] ?: 0)));
            $sheet->setCellValue('Y' . $currentRow, @$item?->phuphicuocvon ?: 0);
            $ghi_chu_cuoc_von='';
            if(!empty($item->cuocvonall['chi_phi_khac'])){
                $count = count($item->cuocvonall['chi_phi_khac']);
                foreach($item->cuocvonall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuoc_von .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuoc_von .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('Z' . $currentRow, $ghi_chu_cuoc_von);
            $sheet->setCellValue('AA' . $currentRow, @$item?->cuocvonall['vat'] ?: 0);
            $sheet->setCellValue('AB' . $currentRow, @$item?->cuocvonall['tong_vat'] ?: 0);
            $sheet->setCellValue('AC' . $currentRow, @$item?->cuocvonall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('AD' . $currentRow, @$item?->cuocvonall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('AE' . $currentRow, @$item?->cuocvonall['net_sale'] ?: 0);
            $sheet->setCellValue('AF' . $currentRow, @$item?->cuocbanall['total_hhkh'] ?: 0);
            $sheet->setCellValue('AG' . $currentRow, @$item?->cuocvonall['phantram_bonus_sale'] ?: 0);
            $sheet->setCellValue('AH' . $currentRow, @$item?->cuocvonall['bonus_sale'] ?: 0);
            $sheet->setCellValue('AI' . $currentRow, @$item?->cuocvoncongtyall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('AJ' . $currentRow, @$item?->phuphicuocvoncongty ?: 0);
            
            $sheet->setCellValue('AJ' . $currentRow, @$item?->payment['loi_nhuan'] ?: 0);
            $sheet->setCellValue('AK' . $currentRow, @$item?->payment['ty_suat'] ?: 0);
            $sheet->setCellValue('AL' . $currentRow, ((!empty($item?->info_receiver['vsvx'])) ? 'Có' : 'Không'));
            $sheet->setCellValue('AM' . $currentRow, @$item?->info_receiver['postcode'] ?? '');
            $sheet->setCellValue('AN' . $currentRow, @$item?->congno?->sohoadon ?? '');
            $sheet->setCellValue('AO' . $currentRow, @$item?->taihang?->code ?? '');
            $sheet->setCellValue('AP' . $currentRow, @$item->payment_khachhang->name ?: '');
            $sheet->setCellValue('AQ' . $currentRow, @$item->payment_ncc->name ?: '');
            $sheet->setCellValue('AR' . $currentRow, '');
            $sheet->setCellValue('AS' . $currentRow, '');
            $sheet->setCellValue('AT' . $currentRow, $item->status->name ?: '');
            $sheet->setCellValue('AU' . $currentRow, (!empty($item->sale->id)) ? ($item->sale->fullname.' - '.$item->sale->code) : '');
            $sheet->setCellValue('AV' . $currentRow, (!empty($item->ops->id)) ? ($item->ops->fullname.' - '.$item->ops->code) : '');
            $sheet->setCellValue('AW' . $currentRow, (!empty($item->cs->id)) ? ($item->cs->fullname.' - '.$item->cs->code) : '');
            $sheet->setCellValue('AX' . $currentRow, $item->packageorder->count() ?: '');
            $sheet->setCellValue('AY' . $currentRow, $item?->chinhanhnhanhang?->name ?: '');
            $sheet->setCellValue('AZ' . $currentRow, $item?->ghichu ?? '');
            $sheet->setCellValue('BA' . $currentRow, $item?->cuocbanall['ghichu_cuocban'] ?? '');
            $sheet->setCellValue('BB' . $currentRow, $item?->cuocvonall['ghichu_cuocvon'] ?? '');
            
        }
        $sheet->getStyle('P2:R' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('U2:Y' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AB2:AF' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AH2:AJ' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AK2:AK' . $currentRow)->getNumberFormat()->setFormatCode('0.00 "%"');
        $sheet->getStyle('A2:BB' . $currentRow)->getFont()->setBold(false)->setSize(11);
        $sheet->getStyle('A2:BB' . $currentRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
        $sheet->getStyle('A2:BB' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A2:BB' . $currentRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:BB' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A2:BB' . $currentRow)->getAlignment()->setWrapText(true);
        $sheet->freezePane('P2');
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    protected function ReportKetoan(Request $request){
        $fromDate = $request->input('fromDate',null);
        $toDate = $request->input('toDate',null);
        $billstatus = $request->input('billstatus',null);
        $id_chinhanh = $request->input('id_chinhanh',null);
        $id_daily = $request->input('id_daily',null);
        $id_dichvu = $request->input('id_dichvu',null);
        $id_sale = $request->input('id_sale',null);
        $id_ctv = $request->input('id_ctv',null);
        $payment_khachhang = $request->input('payment_khachhang',null);
        $payment_ncc = $request->input('payment_ncc',null);
        $items = OrdersModel::query()
            ->when(!empty($fromDate), function($q) use ($fromDate){
                $q->where('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromDate)->startOfDay());
            })
            ->when(!empty($toDate), function($q) use ($toDate){
                $q->where('created_at','<=',Carbon::createFromFormat('d/m/Y',$toDate)->endOfDay());
            })
          
            ->when(!empty($billstatus), function($q) use ($billstatus){
                $q->where('bill_status', $billstatus);
            })
            ->when(!empty($id_dichvu), function($q) use ($id_dichvu){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_dichvu') = ?", [$id_dichvu]);
            })->when(!empty($id_daily), function($q) use ($id_daily){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_hangbay') = ?", [$id_daily]);
            })->when(!empty($id_chinhanh), function($q) use ($id_chinhanh){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$id_chinhanh]);
            })
            ->when(!empty($payment_khachhang), function($q) use ($payment_khachhang){
                $q->where('payment_status', $payment_khachhang);
            })
             ->when(!empty($payment_ncc), function($q) use ($payment_ncc){
                $q->where('payment_status_ncc', $payment_ncc);
            })
            ->when(!empty($id_sale), function($q) use ($id_sale){
                $q->where('id_sale', $id_sale);
            })
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            })->get();
        $templatePath = upload_path('excel/report_ketoan.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 1;
        foreach ($items as $index => $item) {
            $currentRow++;
            $sheet->getRowDimension($currentRow)->setRowHeight(25);
            $sheet->setCellValue('A' . $currentRow, $item?->ctv?->code ?? '');
            $sheet->setCellValue('B' . $currentRow, $item?->ctv?->fullname ?? ($item?->info_sender['company'] ?? ''));
            $sheet->setCellValue('C' . $currentRow, $item?->info_sender['company'] ?? '');
            $sheet->setCellValue('D' . $currentRow, Carbon::parse($item->created_at)->format('d/m/Y'));
            $sheet->setCellValue('E' . $currentRow, (!empty($item->ngayxuathang)) ? Carbon::parse($item->ngayxuathang)->format('d/m/Y') : '');
            $sheet->setCellValue('F' . $currentRow, @$item?->id_bill ?? '');
            $sheet->setCellValue('G' . $currentRow, @$item?->ma_daily ?? '');
            $sheet->setCellValue('H' . $currentRow, @$item?->ref_code ?? '');
            $sheet->setCellValue('I' . $currentRow, @$item?->info_receiver['company'] ?? '');
            $sheet->setCellValue('J' . $currentRow, $item?->country?->name ?? '');
            $sheet->setCellValue('K' . $currentRow, $item?->getdichvu?->name ?? '');
            $sheet->setCellValue('L' . $currentRow, $item?->loaibuugui?->name ?? '');
            $sheet->setCellValue('M' . $currentRow, $item?->cannangg ?: '');
            $sheet->setCellValue('N' . $currentRow, $item?->cannangv ?: '');
            $sheet->setCellValue('O' . $currentRow, $item?->cannangc ?: '');
            $sheet->setCellValue('P' . $currentRow, $item->re_weight ?: 0);
            $sheet->setCellValue('Q' . $currentRow, @$item?->cuocbanall['don_gia'] ?: 0);
            $sheet->setCellValue('R' . $currentRow, @$item?->cuocbanall['ppxd_calc'] ?: 0);
            $sheet->setCellValue('S' . $currentRow, @$item?->tongphuphicuocban ?: 0);
            $ghi_chu_cuocban='';
            if(!empty($item->cuocbanall['chi_phi_khac'])){
                $count = count($item->cuocbanall['chi_phi_khac']);
                foreach($item->cuocbanall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuocban .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuocban .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('T' . $currentRow, $ghi_chu_cuocban);
            $sheet->setCellValue('U' . $currentRow, @$item?->cuocbanall['vat'] ?: 0);
            $sheet->setCellValue('V' . $currentRow, @$item?->cuocbanall['vat_calc'] ?: 0);
            $sheet->setCellValue('W' . $currentRow, @$item?->cuocbanall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('X' . $currentRow, @$item?->cuocbanall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('Y' . $currentRow, ((@$item?->cuocvonall['don_gia'] ?: 0)+(@$item?->cuocvonall['ppxd_calc'] ?: 0)));
            $sheet->setCellValue('Z' . $currentRow, @$item?->phuphicuocvon ?: 0);
            $ghi_chu_cuoc_von='';
            if(!empty($item->cuocvonall['chi_phi_khac'])){
                $count = count($item->cuocvonall['chi_phi_khac']);
                foreach($item->cuocvonall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuoc_von .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuoc_von .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('AA' . $currentRow, $ghi_chu_cuoc_von);
            $sheet->setCellValue('AB' . $currentRow, @$item?->cuocvonall['vat'] ?: 0);
            $sheet->setCellValue('AC' . $currentRow, @$item?->cuocvonall['tong_vat'] ?: 0);
            $sheet->setCellValue('AD' . $currentRow, @$item?->cuocvonall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('AE' . $currentRow, @$item?->cuocvonall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('AF' . $currentRow, @$item?->cuocvonall['net_sale'] ?: 0);
            $sheet->setCellValue('AG' . $currentRow, @$item?->cuocbanall['total_hhkh'] ?: 0);
            $sheet->setCellValue('AH' . $currentRow, @$item?->cuocvonall['phantram_bonus_sale'] ?: 0);
            $sheet->setCellValue('AI' . $currentRow, @$item?->cuocvonall['bonus_sale'] ?: 0);
            $sheet->setCellValue('AJ' . $currentRow, @$item?->cuocvoncongtyall['don_gia'] ?: 0);
            $sheet->setCellValue('AK' . $currentRow, @$item?->phuphicuocvoncongty ?: 0);
            $ghi_chu_cuoc_von_cong_ty='';
            if(!empty($item->cuocvoncongtyall['chi_phi_khac'])){
                $count = count($item->cuocvoncongtyall['chi_phi_khac']);
                foreach($item->cuocvoncongtyall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuoc_von_cong_ty .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuoc_von_cong_ty .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('AL' . $currentRow, $ghi_chu_cuoc_von_cong_ty);
            $sheet->setCellValue('AM' . $currentRow, @$item?->cuocvoncongtyall['vat'] ?: 0);
            $sheet->setCellValue('AN' . $currentRow, @$item?->cuocvoncongtyall['tong_vat'] ?: 0);
            $sheet->setCellValue('AO' . $currentRow, @$item?->cuocvoncongtyall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('AP' . $currentRow, @$item?->cuocvoncongtyall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('AQ' . $currentRow, @$item?->payment['loi_nhuan'] ?: 0);
            $sheet->setCellValue('AR' . $currentRow, @$item?->payment['ty_suat'] ?: 0);
            $sheet->setCellValue('AS' . $currentRow, ((!empty($item?->info_receiver['vsvx'])) ? 'Có' : 'Không'));
            $sheet->setCellValue('AT' . $currentRow, @$item?->info_receiver['postcode'] ?? '');
            $sheet->setCellValue('AU' . $currentRow, (!empty($item->congno->id))?@$item?->congno?->sohoadon??'' : '');
            $sheet->setCellValue('AV' . $currentRow, (!empty($item->taihang->id))?@$item?->taihang?->code??'' : '');
            $sheet->setCellValue('AW' . $currentRow, @$item?->daily?->name ?? '');
            $sheet->setCellValue('AX' . $currentRow, @$item->payment_khachhang->name ?: '');
            $sheet->setCellValue('AY' . $currentRow, @$item->payment_ncc->name ?: '');
            $sheet->setCellValue('AZ' . $currentRow, @$item->hoadon_khachhang ?: '');
            $sheet->setCellValue('BA' . $currentRow, '');
            $sheet->setCellValue('BB' . $currentRow, '');
            $sheet->setCellValue('BC' . $currentRow, @$item->status->name ?: '');
            $sheet->setCellValue('BD' . $currentRow, (!empty($item->sale->id)) ? ($item->sale->fullname.' - '.$item->sale->code) : '');
            $sheet->setCellValue('BE' . $currentRow, (!empty($item->ops->id)) ? ($item->ops->fullname.' - '.$item->ops->code) : '');
            $sheet->setCellValue('BF' . $currentRow, (!empty($item->cs->id)) ? ($item->cs->fullname.' - '.$item->cs->code) : '');
            $sheet->setCellValue('BG' . $currentRow, @$item->packageorder->count() ?: '');
            $sheet->setCellValue('BH' . $currentRow, @$item?->chinhanhnhanhang?->name ?: '');
            $sheet->setCellValue('BI' . $currentRow, @$item?->ghichu ?? '');
            $sheet->setCellValue('BJ' . $currentRow, @$item?->cuocbanall['ghichu_cuocban'] ?? '');
            $sheet->setCellValue('BK' . $currentRow, @$item?->cuocvonall['ghichu_cuocvon'] ?? '');
            $sheet->setCellValue('BL' . $currentRow, @$item?->cuocvoncongtyall['ghichu_cuocvoncongty'] ?? '');
            
        }
        $sheet->getStyle('Q2:S' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('V2:Z' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AC2:AG' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AI2:AK' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AN2:AQ' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AR2:AR' . $currentRow)->getNumberFormat()->setFormatCode('0.00 "%"');
        $sheet->getStyle('A2:BL' . $currentRow)->getFont()->setBold(false)->setSize(11);
        $sheet->getStyle('A2:BL' . $currentRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
        $sheet->getStyle('A2:BL' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A2:BL' . $currentRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:BL' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A2:BL' . $currentRow)->getAlignment()->setWrapText(true);
        $sheet->freezePane('Q2');
        foreach (range('A', 'Q') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    protected function ReportSale(Request $request){
        $fromDate = $request->input('fromDate',null);
        $toDate = $request->input('toDate',null);
        $billstatus = $request->input('billstatus',null);
        $id_chinhanh = $request->input('id_chinhanh',null);
        $id_daily = $request->input('id_daily',null);
        $id_dichvu = $request->input('id_dichvu',null);
        $id_sale = request()->userLogin()->id;
        $id_ctv = $request->input('id_ctv',null);
        $payment_khachhang = $request->input('payment_khachhang',null);
        $payment_ncc = $request->input('payment_ncc',null);
        $items = OrdersModel::query()
            ->when(!empty($fromDate), function($q) use ($fromDate){
                $q->where('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromDate)->startOfDay());
            })
            ->when(!empty($toDate), function($q) use ($toDate){
                $q->where('created_at','<=',Carbon::createFromFormat('d/m/Y',$toDate)->endOfDay());
            })
            ->when(!empty($billstatus), function($q) use ($billstatus){
                $q->where('bill_status', $billstatus);
            })
            ->when(!empty($id_dichvu), function($q) use ($id_dichvu){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_dichvu') = ?", [$id_dichvu]);
            })->when(!empty($id_chinhanh), function($q) use ($id_chinhanh){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$id_chinhanh]);
            })
            ->when(!empty($payment_khachhang), function($q) use ($payment_khachhang){
                $q->where('payment_status', $payment_khachhang);
            })
            ->when(!empty($id_sale), function($q) use ($id_sale){
                $q->where('id_sale', $id_sale);
            })
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            })->get();
        $templatePath = upload_path('excel/report_sale.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 1;
        foreach ($items as $index => $item) {
            $currentRow++;
            $sheet->getRowDimension($currentRow)->setRowHeight(25);
            $sheet->setCellValue('A' . $currentRow, $item?->ctv?->code ?? '');
            $sheet->setCellValue('B' . $currentRow, $item?->ctv?->fullname ?? ($item?->info_sender['company'] ?? ''));
            $sheet->setCellValue('C' . $currentRow, $item?->info_sender['company'] ?? '');
            $sheet->setCellValue('D' . $currentRow, Carbon::parse($item->created_at)->format('d/m/Y'));
            $sheet->setCellValue('E' . $currentRow, (!empty($item->ngayxuathang)) ? Carbon::parse($item->ngayxuathang)->format('d/m/Y') : '');
            $sheet->setCellValue('F' . $currentRow, @$item?->id_bill ?? '');
            $sheet->setCellValue('G' . $currentRow, @$item?->ref_code ?? '');
            $sheet->setCellValue('H' . $currentRow, @$item?->info_receiver['company'] ?? '');
            $sheet->setCellValue('I' . $currentRow, $item?->country?->name ?? '');
            $sheet->setCellValue('J' . $currentRow, $item?->getdichvu?->name ?? '');
            $sheet->setCellValue('K' . $currentRow, $item?->loaibuugui?->name ?? '');
            $sheet->setCellValue('L' . $currentRow, $item?->cannangg ?: '');
            $sheet->setCellValue('M' . $currentRow, $item?->cannangv ?: '');
            $sheet->setCellValue('N' . $currentRow, $item?->cannangc ?: '');
            $sheet->setCellValue('O' . $currentRow, @$item?->cuocbanall['don_gia'] ?: 0);
            $sheet->setCellValue('P' . $currentRow, @$item?->cuocbanall['ppxd_calc'] ?: 0);
            $sheet->setCellValue('Q' . $currentRow, @$item?->tongphuphicuocban ?: 0);
            $ghi_chu_cuocban='';
            if(!empty($item->cuocbanall['chi_phi_khac'])){
                $count = count($item->cuocbanall['chi_phi_khac']);
                foreach($item->cuocbanall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuocban .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuocban .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('R' . $currentRow, $ghi_chu_cuocban);
            $sheet->setCellValue('S' . $currentRow, @$item?->cuocbanall['vat'] ?: 0);
            $sheet->setCellValue('T' . $currentRow, @$item?->cuocbanall['vat_calc'] ?: 0);
            $sheet->setCellValue('U' . $currentRow, @$item?->cuocbanall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('V' . $currentRow, @$item?->cuocbanall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('W' . $currentRow, ((@$item?->cuocvonall['don_gia'] ?: 0)+(@$item?->cuocvonall['ppxd_calc'] ?: 0)));
            $sheet->setCellValue('X' . $currentRow, @$item?->phuphicuocvon ?: 0);
            $ghi_chu_cuoc_von='';
            if(!empty($item->cuocvonall['chi_phi_khac'])){
                $count = count($item->cuocvonall['chi_phi_khac']);
                foreach($item->cuocvonall['chi_phi_khac'] as $k => $chiphi){
                    $ghi_chu_cuoc_von .= \NINACORE\Models\NewsModel::find($chiphi['loai_chi_phi'])->name.'('.number_format($chiphi['so_tien']).')'.(!empty($chiphi['ghi_chu']) ? ' - '.$chiphi['ghi_chu'] : '');
                    if ($k < $count - 1) {
                        $ghi_chu_cuoc_von .= PHP_EOL;
                    }
                }
            }
            $sheet->setCellValue('Y' . $currentRow, $ghi_chu_cuoc_von);
            $sheet->setCellValue('Z' . $currentRow, @$item?->cuocvonall['vat'] ?: 0);
            $sheet->setCellValue('AA' . $currentRow, @$item?->cuocvonall['tong_vat'] ?: 0);
            $sheet->setCellValue('AB' . $currentRow, @$item?->cuocvonall['tong_cuoc_truoc_vat'] ?: 0);
            $sheet->setCellValue('AC' . $currentRow, @$item?->cuocvonall['tong_cuoc'] ?: 0);
            $sheet->setCellValue('AD' . $currentRow, @$item?->cuocvonall['net_sale'] ?: 0);
            $sheet->setCellValue('AE' . $currentRow, @$item?->cuocbanall['total_hhkh'] ?: 0);
            $sheet->setCellValue('AF' . $currentRow, @$item?->cuocvonall['phantram_bonus_sale'] ?: 0);
            $sheet->setCellValue('AG' . $currentRow, @$item?->cuocvonall['bonus_sale'] ?: 0);
            $sheet->setCellValue('AH' . $currentRow, ((!empty($item?->info_receiver['vsvx'])) ? 'Có' : 'Không'));
            $sheet->setCellValue('AI' . $currentRow, @$item?->info_receiver['postcode'] ?? '');
            $sheet->setCellValue('AJ' . $currentRow, (!empty($item->congno->id))?@$item?->congno?->sohoadon??'' : '');
            $sheet->setCellValue('AK' . $currentRow, @$item->payment_khachhang->name ?: '');
            $sheet->setCellValue('AL' . $currentRow, @$item->hoadon_khachhang ?: '');
            $sheet->setCellValue('AM' . $currentRow, @$item->packageorder->count() ?: '');
            $sheet->setCellValue('AN' . $currentRow, @$item?->chinhanhnhanhang?->name ?: '');
            $sheet->setCellValue('AO' . $currentRow, @$item?->ghichu ?? '');
            
        }
        $sheet->getStyle('O2:Q' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('T2:X' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AA2:AE' . $currentRow)->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('AG2:AG' . $currentRow )->getNumberFormat()->setFormatCode('_(* #,##0_);_(* (#,##0);_(* "-"_);_(@_)');
        $sheet->getStyle('A2:AO' . $currentRow)->getFont()->setBold(false)->setSize(11);
        $sheet->getStyle('A2:AO' . $currentRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
        $sheet->getStyle('A2:AO' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A2:AO' . $currentRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:AO' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A2:AO' . $currentRow)->getAlignment()->setWrapText(true);
        $sheet->freezePane('O2');
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    protected function ReportCs(Request $request)
    {
        $fromDate = $request->input('fromDate',null);
        $toDate = $request->input('toDate',null);
        $billstatus = $request->input('billstatus',null);
        $id_chinhanh = $request->input('id_chinhanh',null);
        $id_daily = $request->input('id_daily',null);
        $id_dichvu = $request->input('id_dichvu',null);
        $id_sale = $request->input('id_sale',null);
        $id_ctv = $request->input('id_ctv',null);
        $payment_khachhang = $request->input('payment_khachhang',null);
        $payment_ncc = $request->input('payment_ncc',null);
        $items = OrdersModel::query()
            ->when(!empty($fromDate), function($q) use ($fromDate){
                $q->where('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromDate)->startOfDay());
            })
            ->when(!empty($toDate), function($q) use ($toDate){
                $q->where('created_at','<=',Carbon::createFromFormat('d/m/Y',$toDate)->endOfDay());
            })
          
            ->when(!empty($billstatus), function($q) use ($billstatus){
                $q->where('bill_status', $billstatus);
            })
            ->when(!empty($id_dichvu), function($q) use ($id_dichvu){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_dichvu') = ?", [$id_dichvu]);
            })->when(!empty($id_daily), function($q) use ($id_daily){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_hangbay') = ?", [$id_daily]);
            })->when(!empty($id_chinhanh), function($q) use ($id_chinhanh){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$id_chinhanh]);
            })
            ->when(!empty($payment_khachhang), function($q) use ($payment_khachhang){
                $q->where('payment_status', $payment_khachhang);
            })
             ->when(!empty($payment_ncc), function($q) use ($payment_ncc){
                $q->where('payment_status_ncc', $payment_ncc);
            })
            ->when(!empty($id_sale), function($q) use ($id_sale){
                $q->where('id_sale', $id_sale);
            })
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            })->get();
        $templatePath = upload_path('excel/report_cs.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 1;
        foreach ($items as $index => $item) {
            $currentRow++;
            $sheet->getRowDimension($currentRow)->setRowHeight(25);
            $sheet->setCellValue('A' . $currentRow, $item?->ctv?->code ?? '');
            $sheet->setCellValue('B' . $currentRow, $item?->ctv?->fullname ?? ($item?->info_sender['company'] ?? ''));
            $sheet->setCellValue('C' . $currentRow, $item?->info_sender['company'] ?? '');
            $sheet->setCellValue('D' . $currentRow, Carbon::parse($item->created_at)->format('d/m/Y'));
            $sheet->setCellValue('E' . $currentRow, (!empty($item->ngayxuathang)) ? Carbon::parse($item->ngayxuathang)->format('d/m/Y') : '');
            $sheet->setCellValue('F' . $currentRow, @$item?->id_bill ?? '');
            $sheet->setCellValue('G' . $currentRow, @$item?->ma_daily ?? '');
            $sheet->setCellValue('H' . $currentRow, @$item?->ref_code ?? '');
            $sheet->setCellValue('I' . $currentRow, @$item?->info_receiver['company'] ?? '');
            $sheet->setCellValue('J' . $currentRow, $item?->country?->name ?? '');
            $sheet->setCellValue('K' . $currentRow, $item?->getdichvu?->name ?? '');
            $sheet->setCellValue('L' . $currentRow, $item?->loaibuugui?->name ?? '');
            $sheet->setCellValue('M' . $currentRow, $item?->cannangg ?: '');
            $sheet->setCellValue('N' . $currentRow, $item?->cannangv ?: '');
            $sheet->setCellValue('O' . $currentRow, $item?->cannangc ?: '');
            $sheet->setCellValue('P' . $currentRow, $item->re_weight ?: 0);
            
            $sheet->setCellValue('Q' . $currentRow, ((!empty($item?->info_receiver['vsvx'])) ? 'Có' : 'Không'));
            $sheet->setCellValue('R' . $currentRow, @$item?->info_receiver['postcode'] ?? '');
            $sheet->setCellValue('S' . $currentRow, (!empty($item->taihang->id))?@$item?->taihang?->code??'' : '');
            $sheet->setCellValue('T' . $currentRow,  (!empty($item->taihang->id))?@$item?->taihang?->trangthai->name??'' : '');
            $sheet->setCellValue('U' . $currentRow, @$item?->doitacchungchuyen?->name ?: '');
            $sheet->setCellValue('V' . $currentRow, '');
            
            $sheet->setCellValue('W' . $currentRow, @$item->status->name ?: '');
            $sheet->setCellValue('X' . $currentRow, (!empty($item->sale->id)) ? ($item->sale->fullname.' - '.$item->sale->code) : '');
            $sheet->setCellValue('Y' . $currentRow, (!empty($item->ops->id)) ? ($item->ops->fullname.' - '.$item->ops->code) : '');
            $sheet->setCellValue('Z' . $currentRow, @$item->packageorder->count() ?: '');
            $sheet->setCellValue('AA' . $currentRow, @$item?->chinhanhnhanhang?->name ?: '');
            $sheet->setCellValue('AB' . $currentRow, @$item?->ghichu ?? '');
            
        }
        $sheet->getStyle('A2:AB' . $currentRow)->getFont()->setBold(false)->setSize(11);
        $sheet->getStyle('A2:AB' . $currentRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
        $sheet->getStyle('A2:AB' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A2:AB' . $currentRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:AB' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A2:AB' . $currentRow)->getAlignment()->setWrapText(true);
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    protected function ReportOps(Request $request)
    {
        $fromDate = $request->input('fromDate',null);
        $toDate = $request->input('toDate',null);
        $billstatus = $request->input('billstatus',null);
        $id_chinhanh = $request->input('id_chinhanh',null);
        $id_daily = $request->input('id_daily',null);
        $id_dichvu = $request->input('id_dichvu',null);
        $id_sale = $request->input('id_sale',null);
        $id_ctv = $request->input('id_ctv',null);
        $payment_khachhang = $request->input('payment_khachhang',null);
        $payment_ncc = $request->input('payment_ncc',null);
        $items = OrdersModel::query()
            ->when(!empty($fromDate), function($q) use ($fromDate){
                $q->where('created_at','>=',Carbon::createFromFormat('d/m/Y',$fromDate)->startOfDay());
            })
            ->when(!empty($toDate), function($q) use ($toDate){
                $q->where('created_at','<=',Carbon::createFromFormat('d/m/Y',$toDate)->endOfDay());
            })
          
            ->when(!empty($billstatus), function($q) use ($billstatus){
                $q->where('bill_status', $billstatus);
            })
            ->when(!empty($id_dichvu), function($q) use ($id_dichvu){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_dichvu') = ?", [$id_dichvu]);
            })->when(!empty($id_daily), function($q) use ($id_daily){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_hangbay') = ?", [$id_daily]);
            })->when(!empty($id_chinhanh), function($q) use ($id_chinhanh){
                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$id_chinhanh]);
            })
            ->when(!empty($payment_khachhang), function($q) use ($payment_khachhang){
                $q->where('payment_status', $payment_khachhang);
            })
             ->when(!empty($payment_ncc), function($q) use ($payment_ncc){
                $q->where('payment_status_ncc', $payment_ncc);
            })
            ->when(!empty($id_sale), function($q) use ($id_sale){
                $q->where('id_sale', $id_sale);
            })
            ->when(!empty($id_ctv), function($q) use ($id_ctv){
                $q->where('id_ctv', $id_ctv);
            })->get();
        $templatePath = upload_path('excel/report_ops.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 1;
        foreach ($items as $index => $item) {
            $currentRow++;
            $sheet->getRowDimension($currentRow)->setRowHeight(25);
            $sheet->setCellValue('A' . $currentRow, $item?->ctv?->code ?? '');
            $sheet->setCellValue('B' . $currentRow, $item?->ctv?->fullname ?? ($item?->info_sender['company'] ?? ''));
            $sheet->setCellValue('C' . $currentRow, $item?->info_sender['company'] ?? '');
            $sheet->setCellValue('D' . $currentRow, Carbon::parse($item->created_at)->format('d/m/Y'));
            $sheet->setCellValue('E' . $currentRow, (!empty($item->ngayxuathang)) ? Carbon::parse($item->ngayxuathang)->format('d/m/Y') : '');
            $sheet->setCellValue('F' . $currentRow, @$item?->id_bill ?? '');
            $sheet->setCellValue('G' . $currentRow, @$item?->ma_daily ?? '');
            $sheet->setCellValue('H' . $currentRow, @$item?->ref_code ?? '');
            $sheet->setCellValue('I' . $currentRow, @$item?->info_receiver['company'] ?? '');
            $sheet->setCellValue('J' . $currentRow, $item?->country?->name ?? '');
            $sheet->setCellValue('K' . $currentRow, $item?->getdichvu?->name ?? '');
            $sheet->setCellValue('L' . $currentRow, $item?->loaibuugui?->name ?? '');
            $sheet->setCellValue('M' . $currentRow, $item?->cannangg ?: '');
            $sheet->setCellValue('N' . $currentRow, $item?->cannangv ?: '');
            $sheet->setCellValue('O' . $currentRow, $item?->cannangc ?: '');
            $sheet->setCellValue('P' . $currentRow, $item->re_weight ?: 0);
            
            $sheet->setCellValue('Q' . $currentRow, ((!empty($item?->info_receiver['vsvx'])) ? 'Có' : 'Không'));
            $sheet->setCellValue('R' . $currentRow, @$item?->info_receiver['postcode'] ?? '');
            $sheet->setCellValue('S' . $currentRow, (!empty($item->taihang->id))?@$item?->taihang?->code??'' : '');
            $sheet->setCellValue('T' . $currentRow,  (!empty($item->taihang->id))?@$item?->taihang?->trangthai->name??'' : '');
            $sheet->setCellValue('U' . $currentRow, @$item?->doitacchungchuyen?->name ?: '');
            $sheet->setCellValue('V' . $currentRow, '');
            
            $sheet->setCellValue('W' . $currentRow, @$item->status->name ?: '');
            $sheet->setCellValue('X' . $currentRow, (!empty($item->sale->id)) ? ($item->sale->fullname.' - '.$item->sale->code) : '');
            $sheet->setCellValue('Y' . $currentRow, (!empty($item->cs->id)) ? ($item->cs->fullname.' - '.$item->cs->code) : '');
            $sheet->setCellValue('Z' . $currentRow, @$item->packageorder->count() ?: '');
            $sheet->setCellValue('AA' . $currentRow, @$item?->chinhanhnhanhang?->name ?: '');
            $sheet->setCellValue('AB' . $currentRow, @$item?->ghichu ?? '');
            
        }
        $sheet->getStyle('A2:AB' . $currentRow)->getFont()->setBold(false)->setSize(11);
        $sheet->getStyle('A2:AB' . $currentRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
        $sheet->getStyle('A2:AB' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A2:AB' . $currentRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:AB' . $currentRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A2:AB' . $currentRow)->getAlignment()->setWrapText(true);
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'styled.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    public function loadPopup(Request $request){
        $id = $request->input('id',null);
        $item = NewsModel::find($id);
        $html = View::render('component.modalthongbao', compact('item'));
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        exit;
    }
    public function deleteVSVX(Request $request)
    {
        $id = $request->input('id');
        VSVXModel::where('id',$id)->delete();
        echo json_encode(['status' => 'success', 'message' => 'Xóa thành công']);
    }
    public function updateVSVX(Request $request)
    {
        $id = $request->input('id');
        $namevi = $request->input('namevi');
        $code = $request->input('code');
        VSVXModel::where('id',$id)->update(['name'=>$namevi,'code'=>$code]);
        echo json_encode(['status' => 'success', 'message' => 'Cập nhật thành công']);
    }
    public function getKhachHangByCtv(Request $request)
    {
        $id_ctv = $request->input('id_ctv',null);
        $id_sale = $request->input('id_sale',null);
        if ($id_ctv || $id_sale) {
            $Customers = MemberModel::where('type','sender')->when(!empty($id_sale),function($q) use($id_sale){
                $q->where('id_sale',$id_sale);
            })->when(!empty($id_ctv),function($q) use($id_ctv){
                $q->where('id_ctv',$id_ctv);
            })->get();
            if ($Customers) {
                $data = [];
                foreach ($Customers as $item) {
                    $data[] = ['id' => $item->id, 'namevi' => \Func::clean_array_values($item->fullname.' - '.$item->code)];
                }
                echo json_encode(['status' => 'success', 'data' => $data]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Khách hàng không tồn tại']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu tham số']);
        }
    }
    public function getCtvBySale(Request $request)
    {
        $id_sale = $request->input('id_sale');
        if ($id_sale) {
            $saleItem = UserModel::find($id_sale);
            if ($saleItem) {
                $ctvItems = $saleItem->congTacVien()->orderBy('id', 'desc')->get()->toArray();
                $data = [];
                foreach ($ctvItems as $item) {
                    $data[] = ['id' => $item['id'], 'namevi' => \Func::clean_array_values(html_entity_decode($item['fullname']).' - '.$item['code'])];
                }
                echo json_encode(['status' => 'success', 'data' => $data]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Nhân viên không tồn tại']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu tham số']);
        }
    }
    public function checkCode(Request $request)
    {
        $code = $request->input('code');
        $table = $request->input('table');
        if ($code) {
            $query = DB::table($table)->where('code', $code);
            $count = $query->count();
            if ($count > 0) {
                echo json_encode(['status' => 'error', 'message' => 'Mã nhân viên đã tồn tại trong hệ thống.']);
            } else {
                echo json_encode(['status' => 'success', 'message' => 'Mã nhân viên hợp lệ']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu tham số']);
        }
    }
    public function checkUsername(Request $request)
    {
        $username = $request->input('username');
        $table = $request->input('table');
        if ($username) {
            $query = DB::table($table)->where('username', $username);
            $check = $query->get();
            if (count($check) > 0) {
                echo json_encode(['status' => 'error', 'message' => 'Username đã tồn tại trong hệ thống.']);
            } else {
                echo json_encode(['status' => 'success', 'message' => 'Username hợp lệ']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu tham số']);
        }
    }
    public function changeNumb(Request $request)
    {
        $table = $request->input('table');
        $id = $request->input('id');
        $value = $request->input('value');
        DB::table($table)->where('id', $id)->update(['numb'=>$value]);
        echo json_encode(['status' => 'success', 'message' => 'Cập nhật thành công']);
    }
}
