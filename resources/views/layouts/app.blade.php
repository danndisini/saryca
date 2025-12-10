<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle ?? config('app.name', 'SIRW') }}</title>
    <link rel="icon" href="{{ asset('assets/Logo.png') ?? null }}" type="image/x-icon">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet">

    <!-- Scripts -->
    @vite('resources/js/app.js')

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('bootstrap-icons.min.css') }}">

</head>

<body {{-- onload="stopLoad();" --}}>
    <div class="loading">
        <div class="lds-dual-ring" bis_skin_checked="1"></div>
    </div>
    <div class="container-fluid-nav">
        <nav class="navbar fixed-top my-3 mx-5 custom-nav navbar-expand-lg">
            <a class="navbar-brand" href="{{ route('landing') }}">
                <img src="{{ asset('assets/Logo.png') }}" alt="tes" title="Logo SIRW">
                <span class="navbar-brand mb-0 h1">
                    {{ config('app.name') }}
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('landing') }}"
                            title="Beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('pengajuandokumen.global') }}"
                            title="Pengajuan Surat">Pengajuan Dokumen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('login') }}"
                            title="Pengajuan Surat">Masuk</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <main class="py-4">
        <div class="mt-9">
            @yield('content')
        </div>
    </main>

    {{-- <script>
        let target = document.querySelector(".loading")
        function stopLoad() {
            target.style.display = "none";
        }
    </script> --}}

    {{-- Sweet Alert --}}
    @include('sweetalert::alert')

    <footer class="text-center text-lg-start">
        <!-- Grid container -->
        <div class="f1 container px-5 py-4">
            <!--Grid row-->
            <div class="row mb-4">
                <div class="d-flex justify-content-center mb-2">
                    <h5 class="text-uppercase ps-3">Tim Pengembang</h5>
                </div>
                <div class="d-flex justify-content-between">
                    <div class="d-flex flex-column align-items-center">
                        {{-- img --}}
                    <img src="{{ asset('assets/sabrina.jpg') }}"
                        alt="Foto Profil" class="rounded-circle mb-2"
                        style="width: 5rem; height: 5rem; object-fit: cover;">
                        <h6>Sabrina Wahida Ramadhani</h6>
                    </div>
                    <div class="d-flex flex-column align-items-center">
                        {{-- img --}}
                    <img src="{{ asset('assets/ica.jpg') }}"
                        alt="Foto Profil" class="rounded-circle mb-2"
                        style="width: 5rem; height: 5rem; object-fit: cover;">
                        <h6>Marsha Safa Nabilla</h6>
                    </div>
                    <div class="d-flex flex-column align-items-center">
                        {{-- img --}}
                    <img src="{{ asset('assets/putry.jpg') }}"
                        alt="Foto Profil" class="rounded-circle mb-2"
                        style="width: 5rem; height: 5rem; object-fit: cover;">
                        <h6>Putry Maharani</h6>
                    </div>
                </div>
            </div>
            <div class="row">
                <!--Grid column-->
                <div class="tentang col-lg-6 col-md-12 mb-4 mb-md-0">
                    <h5 class="text-uppercase">Tentang Saryca</h5>
                    <p>
                        Saryca bertujuan untuk
                        mempermudah pengelolaan data kependudukan dan memaksimalkan efisiensi pelayanan warga di lingkungan RT.
                    </p>
                </div>
                <!--Grid column-->
                <div class="kontak col-lg-6 col-md-12 mb-4 mb-md-0">
                    <h5 class="text-uppercase">Alamat & Kontak</h5>
                    <p>
                         Desa Tangkit. Kec. Sungai Gelam, Kab. Muaro Jambi Prov. Jambi. Kode pos: 36373
                    </p>
                    <hr>
                    @php
                        $rw = \App\Models\Rw::first();
                    @endphp
                    @if ($rw)
                        <a href="https://wa.me/{{ $rw->wa_rw }}" target="_blank" data-mdb-ripple-init
                            class="no-footer" title="Nomor WhatsApp RW">
                            <i class="bi bi-whatsapp me-2"></i>RW {{ substr_replace($rw->wa_rw, '+62', 0, 1) }}
                        </a>
                    @endif
                    {{-- <a href="https://wa.me/{{ $rw->wa_rw }}" target="_blank" data-mdb-ripple-init class="no-footer">
                    <i class="bi bi-whatsapp"></i> RW {{ $rw->wa_rw }}
                </a> --}}
                </div>
            </div>
        </div>
        <!-- Copyright -->
        <div class="f2 text-center p-3">
            © 2025 Copyright
            <img src="{{ asset('assets/LogoUnja.png') }}" style="width: 2.5%" alt="Universitas Jambi">
        </div>
        <!-- Copyright -->
    </footer>
    {{-- </div> --}}



    {{-- <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> --}}

</body>

</html>
