<?php

namespace App\Services;

use App\Models\DiskonBarang;
use App\Models\HargaSatuan;
use App\Models\MstBarang;
use App\Models\MstProdukTipe;
use App\Models\MstSatuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Stevebauman\Purify\Facades\Purify;
use Yajra\DataTables\Facades\DataTables;

class BarangService
{
    protected $model;

    public function __construct(MstBarang $model)
    {
        $this->model = $model;
    }

    public function getPaginatedList(array $filters, int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $filters = $this->sanitizeFilters($filters);

        $baseQuery = $this->buildBaseBarangQuery($filters);
        $dataQuery = $this->buildBaseBarangQuery($filters)
            ->with([
                'mstProdukTipe' => function ($q) {
                    $q->select('IDProdukTipe', 'NamaProdukTipe');
                },
                'defaultHarga' => function ($q) {
                    $q->select('IDBarang', 'HargaBeli', 'HargaJual');
                },
            ])
            ->select(['mstbarang.*']);

        $offset = ($page - 1) * $perPage;

        $total = (clone $baseQuery)->count();
        $data = (clone $dataQuery)->skip($offset)->take($perPage)->get();
        foreach ($data as $item) {
            $item->setAttribute('NamaProdukTipe', optional($item->mstProdukTipe)->NamaProdukTipe);
            $item->setAttribute('HargaBeli', optional($item->defaultHarga)->HargaBeli);
            $item->setAttribute('HargaJual', optional($item->defaultHarga)->HargaJual);
        }

        return [
            'status' => true,
            'message' => 'Berhasil Mengambil Data!',
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => (int) ceil($total / $perPage),
                'from' => $total ? $offset + 1 : 0,
                'to' => min($offset + $perPage, $total),
            ],
            'code' => 200,
        ];
    }

    public function getDatatableList(array $params)
    {
        $params['cari'] = Purify::clean($params['cari'] ?? '');
        $params['IDProdukTipe'] = Purify::clean($params['IDProdukTipe'] ?? '');

        $query = $this->model->newQuery()
            ->active()
            ->with([
                'mstProdukTipe' => function ($q) {
                    $q->select('IDProdukTipe', 'NamaProdukTipe');
                },
                'defaultHarga' => function ($q) {
                    $q->select('IDBarang', 'HargaBeli', 'HargaJual');
                },
            ])
            ->select(['mstbarang.*']);

        if (! empty($params['IDProdukTipe'])) {
            $query->where('mstbarang.IDProdukTipe', '=', $params['IDProdukTipe']);
        }

        $this->applySearch($query, $params['cari'] ?? '');

        $datatable = DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('NamaProdukTipe', function ($row) {
                return optional($row->mstProdukTipe)->NamaProdukTipe;
            })
            ->addColumn('HargaBeli', function ($row) {
                return formatRupiah(optional($row->defaultHarga)->HargaBeli);
            })
            ->addColumn('HargaJual', function ($row) {
                return formatRupiah(optional($row->defaultHarga)->HargaJual);
            });
        if (isset($params['pre_datatable']) && is_callable($params['pre_datatable'])) {
            $datatable = $params['pre_datatable']($datatable);
        }

        try {
            return $datatable->make(true);
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => $e->getMessage(),
                'code' => 500,
            ];
        }
    }

    protected function buildBaseBarangQuery(array $filters)
    {
        $query = $this->model->newQuery()->active();
        if (! empty($filters['IDProdukTipe'])) {
            $query->where('mstbarang.IDProdukTipe', '=', $filters['IDProdukTipe']);
        }
        $this->applySearch($query, $filters['search'] ?? '');

        return $query;
    }

    public function findById(string $id): array
    {
        $data = $this->model->newQuery()
            ->with([
                'mstProdukTipe' => function ($q) {
                    $q->select('IDProdukTipe', 'NamaProdukTipe');
                },
                'defaultHarga' => function ($q) {
                    $q->select('IDBarang', 'HargaBeli', 'HargaJual');
                },
            ])
            ->where('mstbarang.IDBarang', '=', $id)
            ->select(['mstbarang.*'])->first();
        if ($data) {
            $data->setAttribute('NamaProdukTipe', optional($data->mstProdukTipe)->NamaProdukTipe);
            $data->setAttribute('HargaBeli', optional($data->defaultHarga)->HargaBeli);
            $data->setAttribute('HargaJual', optional($data->defaultHarga)->HargaJual);
        }

        return [
            'status' => (bool) $data,
            'message' => $data ? 'Berhasil Mengambil Data!' : 'Data tidak ditemukan',
            'data' => $data,
            'code' => $data ? 200 : 404,
        ];
    }

    public function create(array $data): array
    {
        $payload = $this->sanitizeData([
            'NamaBarang' => $data['NamaBarang'] ?? null,
            'KodeBarang' => $data['KodeBarang'] ?? null,
            'IDProdukTipe' => $data['IDProdukTipe'] ?? null,
            'MinOrder' => $data['MinOrder'] ?? null,
            'Brand' => $data['Brand'] ?? null,
            'Package' => $data['Package'] ?? null,
            'Manufacture' => $data['Manufacture'] ?? null,
            'NIE' => $data['NIE'] ?? null,
            'StatusRetur' => $data['StatusRetur'] ?? null,
        ]);
        $payload['IDBarang'] = ! empty($data['IDBarang']) ? Purify::clean($data['IDBarang']) : $this->generateCode();
        if (empty($payload['KodeBarang'])) {
            $payload['KodeBarang'] = $payload['IDBarang'];
        }
        $created = $this->model->create($payload);

        return [
            'status' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $created,
            'code' => 200,
        ];
    }

    public function update(string $id, array $data): array
    {
        $payload = $this->sanitizeData([
            'NamaBarang' => $data['NamaBarang'] ?? null,
            'KodeBarang' => $data['KodeBarang'] ?? null,
            'IDProdukTipe' => $data['IDProdukTipe'] ?? null,
            'MinOrder' => $data['MinOrder'] ?? null,
            'Brand' => $data['Brand'] ?? null,
            'Package' => $data['Package'] ?? null,
            'Manufacture' => $data['Manufacture'] ?? null,
            'NIE' => $data['NIE'] ?? null,
            'StatusRetur' => $data['StatusRetur'] ?? null,
        ]);
        $barang = $this->model->find($id);
        if (! $barang) {
            return [
                'status' => false,
                'message' => 'Data tidak ditemukan',
                'code' => 404,
            ];
        }
        $barang->fill($payload);
        $barang->save();

        return [
            'status' => true,
            'message' => 'Data berhasil diperbarui',
            'data' => $barang,
            'code' => 200,
        ];
    }

    public function delete(string $id): array
    {
        $deleted = $this->model->where('IDBarang', $id)->delete();

        return [
            'status' => (bool) $deleted,
            'message' => $deleted ? 'Data berhasil dihapus' : 'Data tidak ditemukan',
            'code' => $deleted ? 200 : 404,
        ];
    }

    public function saveWithFiles(Request $request): array
    {
        $payload = $this->sanitizeData([
            'NamaBarang' => $request->input('NamaBarang'),
            'KodeBarang' => $request->input('KodeBarang'),
            'IDProdukTipe' => $request->input('IDProdukTipe'),
            'MinOrder' => $request->input('MinOrder'),
            'Brand' => $request->input('Brand'),
            'Package' => $request->input('Package'),
            'Manufacture' => $request->input('Manufacture'),
            'NIE' => $request->input('NIE'),
            'StatusRetur' => $request->input('StatusRetur'),
        ]);
        $idEnc = $request->input('IDBarang');
        $id = $idEnc ? Purify::clean(my_decrypt($idEnc)) : null;
        if (! $id) {
            $id = $this->generateCode();
        }
        $payload['IDBarang'] = $id;
        if (empty($payload['KodeBarang'])) {
            $payload['KodeBarang'] = $id;
        }

        foreach (['Gambar1', 'Gambar2', 'Gambar3', 'Gambar4'] as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $file = $request->file($field);
                $name = uniqid().'_'.time().'.'.$file->getClientOriginalExtension();
                if (! Storage::exists('public/barang')) {
                    Storage::makeDirectory('public/barang');
                }
                $file->storeAs('public/barang', $name);
                $payload[$field] = $name;
            }
        }

        $existing = $this->model->find($id);
        if ($existing) {
            foreach (['Gambar1', 'Gambar2', 'Gambar3', 'Gambar4'] as $field) {
                if ($request->hasFile($field) && ! empty($existing->{$field})) {
                    $old = $existing->{$field};
                    if ($old) {
                        Storage::delete('public/barang/'.$old);
                    }
                }
            }
            $existing->fill($payload);
            $existing->save();

            return [
                'status' => true,
                'message' => 'Data berhasil diperbarui',
                'data' => $existing,
                'code' => 200,
            ];
        }

        $created = $this->model->create($payload);

        return [
            'status' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $created,
            'code' => 200,
        ];
    }

    public function getFormData(?string $id = null): array
    {
        $data = [];

        if ($id) {
            $result = $this->findById($id);
            $barang = $result['data'] ?? null;
            if ($barang) {
                foreach (['Gambar1', 'Gambar2', 'Gambar3', 'Gambar4'] as $field) {
                    $val = $barang->{$field} ?? null;
                    if ($val && is_string($val)) {
                        $val = str_replace(['public/barang/', 'storage/barang/'], '', $val);
                        $barang->{$field} = basename($val);
                    }
                }
            }
            $data['barang'] = $barang ? $barang->toArray() : null;
        } else {
            $data['kode'] = $this->generateCode();
        }

        $produkTipeModel = new MstProdukTipe;
        $data['produkTipeList'] = $produkTipeModel->newQuery()
            ->select(['IDProdukTipe', 'NamaProdukTipe'])
            ->where('IsAktif', '=', 1)
            ->get();

        return $data;
    }

    public function generateCode(): string
    {
        return $this->model->getKode();
    }

    public function getHargaInfo(string $id): array
    {
        $barang = $this->model->newQuery()
            ->with(['mstProdukTipe' => function ($q) {
                $q->select('IDProdukTipe', 'NamaProdukTipe');
            }])
            ->select(['mstbarang.IDBarang', 'mstbarang.NamaBarang', 'mstbarang.IDProdukTipe'])
            ->where('mstbarang.IDBarang', '=', $id)
            ->first();
        if ($barang) {
            $barang->setAttribute('NamaProdukTipe', optional($barang->mstProdukTipe)->NamaProdukTipe);
        }

        $satuan = (new MstSatuan)->newQuery()
            ->where('IsAktif', '=', 1)
            ->orderBy('NamaSatuan')
            ->get();

        $harga = (new HargaSatuan)->newQuery()
            ->ofBarang($id)
            ->defaultFirst()
            ->get();
        $counts = DB::table('itemtransaksi')
            ->select('IDSatuan', DB::raw('COUNT(*) as cnt'))
            ->where('IDBarang', '=', $id)
            ->groupBy('IDSatuan')
            ->pluck('cnt', 'IDSatuan');
        $harga->load(['mstSatuan' => function ($q) {
            $q->select('IDSatuan', 'NamaSatuan');
        }]);
        foreach ($harga as $h) {
            $h->setAttribute('transaction_count', $counts[$h->IDSatuan] ?? 0);
            $h->setAttribute('NamaSatuan', optional($h->mstSatuan)->NamaSatuan);
        }

        return [
            'status' => true,
            'message' => 'Berhasil Mengambil Data!',
            'data' => $barang,
            'satuan' => $satuan,
            'hargasatuan' => $harga,
            'code' => 200,
        ];
    }

    protected function applySearch($query, ?string $term = null): void
    {
        if (! $term) {
            return;
        }
        $query->where(function ($q) use ($term) {
            $q->where('mstbarang.NamaBarang', 'LIKE', "%$term%")
                ->orWhere('mstbarang.KodeBarang', 'LIKE', "%$term%")
                ->orWhere('mstbarang.Brand', 'LIKE', "%$term%");
        });
    }

    public function saveHarga(Request $request): array
    {
        $id = Purify::clean(my_decrypt($request->input('IDBarang')));
        $idsatuan = array_map(fn ($v) => Purify::clean($v), (array) $request->input('IDSatuan', []));
        $hargaBeli = array_map(fn ($v) => (float) Purify::clean((string) $v), (array) $request->input('HargaBeli', []));
        $hargaJual = array_map(fn ($v) => (float) Purify::clean((string) $v), (array) $request->input('HargaJual', []));
        $konversi = array_map(fn ($v) => (float) Purify::clean((string) $v), (array) $request->input('Konversi', []));
        $isDefault = array_map(fn ($v) => (int) Purify::clean((string) $v), (array) $request->input('IsDefault', []));
        $prosenMargin = array_map(fn ($v) => (float) Purify::clean((string) $v), (array) $request->input('ProsenMargin', []));

        DB::beginTransaction();
        try {
            $rows = [];
            for ($i = 0; $i < count($idsatuan); $i++) {
                $rows[] = [
                    'IDSatuan' => $idsatuan[$i],
                    'IDBarang' => $id,
                    'HargaBeli' => (float) ($hargaBeli[$i] ?? 0),
                    'HargaJual' => (float) ($hargaJual[$i] ?? 0),
                    'Konversi' => (float) ($konversi[$i] ?? 1),
                    'IsDefault' => (int) ($isDefault[$i] ?? 0),
                    'ProsenMargin' => (float) ($prosenMargin[$i] ?? 0),
                ];
            }
            (new HargaSatuan)->upsert(
                $rows,
                ['IDSatuan', 'IDBarang'],
                ['HargaBeli', 'HargaJual', 'Konversi', 'IsDefault', 'ProsenMargin']
            );
            DB::commit();

            return [
                'status' => true,
                'message' => 'Harga berhasil disimpan',
                'code' => 200,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'status' => false,
                'message' => $e->getMessage(),
                'code' => 500,
            ];
        }
    }

    public function getDiskonInfo(string $idBarang, string $idSatuan): array
    {
        $data = (new HargaSatuan)->newQuery()
            ->with([
                'mstBarang' => function ($q) {
                    $q->select('IDBarang', 'NamaBarang');
                },
                'mstSatuan' => function ($q) {
                    $q->select('IDSatuan', 'NamaSatuan');
                },
            ])
            ->select(['IDBarang', 'IDSatuan', 'HargaBeli', 'LastHargaBeli', 'HargaJual'])
            ->where('hargasatuan.IDBarang', '=', $idBarang)
            ->where('hargasatuan.IDSatuan', '=', $idSatuan)
            ->first();
        if ($data) {
            $data->setAttribute('NamaBarang', optional($data->mstBarang)->NamaBarang);
            $data->setAttribute('NamaSatuan', optional($data->mstSatuan)->NamaSatuan);
        }

        $diskon = (new DiskonBarang)->newQuery()
            ->where('IDBarang', '=', $idBarang)
            ->where('IDSatuan', '=', $idSatuan)
            ->orderBy('JumlahBawah', 'asc')
            ->get();

        return [
            'status' => true,
            'message' => 'Berhasil Mengambil Data!',
            'data' => $data,
            'diskon' => $diskon,
            'code' => 200,
        ];
    }

    public function saveDiskon(Request $request): array
    {
        $idBarang = Purify::clean(my_decrypt($request->input('IDBarang')));
        $idSatuan = Purify::clean(my_decrypt($request->input('IDSatuan')));
        $jumlahBawah = array_map(fn ($v) => (int) Purify::clean((string) $v), (array) $request->input('JumlahBawah', []));
        $jumlahAtasRaw = (array) $request->input('JumlahAtas', []);
        $jumlahAtas = array_map(fn ($v) => ($v === null || $v === '' ? null : (int) Purify::clean((string) $v)), $jumlahAtasRaw);
        $prosenDiskon = array_map(fn ($v) => (float) Purify::clean((string) $v), (array) $request->input('ProsenDiskon', []));

        DB::beginTransaction();
        try {
            (new DiskonBarang)->newQuery()->where('IDBarang', $idBarang)->where('IDSatuan', $idSatuan)->delete();
            $urut = 1;
            for ($i = 0; $i < count($jumlahBawah); $i++) {
                (new DiskonBarang)->create([
                    'NoUrut' => $urut++,
                    'JumlahBawah' => (int) ($jumlahBawah[$i] ?? 1),
                    'JumlahAtas' => $jumlahAtas[$i] !== null && $jumlahAtas[$i] !== '' ? (int) $jumlahAtas[$i] : null,
                    'ProsenDiskon' => (float) ($prosenDiskon[$i] ?? 0),
                    'IDSatuan' => $idSatuan,
                    'IDBarang' => $idBarang,
                    'IsSeterusnya' => 0,
                ]);
            }
            DB::commit();

            return [
                'status' => true,
                'message' => 'Diskon berhasil disimpan',
                'code' => 200,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'status' => false,
                'message' => $e->getMessage(),
                'code' => 500,
            ];
        }
    }

    protected function sanitizeFilters(array $filters): array
    {
        return [
            'search' => Purify::clean($filters['search'] ?? ''),
            'IDProdukTipe' => Purify::clean($filters['IDProdukTipe'] ?? ''),
        ];
    }

    protected function sanitizeData(array $data): array
    {
        $sanitized = [];
        foreach ($data as $key => $value) {
            $sanitized[$key] = is_string($value) ? Purify::clean($value) : $value;
        }

        return $sanitized;
    }
}
