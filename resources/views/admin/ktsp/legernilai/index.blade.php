@include('layouts.main.header')
@include('layouts.sidebar.admin')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">{{$title}}</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item "><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">{{$title}}</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- ./row -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-table"></i> {{$title}}</h3>
            </div>

            <div class="card-body">
              <div class="callout callout-info">
                <form action="{{ route('ktspleger.store') }}" method="POST">
                  @csrf
                  <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Kelas</label>
                    <div class="col-sm-10">
                      <select class="form-control select2" name="kelas_id" style="width: 100%;" required onchange="this.form.submit();">
                        <option value="" disabled>-- Pilih Kelas --</option>
                        @foreach($data_kelas->sortBy('tingkatan_kelas') as $kls)
                        <option value="{{$kls->id}}" @if($kls->id == $kelas->id) selected @endif>{{$kls->nama_kelas}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </form>
              </div>

              <div>
                <a href="{{ route('ktspleger.show', $kelas->id) }}" class="btn btn-primary float-right"><i class="fas fa-download"></i> Download Leger</a>
              </div>
              @php
                $c_umum = count($data_mapel_umum ?? []);
                $c_kejuruan = count($data_mapel_kejuruan ?? []);
                $c_dpk_x = count($data_mapel_dpk_x ?? []);
                $c_kpk_xi = count($data_mapel_kpk_xi ?? []);
                $c_kpk_xii = count($data_mapel_kpk_xii ?? []);
                $c_pilihan = count($data_mapel_pilihan ?? []);
                $c_mulok = count($data_mapel_muatan_lokal ?? []);
                $total_mapel = $c_umum + $c_kejuruan + $c_dpk_x + $c_kpk_xi + $c_kpk_xii + $c_pilihan + $c_mulok;

                // Urutkan dari nilai tertinggi ke terendah (pakai jumlah_nilai atau rt_nilai)
                $sorted_anggota = collect($data_anggota_kelas)->sortByDesc(function ($item) {
                    return $item->jumlah_nilai ?? $item->rt_nilai ?? 0;
                })->values();

                // Beri nomor peringkat (mendukung peringkat sama / tie ranking jika nilainya kembar)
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

                // Jika ingin tetap urut berdasar peringkat 1, 2, 3...
                $data_anggota_kelas = $sorted_anggota;
              @endphp
              <div class="table-responsive pt-2">
                <table class="table table-bordered table-striped">
                  <thead class="bg-info">
                    <tr>
                      <th rowspan="2" class="text-center" style="width: 50px;">No</th>
                      <th rowspan="2" class="text-center" style="width: 50px;">NIS</th>
                      <th rowspan="2" class="text-center">Nama Siswa</th>

                      @if($c_umum > 0)
                        <th colspan="{{ $c_umum }}" class="text-center">Mata Pelajaran Umum</th>
                      @endif

                      @if($c_kejuruan > 0)
                        <th colspan="{{ $c_kejuruan }}" class="text-center">Mata Pelajaran Kejuruan</th>
                      @endif

                      @if($c_dpk_x > 0)
                        <th colspan="{{ $c_dpk_x }}" class="text-center">Dasar-dasar Program Keahlian (Kelas X)</th>
                      @endif

                      @if($c_kpk_xi > 0)
                        <th colspan="{{ $c_kpk_xi }}" class="text-center">Konsentrasi Program Keahlian (Kelas XI)</th>
                      @endif

                      @if($c_kpk_xii > 0)
                        <th colspan="{{ $c_kpk_xii }}" class="text-center">Konsentrasi Program Keahlian (Kelas XII)</th>
                      @endif

                      @if($c_pilihan > 0)
                        <th colspan="{{ $c_pilihan }}" class="text-center">Mata Pelajaran Pilihan</th>
                      @endif

                      @if($c_mulok > 0)
                        <th colspan="{{ $c_mulok }}" class="text-center">Muatan Lokal</th>
                      @endif

                      @if($total_mapel == 0)
                        <th class="text-center">-</th>
                      @endif

                      <th colspan="3" class="text-center">Kehadiran</th>
                      <th rowspan="2" class="text-center">Jumlah</th>
                      <th rowspan="2" class="text-center">Rata-Rata</th>
                      <th rowspan="2" class="text-center">Peringkat</th>
                      {{-- <th colspan="{{ $count_ekstrakulikuler ?? count($data_ekstrakulikuler ?? []) }}" class="text-center">Ekstrakulikuler</th> --}}
                    </tr>
                    <tr>
                      @foreach(collect($data_mapel_umum ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_umum)
                        <th class="text-center">{{ optional(optional($mapel_umum->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
                      @endforeach

                      @foreach(collect($data_mapel_kejuruan ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_kejuruan)
                        <th class="text-center">{{ optional(optional($mapel_kejuruan->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
                      @endforeach

                      @foreach(collect($data_mapel_dpk_x ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_dpk_x)
                        <th class="text-center">{{ optional(optional($mapel_dpk_x->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
                      @endforeach

                      @foreach(collect($data_mapel_kpk_xi ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_kpk_xi)
                        <th class="text-center">{{ optional(optional($mapel_kpk_xi->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
                      @endforeach

                      @foreach(collect($data_mapel_kpk_xii ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_kpk_xii)
                        <th class="text-center">{{ optional(optional($mapel_kpk_xii->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
                      @endforeach

                      @foreach(collect($data_mapel_pilihan ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $mapel_pilihan)
                        <th class="text-center">{{ optional(optional($mapel_pilihan->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
                      @endforeach

                      @foreach(collect($data_mapel_muatan_lokal ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $muatan_lokal)
                        <th class="text-center">{{ optional(optional($muatan_lokal->pembelajaran)->mapel)->ringkasan_mapel ?? '-' }}</th>
                      @endforeach

                      @if($total_mapel == 0)
                        <th class="text-center">-</th>
                      @endif

                      <th class="text-center">S</th>
                      <th class="text-center">I</th>
                      <th class="text-center">A</th>

                      {{-- @foreach(collect($data_ekstrakulikuler ?? [])->sortBy('id') as $ekstrakulikuler)
                        <th class="text-center">{{ $ekstrakulikuler->nama_ekstrakulikuler ?? '-' }}</th>
                      @endforeach --}}
                    </tr>
                  </thead>
                  <tbody>
                    @foreach(collect($data_anggota_kelas ?? []) as $anggota_kelas)
                      <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ optional($anggota_kelas->siswa)->nis ?? '-' }}</td>
                        <td>{{ optional($anggota_kelas->siswa)->nama_lengkap ?? '-' }}</td>

                        @foreach(collect($anggota_kelas->data_nilai_mapel_umum ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_umum)
                          <td class="text-center">{{ $nilai_mapel_umum->nilai_akhir ?? '-' }}</td>
                        @endforeach

                        @foreach(collect($anggota_kelas->data_nilai_mapel_kejuruan ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_kejuruan)
                          <td class="text-center">{{ $nilai_mapel_kejuruan->nilai_akhir ?? '-' }}</td>
                        @endforeach

                        @foreach(collect($anggota_kelas->data_nilai_mapel_dpk_x ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_dpk_x)
                          <td class="text-center">{{ $nilai_mapel_dpk_x->nilai_akhir ?? '-' }}</td>
                        @endforeach

                        @foreach(collect($anggota_kelas->data_nilai_mapel_kpk_xi ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_kpk_xi)
                          <td class="text-center">{{ $nilai_mapel_kpk_xi->nilai_akhir ?? '-' }}</td>
                        @endforeach

                        @foreach(collect($anggota_kelas->data_nilai_mapel_kpk_xii ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_kpk_xii)
                          <td class="text-center">{{ $nilai_mapel_kpk_xii->nilai_akhir ?? '-' }}</td>
                        @endforeach

                        @foreach(collect($anggota_kelas->data_nilai_mapel_pilihan ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_mapel_pilihan)
                          <td class="text-center">{{ $nilai_mapel_pilihan->nilai_akhir ?? '-' }}</td>
                        @endforeach

                        @foreach(collect($anggota_kelas->data_nilai_mapel_muatan_lokal ?? [])->sortBy(fn($item) => optional(optional(optional($item->pembelajaran)->mapel)->ktsp_mapping_mapel)->nomor_urut) as $nilai_muatan_lokal)
                          <td class="text-center">{{ $nilai_muatan_lokal->nilai_akhir ?? '-' }}</td>
                        @endforeach

                        @if($total_mapel == 0)
                          <td class="text-center">-</td>
                        @endif

                        @if(!is_null($anggota_kelas->kehadiran_siswa))
                          <td class="text-center">{{ $anggota_kelas->kehadiran_siswa->sakit ?? 0 }}</td>
                          <td class="text-center">{{ $anggota_kelas->kehadiran_siswa->izin ?? 0 }}</td>
                          <td class="text-center">{{ $anggota_kelas->kehadiran_siswa->tanpa_keterangan ?? 0 }}</td>
                        @else
                          <td class="text-center">-</td>
                          <td class="text-center">-</td>
                          <td class="text-center">-</td>
                        @endif

                        <td class="text-center">{{ $anggota_kelas->jumlah_nilai ?? 0 }}</td>
                        <td class="text-center">{{ $anggota_kelas->rt_nilai ?? 0 }}</td>
                        <td class="text-center">{{ $anggota_kelas->peringkat ?? '-' }}</td>

                        

                        {{-- @foreach(collect($anggota_kelas->data_nilai_ekstrakulikuler ?? []) as $nilai_ekstrakulikuler)
                          @if($nilai_ekstrakulikuler->nilai == 1)
                            <td class="text-center">Kurang</td>
                          @elseif($nilai_ekstrakulikuler->nilai == 2)
                            <td class="text-center">Cukup</td>
                          @elseif($nilai_ekstrakulikuler->nilai == 3)
                            <td class="text-center">Baik</td>
                          @elseif($nilai_ekstrakulikuler->nilai == 4)
                            <td class="text-center">Sangat Baik</td>
                          @else
                            <td class="text-center">-</td>
                          @endif
                        @endforeach --}}
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>

          </div>
          <!-- /.card -->
        </div>

      </div>
      <!-- /.row -->
    </div>
    <!--/. container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@include('layouts.main.footer')