<form action="{{ route('product.update', $product->id) }}" id="formUpdateProduct">
    <div class="row">
        <div class="col-md-6 mt-3">
            <div class="form-group">
                <label for="">{{ __('SKU') }}</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="{{$product->sku}}" id="sku">
                </div>
            </div>
        </div>
        <div class="col-md-6 mt-3">
            <div class="form-group">
                <label for="">{{ __('Product Name') }}</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="{{$product->name}}" id="name">
                </div>
            </div>
        </div>
        <div class="col-md-6 mt-3">
            <div class="form-group">
                <label for="">{{ __('Color') }}</label>
                <div class="input-group">
                    <input type="text" id="color" class="form-control" value="{{$product->color}}" name="color">
                </div>
            </div>
        </div>
        <div class="col-md-6 mt-3">
            <div class="form-group">
                <label for="">{{ __('Unit') }}</label>
                <div class="input-group">
                    <select id="unit_id" name="unit_id" class="form-control"
                        data-placeholder="{{ __('Choose Unit') }}">
                        <option value=""></option>
                        @foreach ($unit as $id => $name)
                            <option @selected($product->unit_id == $id) value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-12 mt-5">
            <button class="float-end btn btn-primary" id="updateProduct" type="button">{{__('Update')}}</button>
        </div>
    </div>
</form>
