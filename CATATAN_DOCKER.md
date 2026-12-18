# Catatan Perintah Docker (Project CRUD PHP)

Jalankan semua perintah di folder project (`D:\belajar\CRUD_PHP`).

## Gambaran singkat

| Bagian | Isi |
|---|---|
| `Dockerfile` | Resep membuat image web (PHP 8.3 + Apache + mysqli + kode aplikasi) |
| `docker-compose.yml` | Mengatur service `web`, `db`, dan `phpmyadmin`, port, volume, dan environment |
| `.env` | Nilai `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_ROOT_PASS`, `WEB_PORT` |
| service `web` | Dibangun dari Dockerfile (`build: .`), image diberi nama otomatis oleh compose (mis. `crud_php-web`), port 8080 |
| service `db` | Image `mariadb:11` dari Docker Hub (tidak di-build) |
| volume `dbdata` | Menyimpan data database |
| service `phpmyadmin` | Image `phpmyadmin:5` dari Docker Hub, admin panel database di http://localhost:8081 |
| volume `uploads` | Menyimpan foto upload (`/var/www/html/image`) |

## Image yang dibutuhkan project ini

| Image | Dipakai oleh | Asalnya | Cara mendapatkan |
|---|---|---|---|
| `php:8.3-apache` | Dasar untuk image web (baris `FROM` di Dockerfile) | Docker Hub | Otomatis di-pull saat build |
| `crud_php-web` (atau `crud-web` kalau build manual) | Service `web` (aplikasi PHP) | Dibuat sendiri dari Dockerfile | `docker compose up -d --build` atau `docker build -t crud-web .` |
| `mariadb:11` | Service `db` (database) | Docker Hub | `docker compose pull db` atau `docker pull mariadb:11` |
| `phpmyadmin:5` | Service `phpmyadmin` (admin panel) | Docker Hub | `docker compose pull phpmyadmin` atau `docker pull phpmyadmin:5` |

Jadi total 4 image: 3 dari Docker Hub (`php:8.3-apache`, `mariadb:11`, `phpmyadmin:5`)
dan 1 buatan sendiri (image web).

Cek yang ada di komputer: `docker images`.

Akses dan login:

| Layanan | Alamat | Login |
|---|---|---|
| Aplikasi | http://localhost:8080 | - |
| Status database | http://localhost:8080/health.php | - |
| phpMyAdmin | http://localhost:8081 | `DB_USER` dan `DB_PASS` dari `.env` (atau `root` dan `DB_ROOT_PASS`) |

## 1. Menjalankan dan menghentikan

```powershell
docker compose up -d            # jalankan semua service di background
docker compose up -d --build    # build ulang image web, lalu jalankan (dipakai setelah kode berubah)
docker compose stop             # hentikan container (tidak dihapus)
docker compose start            # jalankan lagi container yang di-stop
docker compose restart web      # restart satu service
docker compose down             # hentikan dan hapus container + network (volume AMAN)
docker compose down -v          # sama, tapi volume ikut dihapus (DATA HILANG!)
```

Aplikasi dibuka di: http://localhost:8080

## 2. Melihat status dan log

```powershell
docker compose ps               # status service (db harus "healthy")
docker compose ps -a            # termasuk yang sudah berhenti
docker compose logs             # semua log
docker compose logs -f web      # ikuti log web secara live (Ctrl+C untuk keluar)
docker compose logs db --tail 20   # 20 baris terakhir log db
docker ps                       # daftar container yang berjalan (tanpa compose)
```

Cek status database lewat aplikasi: http://localhost:8080/health.php
(`OK` = database terhubung, `DB DOWN` = database mati / belum siap)

## 3. Image

```powershell
docker images                       # daftar image
docker build -t crud-web .          # build manual image web (nama bebas, bukan mariadb:11)
docker compose pull db              # tarik image MariaDB (nama service dari compose)
docker pull mariadb:11              # sama, tapi pakai nama image langsung
docker history mariadb:11           # lihat isi layer; kalau ada "COPY . ." berarti salah isi
docker rmi crud-web                 # hapus image
docker image prune                  # hapus image tanpa tag (dangling)
```

