<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';

    public $timestamps = false; // roles mesak iha created_at, laiha updated_at

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['code', 'name', 'hierarchy_level', 'description'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'role_id');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id');
    }
}
