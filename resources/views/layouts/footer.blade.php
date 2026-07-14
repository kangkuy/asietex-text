<!-- latest jquery-->
<script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
<!-- Bootstrap js-->
<script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<!-- feather icon js-->
<script src="{{ asset('assets/js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/icons/feather-icon/feather-icon.js') }}"></script>
<!-- scrollbar js-->
<script src="{{ asset('assets/js/scrollbar/simplebar.js') }}"></script>
    <script src="{{('assets/js/tooltip-init.js')}}"></script>
<script src="{{ asset('assets/js/scrollbar/custom.js') }}"></script>
<!-- Sidebar jquery-->
<script src="{{ asset('assets/js/config.js') }}"></script>
<!-- Plugins JS start-->
<script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
<script src="{{asset('assets/js/select2/select2.full.min.js')}}"></script>
<script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/chart/chartist/chartist.js') }}"></script>
<script src="{{ asset('assets/js/chart/chartist/chartist-plugin-tooltip.js') }}"></script>
<script src="{{ asset('assets/js/chart/knob/knob.min.js') }}"></script>
<script src="{{ asset('assets/js/chart/knob/knob-chart.js') }}"></script>
<script src="{{ asset('assets/js/chart/apex-chart/apex-chart.js') }}"></script>
<script src="{{ asset('assets/js/chart/apex-chart/stock-prices.js') }}"></script>
<script src="{{ asset('assets/js/notify/bootstrap-notify.min.js') }}"></script>
{{-- <script src="{{asset('assets/js/notify/index.js')}}"></script> --}}
<script src="{{ asset('assets/js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{ asset('assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
<script src="{{ asset('assets/js/datepicker/date-picker/datepicker.custom.js') }}"></script>
<!-- Plugins JS Ends-->
<!-- Theme js-->
<script src="{{ asset('assets/js/script.js') }}"></script>
{{-- <script src="{{asset('assets/js/theme-customizer/customizer.js')}}"></script> --}}
<script src="{{ asset('assets/js/custom.js') }}"></script>
<!-- login js-->
<!-- Plugin used-->
<script>

    $(document).on('click', 'button[action-type="delete"]', function() {
        const url = $(this).data('url')
        swal({
            title: "{{ __('Are you sure?') }}",
            text: "{{ __('delete this data') }}",
            icon: "warning",
            buttons: {
                cancel: {
                    text: "{{ __('Cancel') }}",
                    visible: true
                },
                confirm: {
                    text: "{{ __('Delete') }}",
                    closeModal: false
                }
            },
        }).then((confirm) => {
            if (!confirm) {
                return;
            }

            $.ajax({
                url: url,
                type: "DELETE",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $(".swal-button--confirm")
                        .prop("disabled", true)
                        .text("Deleting...");
                },
                success: function(response) {

                    swal.close();
                    if ($('#datatable').length) {
                        $('#datatable').DataTable().ajax.reload(null, false);
                    }

                    notify("{{ __('Success') }}", response.message, 'success')
                },
                error: function(xhr) {

                    $(".swal-button--confirm")
                        .prop("disabled", false)
                        .text("{{ __('Delete') }}");

                    swal(
                        "Error",
                        xhr.responseJSON?.message ?? "Terjadi kesalahan.",
                        "error"
                    );
                }
            });
        });
    })

    $(document).on('click', 'button[action-type="approve"]', function() {
        const url = $(this).data('url')
        swal({
            title: "{{ __('Are you sure?') }}",
            text: "{{ __('approve this data') }}",
            icon: "warning",
            buttons: {
                cancel: {
                    text: "{{ __('Cancel') }}",
                    visible: true
                },
                confirm: {
                    text: "{{ __('Approve') }}",
                    closeModal: false
                }
            },
        }).then((confirm) => {
            if (!confirm) {
                return;
            }

            $.ajax({
                url: url,
                type: "PUT",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $(".swal-button--confirm")
                        .prop("disabled", true)
                        .text("Deleting...");
                },
                success: function(response) {

                    swal.close();
                    if ($('#datatable').length) {
                        $('#datatable').DataTable().ajax.reload(null, false);
                    }

                    notify("{{ __('Success') }}", response.message, 'success')
                },
                error: function(xhr) {

                    $(".swal-button--confirm")
                        .prop("disabled", false)
                        .text("{{ __('Delete') }}");

                    swal(
                        "Error",
                        xhr.responseJSON?.message ?? "Terjadi kesalahan.",
                        "error"
                    );
                }
            });
        });
    })

    $(document).on('click', 'button[action-type="reject"]', function() {
        const url = $(this).data('url')
        swal({
            title: "{{ __('Are you sure?') }}",
            text: "{{ __('reject this data') }}",
            icon: "warning",
            buttons: {
                cancel: {
                    text: "{{ __('Cancel') }}",
                    visible: true
                },
                confirm: {
                    text: "{{ __('Reject') }}",
                    closeModal: false
                }
            },
        }).then((confirm) => {
            if (!confirm) {
                return;
            }

            $.ajax({
                url: url,
                type: "PUT",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $(".swal-button--confirm")
                        .prop("disabled", true)
                        .text("Deleting...");
                },
                success: function(response) {

                    swal.close();
                    if ($('#datatable').length) {
                        $('#datatable').DataTable().ajax.reload(null, false);
                    }

                    notify("{{ __('Success') }}", response.message, 'success')
                },
                error: function(xhr) {

                    $(".swal-button--confirm")
                        .prop("disabled", false)
                        .text("{{ __('Delete') }}");

                    swal(
                        "Error",
                        xhr.responseJSON?.message ?? "Terjadi kesalahan.",
                        "error"
                    );
                }
            });
        });
    })

    $(document).on('click', '.mode', function(){
        const mode = localStorage.getItem("dark-mode") === "true" ? 'dark-only' : 'light'
        $.ajax({
            url:"{{route('settings.theme')}}",
            cache:false,
            data:{
                mode:mode
            },
            success:function(response){
                notify("{{ __('Success') }}", response.message, 'success')
            }
        })
    })
</script>
@stack('script')
