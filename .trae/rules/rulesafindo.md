# Rules Vibe Coding - Standar Template Afindo

Ini adalah panduan standar penulisan kode (Vibe Coding) untuk project SaaS Laravel Afindo. Ikuti aturan ini untuk menjaga konsistensi arsitektur dan gaya penulisan kode.

## 1. Arsitektur & Struktur (Clean Architecture)
Project ini menerapkan pemisahan tanggung jawab yang ketat antara **Controller**, **Service**, dan **Model**.

### A. Controller (`App\Http\Controllers`)
*   **Tanggung Jawab**: Menangani HTTP Request, Validasi Request (bisa via FormRequest), Konfigurasi View/DataTable, dan Return Response.
*   **Larangan**: DILARANG menulis *business logic* atau *query database* kompleks di Controller.
*   **Dependency Injection**: Inject Service yang dibutuhkan melalui `__construct`.
*   **Variables**: Gunakan `View::share` untuk variabel global halaman seperti `menu` dan `title`.

### B. Service (`App\Services`)
*   **Tanggung Jawab**: Menangani seluruh *business logic*, manipulasi data, transaksi database, upload file, dan sanitasi input.
*   **Return Value**: Service harus mengembalikan array dengan format standar:
    ```php
    return [
        'status'  => true, // atau false
        'message' => 'Pesan berhasil/gagal',
        'data'    => $model, // atau null
        'code'    => 200 // HTTP Status Code (200, 404, 500)
    ];
    ```
*   **Sanitasi**: Wajib menggunakan `Purify::clean()` untuk membersihkan input dari user.

### C. Model (`App\Models`)
*   **Base Class**: Extend `App\MyModel`.
*   **Naming**: Gunakan prefix `Mst` untuk tabel Master Data (contoh: `MstBarang`, `MstUser`).
*   **Config**: Sesuaikan `$timestamps = false` jika tabel legacy/tidak memiliki kolom timestamp standar.
*   **Scope**: Gunakan attribute PHP 8 `#[Scope]` untuk mendefinisikan query scope.

---

## 2. Standar Coding & Components

### A. DataTables
Gunakan pendekatan server-side rendering dengan konfigurasi dari Controller.
1.  **Controller**:
    *   Buat method `getColumns()` untuk mendefinisikan array kolom.
    *   Buat method `getButtons()` untuk tombol aksi (Tambah, Hapus).
    *   Action Index melempar variable `$config` ke View.
    *   Action ListData memanggil Service untuk mengambil data (Yajra/Manual Pagination).
2.  **View**:
    *   Gunakan component/include standard untuk merender tabel berdasarkan `$config`.

### B. File & Image Upload
Gunakan helper global yang telah tersedia di `App\Helpers\FileUploadHelper`.
*   **Upload Public**: `uploadFilePublic($file, 'nama_folder', $customName, $preserveName)`
*   **Upload Private**: `uploadFilePrivate($file, 'nama_folder', ...)`
*   **Logika di Service**:
    *   Cek apakah file ada di request: `$request->hasFile('field')`.
    *   Jika update data, cek file lama dan hapus menggunakan `deleteFilePublic(...)` sebelum upload baru.

### C. Security (ID Encryption)
Jangan pernah mengekspos Primary Key (Auto Increment ID) secara telanjang di URL atau Form HTML.
*   **Encrypt**: Gunakan `my_encrypt($id)` saat mengirim data ke View atau membuat Link.
*   **Decrypt**: Gunakan `my_decrypt($encrypted_id)` di Controller saat menerima input.
*   **Usage**:
    ```php
    // Controller
    $id = Purify::clean(my_decrypt($request->input('id')));
    ```

### D. SaaS & Multi-tenancy (Wajib)
Mengingat ini adalah aplikasi SaaS, isolasi data adalah prioritas utama.
*   **Tenant Scope**: Setiap query Database (Read/Write) **WAJIB** menyertakan kondisi kepemilikan data.
    *   *Bad:* `MstBarang::all()` (Bahaya! Memuat barang milik semua perusahaan).
    *   *Good:* `MstBarang::where('id_perusahaan', auth()->user()->id_perusahaan)->get()`.
*   **Validasi ID**: Saat menerima input ID dari request (misal: update barang ID 10), pastikan ID tersebut milik perusahaan user yang sedang login.

### E. Validation (FormRequest)
DILARANG melakukan validasi `$request->validate([...])` di dalam Controller.
*   **Wajib FormRequest**: Gunakan class `php artisan make:request` terpisah untuk memvalidasi input Store dan Update.
*   **Type Hinting**: Gunakan fitur PHP Type Hinting pada parameter function Service untuk meminimalisir bug tipe data.
    *   *Contoh*: `public function simpanData(Request $request, int $userId): array`

### F. Error Handling
Service tidak boleh membiarkan aplikasi "Crash/Whoops".
*   Gunakan block `try-catch` untuk operasi database.
*   Jika gagal (Catch Exception), return array dengan status `false` dan message error yang ramah (atau log error aslinya).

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
        // Logic diserahkan ke service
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
        // Sanitasi Input
        $data = $this->sanitizeData($request->all());
        
        // Handle File Upload
        if ($request->hasFile('Gambar')) {
            $upload = uploadFilePublic($request->file('Gambar'), 'barang');
            if ($upload['success']) $data['Gambar'] = $upload['filename'];
        }

        // Simpan ke DB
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
