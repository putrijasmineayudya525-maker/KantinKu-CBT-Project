# ERD KantinKu

Diagram ini menggambarkan skema MySQL yang saat ini ada di project. Relasi pada
diagram utama mengikuti foreign key database, bukan hanya relasi yang
disimpulkan dari nama kolom.

## Tabel aplikasi

![ERD tabel aplikasi KantinKu](./ERD-KantinKu.png)

```mermaid
erDiagram
    USERS {
        bigint id PK
        varchar name
        varchar username UK
        varchar email UK
        varchar password
        enum role
        varchar avatar
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    KATEGORIS {
        bigint id PK
        varchar nama_kategori
        text deskripsi
        timestamp created_at
        timestamp updated_at
    }

    MENUS {
        bigint id PK
        varchar nama_menu
        enum kategori
        bigint kategori_id FK
        int harga
        enum status
        varchar foto
        text deskripsi
        int stok
        int jumlah_terjual
        boolean is_new
        timestamp created_at
        timestamp updated_at
    }

    MENU_REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint menu_id FK
        tinyint rating
        text body
        timestamp created_at
        timestamp updated_at
    }

    MENU_FAVORITES {
        bigint user_id PK
        bigint menu_id PK
    }

    TEMPORARY_ADMIN_ACCESSES {
        bigint id PK
        bigint user_id FK
        bigint granted_by FK
        timestamp expires_at
        timestamp created_at
        timestamp updated_at
    }

    OPERATING_HOURS {
        bigint id PK
        tinyint day_of_week UK
        time open_time
        time close_time
        boolean is_closed
        timestamp created_at
        timestamp updated_at
    }

    ANNOUNCEMENTS {
        bigint id PK
        varchar title
        text body
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    PETUGAS_P5 {
        bigint id PK
        varchar nama
        varchar nis UK
        varchar rayon
        varchar rombel
        timestamp created_at
        timestamp updated_at
    }

    KATEGORIS o|--o{ MENUS : "kategori_id nullable"
    USERS ||--o{ MENU_REVIEWS : "user_id"
    MENUS ||--o{ MENU_REVIEWS : "menu_id"
    USERS ||--o{ MENU_FAVORITES : "user_id"
    MENUS ||--o{ MENU_FAVORITES : "menu_id"
    USERS ||--o| TEMPORARY_ADMIN_ACCESSES : "user_id unique"
    USERS o|--o{ TEMPORARY_ADMIN_ACCESSES : "granted_by nullable"
```

## Aturan relasi dan batasan

- Satu kategori dapat memiliki banyak menu. `menus.kategori_id` boleh kosong;
  jika kategori dihapus, nilai tersebut menjadi `NULL`.
- Satu pengguna dan satu menu dapat memiliki banyak ulasan secara terpisah,
  tetapi pasangan `user_id` dan `menu_id` pada `menu_reviews` harus unik.
  Rating 1–5 divalidasi oleh aplikasi.
- Favorit menghubungkan pengguna dan menu dalam relasi many-to-many.
  `menu_favorites` menggunakan primary key gabungan (`user_id`, `menu_id`),
  sehingga satu menu tidak bisa difavoritkan dua kali oleh pengguna yang sama.
- `temporary_admin_accesses.user_id` unik, sehingga satu pengguna memiliki
  paling banyak satu record akses sementara. `granted_by` menyimpan admin
  pemberi akses dan boleh kosong. Penghapusan pengguna penerima menghapus
  record aksesnya; penghapusan pemberi akses mengosongkan `granted_by`.
- Batas maksimum dua petugas dengan akses sementara adalah aturan aplikasi,
  bukan constraint yang disimpan di database.
- `operating_hours.day_of_week` unik, sehingga maksimal satu record per hari.
  Pengumuman, jam operasional, dan daftar Petugas P5 tidak memiliki foreign key
  ke tabel lain.
- Tabel `petugas_p5` saat ini hanya menyimpan data identitas, rayon, dan rombel.
  Belum ada tabel penugasan per tanggal atau bagian/lokasi tugas.
- `menus.kategori` (enum Makanan/Minuman) tetap ada berdampingan dengan
  `kategori_id` yang mengarah ke tabel `kategoris`.

## Tabel pendukung Laravel

Tabel berikut ada di database, tetapi tidak memiliki foreign key aplikasi.
`sessions.user_id` dan `password_reset_tokens.email` tidak memiliki constraint
foreign key meskipun nilainya dapat merujuk secara logis ke pengguna.

![ERD tabel pendukung Laravel](./ERD-Tabel-Pendukung.png)

```mermaid
erDiagram
    CACHE {
        varchar key PK
        mediumtext value
        bigint expiration
    }

    CACHE_LOCKS {
        varchar key PK
        varchar owner
        bigint expiration
    }

    JOBS {
        bigint id PK
        varchar queue
        longtext payload
        smallint attempts
        int reserved_at
        int available_at
        int created_at
    }

    JOB_BATCHES {
        varchar id PK
        varchar name
        int total_jobs
        int pending_jobs
        int failed_jobs
        longtext failed_job_ids
        mediumtext options
        int cancelled_at
        int created_at
        int finished_at
    }

    FAILED_JOBS {
        bigint id PK
        varchar uuid UK
        varchar connection
        varchar queue
        longtext payload
        longtext exception
        timestamp failed_at
    }

    MIGRATIONS {
        int id PK
        varchar migration
        int batch
    }

    PASSWORD_RESET_TOKENS {
        varchar email PK
        varchar token
        timestamp created_at
    }

    SESSIONS {
        varchar id PK
        bigint user_id
        varchar ip_address
        text user_agent
        longtext payload
        int last_activity
    }
```
