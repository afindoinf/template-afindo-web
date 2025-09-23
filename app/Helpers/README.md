# Global Helper Functions

File ini berisi fungsi-fungsi helper global yang dapat digunakan di seluruh aplikasi Laravel.

## Fungsi yang Tersedia

### 1. displayNominal($nominal, $prefix = 'Rp. ')
Menampilkan nilai nominal dengan format mata uang.

```php
echo displayNominal(1500000); // Output: Rp. 1.500.000
echo displayNominal(2500000, 'USD '); // Output: USD 2.500.000
echo displayNominal(null); // Output: Rp. 0
```

### 2. formatNumber($number)
Memformat angka dengan pemisah ribuan.

```php
echo formatNumber(1500000); // Output: 1.500.000
echo formatNumber(null); // Output: 0
```

### 3. parseFormattedNumber($formattedNumber)
Mengubah string berformat kembali ke angka.

```php
echo parseFormattedNumber('1.500.000'); // Output: 1500000
echo parseFormattedNumber(''); // Output: 0
```

### 4. formatCurrency($amount)
Memformat mata uang tanpa prefix.

```php
echo formatCurrency(1500000); // Output: 1.500.000
echo formatCurrency(0); // Output: 0
```

### 5. formatDecimal($number, $decimals = 2)
Memformat angka dengan tempat desimal.

```php
echo formatDecimal(1500.75); // Output: 1.500,75
echo formatDecimal(1500.75, 1); // Output: 1.500,8
```

### 6. formatPercentage($number, $decimals = 2)
Memformat angka sebagai persentase.

```php
echo formatPercentage(15.5); // Output: 15,50%
echo formatPercentage(100, 0); // Output: 100%
```

### 7. formatFileSize($bytes, $precision = 2)
Memformat ukuran file dalam format yang mudah dibaca.

```php
echo formatFileSize(1024); // Output: 1.00 KB
echo formatFileSize(1048576); // Output: 1.00 MB
echo formatFileSize(1073741824); // Output: 1.00 GB
```

### 8. formatDate($date, $format = 'd/m/Y')
Memformat tanggal ke format Indonesia.

```php
echo formatDate('2024-01-15'); // Output: 15/01/2024
echo formatDate('2024-01-15', 'j F Y'); // Output: 15 January 2024
echo formatDate(null); // Output: -
```

### 9. formatDateTime($datetime, $format = 'd/m/Y H:i')
Memformat tanggal dan waktu ke format Indonesia.

```php
echo formatDateTime('2024-01-15 14:30:00'); // Output: 15/01/2024 14:30
echo formatDateTime('2024-01-15 14:30:00', 'j F Y, H:i'); // Output: 15 January 2024, 14:30
echo formatDateTime(null); // Output: -
```

## Penggunaan di Blade Template

Semua fungsi dapat langsung digunakan di template Blade:

```blade
<p>Harga: {{ displayNominal($product->price) }}</p>
<p>Stok: {{ formatNumber($product->stock) }}</p>
<p>Tanggal: {{ formatDate($product->created_at) }}</p>
<p>Ukuran File: {{ formatFileSize($file->size) }}</p>
```

## Penggunaan di Controller

Fungsi juga dapat digunakan di controller atau model:

```php
class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::find($id);
        $formattedPrice = displayNominal($product->price);
        
        return view('product.show', compact('product', 'formattedPrice'));
    }
}
```

## Catatan

- Semua fungsi telah dibungkus dengan `if (!function_exists())` untuk menghindari konflik
- Helper ini sudah terdaftar di `composer.json` dan akan dimuat otomatis
- Fungsi menggunakan format Indonesia (titik sebagai pemisah ribuan, koma sebagai pemisah desimal)