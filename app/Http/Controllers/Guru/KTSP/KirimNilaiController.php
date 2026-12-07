<?php

namespace App\Http\Controllers\Guru\KTSP;

use App\AnggotaKelas;
use App\Guru;
use App\Http\Controllers\Controller;
use App\Kelas;
use App\KtspBobotPenilaian;
use App\KtspKkmMapel;
use App\KtspNilaiAkhirRaport;
use App\KtspNilaiTugas;
use App\KtspNilaiUh;
use App\KtspNilaiUtsUas;
use App\Pembelajaran;
use App\Tapel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KirimNilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Kirim Nilai Akhir';
        $tapel = Tapel::findorfail(session()->get('tapel_id'));

        $guru = Guru::where('user_id', Auth::user()->id)->first();
        $id_kelas = Kelas::where('tapel_id', $tapel->id)->get('id');
        if (session('akses_sebagai') == 'Guru Mapel') {
            $data_pembelajaran = Pembelajaran::where('guru_id', $guru->id)->whereIn('kelas_id', $id_kelas)->where('status', 1)->orderBy('mapel_id', 'ASC')->orderBy('kelas_id', 'ASC')->get();
        } elseif (session('akses_sebagai') == 'Wali Kelas') {
            $data_pembelajaran = Pembelajaran::whereIn('kelas_id', $id_kelas)->where('status', 1)->orderBy('mapel_id', 'ASC')->orderBy('kelas_id', 'ASC')->get();
        }
        
        return view('guru.ktsp.kirimnilai.index', compact('title', 'data_pembelajaran'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
{
    $validator = Validator::make($request->all(), [
        'pembelajaran_id' => 'required',
    ]);

    if ($validator->fails()) {
        return back()->with('toast_error', $validator->messages()->all()[0])->withInput();
    }

    $pembelajaran = Pembelajaran::findOrFail($request->pembelajaran_id);

    $kkm = KtspKkmMapel::where('mapel_id', $pembelajaran->mapel_id)
        ->where('kelas_id', $pembelajaran->kelas_id)
        ->first();

    $bobot_penilaian = KtspBobotPenilaian::where('pembelajaran_id', $pembelajaran->id)->first();

    if (is_null($kkm)) {
        return back()->with('toast_warning', 'KKM mata pelajaran belum ditentukan');
    }

    if (session('akses_sebagai') == 'Guru Mapel' && is_null($bobot_penilaian)) {
        return back()->with('toast_warning', 'Bobot penilaian belum ditentukan');
    }

    $cek_nilai_uts_uas = KtspNilaiUtsUas::where('pembelajaran_id', $pembelajaran->id)->get();

    if (session('akses_sebagai') == 'Guru Mapel') {
        $cek_nilai_tugas = KtspNilaiTugas::where('pembelajaran_id', $pembelajaran->id)->get();
        $cek_nilai_uh = KtspNilaiUh::where('pembelajaran_id', $pembelajaran->id)->get();

        if ($cek_nilai_tugas->isEmpty() || $cek_nilai_uh->isEmpty() || $cek_nilai_uts_uas->isEmpty()) {
            return back()->with('toast_warning', 'Data nilai belum lengkap');
        }
    } elseif (session('akses_sebagai') == 'Wali Kelas') {
        if ($cek_nilai_uts_uas->isEmpty()) {
            return back()->with('toast_warning', 'Data nilai UTS/UAS belum tersedia');
        }
    }

    // Data Master
    $title = 'Kirim Nilai Akhir';
    $tapel = Tapel::findOrFail(session()->get('tapel_id'));
    $guru = Guru::where('user_id', Auth::user()->id)->first();
    $id_kelas = Kelas::where('tapel_id', $tapel->id)->pluck('id');

    $query_pembelajaran = Pembelajaran::whereIn('kelas_id', $id_kelas)
        ->where('status', 1);

    if (session('akses_sebagai') == 'Guru Mapel') {
        $query_pembelajaran->where('guru_id', $guru->id);
    }

    $data_pembelajaran = $query_pembelajaran
        ->orderBy('mapel_id', 'ASC')
        ->orderBy('kelas_id', 'ASC')
        ->get();

    // Interval KKM
    $range = (100 - $kkm->kkm) / 3;
    $kkm->predikat_c = round($kkm->kkm, 0);
    $kkm->predikat_b = round($kkm->kkm + $range, 0);
    $kkm->predikat_a = round($kkm->kkm + ($range * 2), 0);

    // Data Nilai
    $data_anggota_kelas = AnggotaKelas::where('kelas_id', $pembelajaran->kelas_id)->get();

    foreach ($data_anggota_kelas as $anggota_kelas) {
        $nilai_uts_uas = KtspNilaiUtsUas::where('anggota_kelas_id', $anggota_kelas->id)
            ->where('pembelajaran_id', $pembelajaran->id)
            ->first();

        if (session('akses_sebagai') == 'Wali Kelas') {
            $uts = optional($nilai_uts_uas)->nilai_uts;
            $uas = optional($nilai_uts_uas)->nilai_uas;

            $ada_uts = !is_null($uts) && $uts !== '';
            $ada_uas = !is_null($uas) && $uas !== '';

            if ($ada_uts && $ada_uas) {
                $nilai_akhir_raport = ((float) $uts + (float) $uas) / 2;
            } elseif ($ada_uas) {
                $nilai_akhir_raport = (float) $uas;
            } elseif ($ada_uts) {
                $nilai_akhir_raport = (float) $uts;
            } else {
                $nilai_akhir_raport = 0;
            }
        } else {
            $nilai_tugas = KtspNilaiTugas::where('anggota_kelas_id', $anggota_kelas->id)
                ->where('pembelajaran_id', $pembelajaran->id)
                ->first();
            $nilai_uh = KtspNilaiUh::where('anggota_kelas_id', $anggota_kelas->id)
                ->where('pembelajaran_id', $pembelajaran->id)
                ->first();

            $bobot_tugas = (float) optional($bobot_penilaian)->bobot_tugas;
            $bobot_uh = (float) optional($bobot_penilaian)->bobot_uh;
            $bobot_uts = (float) optional($bobot_penilaian)->bobot_uts;
            $bobot_uas = (float) optional($bobot_penilaian)->bobot_uas;

            $total_bobot = $bobot_tugas + $bobot_uh + $bobot_uts + $bobot_uas;

            $total_nilai =
                ((float) optional($nilai_tugas)->nilai * $bobot_tugas) +
                ((float) optional($nilai_uh)->nilai * $bobot_uh) +
                ((float) optional($nilai_uts_uas)->nilai_uts * $bobot_uts) +
                ((float) optional($nilai_uts_uas)->nilai_uas * $bobot_uas);

            $nilai_akhir_raport = $total_bobot > 0 ? ($total_nilai / $total_bobot) : 0;
        }

        $anggota_kelas->nilai_akhir = round($nilai_akhir_raport, 0);
    }

    return view('guru.ktsp.kirimnilai.create', compact('title', 'data_pembelajaran', 'pembelajaran', 'kkm', 'data_anggota_kelas'));
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        for ($cound_siswa = 0; $cound_siswa < count($request->anggota_kelas_id); $cound_siswa++) {
            $data_nilai = array(
                'pembelajaran_id' => $request->pembelajaran_id,
                'kkm' => $request->kkm,
                'anggota_kelas_id'  => $request->anggota_kelas_id[$cound_siswa],
                'nilai_akhir'  => ltrim($request->nilai_akhir[$cound_siswa]),
                'predikat'  => $request->predikat[$cound_siswa],
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            );

            $cek_nilai = KtspNilaiAkhirRaport::where('pembelajaran_id', $request->pembelajaran_id)->where('anggota_kelas_id', $request->anggota_kelas_id[$cound_siswa])->first();
            if (is_null($cek_nilai)) {
                KtspNilaiAkhirRaport::insert($data_nilai);
            } else {
                $cek_nilai->update($data_nilai);
            }
        }
        return redirect('guru/kirimnilai')->with('toast_success', 'Nilai akhir raport berhasil dikirim');
    }
}
