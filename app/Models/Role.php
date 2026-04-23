<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name'];

    // 🔗 Users
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // 🔗 Permissions
    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
}
