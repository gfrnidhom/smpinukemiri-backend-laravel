<!--==============================
    Clean Dark Footer (EduTech Prime Style)
==============================-->
<footer class="ed-footer">
    <div class="container">
        <div class="row gy-4 justify-content-between">
            <!-- Column 1: Contact Info -->
            <div class="col-md-6 col-lg-4">
                <h3 class="ed-footer-title">Informasi Kontak</h3>

                <div class="ed-footer-contact-item">
                    <span class="ed-footer-contact-badge">
                        <i class="fas fa-phone-alt"></i>
                    </span>
                    <div>
                        <a href="tel:{{ $settings['phone'] }}" class="text-white text-decoration-none d-block">
                            {{ $settings['phone'] ?: '0822-4488-2978' }}
                        </a>
                        <span class="small text-white-50">Layanan Telepon &amp; WhatsApp</span>
                    </div>
                </div>

                <div class="ed-footer-contact-item">
                    <span class="ed-footer-contact-badge orange">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <div>
                        <a href="mailto:{{ $settings['email'] }}" class="text-white text-decoration-none d-block">
                            {{ $settings['email'] ?: 'smpislamnurululumkemiri@gmail.com' }}
                        </a>
                        <span class="small text-white-50">{{ strip_tags($settings['address']) ?: 'Kemiri, Kec. Malo, Kab. Bojonegoro' }}</span>
                    </div>
                </div>
            </div>

            <!-- Column 2: Menu Utama -->
            <div class="col-6 col-md-3 col-lg-2">
                <h3 class="ed-footer-title">Menu Utama</h3>
                <ul class="ed-footer-links">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li><a href="{{ route('about-us') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('contact-us') }}">Kontak</a></li>
                    <li><a href="{{ route('blogs') }}">Berita</a></li>
                </ul>
            </div>

            <!-- Column 3: Tautan Profil -->
            <div class="col-6 col-md-3 col-lg-3">
                <h3 class="ed-footer-title">Tautan Sekolah</h3>
                <ul class="ed-footer-links">
                    <li><a href="{{ route('visionMission') }}">Visi &amp; Misi</a></li>
                    <li><a href="{{ route('profileSchool') }}">Profil Sekolah</a></li>
                    <li><a href="{{ route('headmaster', optional($headmaster)->name ?? 'Kepala Sekolah') }}">Kepala Sekolah</a></li>
                    <li><a href="{{ route('teacherandstaff') }}">Guru &amp; Staf</a></li>
                    <li><a href="{{ route('ppdb') }}">PPDB {{ date('Y') }}</a></li>
                </ul>
            </div>

            <!-- Column 4: Follow Us -->
            <div class="col-md-6 col-lg-3">
                <h3 class="ed-footer-title">Ikuti Kami</h3>
                <div class="ed-footer-social mb-3">
                    @if(!empty($settings['facebook']))
                        <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if(!empty($settings['instagram']))
                        <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if(!empty($settings['tiktok']))
                        <a href="{{ $settings['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    @endif
                    @if(!empty($settings['youtube']))
                        <a href="{{ $settings['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    @endif
                </div>
                <p class="small text-white-50 mb-0">
                    {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}
                </p>
            </div>
        </div>
    </div>

    <div class="ed-footer-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                <div>
                    Copyright &copy; {{ date('Y') }} — <a href="{{ route('home-dashboard') }}" class="text-white text-decoration-none">{{ $settings['site_copyright'] ?: ($settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri') }}</a>
                </div>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('profileSchool') }}" class="text-white-50 text-decoration-none">Profil</a>
                    <a href="{{ route('ppdb') }}" class="text-white-50 text-decoration-none">PPDB</a>
                    <a href="{{ route('contact-us') }}" class="text-white-50 text-decoration-none">Kontak</a>
                    <a href="{{ route('sitemap') }}" class="text-white-50 text-decoration-none">Sitemap</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scroll To Top -->
<div class="scroll-top">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
            style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
        </path>
    </svg>
</div>

<!--==============================
    All Js Files
============================== -->
<script src="{{ asset('frontend/js/vendor/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('frontend/js/slick.min.js') }}"></script>
<script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('frontend/js/circle-progress.js') }}"></script>
<script src="{{ asset('frontend/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('frontend/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('frontend/js/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('frontend/js/tilt.jquery.min.js') }}"></script>
<script src="{{ asset('frontend/js/tweenmax.min.js') }}"></script>
<script src="{{ asset('frontend/js/nice-select.min.js') }}"></script>
<script src="{{ asset('frontend/js/main.js') }}"></script>

