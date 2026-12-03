# Sistem Informasi Geografis (WebGIS & QGIS)
## Pemetaan Persebaran Harga Beli Bahan Baku dan Potensi Perpindahan Pemasok untuk Ubi Kayu di Wilayah Lampung

Aplikasi WebGIS dan proyek QGIS ini dibangun untuk memetakan dinamika ekonomi spasial dan rantai pasok agroindustri **Ubi Kayu (Singkong)** di Provinsi Lampung, sentra penghasil singkong terbesar di Indonesia.

---

### Fitur Utama Sistem

1. **Analisis Harga Bersih Riil**:
   Menghitung harga bersih ubi kayu yang diterima petani/lapak setelah dipotong persentase rafaksi (kadar air & kotoran):
   $$\text{Harga Bersih} = \text{Harga Beli} \times \left(1 - \frac{\text{Rafaksi}}{100}\right)$$
2. **Simbologi Kartografis Traffic Light (Merah, Kuning, Hijau)**:
   * 🟢 **Hijau (≥ Rp 1.250/kg)**: Daya tarik harga tinggi (destinasi pasokan utama pabrik besar).
   * 🟡 **Kuning (Rp 1.150 - 1.249/kg)**: Daya tarik sedang/stabil.
   * 🔴 **Merah (< Rp 1.150/kg)**: Daya tarik rendah (titik rentan kehilangan pasokan).
   * Bentuk Geometri: **Kotak** untuk Pabrik Tapioka dan **Lingkaran** untuk Lapak Pengumpul.
3. **Peta Choropleth Produksi Kabupaten (BPS Lampung 2023)**:
   Menampilkan gradasi warna hijau poligon kabupaten berdasarkan total volume produksi ubi kayu (Lampung Tengah: >2,8 Juta Ton, Lampung Utara: >1,3 Juta Ton, Lampung Timur: >1,2 Juta Ton, Tulang Bawang: >485 Ribu Ton, dst).
4. **Vektor Aliran Perpindahan Pemasok (Leaflet-PolylineDecorator)**:
   Menghasilkan garis panah berarah secara dinamis yang menghubungkan titik harga rendah menuju titik pembeli dengan harga bersih lebih tinggi dalam batas radius angkut jalan ekonomis.
5. **Kontrol Interaktif & Aksi Pengguna (CRUD Lengkap)**:
   * **Slider Radius Angkut Jalan (20 - 120 km)**: Rekomputasi arah panah secara real-time.
   * **Filter Dropdown**: Menampilkan Semua Pembeli, Pabrik Saja, atau Lapak Saja.
   * **Tambah Titik Baru (Create)**: Input manual atau klik langsung di atas peta untuk menangkap koordinat dengan kalkulator live harga bersih.
   * **Update Harga & Rafaksi (Update)**: Klik marker titik > ubah angka harga/rafaksi > seluruh peta dan garis panah langsung direkalkulasi tanpa reload halaman.

---

### Struktur Berkas Proyek

```
SIG_Lampung/
├── index.html, css/, js/, logo.png      # [Bagian 1] Antarmuka WebGIS (Leaflet)
├── server.js, package.json              # [Bagian 2] Backend Node.js + Express
├── api.php, koneksi.php, .htaccess      # [Bagian 2] Backend versi PHP (Laragon/Apache)
├── import_data_webgis.js                # [Bagian 2] Skrip impor data ke PostgreSQL
├── start_webgis.bat                     # [Bagian 2] Jalankan server sekali klik (Windows)
├── .env.example                         # [Bagian 2] Contoh konfigurasi (salin jadi .env)
├── database/                            # [Bagian 2] schema.sql, migrasi_periode.sql, import_produksi_tahunan.sql
│
├── *.geojson, *.csv, *.json (data)      # [Bagian 3] Data spasial & data tabular
├── *.gpkg, *.qgs, *.qgz, *.qmd          # [Bagian 3] Proyek & gaya layer QGIS
└── docs/                                # [Bagian 3] Panduan, catatan revisi, pembagian tugas
```

> File data, QGIS, dan kode sengaja ditaruh sejajar di folder utama karena kode (`server.js`, `api.php`, `app.js`) dan proyek QGIS memanggilnya lewat path relatif.

---

### Cara Menjalankan

#### Opsi 1: Menjalankan dengan File Batch (Paling Mudah)
Cukup klik ganda pada berkas:
👉 **`start_webgis.bat`**

Server Express akan otomatis aktif di port 3000 dan browser default akan langsung terbuka ke:
`http://localhost:3000/`

#### Opsi 2: Menjalankan via Terminal / Command Prompt
```bash
# 1. Masuk ke folder proyek
cd d:\laragon\www\Sihg\SIG_Lampung

# 2. Jalankan server Node.js
node server.js
```
Lalu buka peramban web di: `http://localhost:3000/`

#### Opsi 3: Membuka Proyek di QGIS Desktop
1. Buka aplikasi **QGIS**.
2. Buka berkas proyek: **`SIG_Komoditas_Pertanian_Lampung.qgs`**.
3. Peta persebaran harga beli ubi kayu, batas kabupaten choropleth, dan vektor panah perpindahan pemasok akan langsung tampil lengkap dengan simbologinya.
4. Ikuti petunjuk rinci di berkas [docs/PANDUAN_QGIS_UBI_KAYU_LAMPUNG.md](docs/PANDUAN_QGIS_UBI_KAYU_LAMPUNG.md) untuk melakukan analisis lebih lanjut.

---

### Referensi Sumber Data Resmi
* **Data Produksi & Direktori Agroindustri**: Badan Pusat Statistik (BPS) Provinsi Lampung (*Provinsi Lampung Dalam Angka 2023*).
* **Data Harga Beli & Rafaksi Ubi Kayu**: KPPU Kantor Wilayah II (Sumatera Bagian Selatan), Dinas KPTPH & Disperindag Provinsi Lampung, serta Asosiasi Petani Singkong Lampung.
* **Batas Administrasi & Jaringan Jalan**: Geoportal Peta Rupa Bumi Indonesia (RBI) Skala 1:50.000 Badan Informasi Geospasial (BIG).

---

### Tim & Pembagian Tugas
Proyek dikerjakan 3 orang. Detail file per orang dan aturan Git ada di [docs/PEMBAGIAN_TUGAS.md](docs/PEMBAGIAN_TUGAS.md).

| Bagian | Cakupan | PIC |
|---|---|---|
| 1. Frontend WebGIS | `index.html`, `css/`, `js/` | Khalisha |
| 2. Backend & Database | `server.js`, `api.php`, `database/`, dll. | Siva |
| 3. Data, QGIS & Dokumentasi | data `.geojson/.json/.csv`, file QGIS, `docs/` | Caca |
