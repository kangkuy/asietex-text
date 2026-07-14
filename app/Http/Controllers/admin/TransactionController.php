<?php

namespace App\Http\Controllers\admin;

use App\Helpers\Datatable;
use App\Helpers\Utility;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index(){
        $data['title'] = __('Transaction');
        // return Transaction::with(['user'])->get();
        return view('admin.transaction.index', $data);
    }

    public function data(Request $request){
        $data = Transaction::with(['product', 'product.unit']);
        $no = $request->start + 1;
        $response = Datatable::make($request, $data)
            ->addColumn(function ($item) use (&$no) {
                return $no++;
            })
            ->addColumn(fn($item) => $item->number)
            ->addColumn(fn($item) => date('d/m/Y', strtotime($item->date)))
            ->addColumn(fn($item) => $item->user?->name)
            ->addColumn(fn($item) => "{$item->product?->sku} {$item->product?->name}")
            ->addColumn(fn($item) => self::color($item->product?->color))
            ->addColumn(fn($item) => Utility::isDecimal($item->qty))
            ->addColumn(fn($item) => $item->product?->unit?->name)
            ->addColumn(function ($item) {
                $edit = Auth::user()->can('update transaction')  ? [route('transaction.edit', $item->id), __('Edit Transaction'), 'sm'] : '';
                $delete = Auth::user()->can('delete transaction')  ? [route('transaction.destroy', $item->id)] : '';
                return Utility::actionButton($edit, $delete);
            })
            ->response();
        return $response;
    }


    public function create(){
        $data['product'] = Product::all();
        return view('admin.transaction.create', $data);
    }

    public function edit($id){
        $data['transaction'] = Transaction::findOrFail($id);
        $data['product'] = Product::all();
        return view('admin.transaction.edit', $data);
    }

    private function color($color)
    {
        return "<span class='badge' style='background-color:{$color}'>{$color}</span>";
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
            'qty' => 'required|decimal:0,2',
            'date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $data                   = new Transaction();
        $data->number           = Transaction::generateNumber();
        $data->date             = $request->date;
        $data->product_id       = $request->product_id;
        $data->user_id          = Auth::user()->id;
        $data->qty              = $request->qty;
        $data->save();

        return response()->json(['message' => __('Transaction saved')]);
    }

    public function update(Request $request, $id){
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
            'qty' => 'required|decimal:0,2',
            'date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $data                   = Transaction::findOrFail($id);
        $data->date             = $request->date;
        $data->product_id       = $request->product_id;
        $data->user_id          = Auth::user()->id;
        $data->qty              = $request->qty;
        $data->save();

        return response()->json(['message' => __('Transaction updated')]);
    }

    public function destroy($id)
    {
        Transaction::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => __('Transaction deleted')
        ]);
    }
}
