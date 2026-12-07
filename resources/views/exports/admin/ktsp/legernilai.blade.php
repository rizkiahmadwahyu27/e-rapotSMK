<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leger KTSP</title>
</head>

<body>
  @php
    $c_umum = count($data_mapel_umum ?? []);
    $c_kejuruan = count($data_mapel_kejuruan ?? []);
    $c_dpk_x = count($data_mapel_dpk_x ?? []);
    $c_kpk_xi = count($data_mapel_kpk_xi ?? []);
    $c_kpk_xii = count($data_mapel_kpk_xii ?? []);
    $c_pilihan = count($data_mapel_pilihan ?? []);
    $c_mulok = count($data_mapel_muatan_lokal ?? []);
    $total_mapel = $c_umum + $c_kejuruan + $c_dpk_x + $c_kpk_xi + $c_kpk_xii + $c_pilihan + $c_mulok;

    $sorted_anggota = collect($data_anggota_kelas ?? [])->sortByDesc(function ($item) {
        return $item->jumlah_nilai ?? $item->rt_nilai ?? 0;
    })->values();

    $peringkat = 0;
    $index = 0;
    $nilai_sebelumnya = null;

    foreach ($sorted_anggota as $anggota) {
        $index++;
        $nilai_patokan = $anggota->jumlah_nilai ?? $anggota->rt_nilai ?? 0;

        if ($nilai_sebelumnya === null || $nilai_patokan < $nilai_sebelumnya) {
            $peringkat = $index;
            $nilai_sebelumnya = $nilai_patokan;
        }

        $anggota->peringkat = $peringkat;
    }

    $data_anggota_kelas = $sorted_anggota;

    $headerStyle = 'border: 1px solid #000000; background-color: #d9ecd0;';
    $cellStyle = 'border: 1px solid #000000;';
    $totalCols = ($total_mapel > 0 ? $total_mapel : 1) + 9;
  @endphp

  <table>
    <thead>
      <tr>
        <td colspan="{{ $totalCols }}"><strong>LEGER NILAI SISWA</strong></td>
      </tr>
      <tr>
        <td colspan="{{ $totalCols }}"><strong>{{ optional($sekolah)->nama_sekolah ?? '-' }}</strong></td>
      </tr>
      <tr>
        <td colspan="{{ $totalCols }}">Kelas : {{ optional($kelas)->nama_kelas ?? (session('nama_kelas') ?? '-') }}</td>
      </tr>
      <tr>
        <td colspan="{{ $totalCols }}">Tahun Pelajaran : {{ optional($tapel)->tahun_pelajaran ?? (session('tahun_pelajaran') ?? '-') }}</td>
      </tr>
      <tr>
        <td colspan="{{ $totalCols }}">Semester : {{ optional($tapel)->semester ?? (session('semester') ?? '-') }}</td>
      </tr>
      <tr>
        <td colspan="{{ $totalCols }}">Waktu download : {{ $time_download ?? '-' }}</td>
      </tr>
      <tr>
        <td colspan="{{ $totalCols }}">Didownload oleh : {{ optional(optional(Auth::user())->admin)->nama_lengkap ?? (optional(Auth::user())->username ?? '-') }} ({{ optional(Auth::user())->username ?? '-' }})</td>
      </tr>
      <tr>
        <th rowspan="2" align="center" style="{{ $headerStyle }}">No</th>
        <th rowspan="2" align="center" style="{{ $headerStyle }}">NIS</th>
        <th rowspan="2" align="center" style="{{ $headerStyle }}">Nama Siswa</th>

        @if($c_umum > 0)
          <th colspan="{{ $c_umum }}" align="center" style="{{ $headerStyle }}">Mata Pelajaran Umum</th>
        @endif
        @if($c_kejuruan > 0)
          <th colspan="{{ $c_kejuruan }}" align="center" style="{{ $headerStyle }}">Mata Pelajaran Kejuruan</th>
        @endif
        @if($c_dpk_x > 0)
          <th colspan="{{ $c_dpk_x }}" align="center" style="{{ $headerStyle }}">Dasar-dasar Program Keahlian (Kelas X)</th>
        @endif
        @if($c_kpk_xi > 0)
          <th colspan="{{ $c_kpk_xi }}" align="center" style="{{ $headerStyle }}">Konsentrasi Program Keahlian (Kelas XI)</th>
        @endif
        @if($c_kpk_xii > 0)
          <th colspan="{{ $c_kpk_xii }}" align="center" style="{{ $headerStyle }}">Konsentrasi Program Keahlian (Kelas XII)</th>
        @endif
        @if($c_pilihan > 0)
          <th colspan="{{ $c_pilihan }}" align="center" style="{{ $headerStyle }}">Mata Pelajaran Pilihan</th>
        @endif
        @if($c_mulok > 0)
          <th colspan="{{ $c_mulok }}" align="center" style="{{ $headerStyle }}">Muatan Lokal</th>
        @endif
        @if($total_mapel == 0)
          <th align="center" style="{{ $headerStyle }}">-</th>
        @endif

        <th colspan="3" align="center" style="{{ $headerStyle }}">Kehadiran</th>
        <th rowspan="2" align="center" style="{{ $headerStyle }}">Jumlah</th>
        <th rowspan="2" align="center" style="{{ $headerStyle }}">Rata-Rata</th>
        <th rowspan="2" align="center" style="{{ $headerStyle }}">Peringkat</th>
      </tr>
      <tr>
        @foreach(collect($data_mapel_umum ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_umum)
          <th align="center" style="{{ $headerStyle }}">{{ optional(optional($mapel_umum->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
        @endforeach
        @foreach(collect($data_mapel_kejuruan ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_kejuruan)
          <th align="center" style="{{ $headerStyle }}">{{ optional(optional($mapel_kejuruan->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
        @endforeach
        @foreach(collect($data_mapel_dpk_x ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_dpk_x)
          <th align="center" style="{{ $headerStyle }}">{{ optional(optional($mapel_dpk_x->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
        @endforeach
        @foreach(collect($data_mapel_kpk_xi ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_kpk_xi)
          <th align="center" style="{{ $headerStyle }}">{{ optional(optional($mapel_kpk_xi->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
        @endforeach
        @foreach(collect($data_mapel_kpk_xii ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_kpk_xii)
          <th align="center" style="{{ $headerStyle }}">{{ optional(optional($mapel_kpk_xii->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
        @endforeach
        @foreach(collect($data_mapel_pilihan ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_pilihan)
          <th align="center" style="{{ $headerStyle }}">{{ optional(optional($mapel_pilihan->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
        @endforeach
        @foreach(collect($data_mapel_muatan_lokal ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $muatan_lokal)
          <th align="center" style="{{ $headerStyle }}">{{ optional(optional($muatan_lokal->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
        @endforeach
        @if($total_mapel == 0)
          <th align="center" style="{{ $headerStyle }}">-</th>
        @endif

        <th align="center" style="{{ $headerStyle }}">S</th>
        <th align="center" style="{{ $headerStyle }}">I</th>
        <th align="center" style="{{ $headerStyle }}">A</th>
      </tr>
    </thead>
    <tbody>
      @foreach(collect($data_anggota_kelas ?? []) as $anggota_kelas)
        <tr>
          <td align="center" style="{{ $cellStyle }}">{{ $loop->iteration }}</td>
          <td align="center" style="{{ $cellStyle }}">{{ optional($anggota_kelas->siswa)->nis ?? '-' }}</td>
          <td style="{{ $cellStyle }}">{{ optional($anggota_kelas->siswa)->nama_lengkap ?? '-' }}</td>

          @foreach(collect($anggota_kelas->data_nilai_mapel_umum ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_umum)
            <td align="center" style="{{ $cellStyle }}">{{ $nilai_mapel_umum->nilai_akhir ?? '-' }}</td>
          @endforeach
          @foreach(collect($anggota_kelas->data_nilai_mapel_kejuruan ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_kejuruan)
            <td align="center" style="{{ $cellStyle }}">{{ $nilai_mapel_kejuruan->nilai_akhir ?? '-' }}</td>
          @endforeach
          @foreach(collect($anggota_kelas->data_nilai_mapel_dpk_x ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_dpk_x)
            <td align="center" style="{{ $cellStyle }}">{{ $nilai_mapel_dpk_x->nilai_akhir ?? '-' }}</td>
          @endforeach
          @foreach(collect($anggota_kelas->data_nilai_mapel_kpk_xi ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_kpk_xi)
            <td align="center" style="{{ $cellStyle }}">{{ $nilai_mapel_kpk_xi->nilai_akhir ?? '-' }}</td>
          @endforeach
          @foreach(collect($anggota_kelas->data_nilai_mapel_kpk_xii ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_kpk_xii)
            <td align="center" style="{{ $cellStyle }}">{{ $nilai_mapel_kpk_xii->nilai_akhir ?? '-' }}</td>
          @endforeach
          @foreach(collect($anggota_kelas->data_nilai_mapel_pilihan ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_pilihan)
            <td align="center" style="{{ $cellStyle }}">{{ $nilai_mapel_pilihan->nilai_akhir ?? '-' }}</td>
          @endforeach
          @foreach(collect($anggota_kelas->data_nilai_mapel_muatan_lokal ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_muatan_lokal)
            <td align="center" style="{{ $cellStyle }}">{{ $nilai_muatan_lokal->nilai_akhir ?? '-' }}</td>
          @endforeach
          @if($total_mapel == 0)
            <td align="center" style="{{ $cellStyle }}">-</td>
          @endif

          @if(!is_null($anggota_kelas->kehadiran_siswa))
            <td align="center" style="{{ $cellStyle }}">{{ $anggota_kelas->kehadiran_siswa->sakit ?? 0 }}</td>
            <td align="center" style="{{ $cellStyle }}">{{ $anggota_kelas->kehadiran_siswa->izin ?? 0 }}</td>
            <td align="center" style="{{ $cellStyle }}">{{ $anggota_kelas->kehadiran_siswa->tanpa_keterangan ?? 0 }}</td>
          @else
            <td align="center" style="{{ $cellStyle }}">-</td>
            <td align="center" style="{{ $cellStyle }}">-</td>
            <td align="center" style="{{ $cellStyle }}">-</td>
          @endif

          <td align="center" style="{{ $cellStyle }}">{{ $anggota_kelas->jumlah_nilai ?? 0 }}</td>
          <td align="center" style="{{ $cellStyle }}">{{ $anggota_kelas->rt_nilai ?? 0 }}</td>
          <td align="center" style="{{ $cellStyle }}">{{ $anggota_kelas->peringkat ?? '-' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>

</html>