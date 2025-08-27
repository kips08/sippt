<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationMessage extends Model
{
    protected $table = "tbl_notification";
    protected $fillable = ["user_id", "no_order", "pesan", "status", "is_read", "created_at", "updated_at", "category", "module"];
    public $timestamps = true;

    protected $attributes = [
        'category' => 'api',
    ];
}
