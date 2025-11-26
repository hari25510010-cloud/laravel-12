<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserModel extends Model
{
    protected $table = 'm_user';
    protected $primaryKey = 'user_id';   // ← WAJIB!
    public $timestamps = false;           // karena created_at & updated_at NULL

    protected $fillable = [
        'level_id',
        'username',
        'nama',
        'password'
    ];
    public function level(): BelongsTo
    {
        return $this->belongsTo(LevelModel::class, 'level_id', 'level_id');
    }
}