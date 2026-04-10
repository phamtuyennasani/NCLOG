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

use NINACORE\Core\Support\Facades\View;
use Illuminate\Http\Request;
use NINACORE\Controllers\Controller;
use NINACORE\Models\NewsModel;
use NINACORE\Traits\TraitSave;
use NINACORE\Core\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DulieuController extends Controller
{
    use TraitSave;
    public function index(Request $request, $type, $method = null)
    {
        $this->seoPage('Quản lý dữ liệu', null);
        match ($method) {
            'xem-thong-bao' => $this->viewNotification($type),
            'add' => $this->add($type),
            'edit' => $this->edit($type, $request->query('id')),
            'save' => $this->save($request, $type),
            'delete' => $this->delete($request, $type),
            default => $this->get($request, $type)
        };
    }
    public function viewNotification(Request $request, $type)
    {
        
        $config = config('type.news.thong-bao');
        $keywords = $request->query('keyword');
        $query = NewsModel::where('type', 'thong-bao');
        if (!empty($keywords)) {
            $query->where(function ($q) use ($keywords) {
                $q->where('namevi', 'like', '%' . $keywords . '%');
            });
        }
        if(request()->userLogin()->hasAnyRole([SALE,OPS,KETOAN,CS,MANAGER])){
            $query->where('noibo', 1);
        }
        if(request()->userLogin()->hasRole(CTV)){
            $query->where('khachhang', 1);
        }
        $items = $query->orderBy('numb', 'asc')->paginate(11);
        return View::share(['com' => 'dulieu', 'type' => $type])->view('dulieu.xemthongbao', compact('items', 'type', 'config'));
    }
    public function get(Request $request, $type)
    {
        $config = config('type.news.' . $type);
        $keywords = $request->query('keyword');
        $query = NewsModel::where('type', $type);
        if (!empty($keywords)) {
            $query->where(function ($q) use ($keywords) {
                $q->where('namevi', 'like', '%' . $keywords . '%');
            });
        }
        $items = $query->orderBy('numb', 'asc')->paginate(11);
        return View::share(['com' => 'dulieu', 'type' => $type])->view('dulieu.index', compact('items', 'type', 'config'));
    }

    public function add($type)
    {
        $config = config('type.news.' . $type);
        return View::share(['com' => 'dulieu', 'type' => $type])->view('dulieu.add', compact('type', 'config'));
    }
    public function edit($type, $id)
    {
        $config = config('type.news.' . $type);
        $item = NewsModel::where('type', $type)->find($id);
        if (empty($item)) {
            return transfer('Dữ liệu không tồn tại', '', url('dulieu', ['type' => $type, 'method' => '']));
        }
        return View::share(['com' => 'dulieu', 'type' => $type])->view('dulieu.add', compact('item', 'type', 'config'));
    }
    public function save(Request $request, $type)
    {
        $config = config('type.news.' . $type);
        $data = $request->input('data');
        $noibo = $request->input('noibo',null);
        $khachhang = $request->input('khachhang',null);
        $data['id_user'] = auth()->id;
        if(empty($data['numb'])) $data['numb'] = 1;
        if(is_null($noibo)){
            $data['noibo'] = 0;
        } else {
            $data['noibo'] = 1;
        }
        if(is_null($khachhang)){
            $data['khachhang'] = 0;
        } else {
            $data['khachhang'] = 1;
        }
        $id = $request->input('id');
        if (!empty($data['options2'])) {
            foreach ($data['options2'] as $k => $v) {
                if ($config['options2'][$k]['type-eml'] == 'price') {
                    $data['options2'][$k] = str_replace(',', '', $v);
                }
            }
        }
        $data = \Func::clean_array_values($data);
        $item = NewsModel::updateOrCreate(['id' => $id ?? null], $data);
        if ($item) {
            if (!empty($config['images'])) {
                foreach ($config['images'] as $key => $photo) {
                    $file = $request->file('file-' . $key);
                    $this->insertImge(NewsModel::class, $request, $file, $item->id, 'news', $key);
                }
            }
            if($request->hasFile('file-vsvx') && $config['vsvx'] == true){
                $files = $request->file('file-vsvx');
                if(!empty($files)){
                   $filePath = $files->getPathname();
                   $spreadsheet = IOFactory::load($filePath);
                   $sheet = $spreadsheet->getActiveSheet();
                    foreach ($sheet->getRowIterator() as $row) {
                        $cellIterator = $row->getCellIterator();
                        $cellIterator->setIterateOnlyExistingCells(false);
                        $data = [];
                        foreach ($cellIterator as $cell) {
                            $data[] = $cell->getCalculatedValue();
                        }
                        if ($row->getRowIndex() > 1) {
                            if (!empty(array_filter($data))) {
                                $item->vsvx()->updateOrCreate(
                                    ['code' => htmlspecialchars($data[0]), 'id_dichvu' => $item->id],
                                    [
                                        'code' => htmlspecialchars($data[0]),
                                        'name' => htmlspecialchars($data[1]),
                                        'id_dichvu' => $item->id,
                                    ]
                                );
                            }
                        }
                    }
                }
            }
            response()->redirect(url('dulieu', ['type' => $type, 'method' => '']));
        } else {
            response()->redirect(linkReferer());
        }
    }
    public function delete(Request $request, $type)
    {
        $ids = $request->query('ids');
        if (empty($ids)) {
            response()->redirect(url('dulieu', ['type' => $type, 'method' => '']));
        } else {
            $id = explode(',', $ids);
            $config = config('type.news.' . $type);
            $items = NewsModel::where('type', $type)->whereIn('id', $id);
            foreach ($items->get() as $item) {
                foreach (@$config['images']?? [] as $key => $photo) {
                    if (!empty($item[$key]) && File::exists(upload('news', $item[$key], true))) {
                        File::delete(upload('news', $item[$key], true));
                    }
                }
                if(@$config['vsvx'] == true){
                    $item->vsvx()->delete();
                }
                $item->delete();
            }
            response()->redirect(url('dulieu', ['type' => $type, 'method' => '']));
        }
    }
}
