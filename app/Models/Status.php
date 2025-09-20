<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $table = 'status';
    protected $primaryKey = 'refver'; // Assuming refver is the primary key
    public $keyType = 'integer';
    public $incrementing = false;
    public $timestamps = false;

    // Status belongs to a Verger
    public function verger()
    {
        return $this->belongsTo(Verger::class, 'refver', 'refver');
    }

    protected $fillable = [
        'refver',
        'numver',
        'dtver',
        'codvar',
        'nomvar',
        'pdrec',
        'pdexp',
        'pdeca',
        'pdfre',
    ];
}

