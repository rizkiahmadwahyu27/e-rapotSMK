<?php

namespace App\Exports;

use App\AnggotaEkstrakulikuler;
use App\AnggotaKelas;
use App\Ekstrakulikuler;
use App\Guru;
use App\Kelas;
use App\KtspMappingMapel;
use App\KtspNilaiAkhirRaport;
use App\Mapel;
use App\NilaiEkstrakulikuler;
use App\Pembelajaran;
use App\Sekolah;
use App\Tapel;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class WaliKelasKTSPLegerNilaiExport implements FromView, ShouldAutoSize
{
    protected $id;

    public function __construct($id = null)
    {
        $this->id = $id;
    }

    public function view(): View
    {
        $time_download = date('Y-m-d H:i:s');
        $guru = Guru::where('user_id', Auth::id())->firstOrFail();
        $tapel = Tapel::findOrFail(session()->get('tapel_id'));

        $kelasQuery = Kelas::where('guru_id', $guru->id)
            ->where('tapel_id', $tapel->id);

        if (!empty($this->id)) {
            $kelasQuery->where('id', $this->id);
        }

        $kelas = $kelasQuery->firstOrFail();
        $sekolah = Sekolah::first();

        $data_id_mapel_semester_ini = Mapel::where('tapel_id', $tapel->id)->pluck('id');
        $data_id_mapel_umum = KtspMappingMapel::whereIn('mapel_id', $data_id_mapel_semester_ini)->where('kelompok', 1)->pluck('mapel_id');
        $data_id_mapel_kejuruan = KtspMappingMapel::whereIn('mapel_id', $data_id_mapel_semester_ini)->where('kelompok', 2)->pluck('mapel_id');
        $data_id_mapel_dpk_x = KtspMappingMapel::whereIn('mapel_id', $data_id_mapel_semester_ini)->where('kelompok', 3)->pluck('mapel_id');
        $data_id_mapel_kpk_xi = KtspMappingMapel::whereIn('mapel_id', $data_id_mapel_semester_ini)->where('kelompok', 4)->pluck('mapel_id');
        $data_id_mapel_kpk_xii = KtspMappingMapel::whereIn('mapel_id', $data_id_mapel_semester_ini)->where('kelompok', 5)->pluck('mapel_id');
        $data_id_mapel_pilihan = KtspMappingMapel::whereIn('mapel_id', $data_id_mapel_semester_ini)->where('kelompok', 6)->pluck('mapel_id');
        $data_id_mapel_muatan_lokal = KtspMappingMapel::whereIn('mapel_id', $data_id_mapel_semester_ini)->where('kelompok', 7)->pluck('mapel_id');

        $data_id_pembelajaran_all = Pembelajaran::where('kelas_id', $kelas->id)->pluck('id');
        $data_id_pembelajaran_mapel_umum = Pembelajaran::where('kelas_id', $kelas->id)->whereIn('mapel_id', $data_id_mapel_umum)->pluck('id');
        $data_id_pembelajaran_mapel_kejuruan = Pembelajaran::where('kelas_id', $kelas->id)->whereIn('mapel_id', $data_id_mapel_kejuruan)->pluck('id');
        $data_id_pembelajaran_mapel_dpk_x = Pembelajaran::where('kelas_id', $kelas->id)->whereIn('mapel_id', $data_id_mapel_dpk_x)->pluck('id');
        $data_id_pembelajaran_mapel_kpk_xi = Pembelajaran::where('kelas_id', $kelas->id)->whereIn('mapel_id', $data_id_mapel_kpk_xi)->pluck('id');
        $data_id_pembelajaran_mapel_kpk_xii = Pembelajaran::where('kelas_id', $kelas->id)->whereIn('mapel_id', $data_id_mapel_kpk_xii)->pluck('id');
        $data_id_pembelajaran_mapel_pilihan = Pembelajaran::where('kelas_id', $kelas->id)->whereIn('mapel_id', $data_id_mapel_pilihan)->pluck('id');
        $data_id_pembelajaran_mapel_muatan_lokal = Pembelajaran::where('kelas_id', $kelas->id)->whereIn('mapel_id', $data_id_mapel_muatan_lokal)->pluck('id');

        $data_mapel_umum = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_umum)->get()->unique('pembelajaran_id')->values();
        $data_mapel_kejuruan = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_kejuruan)->get()->unique('pembelajaran_id')->values();
        $data_mapel_dpk_x = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_dpk_x)->get()->unique('pembelajaran_id')->values();
        $data_mapel_kpk_xi = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_kpk_xi)->get()->unique('pembelajaran_id')->values();
        $data_mapel_kpk_xii = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_kpk_xii)->get()->unique('pembelajaran_id')->values();
        $data_mapel_pilihan = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_pilihan)->get()->unique('pembelajaran_id')->values();
        $data_mapel_muatan_lokal = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_muatan_lokal)->get()->unique('pembelajaran_id')->values();

        $data_ekstrakulikuler = Ekstrakulikuler::where('tapel_id', $tapel->id)->get();
        $count_ekstrakulikuler = $data_ekstrakulikuler->count();

        $data_anggota_kelas = AnggotaKelas::where('kelas_id', $kelas->id)->get();
        foreach ($data_anggota_kelas as $anggota_kelas) {
            $anggota_kelas->data_nilai_mapel_umum = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_umum)->where('anggota_kelas_id', $anggota_kelas->id)->get();
            $anggota_kelas->data_nilai_mapel_kejuruan = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_kejuruan)->where('anggota_kelas_id', $anggota_kelas->id)->get();
            $anggota_kelas->data_nilai_mapel_dpk_x = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_dpk_x)->where('anggota_kelas_id', $anggota_kelas->id)->get();
            $anggota_kelas->data_nilai_mapel_kpk_xi = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_kpk_xi)->where('anggota_kelas_id', $anggota_kelas->id)->get();
            $anggota_kelas->data_nilai_mapel_kpk_xii = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_kpk_xii)->where('anggota_kelas_id', $anggota_kelas->id)->get();
            $anggota_kelas->data_nilai_mapel_pilihan = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_pilihan)->where('anggota_kelas_id', $anggota_kelas->id)->get();
            $anggota_kelas->data_nilai_mapel_muatan_lokal = KtspNilaiAkhirRaport::whereIn('pembelajaran_id', $data_id_pembelajaran_mapel_muatan_lokal)->where('anggota_kelas_id', $anggota_kelas->id)->get();

            $jumlah_nilai = KtspNilaiAkhirRaport::where('anggota_kelas_id', $anggota_kelas->id)->sum('nilai_akhir');
            $rt_nilai = KtspNilaiAkhirRaport::where('anggota_kelas_id', $anggota_kelas->id)->avg('nilai_akhir');

            $anggota_kelas->jumlah_nilai = round($jumlah_nilai, 0);
            $anggota_kelas->rt_nilai = round($rt_nilai, 0);

            $anggota_kelas->data_nilai_ekstrakulikuler = Ekstrakulikuler::where('tapel_id', $tapel->id)->get();

            foreach ($anggota_kelas->data_nilai_ekstrakulikuler as $data_nilai_ekstrakulikuler) {
                $cek_anggota_ekstra = AnggotaEkstrakulikuler::where('ekstrakulikuler_id', $data_nilai_ekstrakulikuler->id)
                    ->where('anggota_kelas_id', $anggota_kelas->id)
                    ->first();

                if (is_null($cek_anggota_ekstra)) {
                    $data_nilai_ekstrakulikuler->nilai = '-';
                } else {
                    $cek_nilai_ekstra = NilaiEkstrakulikuler::where('ekstrakulikuler_id', $data_nilai_ekstrakulikuler->id)
                        ->where('anggota_ekstrakulikuler_id', $cek_anggota_ekstra->id)
                        ->first();

                    $data_nilai_ekstrakulikuler->nilai = optional($cek_nilai_ekstra)->nilai ?? '-';
                }
            }
        }

        return view('exports.walikelas.ktsp.legernilai', compact(
            'time_download',
            'sekolah',
            'kelas',
            'tapel',
            'data_mapel_umum',
            'data_mapel_kejuruan',
            'data_mapel_dpk_x',
            'data_mapel_kpk_xi',
            'data_mapel_kpk_xii',
            'data_mapel_pilihan',
            'data_mapel_muatan_lokal',
            'data_ekstrakulikuler',
            'count_ekstrakulikuler',
            'data_anggota_kelas'
        ));
    }
}