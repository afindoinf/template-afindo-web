# Rules Vibe Coding - Standar Template Afindo

Ini adalah panduan standar penulisan kode (Vibe Coding) untuk project SaaS Laravel Afindo. Ikuti aturan ini untuk menjaga konsistensi arsitektur dan gaya penulisan kode.

## 1. Arsitektur & Struktur (Clean Architecture)
Project ini menerapkan pemisahan tanggung jawab yang ketat antara **Controller**, **Service**, dan **Model**.

### A. Controller (`App\Http\Controllers`)
- **Tanggung Jawab**: Menangani HTTP Request, Validasi Request (via FormRequest), Konfigurasi View/DataTable, dan Return Response.
- **DILARANG** menulis business logic atau query database kompleks di Controller.
- **Dependency Injection**: Inject Service yang dibutuhkan melalui `__construct`.
- **Variables**: Gunakan `View::share` untuk variabel global halaman seperti `menu` dan `title`.

### B. Service (`App\Services`)
- **Tanggung Jawab**: Menangani seluruh business logic, manipulasi data, transaksi database, upload file, dan sanitasi input.
- **Return Value**: Service harus mengembalikan array dengan format standar:
  ```php
  return [
      'status'  => true, // atau false
      'message' => 'Pesan berhasil/gagal',
      'data'    => $model, // atau null
      'code'    => 200 // HTTP Status Code
  ];
  ```
- **Sanitasi**: Wajib menggunakan `Purify::clean()` untuk membersihkan input dari user.

### C. Model (`App\Models`)
- **Base Class**: Extend `App\MyModel`.
- **Naming**: Gunakan prefix `Mst` untuk tabel Master Data (contoh: `MstBarang`, `MstUser`).
- **Config**: Sesuaikan `$timestamps = false` jika tabel legacy.
- **Scope**: Gunakan attribute PHP 8 `#[Scope]` untuk mendefinisikan query scope.

---

## 2. Standar Coding & Components

### A. DataTables
- Gunakan pendekatan server-side rendering dengan konfigurasi dari Controller.
- Controller: Buat method `getColumns()` dan `getButtons()` untuk konfigurasi.
- Action Index melempar variable `$config` ke View.
- Action ListData memanggil Service untuk mengambil data.

### B. File & Image Upload
Gunakan helper global dari `App\Helpers\FileUploadHelper`:
- **Upload Public**: `uploadFilePublic($file, 'nama_folder', $customName, $preserveName)`
- **Upload Private**: `uploadFilePrivate($file, 'nama_folder', ...)`
- Cek file ada di request dengan `$request->hasFile('field')`.
- Jika update, hapus file lama dengan `deleteFilePublic()` sebelum upload baru.

### C. Security (ID Encryption)
**JANGAN** pernah mengekspos Primary Key (Auto Increment ID) secara telanjang di URL atau Form HTML.
- **Encrypt**: Gunakan `my_encrypt($id)` saat mengirim data ke View.
- **Decrypt**: Gunakan `my_decrypt($encrypted_id)` di Controller saat menerima input.
- **Usage**:
  ```php
  $id = Purify::clean(my_decrypt($request->input('id')));
  ```

### D. SaaS & Multi-tenancy (WAJIB)
Isolasi data adalah prioritas utama.
- **Tenant Scope**: Setiap query Database (Read/Write) **WAJIB** menyertakan kondisi kepemilikan data.
- ❌ **BAD**: `MstBarang::all()` - Bahaya! Memuat barang milik semua perusahaan.
- ✅ **GOOD**: `MstBarang::where('id_perusahaan', auth()->user()->id_perusahaan)->get()`
- **Validasi ID**: Pastikan ID dari request milik perusahaan user yang sedang login.

### E. Validation (FormRequest)
- **DILARANG** melakukan validasi `$request->validate([...])` di dalam Controller.
- **WAJIB** gunakan FormRequest class terpisah untuk validasi Store dan Update.
- Gunakan PHP Type Hinting pada parameter function Service.
  ```php
  public function simpanData(Request $request, int $userId): array
  ```

### F. Error Handling
- Service tidak boleh membiarkan aplikasi Crash/Whoops.
- Gunakan block `try-catch` untuk operasi database.
- Jika gagal, return array dengan `status: false` dan message error yang ramah.

---

## 3. Contoh Implementasi

### Controller Pattern
```php
class BarangController extends Controller
{
    protected $service;

    public function __construct(BarangService $service)
    {
        $this->service = $service;
        View::share('menu', 'Manajemen Barang');
    }

    public function postStore(Request $request)
    {
        $result = $this->service->saveWithFiles($request);
        return response()->json($result, $result['code']);
    }
}
```

### Service Pattern
```php
class BarangService
{
    public function saveWithFiles($request)
    {
        $data = $this->sanitizeData($request->all());
        
        if ($request->hasFile('Gambar')) {
            $upload = uploadFilePublic($request->file('Gambar'), 'barang');
            if ($upload['success']) $data['Gambar'] = $upload['filename'];
        }

        $item = $this->model->create($data);

        return [
            'status' => true,
            'message' => 'Berhasil disimpan',
            'data' => $item,
            'code' => 200
        ];
    }
}
```
