@extends('layouts.app')
@section('content')
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-6">
                        <h3>{{ $title ?? '' }}</h3>
                    </div>
                    <div class="col-6">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"> <i data-feather="home"></i></a>
                            </li>
                            <li class="breadcrumb-item">{{ $title ?? '' }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <table class="tables table-striped" id="datatable">
                                <thead>
                                    <tr>
                                        <th>{{ __('No') }}</th>
                                        <th>{{ __('SKU') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Color') }}</th>
                                        <th>{{ __('Unit') }}</th>
                                        <th>{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.css">
@endpush
@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.js"></script>
    <script>
        console.log($.fn.dataTable.version);
        $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            ordering: false,
            ajax: {
                url: "{{ route('product.data') }}",
            },
            language: {
                processing: '<div class="card shadow" style="z-index:10"><div class="body"><i class="fa fa-spinner fa-spin"></i> {{ __('Loading') }}...</div></div>',
                lengthMenu: "{{ __('Show') }} _MENU_ {{ __('Entries') }}",
                zeroRecords: "{{ __('No data available') }}",
                info: "{{ __('Showing') }} _START_ {{ __('to') }} _END_ {{ __('of') }} _TOTAL_ {{ __('Entries') }}",
                infoEmpty: "{{ __('No data available') }}",
                paginate: {
                    previous: "{{ __('Previous') }}",
                    next: "{{ __('Next') }}"
                }
            },
        })
        $('.dataTables_filter').html(`
            @can('create product')
            <a href="javascript:;" class="btn btn-primary add-product">
                <i class="fa fa-plus"></i> {{ __('Add Product') }}
            </a>
            @endcan
        `);

        console.log($('.dataTables_filter').html())

        $(document).on('click', '.add-product', function() {
            $.ajax({
                url: "{{ route('product.create') }}",
                cache: false,
                beforeSend: () => {
                    loadCustomizer("{{ __('New Product') }}", "sm")
                },
                success: function(response) {
                    openCustomizer(response)
                    $('#unit_id').select2({
                        dropdownParent: $('.customizer-contain'),
                        placeholder: $(this).data('placeholder')
                    })
                    $("#color").spectrum({
                        color: "#3498db",
                        showInput: true,
                        preferredFormat: "hex",
                        showPalette: true,
                        allowEmpty: false
                    });
                }
            });
        });

        $(document).on('click', 'button[action-type="edit"]', function() {
            const url = $(this).data('url')
            const title = $(this).data('title') ?? ''
            const size = $(this).data('size') ?? ''
            $.ajax({
                url: url,
                cache: false,
                beforeSend: () => {
                    loadCustomizer(title, size)
                },
                success: function(response) {
                    openCustomizer(response)
                    $('#unit_id').select2({
                        dropdownParent: $('.customizer-contain'),
                        placeholder: $(this).data('placeholder')
                    })
                    $("#color").spectrum({
                        showInput: true,
                        preferredFormat: "hex",
                        showPalette: true,
                        allowEmpty: false
                    });
                }
            });
        })

        $(document).on('click', '#saveProduct', function() {
            // const data = $('#formProduct').serialize()
            const sku = $('#sku').val()
            const name = $('#name').val()
            const unit_id = $('#unit_id').val()
            const color = $("#color").spectrum("get").toHexString();
            const data = {
                _token: "{{ csrf_token() }}",
                sku: sku,
                name: name,
                unit_id: unit_id,
                color: color,
            }
            console.log(data)
            $.ajax({
                url: "{{ route('product.store') }}",
                type: "POST",
                data: data,
                cache: false,
                beforeSend: () => {
                    loadingButton($(this))
                },
                success: (response) => {
                    $('#datatable').DataTable().ajax.reload()
                    console.log(response)
                    closeCustomizer()
                    notify("{{ __('Success') }}", response.message, 'success')
                },
                error: (err) => {
                    stopLoadingButton($(this))
                    let message = err.responseJSON.message ?? '{{ __('Something went wrong') }}'
                    notify('Error', message, 'danger')
                }
            });
        });

        $(document).on('click', '#updateProduct', function() {
            // const data = $('#formProduct').serialize()
            const url = $('#formUpdateProduct').attr('action')
            const sku = $('#sku').val()
            const name = $('#name').val()
            const unit_id = $('#unit_id').find(':selected').val()
            const color = $("#color").spectrum("get").toHexString();
            const data = {
                _token: "{{ csrf_token() }}",
                sku: sku,
                name: name,
                unit_id: unit_id,
                color: color,
            }
            console.log(data)
            $.ajax({
                url: url,
                type: "PUT",
                data: data,
                cache: false,
                beforeSend: () => {
                    loadingButton($(this))
                },
                success: (response) => {
                    $('#datatable').DataTable().ajax.reload()
                    console.log(response)
                    closeCustomizer()
                    notify("{{ __('Success') }}", response.message, 'success')
                },
                error: (err) => {
                    stopLoadingButton($(this))
                    let message = err.responseJSON.message ?? '{{ __('Something went wrong') }}'
                    notify('Error', message, 'danger')
                }
            });
        });

        $(document).on('click', '#updateBudget', function() {
            const amount = $('input[name="amount"]').val()
            const iss = amount.replace(/\./g, '')
            const isAmount = iss.replace(',', '.')
            const formData = {
                _token: "{{ csrf_token() }}",
                category_id: $('#category_id').find(':selected').val(),
                amount: isAmount,
                _method: "PUT"
            }
            const url = $('#editBudgetForm').attr('action')
            console.log(formData)
            console.log(url)
            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                cache: false,
                beforeSend: () => {
                    loadingButton($(this))
                },
                success: (response) => {
                    $('#datatable').DataTable().ajax.reload(null, false)
                    console.log(response)
                    closeCustomizer()
                    notify("{{ __('Success') }}", response.message, 'success')
                },
                error: (err) => {
                    console.log(err.responseText)
                    stopLoadingButton($(this))
                    let message = err.responseJSON.message ?? '{{ __('Something went wrong') }}'
                    notify('Error', message, 'danger')
                }
            });
        });
    </script>
@endpush
