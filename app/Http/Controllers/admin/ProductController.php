<?php

namespace App\Http\Controllers\admin;

use App\Helpers\Datatable;
use App\Helpers\Utility;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(){
        $data['title'] = __('Product');
        return view('admin.product.index', $data);
    }

    
    public function data(Request $request)
    {
        $data = Product::query();
        $no = $request->start + 1;
        $response = Datatable::make($request, $data)
            ->addColumn(function ($item) use (&$no) {
                return $no++;
            })
            ->addColumn(fn($item) => $item->sku)
            ->addColumn(fn($item) => $item->name)
            ->addColumn(fn($item) => self::color($item->color))
            ->addColumn(fn($item) => $item->unit?->name)
            ->addColumn(function ($item) {
                $edit = Auth::user()->can('update product')  ?[route('product.edit', $item->id), __('Edit Product'), 'sm'] : '';
                $delete = Auth::user()->can('delete product')  ?[route('product.destroy', $item->id)] : '';
                return Utility::actionButton($edit, $delete);
            })
            ->response();
        return $response;
    }

    private function color($color){
        return "<span class='badge' style='background-color:{$color}'>{$color}</span>";
    }

    public function create(){
        $data['unit'] = Unit::pluck('name', 'id');
        return view('admin.product.create', $data);
    }

    public function edit($id){
        $data['product'] = Product::findOrFail($id);
        $data['unit'] = Unit::pluck('name', 'id');
        return view('admin.product.edit', $data);
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => __('Product deleted')
        ]);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'sku' => 'required|unique:products,sku',
            'name' => 'required|max:100',
            'color' => 'required',
            'unit_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $data               = new Product();
        $data->sku          = $request->sku;
        $data->name         = $request->name;
        $data->color        = $request->color;
        $data->unit_id      = $request->unit_id;
        $data->save();

        return response()->json(['message' => __('Product saved')]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'sku' => "required|unique:products,sku,$id",
            'name' => 'required|max:100',
            'color' => 'required',
            'unit_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $data               = Product::findOrFail($id);
        $data->sku          = $request->sku;
        $data->name         = $request->name;
        $data->color        = $request->color;
        $data->unit_id      = $request->unit_id;
        $data->save();

        return response()->json(['message' => __('Product updated')]);
    }
}
