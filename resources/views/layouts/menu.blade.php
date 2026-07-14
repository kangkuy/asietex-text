<nav class="sidebar-main">
    <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
    <div id="sidebar-menu">
        <ul class="sidebar-links" id="simple-bar">
            <li class="back-btn"><a href="index.html"><img class="img-fluid" src="../assets/images/logo/logo-icon.png"
                        alt=""></a>
                <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                        aria-hidden="true"></i></div>
            </li>
            <li class="sidebar-list">
                <label class="badge badge-light-success">2</label><a
                    class="sidebar-link sidebar-title link-nav {{ Route::is('dashboard') ? 'is-active' : '' }}"
                    href="{{ route('dashboard') }}"><i data-feather="home"> </i><span>{{ __('Dashboard') }}</span></a>
            </li>
            @can('read product')
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title link-nav {{ Route::is('product*') ? 'is-active' : '' }}"
                        href="{{ route('product.index') }}"><i data-feather="tag">
                        </i><span>{{ __('Product') }}</span></a>
                </li>
            @endcan
            @can('read transaction')
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title link-nav {{ Route::is('transaction*') ? 'is-active' : '' }}"
                        href="{{ route('transaction.index') }}"><i data-feather="dollar-sign">
                        </i><span>{{ __('Transaction') }}</span></a>
                </li>
            @endcan
            {{-- @can('read settings')
                <li class="sidebar-list"><a class="sidebar-link sidebar-title" href="#"><i
                            data-feather="settings"></i><span class="lan-6">{{ __('Settings') }}</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="#">{{ __('Users') }}</a></li>
                        <li><a href="#">{{ __('Roles') }}</a></li>
                        <li><a href="#">{{ __('Permissions') }}</a></li>
                    </ul>
                </li>
            @endcan --}}
        </ul>
    </div>
    <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
</nav>
