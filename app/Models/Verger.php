<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verger extends Model
{
    use HasFactory;

    protected $table = 'verger';

    protected $primaryKey = 'refver';
    public $keyType = 'integer';
    public $incrementing = false;
    public $timestamps = false;


    public function users()
    {
        return $this->belongsToMany(User::class, 'user_verger', 'refver', 'id_user');
    }
    public function status()
    {
        return $this->hasMany(Status::class, 'refver', 'refver');
    }



    protected $fillable = [
        'refver',
        'nomver',
    ];
}
