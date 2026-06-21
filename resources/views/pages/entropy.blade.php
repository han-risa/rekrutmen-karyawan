<x-app-layout>
    <x-slot name="header">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Kalkulasi Bobot Entropy</h3>
                <p class="text-subtitle text-muted">Tahapan perhitungan bobot kriteria menggunakan Metode Entropy.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Entropy</li>
                    </ol>
                </nav>
            </div>
        </div>
    </x-slot>

    @php
        $criteriaNames = [
            'Lama Kerja (C1)',
            'Prestasi Kerja (C2)',
            'Pendidikan (C3)',
            'Usia (C4)',
            'Wawancara (C5)',
            'Sikap & Perilaku (C6)'
        ];
    @endphp

    <section class="section">
        <div class="row" id="table-bordered">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h4 class="card-title text-primary">Matriks Perhitungan Entropy</h4>
                    </div>
                    <div class="card-body mt-3">
                        <div class="accordion" id="accordionExample">
                            
                            <!-- 1. Normalisasi -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        <strong>1. Normalisasi Matriks Keputusan ($r_{ij}$)</strong>
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Kandidat</th>
                                                        @foreach($criteriaNames as $name)
                                                            <th>{{ $name }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @for ($i = 0; $i < count($c[0]); $i++)
                                                        <tr>
                                                            <td class="fw-bold">{{ $item[$i]->kandidat->nama ?? 'Kandidat '.($i+1) }}</td>
                                                            @for ($j = 0; $j < 6; $j++)
                                                                <td>{{ round($c[$j][$i], 4) }}</td>
                                                            @endfor
                                                        </tr>
                                                    @endfor
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Preferensi / Nilai P_ij -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        <strong>2. Matriks Probabilitas Hasil Normalisasi ($p_{ij}$)</strong>
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Kandidat</th>
                                                        @foreach($criteriaNames as $name)
                                                            <th>{{ $name }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @for ($i = 0; $i < count($cnor[0]); $i++)
                                                        <tr>
                                                            <td class="fw-bold">{{ $item[$i]->kandidat->nama ?? 'Kandidat '.($i+1) }}</td>
                                                            @for ($j = 0; $j < 6; $j++)
                                                                <td>{{ round($cnor[$j][$i], 4) }}</td>
                                                            @endfor
                                                        </tr>
                                                    @endfor
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Nilai Entropy P_ij * ln(P_ij) -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        <strong>3. Nilai Perhitungan Logaritma ($p_{ij} \ln p_{ij}$)</strong>
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Kandidat</th>
                                                        @foreach($criteriaNames as $name)
                                                            <th>{{ $name }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @for ($i = 0; $i < count($ctor[0]); $i++)
                                                        <tr>
                                                            <td class="fw-bold">{{ $item[$i]->kandidat->nama ?? 'Kandidat '.($i+1) }}</td>
                                                            @for ($j = 0; $j < 6; $j++)
                                                                <td>{{ round($ctor[$j][$i], 4) }}</td>
                                                            @endfor
                                                        </tr>
                                                    @endfor
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Hasil Bobot Entropy -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                        <strong>4. Bobot Kriteria Akhir ($w_j$)</strong>
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse show" aria-labelledby="headingFour"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover text-center">
                                                <thead class="table-primary">
                                                    <tr>
                                                        @foreach($criteriaNames as $name)
                                                            <th>{{ $name }}</th>
                                                        @endforeach
                                                        <th class="bg-success text-white">Total Bobot</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="fs-5 fw-bold">
                                                        @for ($j = 0; $j < 6; $j++)
                                                            <td>{{ round($entWeight[$j], 4) }}</td>
                                                        @endfor
                                                        <td class="bg-light-success text-success">{{ round(array_sum($entWeight), 2) }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="alert alert-info mt-3">
                                            <i class="bi bi-info-circle-fill me-2"></i>
                                            Bobot kriteria di atas akan secara otomatis digunakan sebagai parameter pembobotan dalam perhitungan ranking kandidat menggunakan metode **PROMETHEE**.
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
