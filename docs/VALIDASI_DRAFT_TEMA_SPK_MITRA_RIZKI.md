# Validasi Data Tema SPK oleh Mitra Rizki

## Status dan hasil peninjauan Mitra Rizki

- **Tanggal Validasi & Kesepakatan:** 18 Mei 2026
- **Peran Pihak yang Menyepakati:** Pemilik Usaha Mitra Rizki
- **Cakupan yang Ditinjau:** Bobot kriteria SAW (C1 25%, C2 30%, C3 0% sebagai filter anggaran, C4 20%, dan C5 25%), profil tema, resep material per m², harga katalog, serta hasil rekomendasi sistem.
- **Status Hasil Peninjauan:** Seluruh komponen tersebut **telah ditinjau ulang dan pihak Mitra Rizki telah menyatakan setuju** pada 18 Mei 2026.

Seeder `SpkEstimateDraftSeeder` menyelaraskan deskripsi dan resep enam alternatif (`result_a` sampai `result_f`) dengan katalog harga aplikasi. Estimasi RAB yang dihasilkan tetap berfungsi sebagai estimasi perencanaan awal yang dapat menyesuaikan kondisi aktual tapak saat survei lapangan.

Bobot SAW tetap C1 25%, C2 30%, C4 20%, dan C5 25%. C3 tetap menjadi filter anggaran, bukan kriteria berbobot. Seeder ini tidak mengubah bobot, profil tema, aturan orientasi, maupun konfigurasi endpoint.

## Usulan komposisi per meter persegi

| Alternatif | Usulan resep awal | Hal yang perlu dikonfirmasi |
| --- | --- | --- |
| A1 Taman Kering & Penataan Indoor | Batu Koral Putih 1,5 karung; Kaktus Mini 2 pot; Sansevieria 1 pot; Bromelia 1 pot; Pot Terakota 3 pcs; Jasa Pembuatan Taman 1 m² | Apakah area indoor memiliki cahaya cukup untuk jenis kaktus yang dijual? Berapa cakupan satu karung koral dan apakah pot sudah termasuk? |
| A2 Taman Tropis Teduh | Monstera 0,25 pohon; Pakis Haji 0,10 pohon; Calathea 1,5 pot; Philodendron 1,5 pot; Tanah Merah Subur 0,10 m³; Pupuk Kompos 0,25 karung; Jasa Pembuatan Taman 1 m² | Apakah kepadatan dan ukuran tanaman sesuai praktik Mitra? Apakah lapisan media 10 cm memadai, dan apakah media perlu dikurangi/ditambah menurut kondisi lahan? |
| A3 Taman Kering & Landscape Outdoor | Batu Koral Hitam 1,5 karung; Agave 0,15 pohon; Bromelia 1 pot; Stepping Stone 0,50 pcs; Kamboja Fosil 0,05 pohon; Jasa Pembuatan Taman 1 m² | Apakah kebutuhan koral, jarak tanam Agave/Kamboja, dan jumlah pijakan sesuai ukuran produk serta pola desain Mitra? |
| A4 Taman Landscape Hijau & Kebun Bibit Buah | Rumput Gajah Mini 1 m²; Pucuk Merah 0,50 polybag; Mangga Harumanis 0,05 bibit; Jambu Kristal 0,10 bibit; Jeruk Sambal/Pontianak 0,10 bibit; Tanah Merah Subur 0,10 m³; Pupuk NPK 0,05 kg; Jasa Pembuatan Taman 1 m² | Apakah kepadatan pohon buah realistis setelah memperhitungkan jarak tumbuh, akses perawatan, dan ukuran halaman? Perlu ditentukan apakah semua jenis buah dipakai sekaligus atau dipilih sebagai opsi. |
| A5 Vertical Garden | Karpet Geotextile 1 m²; Modul Frame 1 m²; Philodendron 4 pot; Calathea 3 pot; Bromelia 3 pot; Jasa Instalasi 1 m² | Komposisi belum memasukkan sistem irigasi, penampungan/drainase, dan pemeriksaan kekuatan dinding. Mohon Mitra menentukan komponen, kapasitas, serta biayanya sebelum estimasi dianggap layak. |
| A6 Taman Landscape & Kolam Variasi | Batu Alam Andesit 0,40 m²; Batu Kali Belah 0,20 m³; Pompa Kolam 0,20 unit; Sistem Filter Kolam 0,20 set; Lampu Sorot Waterproof 0,25 pcs; Kamboja Fosil 0,05 pohon; Jasa Pembuatan Kolam 1 m² | Jumlah pompa dan filter tidak seharusnya ditentukan dari luas taman saja. Konfirmasi volume/kedalaman kolam, debit pompa, jumlah filter/lampu, lapisan konstruksi, dan apakah jasa dihitung per m² atau per proyek. |

