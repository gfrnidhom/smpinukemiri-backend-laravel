<!--==============================
    Mobile Menu
============================== -->
<div class="th-menu-wrapper">
    <div class="th-menu-area text-center">
        <button class="th-menu-toggle" aria-label="Close Menu"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href="{{ route('home-dashboard') }}">
                <img src="{{ $settings['first_logo'] }}" width="220" alt="{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}">
            </a>
        </div>
        <div class="th-mobile-menu">
            <ul>
                <li>
                    <a href="{{ route('home-dashboard') }}">Beranda</a>
                </li>
                <li class="menu-item-has-children">
                    <a href="#">Profil Kami</a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('about-us') }}">Tentang Sekolah</a></li>
                        <li><a href="{{ route('visionMission') }}">Visi dan Misi</a></li>
                        <li><a href="{{ route('profileSchool') }}">Sejarah & Profil Sekolah</a></li>
                        <li><a href="{{ route('headmaster', optional($headmaster)->name ?? 'Kepala Sekolah') }}">Kepala Sekolah</a></li>
                        <li><a href="{{ route('teacherandstaff') }}">Guru & Staf</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('events') }}">Agenda & Event</a>
                </li>
                <li>
                    <a href="{{ route('blogs') }}">Berita</a>
                </li>
                <li>
                    <a href="{{ route('contact-us') }}">Kontak Kami</a>
                </li>
                <li>
                    <a href="{{ route('ppdb') }}">PPDB {{ date('Y') }}</a>
                </li>
                @guest
                    <li class="mt-3 px-3">
                        <a href="{{ route('login') }}" class="th-btn w-100 justify-content-center text-white">
                            <i class="far fa-user-circle me-2"></i> Masuk / Daftar
                        </a>
                    </li>
                @endguest

                @auth
                    <li class="menu-item-has-children">
                        <a href="#">
                            <i class="fa-solid fa-user me-2 text-success"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('ppdb.showRegistrationResult') }}">Riwayat Pendaftaran</a></li>
                            <li><a href="{{ route('logout') }}">Keluar (Logout)</a></li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</div>
