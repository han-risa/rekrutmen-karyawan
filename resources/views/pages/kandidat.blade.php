<x-app-layout>
  <x-slot name="header">
    <div class="row align-items-center">
      <div class="col-12 col-md-6">
        <h3 class="mb-0">Kandidat</h3>
      </div>
      <div class="col-12 col-md-6 text-md-end mt-2 mt-md-0">
        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
          <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Kandidat</li>
          </ol>
        </nav>
      </div>
    </div>
  </x-slot>

  <section class="section">
    <div class="card">
      <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <h4 class="card-title mb-0">Daftar Kandidat</h4>
        <div class="d-flex gap-2">
          <a href="{{ route('kandidat.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kandidat
          </a>
        </div>
      </div>

      <!-- Search Bar -->
      <div class="card-header pt-0">
        <form action="{{ route('kandidat.index') }}" method="GET" class="row g-2">
          <div class="col-md-4">
            <div class="input-group">
              <input type="search" name="search" class="form-control" placeholder="Cari nama kandidat..." value="{{ request('search') }}" autofocus>
              <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-search"></i>
              </button>
            </div>
          </div>
        </form>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped mb-0">
            <thead class="table-dark">
              <tr>
                <th width="5%">No.</th>
                <th>Nama</th>
                <th width="8%">Kelamin</th>
                <th>Alamat</th>
                <th>Email</th>
                <th width="10%">No. HP</th>
                <th width="12%">Skor</th>
                <th width="10%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($item as $kandidat)
              <tr>
                <td class="text-center">{{ $loop->iteration + ($item->currentPage() - 1) * $item->perPage() }}</td>
                <td class="fw-semibold">{{ $kandidat->nama }}</td>
                <td>{{ $kandidat->jenisKelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td>{{ Str::limit($kandidat->alamat, 50) }}</td>
                <td>
                  <a href="mailto:{{ $kandidat->email }}" class="text-decoration-none">
                    {{ $kandidat->email }}
                  </a>
                </td>
                <td>
                  <a href="tel:{{ $kandidat->noHp }}" class="text-decoration-none">
                    {{ $kandidat->noHp }}
                  </a>
                </td>
                <td>
                  @if($kandidat->skor)
                  @php
                  $skorValues = collect($kandidat->skor->toArray())
                  ->only(['lama_kerja', 'prestasi_kerja', 'pendidikan', 'usia', 'wawancara', 'sikap_perilaku'])
                  ->filter()
                  ->avg();
                  @endphp
                  <span class="badge bg-success">
                    {{ number_format($skorValues, 2) }}
                  </span>
                  <a href="{{ route('kandidat.skor', $kandidat->id) }}" class="ms-1 small">
                    detail
                  </a>
                  @else
                  <span class="text-muted small">Belum diisi</span>
                  @endif
                </td>
                <td class="text-center">
                  <div class="btn-group" role="group">
                    <a href="{{ route('kandidat.edit', $kandidat) }}" class="btn btn-warning btn-sm" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('kandidat.destroy', $kandidat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kandidat {{ addslashes($kandidat->nama) }}?')">
                      @method('DELETE')
                      @csrf
                      <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">
                  <i class="bi bi-inbox"></i><br>
                  Belum ada data kandidat.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
          {{ $item->appends(request()->query())->links() }}
        </div>
      </div>
    </div>
  </section>

  <!-- Tombol SPK (bisa di-uncomment nanti) -->
  <div class="text-center my-4">
    {{-- <a href="{{ route('spk.hasil') }}" class="btn btn-success btn-lg px-5">
    <i class="bi bi-calculator-fill me-2"></i>
    Hitung Ranking PROMETHEE
    </a> --}}
  </div>
</x-app-layout>
