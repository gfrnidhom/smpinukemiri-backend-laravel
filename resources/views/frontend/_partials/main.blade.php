@include('frontend._partials.header')

<a href="#main-content" class="ui-skip-link">Langsung ke konten utama</a>

@include('frontend._partials.sidemenu')
@include('frontend._partials.mobile-menu')
@include('frontend._partials.menu')

@include('sweetalert::alert')

<main id="main-content" tabindex="-1">
    @yield('main-content')
</main>

@include('frontend._partials.footer')
