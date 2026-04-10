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
use NINACORE\Core\Support\Facades\Seo;
use NINACORE\Models\PhotoModel;
use NINACORE\Core\Support\Facades\BreadCrumbs;
use NINACORE\Core\Routing\NINARouter;
use NINACORE\Core\Support\Facades\File;
use NINACORE\Traits\TraitSave;

class PhotoController extends Controller
{
    use TraitSave;
    public function index(Request $request, $type)
    {
        $this->seoPage('Quản lý hình ảnh', null);
        $action = $request->query('act','man');
       
        return match($action) {
            'man' => $this->man($request, $type),
            'list' => $this->list($request, $type),
            'add-list' => $this->addList($request, $type),
            'edit-list' => $this->editList($request, $type),
            'delete-list' => $this->deleteList($request, $type),
            'save-list' => $this->saveList($request, $type),
            'save' => $this->save($request,$type),
            default => $this->man($request,$type),
        };
    }
    public function addList($request, $type)
    {
        $config = config('type.photo.' . $type);
        if (empty($config) || $config['kind'] != 'album') {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        return View::share(['com' => 'photo','type'=>$type])->view('photo.addlist', ['photo' => null,'type'=>$type,'config'=>$config]);
    }
    public function list($request, $type)
    {
        $config = config('type.photo.' . $type);
        if (empty($config) || $config['kind'] != 'album') {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        $items = PhotoModel::where('type', $type)->where('com', 'photo-album')->orderBy('numb', 'asc')->orderBy('id', 'desc')->paginate(11);
        return View::share(['com' => 'photo','type'=>$type])->view('photo.list', ['items' => $items,'type'=>$type,'config'=>$config]);
    }
    public function editList($request, $type)
    {
        $id = $request->query('id');
        $config = config('type.photo.' . $type);
        if (empty($config) || $config['kind'] != 'album') {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        $rowDetail = PhotoModel::where('id', $id)->where('type', $type)->first();
        if (empty($rowDetail)) {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        return View::share(['com' => 'photo','type'=>$type])->view('photo.editList', ['photo' => $rowDetail,'type'=>$type,'config'=>$config]);
    }
    public function saveList(Request $request, $type)
    {
        $dataPhoto = $request->input('data');
        $id = $request->input('id');
        $config = config('type.photo.' . $type);
        if (empty($config) || $config['kind'] != 'album') {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        $dataPhoto['type'] = $type;
        $dataPhoto['com'] = 'photo-album';
        $dataPhoto['status'] = 'hienthi';
        if(empty($data['numb'])) $data['numb'] = 1;
        $item = PhotoModel::updateOrCreate(['id' => $id ?: null], $dataPhoto);
        if ($item) {
            if (isset($config['images'])) {
                $file = $request->file('file');
                $this->insertImge(PhotoModel::class, $request, $file, $item->id, 'photo', 'photo');
            }
            response()->redirect(url('photo', ['type' => $type], ['act' => 'list']));
        } else {
            response()->redirect(linkReferer());
        }
    }
    public function deleteList(Request $request, $type)
    {
        $config = config('type.photo.' . $type);
        $ids = $request->query('ids');
        if (empty($config) || $config['kind'] != 'album') {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        if (empty($ids)) {
            response()->redirect(url('photo', ['type' => $type], ['act' => 'list']));
        } else {
            $id = explode(',', $ids);
            $items = PhotoModel::where('type', $type)->whereIn('id', $id);
            foreach ($items->get() as $item) {
                if (!empty($item['photo']) && File::exists(upload('photo', $item['photo'], true))) {
                    File::delete(upload('photo', $item['photo'], true));
                }
                $item->delete();
            }
            response()->redirect(url('photo', ['type' => $type], ['act' => 'list']));
        }
    }
    public function man($request, $type)
    {
        $rowDetail = PhotoModel::where('type', $type)->first();
        $config = config('type.photo.' . $type);
        if (empty($config)) {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        return View::share(['com' => 'photo','type'=>$type])->view('photo.add', ['photo' => $rowDetail,'type'=>$type,'config'=>$config]);
    }
    public function save(Request $request, $type)
    {
        $data = $request->input('data');
        $id = $request->input('id',null);
        $config = config('type.photo.' . $type);
        
        if (empty($config)) {
            NINARouter::response()->httpCode(404);
            return view('error.notfound', []);
        }
        $data['type'] = $type;
        $data['numb'] = 1;
        $data['status'] = 'hienthi';
        $data['com'] = 'photo-static';
        $item = PhotoModel::updateOrCreate(['id' => $id ?: null], $data);
        if ($item) {
            if (isset($config['images'])) {
                $file = $request->file('file');
                $this->insertImge(PhotoModel::class, $request, $file, $item->id, 'photo', 'photo');
            }
            response()->redirect(url('photo', ['type' => $type]));
        } else {
            response()->redirect(linkReferer());
        }
    }
}
