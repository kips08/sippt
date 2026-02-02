<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $table = "tbl_log";
    protected $fillable = ['user_name', 'id_satker', 'tanggal',	'activity', 'keterangan','created_by', 'role_id'];
}
