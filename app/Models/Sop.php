<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sop extends Model
{
    use SoftDeletes;
    
    protected $table = 'tbl_sop';

    protected $fillable = [
        'title',
        'content',
        'is_active',
    ];
}
