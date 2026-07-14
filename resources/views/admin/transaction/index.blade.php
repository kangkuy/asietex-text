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
                                        <th>{{ __('Number') }}</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('User') }}</th>
                                        <th>{{ __('Product') }}</th>
                                        <th>{{ __('Color') }}</th>
                                        <th>{{ __('Qty') }}</th>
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
@push('script')
    <script>
        console.log($.fn.dataTable.version);
        $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            ordering: false,
            ajax: {
                url: "{{ route('transaction.data') }}",
            },
            autoWidth: "100%",
            // scrollX: true,
            "initComplete": function(settings, json) {
                $('#datatable').wrap("<div style='overflow:auto; width:100%;position:relative;'></div>");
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
            @can('create transaction')
            <a href="javascript:;" class="btn btn-primary add-transaction">
                <i class="fa fa-plus"></i> {{ __('Add Transaction') }}
            </a>
            @endcan
        `);

        console.log($('.dataTables_filter').html())

        $(document).on('click', '.add-transaction', function() {
            $.ajax({
                url: "{{ route('transaction.create') }}",
                cache: false,
                beforeSend: () => {
                    loadCustomizer("{{ __('New Transaction') }}", "sm")
                },
                success: function(response) {
                    openCustomizer(response)
                    $('#product_id').select2({
                        dropdownParent: $('.customizer-contain'),
                        placeholder: $(this).data('placeholder')
                    })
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
                    $('#product_id').select2({
                        dropdownParent: $('.customizer-contain'),
                        placeholder: $(this).data('placeholder')
                    })
                }
            });
        })

        $(document).on('click', '#saveTransaction', function() {
            // const data = $('#formProduct').serialize()
            const date = $('#date').val()
            const product_id = $('#product_id').find(':selected').val()
            const qty = $('#qty').val()
            const iss = qty.replace(/\./g, '')
            const isQty = iss.replace(',', '.')
            const data = {
                _token: "{{ csrf_token() }}",
                date: date,
                product_id: product_id,
                qty: isQty,
            }
            console.log(data)
            $.ajax({
                url: "{{ route('transaction.store') }}",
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

        $(document).on('click', '#updateTransaction', function() {
            // const data = $('#formProduct').serialize()
            const url = $('#updateFormTransaction').attr('action')
            const date = $('#date').val()
            const product_id = $('#product_id').find(':selected').val()
            const qty = $('#qty').val()
            const iss = qty.replace(/\./g, '')
            const isQty = iss.replace(',', '.')
            const data = {
                _token: "{{ csrf_token() }}",
                date: date,
                product_id: product_id,
                qty: isQty,
            }
            console.log(data)
            console.log(url)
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
    </script>
@endpush
