<x-app-layout>
    <x-slot name="header">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Dashboard</h3>
                <p class="text-subtitle text-muted">Selamat datang di sistem manajemen dan seleksi rekrutmen karyawan.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
    </x-slot>


    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="card-title text-white mb-0">Sistem Pendukung Keputusan (SPK) Rekrutmen Karyawan</h4>
                    </div>
                    <div class="card-body mt-3">
                        <p class="fs-5">
                            Sistem ini dirancang untuk mempermudah panitia seleksi dalam menentukan kandidat karyawan terbaik menggunakan kombinasi metode:
                        </p>
                        
                        <div class="row g-4 mt-2 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light-primary">
                                    <h5 class="text-primary"><i class="bi bi-calculator me-2"></i>Metode Entropy</h5>
                                    <p class="text-muted mb-0">
                                        Digunakan untuk menghitung bobot setiap kriteria secara objektif berdasarkan tingkat keberagaman (dispersi) nilai pada masing-masing kriteria.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light-success">
                                    <h5 class="text-success"><i class="bi bi-bar-chart-steps me-2"></i>Metode PROMETHEE</h5>
                                    <p class="text-muted mb-0">
                                        Digunakan untuk mengurutkan (meranking) alternatif kandidat berdasarkan nilai preferensi *leaving flow*, *entering flow*, dan *net flow*.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p class="mb-0">
                            Silakan klik menu <strong>Kandidat</strong> di sebelah kiri untuk mengelola data calon karyawan dan nilainya, atau menu <strong>SPK</strong> untuk melihat detail perhitungan bobot kriteria dan pemeringkatan kandidat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