Angka pecahan pada tanaman atau barang satuan merupakan **rasio rancangan per m²** yang digunakan sistem untuk menskalakan luas. Angka itu bukan instruksi pembelian pecahan barang. Mitra perlu memberi aturan pembulatan atau jumlah minimum proyek, terutama untuk bibit, pot, lampu, pompa, dan filter. Kode saat ini masih menghitung subtotal dengan mengalikan `qty_per_m2 × luas`; untuk item per proyek, hasil tersebut harus dikonfirmasi dan mungkin memerlukan aturan satuan tersendiri.

## Dasar usulan dan sumber

- Nama item dan harga awal diambil dari katalog aplikasi (`CatalogSeeder.php`), bukan dari nota pembelian atau penawaran terbaru Mitra. Karena itu harga harus dianggap estimasi internal sampai ada konfirmasi.
- Kaktus dan sukulen umumnya membutuhkan cahaya memadai dan media berdrainase baik. Karena spesies “Kaktus Mini” belum ditentukan, kecocokan lokasi indoor harus diperiksa untuk jenis yang benar-benar dijual. [University of Minnesota Extension, Cacti and Succulents](https://extension.umn.edu/garden-and-home/yard-and-garden/gardening-in-minnesota/cacti-and-succulents)
- Calathea dan Philodendron cocok dipertimbangkan untuk kondisi cahaya tidak langsung/teduh terang, tetapi kebutuhan akhirnya bergantung pada spesies dan lokasi. [NC State Extension, Peacock Calathea](https://plants.ces.ncsu.edu/plants/goeppertia-makoyana/common-name/peacock-calathea/), [NC State Extension, Philodendron](https://plants.ces.ncsu.edu/plants/philodendron/)
- Agave memerlukan cahaya matahari penuh dan media sangat berdrainase baik; hal ini mendukung penempatannya pada alternatif outdoor kering. [NC State Extension, Agave](https://plants.ces.ncsu.edu/plants/agave/)
- Dinding hijau memerlukan pemilihan tanaman dan pasokan air yang sesuai. Pedoman hortikultura Indonesia membahas sistem irigasi tetes untuk taman vertikal; komponen itu belum masuk ke resep aplikasi ini dan perlu dilengkapi setelah survei Mitra. [Direktorat Jenderal Hortikultura, Buku Pedoman Cara Praktis Membuat Taman Vertikal](https://hortikultura.pertanian.go.id/wp-content/uploads/2024/10/BUKU-PEDOMAN-CARA-PRAKTIS-MEMBUAT-TAMAN-VERTIKAL_watermark.pdf), [Mississippi State University Extension, Plants for Green Walls](https://extension.msstate.edu/lawn-and-garden/landscape-architecture/landscape-design-and-management/landscape-and-garden-design/plants-for-green-walls)

## Pertanyaan inti untuk Mitra Rizki

1. Apakah nama keenam tema dan pengelompokan horizontal/vertikal sesuai layanan yang benar-benar ditawarkan?
2. Untuk setiap resep, jenis/ukuran tanaman, media, kepadatan, dan jumlah per m² mana yang perlu dikoreksi?
3. Bahan mana yang dihitung per m², per unit utuh, atau sekali per proyek? Bagaimana aturan pembulatan dan minimum order-nya?
4. Berapa harga beli terbaru per item, satuannya, tanggal harga, dan apakah harga termasuk pengiriman/penanaman?
5. Untuk vertical garden, apa saja komponen rangka, irigasi, drainase, dan pemeriksaan dinding yang harus masuk RAB?
6. Untuk kolam, spesifikasi apa yang harus menjadi dasar pompa/filter (volume, kedalaman, debit, dan variasi kolam)? Bagaimana basis biaya jasa yang digunakan?
7. Apakah biaya dasar Rp250.000 untuk pengerjaan/mobilisasi berlaku untuk semua alternatif dan semua ukuran? Adakah biaya minimum atau biaya lokasi?
8. Apakah kisaran atas +10% memadai menurut variasi harga dan kondisi pekerjaan, atau perlu dihitung dari komponen tertentu?

## Catatan Persetujuan Akhir

Pada **18 Mei 2026**, **Pemilik Usaha Mitra Rizki** telah melakukan peninjauan ulang terhadap bobot kriteria, profil tema, resep material per m², harga katalog, serta hasil rekomendasi sistem SPK SAW, dan pihak Mitra Rizki telah menyatakan **setuju** untuk digunakan pada sistem Siram Tumbuh. Apabila di kemudian hari terdapat perubahan harga pasar atau revisi komposisi layanan, pembaruan dilakukan melalui panel admin dengan mencatat tanggal pembaruan.