Peringatan: jangan pernah `docker build -t mariadb:11 .`. Tag `mariadb:11`
akan berisi aplikasi PHP, dan container db jadi menjalankan Apache.

## 4. Masuk ke dalam container

```powershell
docker compose exec web bash                 # shell di container web
docker compose exec db bash                  # shell di container db
docker compose exec web ls image             # lihat foto upload
docker compose exec db mariadb -u sekolah -p db_sekolah   # buka console MariaDB (diminta password)
```

Query berguna di console MariaDB:

```sql
SHOW TABLES;
SELECT * FROM tb_siswa;
```

## 5. Volume dan data

```powershell
docker volume ls                          # daftar volume
docker volume inspect crud_php_dbdata     # detail volume database
docker volume rm crud_php_uploads         # hapus volume (container harus sudah di-down)
```

- Data database tetap ada walau container dihapus, selama volume tidak dihapus.
- `docker/init.sql` hanya dijalankan saat volume `dbdata` masih kosong.
  Untuk mengulang dari awal: `docker compose down -v` lalu `docker compose up -d`.

## 6. Alur kerja sehari-hari

```powershell
# Pertama kali / setelah mengubah kode PHP, Dockerfile, atau php.ini
docker compose up -d --build

# Cek semuanya sehat
docker compose ps
curl localhost:8080/health.php

# Ada masalah? lihat log
docker compose logs -f web
docker compose logs db --tail 30

# Selesai belajar
docker compose stop        # atau: docker compose down
```

## 7. Troubleshooting yang pernah terjadi

| Gejala | Penyebab | Solusi |
|---|---|---|
| `pull access denied for ...` | Image web belum dibuat (compose tanpa `build:` mencoba pull) | `docker compose up -d --build` |
| Halaman menampilkan kode lama / error lama | Image lama, kode disalin saat build | Build ulang: `docker compose up -d --build` |
| "Database sedang tidak tersedia" tepat setelah `up` | db masih starting (sekitar 20 detik) | Tunggu sampai `docker compose ps` menampilkan `healthy`, lalu refresh |
| db `unhealthy`, log db berisi Apache | Tag `mariadb:11` berisi image aplikasi | `docker compose down`, `docker rmi mariadb:11`, `docker compose pull db`, `docker compose up -d` |
| Foto lama jadi gambar rusak | Volume `uploads` baru dan masih kosong | Upload ulang foto lewat menu Ubah |

## 8. Latihan

1. Jalankan `docker compose stop db`, buka http://localhost:8080 lalu lihat pesan database tidak tersedia. Setelah itu `docker compose start db`.
2. Tambah satu siswa, jalankan `docker compose down` lalu `up -d`, dan cek apakah datanya masih ada.
3. Jalankan `docker compose exec db mariadb -u sekolah -p db_sekolah` dan coba `SELECT * FROM tb_siswa;`.
4. Ubah teks judul di `index.php`, refresh browser (belum berubah), lalu `docker compose up -d --build` dan refresh lagi.
5. Jalankan `docker compose logs -f web` sambil membuka halaman, dan perhatikan baris log yang muncul.

## 9. Cara manual tanpa Docker Compose

