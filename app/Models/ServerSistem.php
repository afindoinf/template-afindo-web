<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServerSistem extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'serversistem';

    protected $primaryKey = 'NoSetting';

    public $incrementing = false;

    protected $fillable = [
        'NoSetting',
        'NamaSetting',
        'Value1',
        'Value2',
        'Value3',
    ];

    public function getNoSetting()
    {
        return $this->createIdInt('NoSetting', $this->table);
    }

    public static function getKopCetak()
    {
        return (new static)->getRows([
            'where' => [
                ['Value3', 'perusahaan'],
            ],
        ], true)['data'];
    }

    public static function getBank()
    {
        return (new static)->getRows([
            'where' => [
                ['Value3', 'bank'],
            ],
        ], true)['data'];
    }
}
