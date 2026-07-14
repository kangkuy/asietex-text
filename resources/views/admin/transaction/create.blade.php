<form action="{{ route('transaction.store') }}">
    <div class="row">
        <div class="col-md-6 mt-3">
            <div class="form-group">
                <label for="">{{ __('Date') }}</label>
                <div class="input-group">
                    <input type="date" class="form-control" id="date" value="{{ date('Y-m-d') }}">
                </div>
            </div>
        </div>
        <div class="col-md-6 mt-3">
            <div class="form-group">
                <label for="">{{ __('Product') }}</label>
                <div class="input-group">
                    <select id="product_id" name="product_id" class="form-control"
                        data-placeholder="{{ __('Choose Product') }}">
                        <option value=""></option>
                        @foreach ($product as $item)
                            <option value="{{ $item->id }}">{{ $item->sku }} - {{ $item->name }}
                                [{{ $item->color }}]</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6 mt-3">
            <div class="form-group">
                <label for="">{{ __('Qty') }}</label>
                <div class="input-group">
                    <input type="text" id="qty" class="text-end form-control" data-decimal="true">
                </div>
            </div>
        </div>
        <div class="col-md-6 mt-3">
            <div class="form-group">
                <label for=""></label>
                <div class="input-group">
                    <button class="mt-2 btn btn-primary" id="saveTransaction" type="button">{{ __('Save') }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
