# SIAKAD - Sistem Informasi Akademik

SIAKAD adalah aplikasi web Sistem Informasi Akademik sederhana yang dirancang untuk mengelola data master, jadwal perkuliahan, rencana studi mahasiswa (KRS), dan absensi kelas. Proyek ini dibangun menggunakan **Laravel** dengan styling **Tailwind CSS**, menggunakan tema warna premium **Amber/Yellow** dan Stone (dark charcoal).

---

## Link Hosting

https://fitrioktaviani.gt.tc/

## Deskripsi Halaman Berdasarkan Hak Akses

### 1. Halaman Umum / Guest

- **Halaman Login (`/login` / `/`)**: Halaman masuk bagi pengguna (Admin, Dosen, Mahasiswa). Didesain dengan latar belakang gradasi gelap premium dan ornamen cahaya kuning/amber serta kartu login modern.

---

### 2. Hak Akses: Administrator

Admin bertanggung jawab penuh atas pengelolaan data master akademik.

- **Dashboard Admin (`/admin/dashboard`)**: Menampilkan statistik ringkasan data berupa jumlah Dosen, Mahasiswa, Mata Kuliah, dan Kelas Ajar.
- **Kelola Dosen (`/admin/dosen`)**: Halaman CRUD data dosen (NIDN, Nama Lengkap) sekaligus akun login dosen. Dilengkapi dengan fitur pencarian.
- **Kelola Mahasiswa (`/admin/mahasiswa`)**: Halaman CRUD data mahasiswa (NPM, Nama Lengkap, Kelas, Angkatan, dan penugasan Dosen Wali). Dilengkapi filter kelas, angkatan, dosen wali, serta pencarian.
- **Kelola Mata Kuliah (`/admin/matakuliah`)**: Halaman CRUD data mata kuliah program studi (Kode MK, Nama MK, SKS).
- **Kelola Jadwal Kuliah (`/admin/jadwal`)**: Mengatur pembagian penugasan mata kuliah ke dosen pengampu, kelas, angkatan, hari, serta jam perkuliahan.
- **Kelola KRS Mahasiswa (`/admin/krs`)**: Menampilkan daftar mahasiswa beserta ringkasan jumlah SKS yang diambil. Admin dapat melihat detail KRS dari masing-masing mahasiswa.

---

### 3. Hak Akses: Dosen

Dosen bertindak sebagai pengajar sekaligus dosen wali untuk membimbing rencana studi mahasiswa.

- **Dashboard Dosen (`/dosen/dashboard`)**: Menampilkan informasi NIDN, jumlah mahasiswa bimbingan (akademik), total kelas mengajar, serta ringkasan jadwal mengajar khusus untuk hari ini.
- **Jadwal Mengajar (`/dosen/jadwal`)**: Menampilkan daftar seluruh jadwal mengajar dosen yang bersangkutan sepanjang semester.
- **Kelola Absensi Kelas (`/dosen/jadwal/{id}/absensi`)**:
    - Membuat sesi absensi perkuliahan (Pertemuan Ke, Tanggal, Jam).
    - Menyinkronkan daftar mahasiswa secara otomatis (mahasiswa kelas & angkatan yang sama dan mengambil KRS mata kuliah tersebut).
    - Mengubah status kehadiran mahasiswa (Hadir, Sakit, Izin, Alpa).

---

### 4. Hak Akses: Mahasiswa

Mahasiswa dapat mengelola rencana studi mereka sendiri dan memantau kehadiran mereka.

- **Dashboard Mahasiswa (`/mahasiswa/dashboard`)**: Menyambut mahasiswa dengan banner selamat datang bergradasi amber-kuning dan menampilkan jadwal perkuliahan hari ini berdasarkan KRS yang telah diambil.
- **Kartu Rencana Studi / KRS (`/mahasiswa/krs`)**:
    - Didesain dengan tata letak asimetris (1:2) premium.
    - Menampilkan panel informasi akademis mahasiswa beserta **progress bar SKS** dinamis (batas maksimal 24 SKS).
    - Form pengambilan mata kuliah yang tersedia (sisi kiri).
    - Tabel mata kuliah yang telah diambil dilengkapi tombol **Drop** (sisi kanan).
    - Tombol **Export PDF** untuk mencetak berkas KRS secara resmi.
- **Absensi Kelas (`/mahasiswa/absensi`)**: Mahasiswa dapat melihat daftar sesi absensi kelas dan menandai/mengisi kehadiran mereka secara mandiri.

---

## Informasi Akun untuk Uji Coba (Seeded Accounts)

Semua akun di bawah ini telah didaftarkan dalam sistem database melalui seeder. Anda dapat langsung menggunakannya untuk login:

### 1. Akun Administrator

- **Email:** `admin@unsur.ac.id`
- **Password:** `123`

### 2. Akun Mahasiswa (Kelas: IF-D, Angkatan: 2024)

- **Akun Utama (Fitri Oktaviani Khoariah):**
    - **Email:** `okta@unsur.ac.id`
    - **Password:** `123`
    - **NPM:** `5520124102`

### 3. Akun Dosen

- **Dosen 1 (Lalan Jaelani, S.T, M.Kom):**
    - **Email:** `lalan@unsur.ac.id`
    - **Password:** `123`

---
