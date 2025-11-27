<x-app-layout>
  <x-slot name="header">
    <h3>Tambah Kandidat Baru</h3>
  </x-slot>

  <section class="section">
    <div class="row justify-content-center">
      <div class="col-lg-10">

        <div class="card">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Formulir Kandidat & Penilaian</h4>
          </div>

          <div class="card-body">
            <!-- PAKAI FORM BIASA + @csrf (PALING AMAN) -->
            <form action="{{ route('kandidat.store') }}" method="POST" data-turbo="false" class="needs-validation" novalidate>

              @csrf

              <div class="row g-3">

                <!-- Data Diri -->
                <div class="col-md-8">
                  <x-maz-input id="nama" name="nama" label="Nama Lengkap" placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required />
                </div>

                <div class="col-md-4">
                  <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                  <select name="jenisKelamin" class="form-select @error('jenisKelamin') is-invalid @enderror" required>
                    <option value="">Pilih</option>
                    <option value="L" {{ old('jenisKelamin')=='L' ? 'selected':'' }}>Laki-laki</option>
                    <option value="P" {{ old('jenisKelamin')=='P' ? 'selected':'' }}>Perempuan</option>
                  </select>
                  @error('jenisKelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                  <x-maz-input id="alamat" name="alamat" label="Alamat" placeholder="Alamat lengkap" value="{{ old('alamat') }}" />
                </div>

                <div class="col-md-6">
                  <x-maz-input id="email" name="email" type="email" label="Email" placeholder="contoh@gmail.com" value="{{ old('email') }}" />
                </div>

                <div class="col-md-6">
                  <x-maz-input id="noHp" name="noHp" label="No. HP" placeholder="08xxxxxxxxxx" value="{{ old('noHp') }}" />
                </div>

                <div class="col-12 border-top pt-4 mt-4">
                  <h5 class="text-success">Penilaian Kriteria (Skala 0–100)</h5>
                </div>

                @foreach([
                'lama_kerja' => 'Lama Kerja (tahun pengalaman)',
                'prestasi_kerja' => 'Prestasi Kerja',
                'pendidikan' => 'Tingkat Pendidikan',
                'usia' => 'Usia (lebih muda lebih baik)',
                'wawancara' => 'Hasil Wawancara',
                'sikap_perilaku' => 'Sikap & Perilaku'
                ] as $field => $label)

                <div class="col-md-6">
                  <x-maz-input :id="$field" :name="'skor['.$field.']'" type="number" min="0" max="100" step="0.01" :label="$label" placeholder="0 – 100" value="{{ old('skor.'.$field) }}" />
                </div>
                @endforeach

              </div>

              <div class="d-flex justify-content-end gap-3 mt-4">
                <a href="{{ route('kandidat.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary btn-lg">
                  Simpan Kandidat
                </button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </section>
</x-app-layout>
