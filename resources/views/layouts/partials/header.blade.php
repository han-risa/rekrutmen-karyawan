<header class="mb-3">
  <nav class="navbar navbar-expand navbar-light">
    <div class="container-fluid">

      <!-- Tombol burger untuk sidebar (tetap dipertahankan) -->
      <a href="#" class="burger-btn d-block d-lg-none">
        <i class="bi bi-justify fs-3"></i>
      </a>

      <!-- Toggler untuk mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">

          <!-- Judul aplikasi atau branding kecil di kanan -->
          <li class="nav-item d-none d-md-block">
            <span class="navbar-text fw-bold text-primary">
              SPK PROMETHEE + ENTROPY
            </span>
          </li>

          <!-- Tombol Refresh Hasil SPK (opsional, sangat berguna) -->
          @if(Route::has('spk.hasil'))
          <li class="nav-item ms-3">
            <a href="{{ route('spk.hasil') }}" class="btn btn-success btn-sm">
              <i class="bi bi-trophy-fill me-1"></i>
              Lihat Ranking
            </a>
          </li>
          @endif

          <!-- Tombol Tambah Kandidat cepat -->
          @if(Route::has('kandidat.create'))
          <li class="nav-item ms-2">
            <a href="{{ route('kandidat.create') }}" class="btn btn-primary btn-sm">
              <i class="bi bi-person-plus-fill me-1"></i>
              Tambah Kandidat
            </a>
          </li>
          @endif

        </ul>
      </div>
    </div>
  </nav>
</header>
