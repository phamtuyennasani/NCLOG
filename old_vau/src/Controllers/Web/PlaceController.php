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

use NINACORE\Controllers\Controller;
use Illuminate\Http\Request;
use NINACORE\Traits\TraitSave;
use NINACORE\Core\Support\Facades\View;
use NINACORE\Models\NewsModel;

class PlaceController extends Controller
{
    use TraitSave;
    protected $loginpage;
    public function index(Request $request, $place, $method)
    {
        $this->seoPage('Quản lý dữ liệu', null);
        match ($method) {
            'add' => $this->add($place),
            'edit' => $this->edit($place, $request->query('id')),
            'save' => $this->save($request, $place),
            'delete' => $this->delete($request, $place),
            default => $this->get($request, $place)
        };
    }
    protected function getModel($type)
    {
        return match ($type) {
            'province' => \NINACORE\Models\ProvinceModel::query(),
            'wards' => \NINACORE\Models\WardModel::query(),
            'country' => \NINACORE\Models\NewsModel::query()->where('type', $type),
            default => null,
        };
    }
    public function get(Request $request, $type)
    {
        $config = config('type.place.' . $type);
        $keywords = $request->query('keyword');
        $query = $this->getModel($type);
        if (!empty($keywords)) {
            $query->where(function ($q) use ($keywords) {
                $q->where('namevi', 'like', '%' . $keywords . '%');
            });
        }
        if ($type == 'wards') {
            $query->orderBy('parent_code', 'asc')->orderBy('numb', 'asc');
        } else {
            $query->orderBy('namevi', 'desc');
        }
        $items = $query->paginate(11);
        return View::share(['com' => 'place', 'type' => $type])->view('place.index', compact('items', 'type', 'config'));
    }
    public function add($type)
    {
        $config = config('type.place.' . $type);
        return View::share(['com' => 'place', 'type' => $type])->view('place.add', compact('type', 'config'));
    }
    public function edit($type, $id)
    {
        $config = config('type.place.' . $type);
        $item = $this->getModel($type)->where('id', $id)->first();
        if (empty($item)) {
            return transfer('Dữ liệu không tồn tại', '', url('place', ['type' => $type, 'method' => '']));
        }
        return View::share(['com' => 'place', 'type' => $type])->view('place.add', compact('item', 'type', 'config'));
    }
    public function save(Request $request, $type)
    {
        $data = $request->input('data');
        $id = $request->input('id') ?? null;
        $file = $request->file('file',null);
        if ($type != 'contry') {
            unset($data['type']);
        }
        $saveItem = $this->getModel($type)->updateOrCreate(['id' => $id], $data);
        if(!empty($file) && config('type.place.'.$type.'.images')){
            $this->insertImge(NewsModel::class, $request, $file, $saveItem->id, 'news', 'photo');
        }
        if ($saveItem) {
            response()->redirect(url('place', ['place' => $type, 'method' => '']));
        } else {
            response()->redirect(linkReferer());
        }
    }
    public function delete(Request $request, $type)
    {
        $ids = $request->query('ids');
        if (empty($ids)) {
            response()->redirect(url('place', ['place' => $type, 'method' => '']));
        } else {
            $id = explode(',', $ids);
            if ($type == 'province') {
                \NINACORE\Models\WardModel::whereIn('parent_code', $id)->delete();
                $this->getModel($type)->whereIn('id', $id)->delete();
                response()->redirect(url('place', ['place' => $type, 'method' => '']));
            } else {
                $this->getModel($type)->whereIn('id', $id)->delete();
                response()->redirect(url('place', ['place' => $type, 'method' => '']));
            }
        }
    }
}
