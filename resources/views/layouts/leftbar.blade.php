<div class="left-side-menu">

    <div class="h-100" data-simplebar>

        <!-- User box -->
        <div class="user-box text-center">
            <img src="{{ asset('src/assets/images/users/user.png') }}" alt="user-img" title="{{ Auth::user()->name }}"
                class="rounded-circle img-thumbnail avatar-md">
            <div class="dropdown">
                <a href="#" class="user-name dropdown-toggle h5 mt-2 mb-1 d-block" data-bs-toggle="dropdown"
                    aria-expanded="false">{{ Auth::user()->name }}</a>
                <div class="dropdown-menu user-pro-dropdown">
                    <a href="{{ route('profile.edit') }}" class="dropdown-item notify-item">
                        <i class="fe-user me-1"></i>
                        <span>My Account</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item notify-item">
                            <i class="fe-log-out me-1"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
            <p class="text-muted left-user-info">Admin</p>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <ul id="side-menu">

                <li class="menu-title">Navigation</li>

                <li class="{{ request()->routeIs('dashboard') ? 'menuitem-active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="mdi mdi-view-dashboard-outline"></i>
                        <span> Dashboard </span>
                    </a>
                </li>

                {{-- Menu Master Data --}}
                @php
                    $masterRoutes = ['akun*', 'akundefault*', 'aset*', 'item*', 'biaya*', 'jenisakun*', 'pekerja*', 'kas*', 'kategori-aset*', 'pelanggan*', 'supplier*', 'vendor*'];
                    $isMaster = request()->routeIs($masterRoutes);
                @endphp
                <li class="{{ $isMaster ? 'menuitem-active' : '' }}">
                    <a href="#masterdata" data-bs-toggle="collapse" aria-expanded="{{ $isMaster ? 'true' : 'false' }}">
                        <i class="mdi mdi-database-outline"></i>
                        <span> Master Data</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse {{ $isMaster ? 'show' : '' }}" id="masterdata">
                        <ul class="nav-second-level">
                            <li class="{{ request()->routeIs('akun*') ? 'active' : '' }}"><a href="{{ route('akun') }}">Akun</a></li>
                            <li class="{{ request()->routeIs('akundefault*') ? 'active' : '' }}"><a href="{{ route('akundefault') }}">Akun Default</a></li>
                            <li class="{{ request()->routeIs('aset*') ? 'active' : '' }}"><a href="{{ route('aset') }}">Aset</a></li>
                            <li class="{{ request()->routeIs('item*') ? 'active' : '' }}"><a href="{{ route('item') }}">Barang</a></li>
                            <li class="{{ request()->routeIs('biaya*') ? 'active' : '' }}"><a href="{{ route('biaya') }}">Biaya</a></li>
                            <li class="{{ request()->routeIs('jenisakun*') ? 'active' : '' }}"><a href="{{ route('jenisakun') }}">Jenis Akun</a></li>
                            <li class="{{ request()->routeIs('pekerja*') ? 'active' : '' }}"><a href="{{ route('pekerja') }}">Jenis Upah</a></li>
                            <li class="{{ request()->routeIs('kas*') ? 'active' : '' }}"><a href="{{ route('kas') }}">Kas</a></li>
                            <li class="{{ request()->routeIs('kategori-aset*') ? 'active' : '' }}"><a href="{{ route('kategori-aset') }}">Kategori Aset</a></li>
                            <li class="{{ request()->routeIs('pelanggan*') ? 'active' : '' }}"><a href="{{ route('pelanggan') }}">Pelanggan</a></li>
                            <li class="{{ request()->routeIs('supplier*') ? 'active' : '' }}"><a href="{{ route('supplier') }}">Supplier</a></li>
                            <li class="{{ request()->routeIs('vendor*') ? 'active' : '' }}"><a href="{{ route('vendor') }}">Vendor</a></li>
                        </ul>
                    </div>
                </li>

                {{-- Menu Transaksi --}}
                @php
                    $transaksiRoutes = [
                        'saldoawal*',
                        'perolehanaset*', 'inventaris*', 'depresiasiaset*', 'pelunasanaset*', 'pelepasanaset*',
                        'pembeliantunai*', 'pemesanan', 'pemesanan.*', 'penerimaan*', 'pelunasanpembelian*',
                        'produksi*', 'pembayaranupah*',
                        'penjualantunai*', 'pemesananpenjualan*', 'pengiriman*', 'pelunasankredit*',
                        'pengeluaranbiaya*', 'persediaan*',
                    ];
                    $isTransaksi = request()->routeIs($transaksiRoutes);
                @endphp
                <li class="{{ $isTransaksi ? 'menuitem-active' : '' }}">
                    <a href="#transaksi" data-bs-toggle="collapse" aria-expanded="{{ $isTransaksi ? 'true' : 'false' }}">
                        <i class="mdi mdi-swap-horizontal"></i>
                        <span> Transaksi</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse {{ $isTransaksi ? 'show' : '' }}" id="transaksi">
                        <ul class="nav-second-level">
                            <li class="menu-title">Saldo</li>
                            <li class="{{ request()->routeIs('saldoawal*') ? 'active' : '' }}"><a href="{{ route('saldoawal') }}">Saldo Awal Akun</a></li>

                            <li class="menu-title">Manajemen Aset</li>
                            <li class="{{ request()->routeIs('perolehanaset*') ? 'active' : '' }}"><a href="{{ route('perolehanaset') }}">Perolehan Aset</a></li>
                            <li class="{{ request()->routeIs('inventaris*') ? 'active' : '' }}"><a href="{{ route('inventaris') }}">Inventaris Aset</a></li>
                            <li class="{{ request()->routeIs('depresiasiaset*') ? 'active' : '' }}"><a href="{{ route('depresiasiaset') }}">Depresiasi Aset</a></li>
                            <li class="{{ request()->routeIs('pelunasanaset*') ? 'active' : '' }}"><a href="{{ route('pelunasanaset') }}">Pelunasan Aset</a></li>
                            <li class="{{ request()->routeIs('pelepasanaset*') ? 'active' : '' }}"><a href="{{ route('pelepasanaset') }}">Pelepasan Aset</a></li>

                            <li class="menu-title">Pembelian Langsung</li>
                            <li class="{{ request()->routeIs('pembeliantunai*') ? 'active' : '' }}"><a href="{{ route('pembeliantunai') }}">Pembelian Tunai</a></li>

                            <li class="menu-title">Pembelian Tidak Langsung</li>
                            <li class="{{ request()->routeIs('pemesanan') || request()->routeIs('pemesanan.*') ? 'active' : '' }}"><a href="{{ route('pemesanan') }}">Pemesanan Bahan</a></li>
                            <li class="{{ request()->routeIs('penerimaan*') ? 'active' : '' }}"><a href="{{ route('penerimaan') }}">Penerimaan Bahan</a></li>
                            <li class="{{ request()->routeIs('pelunasanpembelian*') ? 'active' : '' }}"><a href="{{ route('pelunasanpembelian.index') }}">Pelunasan</a></li>

                            <li class="menu-title">Produksi</li>
                            <li class="{{ request()->routeIs('produksi*') ? 'active' : '' }}"><a href="{{ route('produksi') }}">Produksi Bahan</a></li>
                            <li class="{{ request()->routeIs('pembayaranupah*') ? 'active' : '' }}"><a href="{{ route('pembayaranupah') }}">Pembayaran Upah</a></li>

                            <li class="menu-title">Penjualan Langsung</li>
                            <li class="{{ request()->routeIs('penjualantunai*') ? 'active' : '' }}"><a href="{{ route('penjualantunai') }}">Penjualan Tunai</a></li>

                            <li class="menu-title">Penjualan Tidak Langsung</li>
                            <li class="{{ request()->routeIs('pemesananpenjualan*') ? 'active' : '' }}"><a href="{{ route('pemesananpenjualan') }}">Pemesanan Barang</a></li>
                            <li class="{{ request()->routeIs('pengiriman*') ? 'active' : '' }}"><a href="{{ route('pengiriman') }}">Pengiriman Barang</a></li>
                            <li class="{{ request()->routeIs('pelunasankredit*') ? 'active' : '' }}"><a href="{{ route('pelunasankredit') }}">Pelunasan</a></li>

                            <li class="menu-title">Biaya Lain-lain</li>
                            <li class="{{ request()->routeIs('pengeluaranbiaya*') ? 'active' : '' }}"><a href="{{ route('pengeluaranbiaya') }}">Pengeluaran Biaya</a></li>

                            <li class="menu-title">Persediaan</li>
                            <li class="{{ request()->routeIs('persediaan*') ? 'active' : '' }}"><a href="{{ route('persediaan') }}">Persediaan Bahan dan Barang</a></li>
                        </ul>
                    </div>
                </li>

                {{-- Menu Laporan --}}
                @php
                    $laporanRoutes = [
                        'laporanpembelian*', 'laporanpenjualan*', 'laporanproduksi*', 'laporanpenyusutan*',
                        'laporanjoborder*', 'jurnal*', 'penutup*', 'ledger*', 'labarugi*', 'neraca*',
                        'laporancashflow*', 'neracasaldo*', 'perubahanmodal*',
                    ];
                    $isLaporan = request()->routeIs($laporanRoutes);
                @endphp
                <li class="{{ $isLaporan ? 'menuitem-active' : '' }}">
                    <a href="#laporan" data-bs-toggle="collapse" aria-expanded="{{ $isLaporan ? 'true' : 'false' }}">
                        <i class="mdi mdi-file-chart-outline"></i>
                        <span> Laporan </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse {{ $isLaporan ? 'show' : '' }}" id="laporan">
                        <ul class="nav-second-level">
                            <li class="{{ request()->routeIs('laporanpembelian*') ? 'active' : '' }}"><a href="{{ route('laporanpembelian') }}">Laporan Pembelian</a></li>
                            <li class="{{ request()->routeIs('laporanpenjualan*') ? 'active' : '' }}"><a href="{{ route('laporanpenjualan') }}">Laporan Penjualan</a></li>
                            <li class="{{ request()->routeIs('laporanproduksi*') ? 'active' : '' }}"><a href="{{ route('laporanproduksi') }}">Laporan Produksi</a></li>
                            <li class="{{ request()->routeIs('laporanpenyusutan*') ? 'active' : '' }}"><a href="{{ route('laporanpenyusutan') }}">Laporan Penyusutan</a></li>
                            <li class="{{ request()->routeIs('laporanjoborder*') ? 'active' : '' }}"><a href="{{ route('laporanjoborder') }}">Job Order Cost Sheet</a></li>
                            <li class="{{ request()->routeIs('jurnal*') ? 'active' : '' }}"><a href="{{ route('jurnal') }}">Jurnal</a></li>
                            <li class="{{ request()->routeIs('penutup*') ? 'active' : '' }}"><a href="{{ route('penutup') }}">Jurnal Penutup</a></li>
                            <li class="{{ request()->routeIs('ledger*') ? 'active' : '' }}"><a href="{{ route('ledger') }}">Buku Besar</a></li>
                            <li class="{{ request()->routeIs('labarugi*') ? 'active' : '' }}"><a href="{{ route('labarugi') }}">Laba / Rugi</a></li>
                            <li class="{{ request()->routeIs('neraca') || request()->routeIs('neraca.*') ? 'active' : '' }}"><a href="{{ route('neraca') }}">Neraca</a></li>
                            <li class="{{ request()->routeIs('laporancashflow*') ? 'active' : '' }}"><a href="{{ route('laporancashflow') }}">Laporan Arus Kas</a></li>
                            <li class="{{ request()->routeIs('neracasaldo*') ? 'active' : '' }}"><a href="{{ route('neracasaldo') }}">Neraca Saldo</a></li>
                            <li class="{{ request()->routeIs('perubahanmodal*') ? 'active' : '' }}"><a href="{{ route('perubahanmodal') }}">Perubahan Modal</a></li>
                        </ul>
                    </div>
                </li>

            </ul>
        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>
