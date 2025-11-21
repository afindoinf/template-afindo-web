<?php

namespace App\Models;

use App\MyModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServerFitur extends MyModel
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'serverfitur';

    protected $primaryKey = 'KodeFitur';

    public $incrementing = true;

    protected $fillable = [
        'KodeFitur',
        'NoUrut',
        'NamaFitur',
        'KelompokFitur',
        'IsAktif',
        'Icon',
        'Slug',
        'Url',
        'Method',
    ];

    public function fiturLevel()
    {
        return $this->hasMany(FiturLevel::class, 'KodeFitur', 'KodeFitur');
    }
}
