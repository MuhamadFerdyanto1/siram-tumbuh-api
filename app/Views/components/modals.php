<!-- MODAL JADWAL -->
<div id="modal-jadwal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 480px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-calendar-plus-fill text-primary"></i> Buat Jadwal Baru</h5>
            <button type="button" onclick="document.getElementById('btn-batal-jadwal').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <div>
                <label for="in-jadwal-tanggal" class="form-label small fw-bold">Tanggal Pelaksanaan</label>
                <input type="date" id="in-jadwal-tanggal" class="form-control">
            </div>
            <div>
                <label for="in-jadwal-proyek" class="form-label small fw-bold">Pilih Proyek (Lokasi)</label>
                <select id="in-jadwal-proyek" class="form-select"></select>
            </div>
            <div>
                <label for="in-jadwal-tugas" class="form-label small fw-bold">Tugas / Pekerjaan Utama</label>
                <input type="text" id="in-jadwal-tugas" class="form-control" placeholder="Contoh: Pengiriman material dan perataan tanah">
            </div>
            <div>
                <label for="in-jadwal-tim" class="form-label small fw-bold">Penugasan Tim</label>
                <select id="in-jadwal-tim" class="form-select">
                    <option value="Tim Mandor A">Tim Mandor A</option>
                    <option value="Tim Mandor B">Tim Mandor B</option>
                    <option value="Tim Perawatan">Tim Perawatan</option>
                    <option value="Driver / Gudang">Driver / Gudang</option>
                </select>
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-jadwal" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-jadwal" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL LAPORAN HARIAN DENGAN INPUT BHP -->
<div id="modal-laporan" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 540px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-clipboard-check text-primary"></i> Form Laporan Lapangan</h5>
            <button type="button" onclick="document.getElementById('btn-batal-laporan').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <div>
                <label for="in-laporan-proyek" class="form-label small fw-bold">Pilih Proyek</label>
                <select id="in-laporan-proyek" class="form-select"></select>
            </div>
            <div class="row g-3">
                <div class="col-6">
                    <label for="in-laporan-progress" class="form-label small fw-bold">Progres Hari Ini (%)</label>
                    <input type="number" id="in-laporan-progress" class="form-control" placeholder="0-100">
                </div>
                <div class="col-6">
                    <label for="in-laporan-pekerja" class="form-label small fw-bold">Tenaga Kerja (Orang)</label>
                    <input type="number" id="in-laporan-pekerja" class="form-control" placeholder="Jml Tukang">
                </div>
            </div>
            <div class="pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-bold mb-0">Material Digunakan (BHP)</label>
                    <button type="button" id="btn-tambah-bhp" class="btn btn-sm btn-light-primary fw-bold">+ Item</button>
                </div>
                <div id="bhp-list-container" class="space-y-2 mb-2 max-h-32 overflow-y-auto custom-scroll pr-1"></div>
            </div>
            <div>
                <label for="in-laporan-foto" class="form-label small fw-bold">Bukti Foto / URL (Wajib)</label>
                <input type="url" id="in-laporan-foto" class="form-control" placeholder="https://link-foto-lapangan.com/foto.jpg">
            </div>
            <div>
                <label for="in-laporan-catatan" class="form-label small fw-bold">Catatan Kendala</label>
                <textarea id="in-laporan-catatan" rows="2" class="form-control" placeholder="Catatan hasil kerja..."></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-laporan" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-laporan" class="btn btn-primary">Kirim Approval</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL REGISTER KLIEN -->
<div id="modal-klien" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 480px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-person-plus-fill text-primary"></i> Register Klien</h5>
            <button type="button" onclick="document.getElementById('btn-batal-klien').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <div>
                <label for="in-klien-nama" class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text" id="in-klien-nama" class="form-control" placeholder="Contoh: Budi Santoso">
            </div>
            <div>
                <label for="in-klien-email" class="form-label small fw-bold">Email</label>
                <input type="email" id="in-klien-email" class="form-control" placeholder="klien@email.com">
            </div>
            <div>
                <label for="in-klien-wa" class="form-label small fw-bold">No. WhatsApp</label>
                <input type="text" id="in-klien-wa" class="form-control" placeholder="0812...">
            </div>
            <div>
                <label for="in-klien-alamat" class="form-label small fw-bold">Alamat</label>
                <textarea id="in-klien-alamat" rows="2" class="form-control"></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-klien" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-klien" class="btn btn-primary">Simpan Data</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL REGISTER PEKERJA -->
