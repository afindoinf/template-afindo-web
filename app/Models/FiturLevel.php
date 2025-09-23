<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\MyModel;

class FiturLevel extends MyModel
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'fiturlevel';
    protected $primaryKey = ['KodeLevel', 'KodeFitur'];
    public $incrementing = false;

    protected $fillable = [
        'KodeLevel',
        'KodeFitur',
        'ViewData',
        'AddData',
        'EditData',
        'DeleteData',
        'PrintData'
    ];

    public function aksesLevel()
    {
        return $this->belongsTo(AksesLevel::class, 'KodeLevel', 'KodeLevel');
    }

    public function serverFitur()
    {
        return $this->belongsTo(ServerFitur::class, 'KodeFitur', 'KodeFitur');
    }
}
