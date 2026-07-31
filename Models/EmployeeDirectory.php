<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model read-only ba view "v_employee_directory" — kombina employees +
 * role + departamentu + diresaun + manager iha query ida deit, atu
 * DataTable server-side la presiza halo N+1 query.
 */
class EmployeeDirectory extends Model
{
    protected $table = 'v_employee_directory';

    public $timestamps = false;
    public $incrementing = false; // view — la iha sequence/auto-increment loloos

    protected $casts = [
        'hired_at' => 'date',
    ];

    /** View ida-ne'e read-only — proteje husi save/delete aksidental */
    public function save(array $options = [])
    {
        throw new \RuntimeException('v_employee_directory mak view read-only — uza model Employee atu edita dadus.');
    }

    public function delete()
    {
        throw new \RuntimeException('v_employee_directory mak view read-only — uza model Employee atu hasai dadus.');
    }
}
