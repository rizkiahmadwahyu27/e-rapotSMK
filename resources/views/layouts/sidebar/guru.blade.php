<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="{{ route('dashboard') }}" class="brand-link">
    <img src="/assets/dist/img/logo.png" alt="Logo" class="brand-image img-circle">
    <span class="brand-text font-weight-light">Aplikasi E-Raport</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              Dashboard
            </p>
          </a>
        </li>

        @if(Session::get('akses_sebagai') == 'Wali Kelas')
          <li class="nav-item">
            <a href="{{ route('pesertadidik.index') }}" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Data Peserta Didik
              </p>
            </a>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-clipboard-list"></i>
              <p>
                Input Data dan Nilai
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview bg-secondary">
              <li class="nav-item">
                <a href="{{ route('kehadiran.index') }}" class="nav-link">
                  <i class="fas fa-user-check nav-icon"></i>
                  <p>Input Kehadiran Siswa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('prestasi.index') }}" class="nav-link">
                  <i class="fas fa-trophy nav-icon"></i>
                  <p>Input Prestasi Siswa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('catatan.index') }}" class="nav-link">
                  <i class="fas fa-edit nav-icon"></i>
                  <p>Catatan Wali Kelas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('kenaikan.index') }}" class="nav-link">
                  <i class="fas fa-layer-group nav-icon"></i>
                  <p>Input Kenaikan Kelas</p>
                </a>
              </li>
            </ul>
          </li>

          @if(Session::get('kurikulum') == '2013')

            <!-- Kurikulum 2013 -->
            <li class="nav-item">
              <a href="{{ route('statusnilaiguru.index') }}" class="nav-link">
                <i class="nav-icon fas fa-check-circle"></i>
                <p>
                  Cek Status Penilaian
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('hasilnilai.index') }}" class="nav-link">
                <i class="nav-icon fas fa-check-square"></i>
                <p>
                  Hasil Pengelolaan Nilai
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('prosesdeskripsisikap.index') }}" class="nav-link">
                <i class="nav-icon fas fa-file-alt"></i>
                <p>
                  Proses Deskripsi Sikap
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('leger.index') }}" class="nav-link">
                <i class="nav-icon fas fa-table"></i>
                <p>
                  Leger Nilai Siswa
                </p>
              </a>
            </li>

            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-print"></i>
                <p>
                  Cetak Raport
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview bg-secondary">
                <li class="nav-item">
                  <a href="{{ route('raportpts.index') }}" class="nav-link">
                    <i class="fas fa-print nav-icon"></i>
                    <p>Raport Tengah Semester</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('raportsemester.index') }}" class="nav-link">
                    <i class="nav-icon fas fa-print nav-icon"></i>
                    <p>Raport Semester</p>
                  </a>
                </li>
              </ul>
            </li>
            <!-- End Kurikulum 2013 -->

          @elseif(Session::get('kurikulum') == '2006')

            <!-- KURIKULUM MERDEKA -->
            <li class="nav-item">
              <a href="{{ route('statuspenilaian.index') }}" class="nav-link">
                <i class="nav-icon fas fa-check-circle"></i>
                <p>
                  Cek Status Penilaian
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('hasilpenilaian.index') }}" class="nav-link">
                <i class="nav-icon fas fa-check-square"></i>
                <p>
                  Hasil Pengelolaan Nilai
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('legernilai.index') }}" class="nav-link">
                <i class="nav-icon fas fa-table"></i>
                <p>
                  Leger Nilai Siswa
                </p>
              </a>
            </li>

            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-print"></i>
                <p>
                  Cetak Raport
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview bg-secondary">
                <li class="nav-item">
                  <a href="{{ route('raportuts.index') }}" class="nav-link">
                    <i class="fas fa-print nav-icon"></i>
                    <p>Raport Tengah Semester</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('raportuas.index') }}" class="nav-link">
                    <i class="fas fa-print nav-icon"></i>
                    <p>Raport Semester</p>
                  </a>
                </li>
              </ul>
            </li>
            <!-- End KURIKULUM MERDEKA -->

          @endif
        @endif

        @if(Session::get('kurikulum') == '2013')

        <!-- Kurikulum 2013 -->
        <li class="nav-header">RAPORT K-2013</li>
        <li class="nav-item">
          <a href="{{ route('kdk13.index') }}" class="nav-link">
            <i class="nav-icon fas fa-clipboard-list"></i>
            <p>
              Data Kompetensi Dasar
            </p>
          </a>
        </li>
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-list-alt"></i>
            <p>
              Rencana Penilaian
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview bg-secondary">
            <li class="nav-item">
              <a href="{{ route('rencanapengetahuan.index') }}" class="nav-link">
                <i class="fas fa-check-circle nav-icon"></i>
                <p>Nilai Pengetahuan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('rencanaketerampilan.index') }}" class="nav-link">
                <i class="fas fa-check-circle nav-icon"></i>
                <p>Nilai Keterampilan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('rencanaspiritual.index') }}" class="nav-link">
                <i class="fas fa-check-circle nav-icon"></i>
                <p>Pilih KD/Butir Spiritual </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('rencanasosial.index') }}" class="nav-link">
                <i class="fas fa-check-circle nav-icon"></i>
                <p>Pilih KD/Butir Sosial </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('bobotnilai.index') }}" class="nav-link">
                <i class="fas fa-check-circle nav-icon"></i>
                <p>Bobot PH PTS dan PAS </p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-list-ol"></i>
            <p>
              Input Nilai
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview bg-secondary">
            <li class="nav-item">
              <a href="{{ route('nilaipengetahuan.index') }}" class="nav-link">
                <i class="fas fa-edit nav-icon"></i>
                <p>Nilai Pengetahuan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('nilaiketerampilan.index') }}" class="nav-link">
                <i class="fas fa-edit nav-icon"></i>
                <p>Nilai Keterampilan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('nilaispiritual.index') }}" class="nav-link">
                <i class="fas fa-edit nav-icon"></i>
                <p>Nilai Sikap Spiritual </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('nilaisosial.index') }}" class="nav-link">
                <i class="fas fa-edit nav-icon"></i>
                <p>Nilai Sikap Sosial </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('nilaiptspas.index') }}" class="nav-link">
                <i class="fas fa-edit nav-icon"></i>
                <p>Nilai PTS dan PAS </p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="{{ route('nilaiekstra.index') }}" class="nav-link">
            <i class="nav-icon fas fa-book-reader"></i>
            <p>
              Input Nilai Ekstrakulikuler
            </p>
          </a>
        </li>

        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-clipboard-check"></i>
            <p>
              Nilai Akhir Raport
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview bg-secondary">
            <li class="nav-item">
              <a href="{{ route('kirimnilaiakhir.index') }}" class="nav-link">
                <i class="fas fa-paper-plane nav-icon"></i>
                <p>Kirim Nilai Akhir</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('nilaiterkirim.index') }}" class="nav-link">
                <i class="fas fa-eye nav-icon"></i>
                <p>Lihat Nilai Terkirim</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="{{ route('prosesdeskripsi.index') }}" class="nav-link">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>
              Proses Deskripsi Siswa
            </p>
          </a>
        </li>



        <!-- End Kurikulum 2013 -->

        @elseif(Session::get('kurikulum') == '2006')

        <!-- KURIKULUM MERDEKA -->
        <li class="nav-header">RAPORT KURIKULUM MERDEKA</li>
        <li class="nav-item">
          <a href="{{ route('bobot.index') }}" class="nav-link">
            <i class="nav-icon fas fa-balance-scale"></i>
            <p>
              Bobot Penilaian
            </p>
          </a>
        </li>
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-list-ol"></i>
            <p>
              Input Nilai
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview bg-secondary">
            <li class="nav-item">
              <a href="{{ route('nilaiutsuas.index') }}" class="nav-link">
                <i class="fas fa-edit nav-icon"></i>
                <p>Nilai UTS & UAS</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="{{ route('nilaiekstra.index') }}" class="nav-link">
            <i class="nav-icon fas fa-book-reader"></i>
            <p>
              Input Nilai Ekstrakulikuler
            </p>
          </a>
        </li>
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-clipboard-check"></i>
            <p>
              Nilai Akhir Raport
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview bg-secondary">
            <li class="nav-item">
              <a href="{{ route('kirimnilai.index') }}" class="nav-link">
                <i class="fas fa-paper-plane nav-icon"></i>
                <p>Kirim Nilai Akhir</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('lihatnilai.index') }}" class="nav-link">
                <i class="fas fa-eye nav-icon"></i>
                <p>Lihat Nilai Terkirim</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="{{ route('inputdeskripsi.index') }}" class="nav-link">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>
              Input Deskripsi Siswa
            </p>
          </a>
        </li>
        <!-- End KURIKULUM MERDEKA -->

        @endif

        <li class="nav-item bg-danger mt-2">
          <a href="{{ route('logout') }}" class="nav-link" onclick="return confirm('Apakah anda yakin ingin keluar ?')">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>
              Keluar / Logout
            </p>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>