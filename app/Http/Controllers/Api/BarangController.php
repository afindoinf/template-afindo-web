<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BarangService;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    protected $service;

    public function __construct(BarangService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $result = $this->service->getPaginatedList(
            [
                'search' => $request->input('search', ''),
                'IDProdukTipe' => $request->input('IDProdukTipe', ''),
            ],
            (int) $request->input('page', 1),
            (int) $request->input('per_page', 10)
        );

        return response()->json($result, $result['code'] ?? 200);
    }

    public function show(string $id)
    {
        $result = $this->service->findById($id);

        return response()->json($result, $result['code'] ?? 200);
    }

    public function store(Request $request)
    {
        /**
         * param yang digunakan untuk post barang
         * - NamaBarang
         * - IDProdukTipe
         * - MinOrder
         * - Brand
         * - Package
         * - Manufacture
         * - NIE
         * - StatusRetur
         *
         * jika ingin upload gambar sertakan param ini (multipart/form-data):
         * - Gambar1, Gambar2, Gambar3, Gambar4
         */
        $hasFiles = $request->hasFile('Gambar1') || $request->hasFile('Gambar2') ||
            $request->hasFile('Gambar3') || $request->hasFile('Gambar4');

        $result = $hasFiles
            ? $this->service->saveWithFiles($request)
            : $this->service->create($request->all());

        return response()->json($result, $result['code'] ?? 200);
    }

    public function update(Request $request, string $id)
    {
        /**
         * param yang digunakan untuk post update barang
         * - NamaBarang
         * - IDProdukTipe
         * - MinOrder
         * - Brand
         * - Package
         * - Manufacture
         * - NIE
         * - StatusRetur
         *
         * jika ingin upload gambar sertakan param ini (multipart/form-data):
         * - Gambar1, Gambar2, Gambar3, Gambar4
         */
        $hasFiles = $request->hasFile('Gambar1') || $request->hasFile('Gambar2') ||
            $request->hasFile('Gambar3') || $request->hasFile('Gambar4');

        if ($hasFiles) {
            $request->merge(['IDBarang' => my_encrypt($id)]);
            $result = $this->service->saveWithFiles($request);
        } else {
            $result = $this->service->update($id, $request->all());
        }

        return response()->json($result, $result['code'] ?? 200);
    }

    public function destroy(string $id)
    {
        $result = $this->service->delete($id);

        return response()->json($result, $result['code'] ?? 200);
    }

    public function harga(string $id)
    {
        $result = $this->service->getHargaInfo($id);

        return response()->json($result, $result['code'] ?? 200);
    }

    public function hargaStore(Request $request, string $id)
    {
        /**
         * contoh JSON param untuk post harga satuan
         *
         * @example
         * {
         *   "IDSatuan": ["S001", "S002"],
         *   "HargaBeli": [1000, 2000],
         *   "HargaJual": [1500, 2500],
         *   "Konversi": [1, 10],
         *   "IsDefault": [1, 0],
         *   "ProsenMargin": [10, 15]
         * }
         */
        $request->merge(['IDBarang' => my_encrypt($id)]);
        $result = $this->service->saveHarga($request);

        return response()->json($result, $result['code'] ?? 200);
    }

    public function diskon(string $id, string $idsatuan)
    {
        $result = $this->service->getDiskonInfo($id, $idsatuan);

        return response()->json($result, $result['code'] ?? 200);
    }

    public function diskonStore(Request $request, string $id, string $idsatuan)
    {
        /**
         * contoh JSON param untuk post diskon
         *
         * @example
         * {
         *   "JumlahBawah": [1, 10],
         *   "JumlahAtas":  [9, null],
         *   "ProsenDiskon":[5, 10]
         * }
         */
        $request->merge([
            'IDBarang' => my_encrypt($id),
            'IDSatuan' => my_encrypt($idsatuan),
        ]);
        $result = $this->service->saveDiskon($request);

        return response()->json($result, $result['code'] ?? 200);
    }
}