<div id="modal-pekerja" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 480px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-people-fill text-primary"></i> Register Pekerja</h5>
            <button type="button" onclick="document.getElementById('btn-batal-pekerja').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <div>
                <label for="in-pekerja-nama" class="form-label small fw-bold">Nama Pekerja</label>
                <input type="text" id="in-pekerja-nama" class="form-control" placeholder="Nama pekerja...">
            </div>
            <div>
                <label for="in-pekerja-email" class="form-label small fw-bold">Email (Untuk Login)</label>
                <input type="email" id="in-pekerja-email" class="form-control" placeholder="pekerja@mitrarizki.com">
            </div>
            <div>
                <label for="in-pekerja-password" class="form-label small fw-bold">Password (Untuk Login)</label>
                <input type="text" id="in-pekerja-password" class="form-control" placeholder="Minimal 6 karakter...">
            </div>
            <div>
                <label for="in-pekerja-posisi" class="form-label small fw-bold">Keahlian / Posisi</label>
                <input type="text" id="in-pekerja-posisi" class="form-control" placeholder="Contoh: Mandor, Tukang Taman...">
            </div>
            <div>
                <label for="in-pekerja-hp" class="form-label small fw-bold">No. HP / WA</label>
                <input type="text" id="in-pekerja-hp" class="form-control" placeholder="0812...">
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-pekerja" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-pekerja" class="btn btn-primary">Simpan Data</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PROYEK BARU -->
<div id="modal-form" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 480px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-briefcase-fill text-primary"></i> Proyek Baru</h5>
            <button type="button" onclick="document.getElementById('btn-batal-modal').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <div class="p-3 rounded-3 bg-light-primary">
                <label for="input-klien-id" class="form-label small fw-bold text-primary">Pilih Klien</label>
                <select id="input-klien-id" class="form-select"></select>
            </div>
            <div>
                <label for="input-alamat-proyek" class="form-label small fw-bold">Alamat Proyek (Opsional)</label>
                <textarea id="input-alamat-proyek" rows="2" class="form-control"></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-modal" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-modal" class="btn btn-primary">Buat Proyek</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL STOK -->
<div id="modal-stok" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 480px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-box-seam text-primary"></i> Register Inventaris</h5>
            <button type="button" onclick="document.getElementById('btn-batal-stok').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <div>
                <label for="in-stok-nama" class="form-label small fw-bold">Nama Barang / Alat</label>
                <input type="text" id="in-stok-nama" class="form-control" placeholder="Contoh: Cangkul, Mesin Rumput...">
            </div>
            <div class="row g-3">
                <div class="col-6">
                    <label for="in-stok-jumlah" class="form-label small fw-bold">Total Jumlah (Aset)</label>
                    <input type="number" id="in-stok-jumlah" class="form-control" placeholder="0">
                </div>
                <div class="col-6">
                    <label for="in-stok-kondisi" class="form-label small fw-bold">Kondisi Umum</label>
                    <select id="in-stok-kondisi" class="form-select">
                        <option>Bagus</option>
                        <option>Rusak Ringan</option>
                        <option>Rusak Berat</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-stok" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-stok" class="btn btn-primary">Simpan Inventaris</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KATALOG MATERIAL -->
<div id="modal-katalog" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 520px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-tags-fill text-primary"></i> Katalog Material</h5>
            <button type="button" onclick="document.getElementById('btn-batal-katalog').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <input type="hidden" id="in-katalog-id">
            <div>
                <label for="in-katalog-nama" class="form-label small fw-bold">Nama Material</label>
                <input type="text" id="in-katalog-nama" class="form-control" placeholder="Nama Material...">
            </div>
            <div>
                <label for="in-katalog-kategori" class="form-label small fw-bold">Kategori</label>
                <select id="in-katalog-kategori" class="form-select">
                    <option>Tanaman &amp; Rumput</option>
                    <option>Material (Hardscape)</option>
                    <option>Jasa &amp; Operasional</option>
                    <option>Lainnya</option>
                </select>
            </div>
            <div>
                <label for="in-katalog-sub-kategori" class="form-label small fw-bold">Sub Kategori / Varian / Spesifikasi</label>
                <input type="text" id="in-katalog-sub-kategori" class="form-control" placeholder="Contoh: Kecil, Besar, Tinggi 1m (Opsional)...">
            </div>
            <div class="row g-3">
                <div class="col-6">
                    <label for="in-katalog-satuan" class="form-label small fw-bold">Satuan</label>
                    <input type="text" id="in-katalog-satuan" class="form-control" placeholder="m2, pcs, dll">
                </div>
                <div class="col-6">
                    <label for="in-katalog-harga" class="form-label small fw-bold">Harga (Rp)</label>
                    <input type="number" id="in-katalog-harga" class="form-control" placeholder="0">
                </div>
            </div>
            <div class="row g-2">
                <div class="col-4">
                    <label for="in-katalog-cahaya" class="form-label small fw-bold">Cahaya</label>
                    <select id="in-katalog-cahaya" class="form-select form-select-sm">
                        <option value="Semua">Semua</option>
                        <option value="Panas Terik">Panas Terik</option>
                        <option value="Teduh">Teduh</option>
                    </select>
                </div>
                <div class="col-4">
                    <label for="in-katalog-lokasi" class="form-label small fw-bold">Lokasi</label>
                    <select id="in-katalog-lokasi" class="form-select form-select-sm">
                        <option value="Semua">Semua</option>
                        <option value="Indoor">Indoor</option>
                        <option value="Outdoor">Outdoor</option>
                    </select>
                </div>
                <div class="col-4">
                    <label for="in-katalog-perawatan" class="form-label small fw-bold">Perawatan</label>
                    <select id="in-katalog-perawatan" class="form-select form-select-sm">
                        <option value="Semua">Semua</option>
                        <option value="Jarang">Jarang</option>
                        <option value="Sering">Sering</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-katalog" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-katalog" class="btn btn-primary">Simpan Katalog</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PAKET LAYANAN -->
