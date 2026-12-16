# Galeri Seni & Lelang Karya (PBO x Laravel)

Aplikasi ini adalah proyek Laravel 12 untuk katalog karya seni, pameran, dan lelang.

## Cara menjalankan

Syarat: PHP 8.2+, Composer, MySQL (XAMPP).

1. Nyalakan MySQL di XAMPP dan buat database kosong `galeri_seni_baru` melalui phpMyAdmin.
2. Salin `.env.example` menjadi `.env`, atur `DB_CONNECTION=mysql`, `DB_DATABASE=galeri_seni_baru`, `DB_USERNAME=root`, dan sesuaikan `DB_PASSWORD` dengan MySQL lokal. Jalankan `php artisan key:generate`.
3. Di folder proyek jalankan:
   ```powershell
   composer install
   php artisan migrate
   php artisan serve
   ```
4. Buka http://127.0.0.1:8000 dan buat akun lewat **Daftar**.

**Catatan seeder:** `DatabaseSeeder` saat ini berhenti ketika membuka lelang contoh (`ArtworkNotAvailableException`). Jangan mengandalkan akun demo sebelum seeder diperbaiki.

## Pemetaan 14 materi PBO (untuk README repo & video)
| No | Materi | Class / File |
|----|--------|--------------|
| 1-2 | Class & Object | `app/Domain/`: `ArtPiece`, `PaintingArt`, `SculptureArt`, `Bid`, `AuctionLot`, `BidIncrementPolicy`; `app/Services/`: `AuctionService`, `CertificateService`, `ReportService`, `ArtPieceFactory` |
| 3 | Property & Method | `ArtPiece` (getDescription, getMinimumNextBid), `AuctionLot` (addBid, getHighestBid), `AuctionService` (placeBid, closeAuction) |
| 4 | Constructor & Destructor | `ArtPiece::__construct/__destruct`, `Bid::__construct`, `AuctionLot::__construct`, `AuctionService::__construct` |
| 5 | Encapsulation | `ArtPiece` (private `$startingPrice` + `setStartingPrice`), `PaintingArt` (`setWidthCm/setHeightCm`), `SculptureArt` (`setWeightKg`), `Bid` (private `$amount` + `setAmount`), semua dengan getter dan validasi |
| 6 | Inheritance | `PaintingArt` & `SculptureArt` extends `ArtPiece` |
| 7 | Polymorphism | override `calculateInsuranceValue()`, `getCategoryLabel()`, `getDescription()` di kedua child; `ArtPiece` dan `AuctionLot` punya perilaku berbeda untuk method interface yang sama |
| 8 | Abstraction | `ArtPiece` (abstract class + abstract method) |
| 9 | Interface | `app/Interfaces/AuctionBiddableInterface.php` diimplementasi oleh `ArtPiece` dan `AuctionLot` |
| 10 | Static, Final, Trait | trait `app/Traits/HasCertificateNumber.php` (dipakai `CertificateService`); `final class BidIncrementPolicy` + static `minimumIncrement()`; static `ArtPiece::aliveCount()` |
| 11 | Exception Handling | `app/Exceptions/*` (AuctionException, BidTooLowException, AuctionClosedException, ArtworkNotAvailableException); try-catch di `AuctionController` |
| 12 | Relasi Objek & DB | Relasi objek: `AuctionLot` memiliki `ArtPiece` + banyak `Bid` (composition). Relasi DB: Eloquent di `app/Models/*`; `ArtPieceFactory::lotFromModel()` mengubah model menjadi objek domain |
| 13 | MVC & Service Layer | Routes `routes/web.php` -> Controller -> `app/Services/*` -> Model -> Blade view (controller tidak menyentuh class domain) |
| 14 | Testing & Publikasi | `tests/Unit/ArtPieceTest.php`, `tests/Unit/AuctionLotTest.php`, `tests/Feature/AuctionFlowTest.php`, README, video |

## Fitur unik
Lelang kedaluwarsa ditutup otomatis, pemenang ditentukan dari penawaran tertinggi, status karya menjadi "sold", dan sertifikat keaslian dengan nomor unik diterbitkan otomatis untuk pemenang.

## Saran commit bertahap (satu commit per materi)
`feat: setup laravel & migration` -> `feat: class & object domain` -> `feat: encapsulation` -> `feat: inheritance` -> `feat: polymorphism` -> `feat: abstraction` -> `feat: interface` -> `feat: trait, static, final` -> `feat: custom exception` -> `feat: relasi eloquent` -> `refactor: service layer` -> `test: unit & feature test` -> `docs: README`.
Jangan lupa isi identitas (Nama, NPM, Kelas) di README repo-mu.

