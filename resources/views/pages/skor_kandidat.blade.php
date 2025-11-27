<x-app-layout>
  <x-slot name="header">
    <div class="d-flex align-items-center justify-content-between">
      <h3 class="mb-0">
        <i class="bi bi-clipboard-data-fill text-primary"></i>
        Detail Penilaian Kandidat
      </h3>
      <a href="{{ route('kandidat.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
  </x-slot>

  <section class="section">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">

        <!-- Card Profil Kandidat -->
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-auto">
                <div class="avatar avatar-xl bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-person-fill fs-1"></i>
                </div>
              </div>
              <div class="col">
                <h4 class="mb-1">{{ $kandidat->nama }}</h4>
                <p class="text-muted mb-0">
                  <i class="bi bi-gender-{{ $kandidat->jenisKelamin == 'L' ? 'male' : 'female' }}"></i>
                  {{ $kandidat->jenisKelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                  • {{ $kandidat->email ?? 'Email tidak diisi' }}
                  • <i class="bi bi-telephone"></i> {{ $kandidat->noHp ?? '-' }}
                </p>
              </div>
              <div class="col-auto text-end">
                @if($kandidat->skor)
                @php
                $rataRata = collect($kandidat->skor->toArray())
                ->only(['lama_kerja','prestasi_kerja','pendidikan','usia','wawancara','sikap_perilaku'])
                ->avg();
                @endphp
                <div class="fs-3 fw-bold text-primary">
                  {{ number_format($rataRata, 2) }}
                </div>
                <small class="text-muted">Rata-rata Skor</small>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Card Detail Skor -->
        <div class="card shadow-lg">
          <div class="card-header bg-gradient-primary text-white">
            <h5 class="mb-0">
              <i class="bi bi-award-fill me-2"></i>
              Penilaian Kriteria (Skala 0 – 100)
            </h5>
          </div>

          <div class="card-body">
            @if($kandidat->skor)
            <div class="row g-4">
              @php
              $kriterias = [
              'lama_kerja' => ['label' => 'Lama Kerja (Pengalaman)', 'icon' => 'briefcase'],
              'prestasi_kerja' => ['label' => 'Prestasi Kerja', 'icon' => 'trophy'],
              'pendidikan' => ['label' => 'Tingkat Pendidikan', 'icon' => 'graduation-cap'],
              'usia' => ['label' => 'Usia (lebih muda = lebih baik)','icon' => 'calendar'],
              'wawancara' => ['label' => 'Hasil Wawancara', 'icon' => 'mic'],
              'sikap_perilaku' => ['label' => 'Sikap & Perilaku', 'icon' => 'heart'],
              ];
              @endphp

              @foreach($kriterias as $field => $info)
              @php $nilai = $kandidat->skor->{$field} ?? 0; @endphp
              <div class="col-md-6">
                <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded border">
                  <div class="d-flex align-items-center">
                    <div class="me-3">
                      <i class="bi bi-{{ $info['icon'] }} fs-4 text-primary"></i>
                    </div>
                    <div>
                      <strong>{{ $info['label'] }}</strong>
                    </div>
                  </div>
                  <div class="text-end">
                    <span class="fs-4 fw-bold text-primary">
                      {{ number_format($nilai, 2) }}
                    </span>
                    <small class="text-muted d-block">/ 100</small>
                  </div>
                </div>

                <!-- Progress Bar Visual -->
                <div class="progress mt-2" style="height: 8px;">
                  <div class="progress-bar {{ $nilai >= 80 ? 'bg-success' : ($nilai >= 60 ? 'bg-warning' : 'bg-danger') }}" role="progressbar" style="width: {{ $nilai }}%" aria-valuenow="{{ $nilai }}" aria-valuemin="0" aria-valuemax="100">
                  </div>
                </div>
              </div>
              @endforeach
            </div>
            @else
            <div class="text-center py-5 text-muted">
              <i class="bi bi-exclamation-triangle fs-1"></i>
              <h5 class="mt-3">Belum Ada Data Penilaian</h5>
              <p>Skor untuk kandidat ini belum diisi.</p>
              <a href="{{ route('kandidat.edit', $kandidat) }}" class="btn btn-primary mt-3">
                <i class="bi bi-pencil"></i> Isi Skor Sekarang
              </a>
            </div>
            @endif
          </div>

          @if($kandidat->skor)
          <div class="card-footer bg-light text-center">
            <small class="text-muted">
              Data penilaian terakhir diperbarui pada:
              <strong>{{ $kandidat->skor->updated_at->format('d M Y, H:i') }}</strong>
            </small>
          </div>
          @endif
        </div>

      </div>
    </div>
  </section>
</x-app-layout>
