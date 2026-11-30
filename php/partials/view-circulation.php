                <!-- ==================== TAB 1: SIRKULASI ==================== -->
                <section id="view-circulation" class="view-section">
                    <div class="page-head">
                        <div>
                            <h1 class="page-title">Sirkulasi Peminjaman &amp; Pengembalian</h1>
                        </div>
                    </div>

                    <div class="ledger-ribbon" aria-label="Ringkasan Sirkulasi">
                        <div class="ledger-cell">
                            <div class="ledger-label">Katalog &amp; Eksemplar</div>
                            <div class="ledger-value mono" id="stat-total-eksemplar">0</div>
                            <div class="ledger-sub" id="stat-total-judul">0 judul • 0 tersedia</div>
                            <progress class="stock-progress" id="stat-stock-progress" max="100" value="0" aria-label="Rasio ketersediaan eksemplar"></progress>
                        </div>
                        <div class="ledger-cell">
                            <div class="ledger-label">Eksemplar Dipinjam</div>
                            <div class="ledger-value mono" id="stat-dipinjam-eksemplar">0</div>
                            <div class="ledger-sub">Sedang dipinjam anggota</div>
                        </div>
                        <div class="ledger-cell">
                            <div class="ledger-label">Peminjaman Aktif / Telat</div>
                            <div class="ledger-value mono" id="stat-peminjaman-aktif">0</div>
                            <div class="ledger-sub is-danger" id="stat-peminjaman-telat">0 melewati jatuh tempo</div>
                        </div>
                        <div class="ledger-cell">
                            <div class="ledger-label">Denda Belum Lunas</div>
                            <div class="ledger-value mono is-danger" id="stat-denda-belum">0</div>
                            <div class="ledger-sub" id="stat-denda-nominal">Total Rp 0</div>
                        </div>
                    </div>

                    <!-- Proteksi Mode Tamu untuk PII Sirkulasi -->
                    <div id="circ-guest-lock" class="restricted-state hidden">
                        <div class="restricted-head">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            <h2 class="restricted-title">Riwayat Peminjaman Dilindungi</h2>
                        </div>
                        <p class="restricted-desc">Daftar peminjaman memuat identitas siswa dan guru. Masuk sebagai Staf untuk memproses sirkulasi atau sebagai Anggota untuk memantau pinjaman pribadi.</p>
                        <button type="button" class="btn btn-primary" data-action="open-login">Login Staf / Anggota</button>
                    </div>

                    <!-- Panel Form Transaksi (Hanya muncul untuk Staf yang Login) -->
                    <div id="staff-circulation-forms" class="hidden u-mb-lg">
                        <div class="card">
                            <div class="card-title">
                                <h2 class="card-heading">Catat Peminjaman Baru</h2>
                                <span class="badge badge-blue mono" id="next-loan-id-badge">PJ---</span>
                            </div>
                            <form id="form-new-loan">
                                <div class="form-grid-2">
                                    <div class="field-group">
                                        <label class="field-label" for="loan-id-input">ID Peminjaman</label>
                                        <input type="text" id="loan-id-input" class="input mono" required maxlength="10" />
                                    </div>
                                    <div class="field-group">
                                        <label class="field-label" for="loan-member-select">Anggota Peminjam</label>
                                        <select id="loan-member-select" class="select" required></select>
                                    </div>
                                </div>
                                <div class="form-grid-2">
                                    <div class="field-group">
                                        <label class="field-label" for="loan-tgl-pinjam">Tanggal Pinjam</label>
                                        <input type="date" id="loan-tgl-pinjam" class="input mono" required />
                                    </div>
                                    <div class="field-group">
                                        <label class="field-label" for="loan-tgl-tempo">Tanggal Jatuh Tempo</label>
                                        <input type="date" id="loan-tgl-tempo" class="input mono" required />
                                    </div>
                                </div>
                                <div class="field-group">
                                    <div class="field-label-row">
                                        <label class="field-label" for="loan-copy-search">Pilih eksemplar tersedia</label>
                                        <span class="field-meta mono" id="loan-copy-meta"></span>
                                    </div>
                                    <input type="search" id="loan-copy-search" class="input" placeholder="Cari judul buku, ID buku, atau ISBN..." autocomplete="off" />
                                    <div id="loan-available-copies-list" class="copy-checklist"></div>
                                </div>
                                <button type="submit" class="btn btn-primary u-full">Simpan Transaksi Peminjaman</button>
                            </form>
                        </div>
                    </div>

                    <div id="circ-toolbar" class="toolbar hidden">
                        <div class="toolbar-left">
                            <div class="segmented-control" role="tablist" aria-label="Sub-tab Sirkulasi">
                                <button type="button" class="segmented-btn active" data-circ-subtab="LOANS">Daftar Peminjaman</button>
                                <button type="button" class="segmented-btn" data-circ-subtab="RETURNS">Riwayat Pengembalian</button>
                            </div>
                            <div id="circ-loan-filter-group" class="segmented-control">
                                <button type="button" class="segmented-btn active" data-loan-filter="AKTIF">Aktif / Terlambat</button>
                                <button type="button" class="segmented-btn" data-loan-filter="Selesai">Selesai</button>
                                <button type="button" class="segmented-btn" data-loan-filter="ALL">Semua</button>
                            </div>
                            <div class="search-input-wrap">
                                <input type="text" id="circ-search-input" class="input" placeholder="Cari ID pinjam atau nama anggota" aria-label="Cari peminjaman atau pengembalian" />
                            </div>
                        </div>
                        <span class="mono toolbar-meta" id="circ-loans-count"></span>
                    </div>

                    <!-- Sub-tab Daftar Peminjaman -->
                    <div id="circ-loans-wrap" class="hidden">
                        <div class="sheet">
                            <div class="table-wrap">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>ID Pinjam</th>
                                            <th>Peminjam</th>
                                            <th>Tgl Pinjam</th>
                                            <th>Jatuh Tempo</th>
                                            <th>Petugas</th>
                                            <th>Status</th>
                                            <th class="act-col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="circ-loans-tbody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Sub-tab Riwayat Pengembalian -->
                    <div id="circ-returns-wrap" class="hidden">
                        <div class="sheet">
                            <div class="table-wrap">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>ID Kembali</th>
                                            <th>ID Pinjam &amp; Anggota</th>
                                            <th>Tgl Kembali</th>
                                            <th class="num-col">Terlambat</th>
                                            <th>Detail Eksemplar Buku</th>
                                            <th>Sanksi / Denda</th>
                                        </tr>
                                    </thead>
                                    <tbody id="circ-returns-tbody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
