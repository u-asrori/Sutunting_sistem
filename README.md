# Sistem Prediksi Risiko Stunting pada Anak (Sutunting Sistem)

Aplikasi web berbasis **Laravel** dan **Python** untuk membantu memprediksi risiko stunting pada anak berdasarkan data antropometri (seperti usia, jenis kelamin, berat badan, dan tinggi/panjang badan) menggunakan model *Machine Learning* (**Random Forest** dan **Decision Tree**).

## Fitur Utama
- **Input & Manajemen Data Anak:** Formulir pencatatan dan pengelolaan data antropometri anak melalui antarmuka web Laravel.
- **Prediksi Risiko Stunting Otomatis:** Integrasi antara backend Laravel dan layanan/skrip Python untuk mengklasifikasikan status risiko stunting secara cepat.
- **Perbandingan Model Machine Learning:** Evaluasi dan penerapan algoritma *Random Forest* dan *Decision Tree* yang telah dilatih menggunakan data historis.
- **Dashboard & Riwayat Pemeriksaan:** Tampilan hasil prediksi dan rekap data untuk memudahkan pemantauan.

## Tech Stack
- **Backend Web:** PHP, Laravel
- **Machine Learning & Data Processing:** Python, Pandas, NumPy, Scikit-Learn, Flask
- **Frontend:** Blade Template, Tailwind CSS, JavaScript
- **Database:** MySQL / MariaDB

## Prasyarat Sistem
Pastikan perangkat lokal sudah terinstal:
- PHP >= 8.2 & Composer
- Python >= 3.10 & `pip`
- Node.js & NPM
- MySQL / MariaDB (misalnya melalui XAMPP atau Laragon)

## Cara Menjalankan di Lokal

### 1. Clone Repository
```bash
git clone [https://github.com/u-asrori/Sutunting_sistem.git](https://github.com/u-asrori/Sutunting_sistem.git)
cd Sutunting_sistem
