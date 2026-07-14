@include('layouts.header')
<div class="page-wrapper compact-wrapper" id="pageWrapper">
    <!-- Page Header Start-->
    @include('layouts.navigation')
    <!-- Page Header Ends                              -->
    <!-- Page Body Start-->
    <div class="page-body-wrapper">
        <!-- Page Sidebar Start-->
        <div class="sidebar-wrapper">
            <div>
                <div class="logo-wrapper"><a href="index.html">
                        <img class="img-fluid for-light" src="{{ asset('assets/images/logo/logo.png') }}" alt="">
                        <img class="img-fluid for-dark" src="{{ asset('assets/images/logo/logo_dark.png') }}"
                            alt=""></a>
                    <div class="back-btn"><i class="fa fa-angle-left"></i></div>
                    <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i>
                    </div>
                </div>
                <div class="logo-icon-wrapper"><a href="index.html"><img class="img-fluid"
                            src="{{ asset('assets/images/logo/logo-icon.png') }}" alt=""></a></div>
                @include('layouts.menu')
            </div>
        </div>
        <!-- Page Sidebar Ends-->
        @yield('content')
        <!-- footer start-->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 footer-copyright text-center">
                        <p class="mb-0">Copyright 2021 © PT Asietex Sinar Indopratama </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>
<div class="customizer-contain">
    <div class="tab-content" id="c-pills-tabContent">
        <div class="customizer-header"> <i class="icofont-close icon-close close-customizer"></i>
            <h5 class="mt-2">Header</h5>
        </div>
        <div class="customizer-body custom-scrollbar">
            <div class="justify-content-center align-items-center d-flex" style="position:relative; height: 70vh">
                <div class="spinner-border" role="status">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalCenter" tabindex="-1" role="dialog" aria-labelledby="modalCenter" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')
</body>

</html>