<div id="modal-paket" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 560px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-bag-check-fill text-primary"></i> Form Paket Layanan</h5>
            <button type="button" onclick="document.getElementById('btn-batal-paket').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <input type="hidden" id="in-paket-id">
            <div>
                <label for="in-paket-nama" class="form-label small fw-bold">Nama Paket</label>
                <input type="text" id="in-paket-nama" class="form-control" placeholder="Contoh: Paket Taman Minimalis">
            </div>
            <div class="row g-3">
                <div class="col-md-7">
                    <label for="in-paket-kategori" class="form-label small fw-bold">Kategori Layanan Mitra Rizki</label>
                    <select id="in-paket-kategori" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Pembuatan & Perawatan Taman">Pembuatan &amp; Perawatan Taman</option>
                        <option value="Vertical Garden">Vertical Garden</option>
                        <option value="Pembuatan Kolam">Pembuatan Kolam</option>
                        <option value="Penataan & Rental Tanaman">Penataan &amp; Rental Tanaman</option>
                        <option value="Tanaman Hias & Bibit Buah">Tanaman Hias &amp; Bibit Buah</option>
                        <option value="Dekorasi Panggung & Event">Dekorasi Panggung &amp; Event</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="in-paket-harga" class="form-label small fw-bold">Harga (Rp)</label>
                    <input type="number" id="in-paket-harga" class="form-control" placeholder="5000000">
                </div>
            </div>
            <div>
                <label for="in-paket-gambar" class="form-label small fw-bold">URL Gambar / Upload File</label>
                <div class="input-group">
                    <input type="text" id="in-paket-gambar" class="form-control" placeholder="https://link-gambar.com/foto.jpg">
                    <label class="btn btn-light-primary mb-0 d-inline-flex align-items-center gap-1" style="cursor: pointer;">
                        <i class="bi bi-upload"></i> Upload
                        <input type="file" class="hidden" accept="image/*,video/*" onchange="uploadMedia(this, 'in-paket-gambar')">
                    </label>
                </div>
            </div>
            <div>
                <label for="in-paket-deskripsi" class="form-label small fw-bold">Deskripsi Layanan</label>
                <textarea id="in-paket-deskripsi" rows="2" class="form-control" placeholder="Deskripsi lengkap paket layanan ini..."></textarea>
            </div>
            <div class="pt-3 border-top">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <label class="form-label small fw-bold mb-0">Rincian RAB (Item Include)</label>
                    <div class="d-flex align-items-center gap-2">
                        <select id="select-katalog-paket" class="form-select form-select-sm" style="width: 150px;"><option value="">+ Dari Katalog</option></select>
                        <button type="button" id="btn-tambah-item-paket" class="btn btn-sm btn-light-secondary fw-bold">+ Manual</button>
                    </div>
                </div>
                <div id="item-paket-container" class="space-y-2 max-h-40 overflow-y-auto custom-scroll pr-1"></div>
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-paket" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-paket" class="btn btn-primary">Simpan Paket</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TESTIMONI -->
<div id="modal-testimoni" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 520px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-camera-reels text-primary"></i> Form Portofolio IG / TikTok</h5>
            <button type="button" onclick="document.getElementById('btn-batal-testimoni').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <input type="hidden" id="in-testimoni-id">
            <div>
                <label for="in-testimoni-judul" class="form-label small fw-bold">Judul (Opsional)</label>
                <input type="text" id="in-testimoni-judul" class="form-control" placeholder="Contoh: Pemasangan Taman Bpk. Andi">
            </div>
            <div>
                <label for="in-testimoni-url" class="form-label small fw-bold">URL Postingan Instagram / Video TikTok</label>
                <input type="url" id="in-testimoni-url" class="form-control" placeholder="https://www.instagram.com/reel/... atau https://www.tiktok.com/@mitrarizki/video/...">
                <small class="text-muted">Untuk tautan TikTok, thumbnail &amp; judul bisa terisi otomatis bila dikosongkan.</small>
            </div>
            <div>
                <label for="in-testimoni-thumbnail" class="form-label small fw-bold">Thumbnail / Gambar (Opsional)</label>
                <div class="input-group">
                    <input type="text" id="in-testimoni-thumbnail" class="form-control" placeholder="https://link-gambar.com/foto.jpg">
                    <label class="btn btn-light-primary mb-0 d-inline-flex align-items-center gap-1" style="cursor: pointer;">
                        <i class="bi bi-upload"></i> Upload
                        <input type="file" class="hidden" accept="image/*,video/*" onchange="uploadMedia(this, 'in-testimoni-thumbnail')">
                    </label>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-testimoni" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-testimoni" class="btn btn-primary">Simpan Portofolio</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL BANNER PROMO -->
