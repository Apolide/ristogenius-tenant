<aside class="app-sidebar" id="sidebar">

    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="/manage" class="header-logo" aria-label="Ristora.app">
            <img src="/assets/ristora/logos/logo-primary.svg" alt="Ristora.app" class="desktop-logo">
            <img src="/assets/ristora/logos/symbol-primary.svg" alt="" class="toggle-logo">
            <img src="/assets/ristora/logos/logo-on-dark.svg" alt="Ristora.app" class="desktop-dark">
            <img src="/assets/ristora/logos/symbol-on-dark.svg" alt="" class="toggle-dark">
            <img src="/assets/ristora/logos/logo-on-dark.svg" alt="Ristora.app" class="desktop-white">
        </a>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24"
                    height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg></div>

            @role('admin')
                @include('layouts.sidebar.admin')
            @endrole

            @role('manager')
                @include('layouts.sidebar.personnel-permissions')
            @endrole

            @role('operator')
                @include('layouts.sidebar.personnel-permissions')
            @endrole

            @role('kiosk')
                @include('layouts.sidebar.personnel-permissions')
            @endrole

            @role('supplier')
                @include('layouts.sidebar.supplier')
            @endrole




            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path> </svg></div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
