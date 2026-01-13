<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employees;
class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentFactory> */
    use HasFactory;
     protected $table='department';
    protected $fillable = [ 'name' ] ;

    function employee()
    {
        return $this->hasMany(Employees::class);
    }
}
