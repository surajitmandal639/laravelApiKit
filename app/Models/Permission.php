<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['name', 'slug'];

    // 🔗 Role relation
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    // 🔗 User relation (override)
    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('type');
    }
}


