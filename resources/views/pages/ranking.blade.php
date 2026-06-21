<x-app-layout>
    <x-slot name="header">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Hasil Ranking Kandidat</h3>
                <p class="text-subtitle text-muted">Pemeringkatan akhir kandidat menggunakan Metode PROMETHEE.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ranking</li>
                    </ol>
                </nav>
            </div>
        </div>
    </x-slot>

    <!-- Striped rows start -->
    <section class="section">
        <div class="row" id="table-bordered">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="card-title text-white mb-0">Ranking Akhir Penerimaan Karyawan</h4>
                        <span class="badge bg-light-success text-success">PROMETHEE Method</span>
                    </div>
                    <div class="card-body mt-3">
                        <p class="text-muted">
                            Nilai *Net Flow* yang lebih tinggi menunjukkan kandidat yang lebih direkomendasikan berdasarkan seluruh kriteria yang dibobotkan.
                        </p>
                        <!-- table striped -->
                        <div class="table-responsive mt-3">
                            <table class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 80px;" class="text-center">Rank</th>
                                        <th>Nama Kandidat</th>
                                        <th class="text-center">Entering Flow ($Leaving\ Flow\ \Phi^+$)</th>
                                        <th class="text-center">Leaving Flow ($Entering\ Flow\ \Phi^-$)</th>
                                        <th class="text-center bg-light-primary text-primary">Net Flow ($\Phi$)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        // Sort the indices based on rank value in result[4] to display sorted output
                                        $rankingData = [];
                                        for ($i = 0; $i < count($result[0]); $i++) {
                                            $rankingData[] = [
                                                'nama' => $result[0][$i],
                                                'pos' => $result[1][$i] ?? 0,
                                                'neg' => $result[2][$i] ?? 0,
                                                'net' => $result[3][$i] ?? 0,
                                                'rank' => $result[4][$i] ?? 999
                                            ];
                                        }
                                        usort($rankingData, function($a, $b) {
                                            return $a['rank'] <=> $b['rank'];
                                        });
                                    @endphp
                                    
                                    @forelse ($rankingData as $data)
                                        <tr class="{{ $data['rank'] <= 3 ? 'table-success fw-bold' : '' }}">
                                            <td class="text-center">
                                                @if($data['rank'] == 1)
                                                    <span class="badge bg-warning text-dark"><i class="bi bi-trophy-fill"></i> 1</span>
                                                @elseif($data['rank'] == 2)
                                                    <span class="badge bg-secondary text-white">2</span>
                                                @elseif($data['rank'] == 3)
                                                    <span class="badge bg-bronze text-white" style="background-color: #cd7f32;">3</span>
                                                @else
                                                    <span class="badge bg-light-secondary text-dark">{{ $data['rank'] }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $data['nama'] }}
                                                @if($data['rank'] <= 3)
                                                    <span class="badge bg-success ms-2 fs-6">Rekomendasi Utama</span>
                                                @endif
                                            </td>
                                            <td class="text-center">{{ round($data['pos'], 4) }}</td>
                                            <td class="text-center">{{ round($data['neg'], 4) }}</td>
                                            <td class="text-center bg-light-primary text-primary font-monospace">{{ round($data['net'], 4) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Tidak ada data kandidat atau skor. Silakan tambah kandidat terlebih dahulu.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Striped rows end -->
</x-app-layout>
