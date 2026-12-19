<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class RoleUser extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'role_usr';
    protected $primaryKey = 'id_role_usr';
    public $timestamps = true;
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'id_role','id_usr'
    ];
}
