@extends('layouts.app')

@section('content')

    <div id="beranda" class="container container-landing col-10" style="margin-top:60px;">
        <div class="row custom-section" >
            <div class="col-12 col-lg-5">
                <h2>Selamat Datang</h2>
                <h6>
                    <b>Kemudahan Layanan dalam Jangkauan!</b>
                </h6>
                {{-- <div class="col-12 col-lg-10"> --}}
                <p>Menghadirkan inovasi digital yang solutif untuk memudahkan pengelolaan serta penyajian data warga di lingkungan RT.
                    Sistem ini dirancang untuk membantu proses pencatatan dan pengolahan data secara lebih terstruktur, cepat, dan aman.
                    Pengelolaan data yang akurat, efektif, dan efisien adalah prioritas kami.</p>
                {{-- </div> --}}
            </div>
                    <div class="col-12 col-lg-7">
            <img src="{{ asset('assets/landing-pict.png') }}" 
                 alt="background" 
                 class="img-fluid main-image" 
                 style="max-width:100%;">
        </div>
        </div>

    </div>
    
    <div id="stats" class="container container-statsngal col-10 pt-5" style="margin-top:120px;" style="margin-bottom:120px;">
        <h1 class="heading-center pt-5 text-center">Statistik</h1>

    <div class="container col-10 mt-5 mb-5 chart-container">
        <h5 class="mb-3">Grafik Usia Penduduk</h5>
        <canvas id="chartUsia"></canvas>
    </div>

    <div class="container col-10 mt-5 mb-5 chart-container">
        <h5 class="mb-3">Grafik Pendidikan Penduduk</h5>
        <canvas id="chartPendidikan"></canvas>
    </div>

    <div class="container col-10 mt-5 mb-5 chart-container">
        <h5 class="mb-3">Grafik Pekerjaan Penduduk</h5>
        <canvas id="chartPekerjaan"></canvas>
    </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.getElementById('selengkapnya-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('#layanan').scrollIntoView({
                behavior: 'smooth'
            });
        });
    </script>
    <script>
        const usia = @json($data['usia']);
        const pendidikan = @json($data['pendidikan']);
        const pekerjaan = @json($data['pekerjaan']);

        // Chart Usia - style seperti dashboard
        const ctxUsia = document.getElementById('chartUsia');
        new Chart(ctxUsia, {
            type: 'bar',
            data: {
                labels: ['Balita', 'Anak', 'Remaja', 'Dewasa', 'Lansia'],
                datasets: [{
                    label: 'Jumlah Penduduk',
                    data: [usia.balita, usia.anak, usia.remaja, usia.dewasa, usia.lansia],
                    backgroundColor: ['#001f3f', '#003366', '#004080', '#00509e', '#0a66c2'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: "#0F1F4D",
                        titleColor: "#fff",
                        bodyColor: "#fff",
                        padding: 10
                    }
                },
                scales: { 
                    y: { 
                        beginAtZero: true,
                        ticks: { color: "#0F1F4D" },
                        grid: { color: "rgba(0,0,0,0.08)" }
                    },
                    x: {
                        ticks: { color: "#0F1F4D", font: { size: 12 } },
                        grid: { display: false }
                    }
                }
            }
        });

        // Chart Pendidikan - style seperti dashboard
        const ctxPendidikan = document.getElementById('chartPendidikan');
        new Chart(ctxPendidikan, {
            type: 'bar',
            data: {
                labels: Object.keys(pendidikan),
                datasets: [{
                    label: 'Jumlah Penduduk',
                    data: Object.values(pendidikan),
                    backgroundColor: ['#001f3f', '#003366', '#004080', '#00509e', '#0a66c2', '#1a75d2', '#3385e0'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: "#0F1F4D",
                        titleColor: "#fff",
                        bodyColor: "#fff",
                        padding: 10
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: { color: "#0F1F4D" },
                        grid: { color: "rgba(0,0,0,0.08)" }
                    },
                    x: {
                        ticks: { color: "#0F1F4D", font: { size: 12 } },
                        grid: { display: false }
                    }
                }
            }
        });

        // Chart Pekerjaan - style seperti dashboard
        const ctxPekerjaan = document.getElementById('chartPekerjaan');
        new Chart(ctxPekerjaan, {
            type: 'bar',
            data: {
                labels: Object.keys(pekerjaan),
                datasets: [{
                    label: 'Jumlah Penduduk',
                    data: Object.values(pekerjaan),
                    backgroundColor: ['#001f3f', '#003366', '#004080', '#00509e', '#0a66c2', '#1a75d2', '#3385e0', '#4d95e8'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: "#0F1F4D",
                        titleColor: "#fff",
                        bodyColor: "#fff",
                        padding: 10
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: { color: "#0F1F4D" },
                        grid: { color: "rgba(0,0,0,0.08)" }
                    },
                    x: {
                        ticks: { color: "#0F1F4D", font: { size: 12 } },
                        grid: { display: false }
                    }
                }
            }
        });
    </script>




@endsection
