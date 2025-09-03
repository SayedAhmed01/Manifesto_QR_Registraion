<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitors extends Model
{
   protected $table = 'menifest_participaints';
    protected $primaryKey = 'UniqueCode';  // Your actual primary key column name
    public $incrementing = false;          // If this key is NOT an auto-increment integer
    protected $keyType = 'string';  
    public $timestamps = false;

}