<script>
    // Apple Liquid Glass Header Elevation, Spring Reveal & Subtle Specular Pointer Glint
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.querySelector('.th-header');
        if (header) {
            const onScroll = () => {
                header.classList.toggle('is-scrolled', window.scrollY > 16);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }

        const reveals = document.querySelectorAll('.ed-reveal');
        if ('IntersectionObserver' in window && reveals.length) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08 });
            reveals.forEach((el) => io.observe(el));
        } else {
            reveals.forEach((el) => el.classList.add('is-visible'));
        }

        // Interactive Apple Specular Glass Glint on Desktop Fine-Pointer Devices
        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const hasFinePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
        if (!prefersReducedMotion && hasFinePointer) {
            const glassTiles = document.querySelectorAll('.ed-bento-hero-primary, .ed-metric-card, .ed-solution-item, .nu-post-card, .ed-educator-card');
            glassTiles.forEach((card) => {
                card.addEventListener('pointermove', (e) => {
                    const rect = card.getBoundingClientRect();
                    card.style.setProperty('--glass-x', (e.clientX - rect.left) + 'px');
                    card.style.setProperty('--glass-y', (e.clientY - rect.top) + 'px');
                }, { passive: true });
            });
        }
    });

    // Wilayah Indonesia AJAX Cascade (PPDB Registration)
    $('#province').change(function() {
        let provinceId = $(this).val();
        $('#city').html('<option value="">Memuat Kota/Kabupaten...</option>');
        $('#district').html('<option value="">-- Pilih Kecamatan --</option>');
        $('#village').html('<option value="">-- Pilih Desa/Kelurahan --</option>');

        if (!provinceId) return;

        $.post('/get-cities', {
            province_id: provinceId,
            _token: '{{ csrf_token() }}'
        }, function(data) {
            $('#city').html('<option value="">-- Pilih Kota/Kabupaten --</option>');
            $.each(data, function(index, city) {
                $('#city').append('<option value="' + city.code + '">' + city.name + '</option>');
            });
        });
    });

    $('#city').change(function() {
        let cityId = $(this).val();
        $('#district').html('<option value="">Memuat Kecamatan...</option>');
        $('#village').html('<option value="">-- Pilih Desa/Kelurahan --</option>');

        if (!cityId) return;

        $.post('/get-districts', {
            city_id: cityId,
            _token: '{{ csrf_token() }}'
        }, function(data) {
            $('#district').html('<option value="">-- Pilih Kecamatan --</option>');
            $.each(data, function(index, district) {
                $('#district').append('<option value="' + district.code + '">' + district.name + '</option>');
            });
        });
    });

    $('#district').change(function() {
        let districtId = $(this).val();
        $('#village').html('<option value="">Memuat Desa/Kelurahan...</option>');

        if (!districtId) return;

        $.post('/get-villages', {
            district_id: districtId,
            _token: '{{ csrf_token() }}'
        }, function(data) {
            $('#village').html('<option value="">-- Pilih Desa/Kelurahan --</option>');
            $.each(data, function(index, village) {
                $('#village').append('<option value="' + village.code + '">' + village.name + '</option>');
            });
        });
    });
</script>

</body>

</html>
