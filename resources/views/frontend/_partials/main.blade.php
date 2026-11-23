@include('frontend._partials.header')

<!-- Ambient Spatial Mesh Backdrop (Apple Liquid Glass Refraction Field) -->
<div class="ag-ambient-bg" aria-hidden="true">
    <span class="ag-orb ag-orb-1"></span>
    <span class="ag-orb ag-orb-2"></span>
    <span class="ag-orb ag-orb-3"></span>
    <span class="ag-orb ag-orb-4"></span>
</div>

<a href="#main-content" class="ui-skip-link">Langsung ke konten utama</a>

@include('frontend._partials.sidemenu')
@include('frontend._partials.mobile-menu')
@include('frontend._partials.menu')

@include('sweetalert::alert')

<main id="main-content" tabindex="-1">
    @yield('main-content')
</main>

@include('frontend._partials.footer')
