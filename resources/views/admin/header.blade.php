<div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar p-0 fixed-top d-flex flex-row">
          <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
            <a class="navbar-brand brand-logo-mini" href="{{ route('redirect') }}"><img src="{{ asset('admin/assets/images/logosite1.gif') }}" alt="logo" /></a>
          </div>
          <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">

            <!-- Desktop only: shrinks the sidebar to icons -->
            <button class="navbar-toggler navbar-toggler align-self-center d-none d-lg-block" type="button" data-toggle="minimize">
              <span class="mdi mdi-menu"></span>
            </button>

            <ul class="navbar-nav w-100">

            </ul>

            <ul class="navbar-nav">
              <li class="nav-item">
                <x-app-layout>

                </x-app-layout>
              </li>
            </ul>

            <!-- Phones and tablets only: opens and closes the sidebar -->
            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas" aria-label="Open menu">
              <span class="mdi mdi-format-line-spacing"></span>
            </button>

          </div>
        </nav>