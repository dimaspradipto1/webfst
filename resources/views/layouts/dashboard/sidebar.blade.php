  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          @php
              $currentUser = Auth::user();
              $isAdmin = $currentUser?->isAdmin();
              $isPenulis = $currentUser?->hasExactRole('penulis');
              $isOrganisasi = $currentUser?->hasExactRole('organisasi');
              $isLaboran = $currentUser?->hasExactRole('laboran');
              $bisaSaran = $currentUser?->bisaKelolaSaran();
              $hanyaSaran = $bisaSaran && ! $isAdmin && ! $isLaboran && ! $isPenulis && ! $isOrganisasi;
              $jabatanSaya = $currentUser && ! $isAdmin ? $currentUser->jabatanAktif() : collect();
          @endphp

          @if($jabatanSaya->isNotEmpty())
          <li class="sb-jabatan">
              <small>Masuk sebagai</small>
              <div class="sb-jabatan-list">@foreach($jabatanSaya as $jb)<span title="{{ $jb->nama }}">{{ $jb->label }}</span>@endforeach</div>
          </li>
          @endif

          @unless($hanyaSaran)
          <!-- 1. Beranda / Dashboard -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('dashboard') ? '' : 'collapsed' }}" href="{{ route('dashboard') }}">
                  <i class="bi bi-grid"></i>
                  <span>Dashboard</span>
              </a>
          </li><!-- End Dashboard Nav -->
          @endunless

          @if($isAdmin)
          <!-- 2. Konten Beranda / Landing Page -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('banner.*') || Route::is('layanan-terkait.*') || Route::is('social-media.*') || Route::is('sarana.*') || Route::is('pmb-setting.*') || Route::is('faculty-stat.*') || Route::is('feature.*') ? '' : 'collapsed' }}" data-bs-target="#beranda-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-layout-text-window-reverse"></i><span>Konten Beranda</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="beranda-nav" class="nav-content collapse {{ Route::is('banner.*') || Route::is('layanan-terkait.*') || (Route::is('social-media.*') && request('kategori') !== 'humas') || Route::is('sarana.*') || Route::is('pmb-setting.*') || Route::is('faculty-stat.*') || Route::is('feature.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('banner.index') }}" class="{{ Route::is('banner.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Banner Hero</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('faculty-stat.index') }}" class="{{ Route::is('faculty-stat.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Statistik FST</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('feature.index') }}" class="{{ Route::is('feature.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Keunggulan Kami</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('pmb-setting.index') }}" class="{{ Route::is('pmb-setting.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Banner PMB & Pendaftaran</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-terkait.index') }}" class="{{ Route::is('layanan-terkait.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Terkait</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('social-media.index', ['kategori' => 'universitas']) }}" class="{{ Route::is('social-media.*') && request('kategori') !== 'humas' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Media Sosial FST</span>
                      </a>
                  </li>
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <!-- 3. Profil (Sesuai Urutan & Dropdown Header) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('about.*') || Route::is('visimisi.*') || Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') || Route::is('pimpinan.*') || Route::is('staff.*') || Route::is('struktur-organisasi.*') || Route::is('milestone.*') ? '' : 'collapsed' }}" data-bs-target="#profil-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-building"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="profil-nav" class="nav-content collapse {{ Route::is('about.*') || Route::is('visimisi.*') || Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') || Route::is('pimpinan.*') || Route::is('staff.*') || Route::is('struktur-organisasi.*') || Route::is('milestone.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('about.index') }}" class="{{ Route::is('about.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Tentang FST</span>
                </a>
              </li>
              <li>
                <a href="{{ route('visimisi.index') }}" class="{{ Route::is('visimisi.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Visi, Misi &amp; Tujuan</span>
                </a>
              </li>
              <li>
                <a href="{{ route('sambutan-rektor.index') }}" class="{{ Route::is('sambutan-dekan.*') || Route::is('sambutan-rektor.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Sambutan Dekan</span>
                </a>
              </li>
              <li>
                <a href="{{ route('pimpinan.index') }}" class="{{ Route::is('pimpinan.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Profil Pimpinan</span>
                </a>
              </li>
              <li>
                <a href="{{ route('staff.index') }}" class="{{ Route::is('staff.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Data Staff</span>
                </a>
              </li>
              <li>
                <a href="{{ route('struktur-organisasi.index') }}" class="{{ Route::is('struktur-organisasi.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Struktur Organisasi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('milestone.index') }}" class="{{ Route::is('milestone.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Sejarah FST</span>
                </a>
              </li>
            </ul>
          </li>

          <!-- 3b. Akademik (Di Bawah Menu Profil) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('kurikulum.*') || Route::is('akademik.*') ? '' : 'collapsed' }}" data-bs-target="#akademik-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-book-half"></i><span>Akademik</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="akademik-nav" class="nav-content collapse {{ Route::is('kurikulum.*') || Route::is('akademik.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('kurikulum.index') }}" class="{{ Route::is('kurikulum.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Kurikulum Program Studi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('akademik.kalender') }}" class="{{ Route::is('akademik.kalender*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Kalender Akademik</span>
                </a>
              </li>
              <li>
                <a href="{{ route('akademik.pedoman') }}" class="{{ Route::is('akademik.pedoman') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Pedoman Akademik</span>
                </a>
              </li>
            </ul>
          </li>


          <!-- 4. Program Studi (Dropdown Masing-Masing Program Studi) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('layanan.*') ? '' : 'collapsed' }}" data-bs-target="#fakultas-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-mortarboard"></i><span>Program Studi</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="fakultas-nav" class="nav-content collapse {{ Route::is('layanan.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              @if(isset($navProdis) && $navProdis->count() > 0)
                @foreach($navProdis as $sideProdi)
                  <li>
                    <a href="{{ route('layanan.edit-detail', $sideProdi->id) }}" class="{{ Route::is('layanan.edit-detail') && (int) request()->route('layanan')?->id === (int) $sideProdi->id ? 'active' : '' }}">
                      <i class="bi bi-circle"></i><span>{{ $sideProdi->judul }}</span>
                    </a>
                  </li>
                @endforeach
              @endif
            </ul>
          </li>

          <!-- 5. Kemahasiswaan (Sesuai Urutan Header) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('organisasi-mahasiswa.*') || Route::is('prestasi.*') || Route::is('gallery.*') || Route::is('testimonial.*') ? '' : 'collapsed' }}" data-bs-target="#kemahasiswaan-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-people"></i><span>Kemahasiswaan</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="kemahasiswaan-nav" class="nav-content collapse {{ Route::is('organisasi-mahasiswa.*') || Route::is('prestasi.*') || Route::is('gallery.*') || Route::is('testimonial.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('organisasi-mahasiswa.index') }}" class="{{ Route::is('organisasi-mahasiswa.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Organisasi Mahasiswa</span>
                </a>
              </li>
              <li>
                <a href="{{ route('prestasi.index') }}" class="{{ Route::is('prestasi.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Prestasi Mahasiswa</span>
                </a>
              </li>
              <li>
                <a href="{{ route('gallery.index') }}" class="{{ Route::is('gallery.index') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Galeri Dokumentasi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('gallery.create') }}" class="{{ Route::is('gallery.create') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Upload Dokumentasi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('testimonial.index') }}" class="{{ Route::is('testimonial.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Alumni & Testimoni</span>
                </a>
              </li>
            </ul>
          </li>

          <!-- 6. Publikasi dan mitra (Sesuai Urutan Header) -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('publikasi.*') || Route::is('partner.*') ? '' : 'collapsed' }}" data-bs-target="#penelitian-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-file-earmark-medical"></i><span>Publikasi dan mitra</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="penelitian-nav" class="nav-content collapse {{ Route::is('publikasi.*') || Route::is('partner.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                <a href="{{ route('publikasi.index') }}" class="{{ Route::is('publikasi.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Publikasi</span>
                </a>
              </li>
              <li>
                <a href="{{ route('partner.index') }}" class="{{ Route::is('partner.*') ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>Mitra Kerjasama Riset</span>
                </a>
              </li>
            </ul>
          </li>
          @elseif($isOrganisasi)
          <!-- Menu Khusus Role Organisasi Mahasiswa -->
          <li class="nav-item">
            <a class="nav-link {{ Route::is('organisasi-mahasiswa.*') ? '' : 'collapsed' }}" href="{{ route('organisasi-mahasiswa.index') }}">
              <i class="bi bi-people-fill"></i><span>Organisasi Mahasiswa</span>
            </a>
          </li>
          @endif


          @if($bisaSaran)
          <!-- 6c. Saran & Masukan (sesuai unit/jabatan yang dikelola) -->
          @php
              $saranBaru = \App\Http\Controllers\SaranController::jumlahBaru();
              $saranPenuh = \App\Models\Saran::aksesPenuh($currentUser);
              $saranTugas = $jabatanSaya->isNotEmpty() ? \App\Models\Saran::whereIn('jabatan_id', $jabatanSaya->pluck('id'))->whereIn('status', ['baru', 'diproses'])->count() : 0;
          @endphp
          <li class="nav-item">
              <a class="nav-link {{ Route::is('saran.*') ? '' : 'collapsed' }}" data-bs-target="#saran-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-chat-square-heart"></i><span>Saran &amp; Masukan</span>
                  @if($saranBaru)<span class="badge rounded-pill ms-2" style="background:#9f1521;font-size:10px">{{ $saranBaru }}</span>@endif
                  <i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="saran-nav" class="nav-content collapse {{ Route::is('saran.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('saran.index') }}" class="{{ Route::is('saran.index', 'saran.show') && request('tugas') !== 'saya' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Kotak Masuk</span>
                          @if($saranBaru)<span class="badge rounded-pill ms-auto" style="background:#FED802;color:#3b2a00;font-size:10px">{{ $saranBaru }} baru</span>@endif
                      </a>
                  </li>
                  @if($jabatanSaya->isNotEmpty())
                  <li>
                      <a href="{{ route('saran.index', ['tugas' => 'saya']) }}" class="{{ Route::is('saran.index') && request('tugas') === 'saya' ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Ditugaskan ke Saya</span>
                          @if($saranTugas)<span class="badge rounded-pill ms-auto" style="background:#9f1521;font-size:10px">{{ $saranTugas }}</span>@endif
                      </a>
                  </li>
                  @endif
                  <li>
                      <a href="{{ route('saran.rekap') }}" class="{{ Route::is('saran.rekap') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Rekap &amp; Laporan</span>
                      </a>
                  </li>
                  @if($saranPenuh)
                  <li>
                      <a href="{{ route('saran.jabatan.index') }}" class="{{ Route::is('saran.jabatan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Jabatan &amp; Akun</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>
          @endif

          @if($isAdmin || $isLaboran)
          <!-- 6b. Portal (E-Dokumen & Laboratorium: jadwal, inventaris, peminjaman) -->
          @php
              $labMenunggu = \App\Http\Controllers\LaboratoriumController::jumlahMenunggu();
              $portalAktif = Route::is('e-dokumen.*') || Route::is('lab.*');
          @endphp
          <li class="nav-item">
              <a class="nav-link {{ $portalAktif ? '' : 'collapsed' }}" data-bs-target="#portal-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-grid-1x2"></i><span>Portal</span>
                  @if($labMenunggu)<span class="badge rounded-pill ms-2" style="background:#9f1521;font-size:10px">{{ $labMenunggu }}</span>@endif
                  <i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="portal-nav" class="nav-content collapse {{ $portalAktif ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('e-dokumen.index') }}" class="{{ Route::is('e-dokumen.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>E-Dokumen</span>
                      </a>
                  </li>
                  @endif
                  <li>
                      <a href="{{ route('lab.index') }}" class="{{ Route::is('lab.index', 'lab.create', 'lab.profil', 'lab.edit', 'lab.jadwal', 'lab.inventaris') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Laboratorium</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('lab.peminjaman') }}" class="{{ Route::is('lab.peminjaman*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Peminjaman Lab</span>
                          @if($labMenunggu)<span class="badge rounded-pill ms-auto" style="background:#FED802;color:#3b2a00;font-size:10px">{{ $labMenunggu }} baru</span>@endif
                      </a>
                  </li>
              </ul>
          </li>
          @endif

          @if($isAdmin || $isPenulis)
          <!-- 7. Informasi (Berita & Pengumuman) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('news.*') || Route::is('pengumuman.*') || Route::is('agenda.*') || Route::is('news-category.*') || Route::is('faq.*') ? '' : 'collapsed' }}" data-bs-target="#informasi-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-newspaper"></i><span>Informasi</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="informasi-nav" class="nav-content collapse {{ Route::is('news.*') || Route::is('pengumuman.*') || Route::is('agenda.*') || Route::is('news-category.*') || Route::is('faq.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('news.index') }}" class="{{ Route::is('news.index') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Semua Berita & Pengumuman</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('news.create') }}" class="{{ Route::is('news.create') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tulis Berita / Pengumuman</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('pengumuman.index') }}" class="{{ Route::is('pengumuman.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengumuman</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('agenda.index') }}" class="{{ Route::is('agenda.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Agenda</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('news-category.index') }}" class="{{ Route::is('news-category.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Kategori Berita</span>
                      </a>
                  </li>
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('faq.index') }}" class="{{ Route::is('faq.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>FAQ Informasi</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <!-- 8. Kontak (Sesuai Urutan Header) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('contact.*') ? '' : 'collapsed' }}" href="{{ route('contact.index') }}">
                  <i class="bi bi-telephone"></i>
                  <span>Kontak</span>
              </a>
          </li>
          @endif

          <li class="nav-heading">Pengaturan & Administrator</li>


          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.my-profile') || Route::is('profil.*') ? '' : 'collapsed' }}" href="{{ route('user.my-profile') }}">
                  <i class="bi bi-person"></i>
                  <span>Profil Akun</span>
              </a>
          </li>

          @if($isAdmin)
          <li class="nav-item">
              <a class="nav-link {{ Route::is('bahasa.*') ? '' : 'collapsed' }}" href="{{ route('bahasa.index') }}">
                  <i class="bi bi-translate"></i>
                  <span>Pengaturan Bahasa</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.*') && !Route::is('user.my-profile') ? '' : 'collapsed' }}" href="{{ route('user.index') }}">
                  <i class="bi bi-people"></i>
                  <span>Manajemen Pengguna</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('theme.*') || Route::is('login-setting.*') || Route::is('navbar-setting.*') ? '' : 'collapsed' }}" data-bs-target="#pengaturan-tampilan-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-gear-fill"></i><span>Pengaturan</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="pengaturan-tampilan-nav" class="nav-content collapse {{ Route::is('theme.*') || Route::is('login-setting.*') || Route::is('navbar-setting.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('theme.index') }}" class="{{ Route::is('theme.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Warna & Tata Letak</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('login-setting.index') }}" class="{{ Route::is('login-setting.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengaturan Login</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('navbar-setting.index') }}" class="{{ Route::is('navbar-setting.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pengaturan Navbar</span>
                      </a>
                  </li>
              </ul>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('backup.*') ? '' : 'collapsed' }}" href="{{ route('backup.index') }}">
                  <i class="bi bi-database-check"></i>
                  <span>Backup Database & Storage</span>
              </a>
          </li>
          @endif

      </ul>

  </aside>

<style>
    .sidebar-nav .sb-jabatan { list-style: none; margin: 0 0 14px; padding: 10px 14px; border-radius: 12px; background: linear-gradient(135deg, #fbeef0, #fff8d6); border: 1px solid #f1d6da; }
    .sidebar-nav .sb-jabatan small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #9f1521; margin-bottom: 6px; }
    .sidebar-nav .sb-jabatan-list { display: flex; flex-wrap: wrap; gap: 5px; }
    .sidebar-nav .sb-jabatan-list span { font-size: 12px; font-weight: 700; color: #fff; background: #9f1521; padding: 2px 9px; border-radius: 999px; }
</style>