Compose hanya "mengetik perintah ini untuk kita". Berikut padanannya dengan `docker` biasa.
Pakai PowerShell. Tanda `` ` `` di akhir baris artinya perintah bersambung ke baris berikutnya.
Ganti `RAHASIA` dan `RAHASIA_ROOT` dengan nilai `DB_PASS` dan `DB_ROOT_PASS` dari `.env`.

Hentikan versi compose dulu (`docker compose down`), supaya port 8080 tidak bentrok.

### Langkah 1: buat network dan volume

```powershell
docker network create crud-net      # agar web bisa memanggil db lewat nama
docker volume create crud-dbdata    # data database
docker volume create crud-uploads   # foto upload
```

### Langkah 2: image

```powershell
docker build -t crud-web .          # image web dibuat dari Dockerfile (sekali, atau setelah kode berubah)
docker pull mariadb:11              # image db, cukup di-pull
```

Nama `crud-web` bebas, tapi jangan pernah memakai `mariadb:11` untuk hasil build.

### Langkah 3: jalankan db dulu

```powershell
docker run -d --name crud-db `
  --network crud-net `
  -e MARIADB_DATABASE=db_sekolah `
  -e MARIADB_USER=sekolah `
  -e MARIADB_PASSWORD=RAHASIA `
  -e MARIADB_ROOT_PASSWORD=RAHASIA_ROOT `
  -v crud-dbdata:/var/lib/mysql `
  -v "${PWD}/docker/init.sql:/docker-entrypoint-initdb.d/init.sql:ro" `
  --restart unless-stopped `
  mariadb:11
```

Tunggu sekitar 20 detik sampai siap. Cek dengan `docker logs crud-db --tail 5`
(cari "ready for connections").

### Langkah 4: jalankan web

```powershell
docker run -d --name crud-web `
  --network crud-net `
  -p 8080:80 `
  -e DB_HOST=crud-db `
  -e DB_USER=sekolah `
  -e DB_PASS=RAHASIA `
  -e DB_NAME=db_sekolah `
  -v crud-uploads:/var/www/html/image `
  --restart unless-stopped `
  crud-web
```

Buka http://localhost:8080 dan http://localhost:8080/health.php.

`DB_HOST` harus sama dengan nama container db (`crud-db`), dan keduanya harus di network yang sama.
Di compose, nama service `db` otomatis jadi hostname. Kalau manual, kamu mengaturnya sendiri.

### Padanan compose dan manual

| Di docker-compose.yml | Perintah manual |
|---|---|
| `build: .` | `docker build -t crud-web .` |
| `image: mariadb:11` | `docker pull mariadb:11` |
| `ports: "8080:80"` | `-p 8080:80` |
| `environment:` | `-e NAMA=nilai` |
| `volumes:` | `-v namavolume:/path/di/container` |
| `restart: unless-stopped` | `--restart unless-stopped` |
| network otomatis | `docker network create` + `--network` |
| `depends_on` | jalankan db dulu, tunggu siap, lalu web |

### Mengelola container manual

```powershell
docker ps                       # container yang berjalan
docker ps -a                    # termasuk yang berhenti
docker logs -f crud-web         # log web (Ctrl+C untuk keluar)
docker exec -it crud-web bash   # masuk ke container web
docker exec -it crud-db mariadb -u sekolah -p db_sekolah
docker stop crud-web crud-db    # hentikan
docker start crud-db crud-web   # jalankan lagi (db dulu)
docker restart crud-web
docker rm -f crud-web crud-db   # hapus container (data di volume aman)
```

### Membersihkan semuanya

```powershell
docker rm -f crud-web crud-db
docker network rm crud-net
docker volume rm crud-dbdata crud-uploads   # HAPUS DATA!
docker rmi crud-web
```

### Update kode di versi manual

Kode disalin ke image saat build, jadi setiap kali kode berubah:

```powershell
docker build -t crud-web .
docker rm -f crud-web
# lalu jalankan lagi perintah "docker run" web di Langkah 4
```

Di compose, semua itu cukup dengan `docker compose up -d --build`.

## 10. Domain lokal (custom domain) lewat file hosts

Tujuan: membuka aplikasi lewat nama seperti `http://crud.test:8080`, bukan `http://localhost:8080`.
Windows membaca file `hosts` untuk memetakan nama domain ke alamat IP, sebelum bertanya ke DNS.

### Langkah 1: buka file hosts sebagai Administrator