<div id="modal-promo" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 560px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-megaphone-fill text-primary"></i> Form Banner Promo</h5>
            <button type="button" onclick="document.getElementById('btn-batal-promo').click()" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <input type="hidden" id="in-promo-id">
            <div>
                <label for="in-promo-judul" class="form-label small fw-bold">Judul Banner</label>
                <input type="text" id="in-promo-judul" class="form-control" placeholder="Contoh: Promo Lebaran 50%">
            </div>
            <div>
                <label for="in-promo-gambar" class="form-label small fw-bold">URL Gambar Banner</label>
                <div class="input-group">
                    <input type="text" id="in-promo-gambar" class="form-control" placeholder="https://link-gambar.com/banner.jpg">
                    <label class="btn btn-light-primary mb-0 d-inline-flex align-items-center gap-1" style="cursor: pointer;">
                        <i class="bi bi-upload"></i> Upload
                        <input type="file" class="hidden" accept="image/*" onchange="uploadMedia(this, 'in-promo-gambar')">
                    </label>
                </div>
                <small class="text-muted">Rekomendasi ukuran: 800x300px (rasio 2.7:1)</small>
            </div>
            <div>
                <label for="in-promo-deskripsi" class="form-label small fw-bold">Deskripsi Singkat (Opsional)</label>
                <input type="text" id="in-promo-deskripsi" class="form-control" placeholder="Contoh: Dapatkan diskon taman hingga 50% untuk pemesanan bulan ini">
            </div>
            <div>
                <label for="in-promo-content" class="form-label small fw-bold">Isi Konten Detail (Opsional)</label>
                <textarea id="in-promo-content" rows="3" class="form-control" placeholder="Tulis detail promo, syarat &amp; ketentuan..."></textarea>
            </div>
            <div class="row g-3">
                <div class="col-6">
                    <label for="in-promo-cta-label" class="form-label small fw-bold">Teks Tombol CTA</label>
                    <input type="text" id="in-promo-cta-label" class="form-control" placeholder="Contoh: Hubungi Kami">
                </div>
                <div class="col-6">
                    <label for="in-promo-cta-url" class="form-label small fw-bold">URL Tombol CTA</label>
                    <input type="text" id="in-promo-cta-url" class="form-control" placeholder="https://wa.me/...">
                </div>
            </div>
            <div>
                <label for="in-promo-order" class="form-label small fw-bold">Urutan Tampil (Angka Kecil = Tampil Pertama)</label>
                <input type="number" id="in-promo-order" class="form-control" placeholder="0" min="0">
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" id="btn-batal-promo" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-promo" class="btn btn-primary">Simpan Banner</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PINJAM ALAT -->
<div id="modal-pinjam-alat" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex justify-center items-center hidden p-4 overflow-y-auto">
    <div class="card mb-0 w-100 shadow-lg my-auto" style="max-width: 440px;">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="bi bi-tools text-primary"></i> Pinjam Alat Proyek</h5>
            <button type="button" onclick="document.getElementById('modal-pinjam-alat').classList.add('hidden')" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="card-body pt-4 space-y-3">
            <div>
                <label for="in-pinjam-alat-id" class="form-label small fw-bold">Pilih Alat / Barang</label>
                <select id="in-pinjam-alat-id" class="form-select">
                    <option value="">Sedang memuat...</option>
                </select>
            </div>
            <div>
                <label for="in-pinjam-alat-qty" class="form-label small fw-bold">Jumlah Pinjam</label>
                <input type="number" id="in-pinjam-alat-qty" class="form-control" placeholder="1" min="1">
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" onclick="document.getElementById('modal-pinjam-alat').classList.add('hidden')" class="btn btn-light-secondary">Batal</button>
                <button type="button" id="btn-simpan-pinjam-alat" onclick="window.simpanPinjamAlat()" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
