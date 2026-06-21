<x-maz-sidebar :href="route('dashboard')" :logo="asset('images/logo/logo.png')">

  <!-- Dashboard -->
  <x-maz-sidebar-item name="Dashboard" :link="route('dashboard')" icon="bi bi-grid-fill">
  </x-maz-sidebar-item>

  <!-- Kandidat -->
  <x-maz-sidebar-item name="Kandidat" icon="bi bi-people-fill" :link="route('kandidat.index')">
  </x-maz-sidebar-item>

  <!-- Skor (opsional, kalau masih mau pakai resource Skor terpisah) -->
  {{-- <x-maz-sidebar-item name="Skor" icon="bi bi-clipboard-check-fill" :link="route('skor.index')">
  </x-maz-sidebar-item> --}}

  <!-- Menu Seleksi (Final & Rapi) -->
  <x-maz-sidebar-item name="SPK" icon="bi bi-calculator-fill">
    <x-maz-sidebar-sub-item name="Hitung Bobot Entropy" :link="route('spk.entropy')">
    </x-maz-sidebar-sub-item>

    <x-maz-sidebar-sub-item name="Hasil Ranking PROMETHEE" :link="route('spk.hasil')">
    </x-maz-sidebar-sub-item>
  </x-maz-sidebar-item>

  <!-- Opsional: Sembunyikan menu eksperimen kalau sudah tidak dipakai -->
  {{--
    <x-maz-sidebar-item name="Dev Only" icon="bi bi-bug-fill">
        <x-maz-sidebar-sub-item name="Entropy Manual" :link="route('entropy')"></x-maz-sidebar-sub-item>
        <x-maz-sidebar-sub-item name="Deviation Test" :link="route('ranking')"></x-maz-sidebar-sub-item>
    </x-maz-sidebar-item>
    --}}

</x-maz-sidebar>