1. Tekan tombol Windows, ketik `Notepad`.
2. Klik kanan, pilih **Run as administrator**.
3. Di Notepad: **File, Open**, lalu buka folder `C:\Windows\System32\drivers\etc`.
4. Ubah filter file dari "Text Documents (*.txt)" menjadi **All Files (*.*)**, lalu pilih file **hosts** (tanpa ekstensi).

Kalau Notepad tidak dijalankan sebagai administrator, file tidak bisa disimpan (muncul "Access denied").

### Langkah 2: tambahkan baris di paling bawah

```
127.0.0.1   crud.test
127.0.0.1   pma.test
```

- `127.0.0.1` adalah alamat komputermu sendiri (localhost).
- Setelah spasi/tab, tulis nama domain yang kamu inginkan.
- Satu IP boleh punya banyak nama, satu nama per baris juga boleh.
- Simpan dengan **Ctrl+S**.

Pakai akhiran `.test` (atau `.localhost`). Hindari `.local`, karena bentrok dengan mDNS dan bisa lambat,
dan hindari domain asli seperti `google.com` karena akan menimpa situs aslinya.

### Langkah 3: bersihkan cache DNS

Buka **Command Prompt sebagai Administrator** (cari `cmd`, klik kanan, Run as administrator), lalu:

```cmd
ipconfig /flushdns
```

Hasilnya: "Successfully flushed the DNS Resolver Cache."

### Langkah 4: buka di browser (JANGAN LUPA PORT)

File hosts hanya memetakan nama ke IP, **tidak memetakan port**. Port tetap harus ditulis:

| Layanan | Alamat |
|---|---|
| Aplikasi | http://crud.test:8080 |
| phpMyAdmin | http://pma.test:8081 |
| Status database | http://crud.test:8080/health.php |

Port ini sesuai `ports:` di docker-compose.yml:
- `${WEB_PORT:-8080}:80` untuk web (ubah lewat `WEB_PORT` di `.env`)
- `127.0.0.1:${PMA_PORT:-8081}:80` untuk phpMyAdmin (ubah lewat `PMA_PORT` di `.env`)

Kalau port di compose atau `.env` diubah, alamat di browser harus ikut diubah.

### Agar tanpa port (http://crud.test)

Ada dua cara:
1. Ubah `WEB_PORT=80` di `.env`, lalu `docker compose up -d`. Port 80 harus kosong (tidak dipakai XAMPP/IIS/Apache lain). Setelah itu cukup buka `http://crud.test`.
2. Pakai reverse proxy (Nginx Proxy Manager, Traefik, dan sebagainya) di port 80 yang meneruskan tiap domain ke container yang berbeda. Cara ini untuk lanjutan.

Port 80 hanya satu, jadi hanya satu layanan yang bisa memakainya. Untuk phpMyAdmin tetap pakai `:8081`, kecuali memakai reverse proxy.

### Troubleshooting domain lokal

| Gejala | Penyebab | Solusi |
|---|---|---|
| Notepad tidak bisa menyimpan hosts | Tidak dijalankan sebagai administrator | Tutup, buka ulang dengan Run as administrator |
| Domain tidak ditemukan (`DNS_PROBE_FINISHED_NXDOMAIN`) | Cache DNS lama, atau salah tulis | `ipconfig /flushdns`, periksa ejaan di hosts |
| Domain masih tidak jalan di Chrome | Cache DNS bawaan Chrome | Buka `chrome://net-internals/#dns`, klik Clear host cache, atau restart browser |
| `ERR_CONNECTION_REFUSED` | Port tidak ditulis, atau container belum jalan | Tambahkan `:8080`, cek `docker compose ps` |
| Domain terbuka tapi isinya situs lain | Domain bentrok dengan domain asli | Pakai akhiran `.test` |

Cek pemetaan dari terminal: `ping crud.test` (harus membalas dari 127.0.0.1).

### Menghapus domain lokal

Buka lagi file hosts dengan Notepad administrator, hapus baris `crud.test` dan `pma.test`, simpan, lalu jalankan `ipconfig /flushdns`.
