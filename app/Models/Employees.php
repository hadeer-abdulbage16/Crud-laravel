<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Department;

class Employees extends Model
{
    //
    use HasFactory;
    protected $table='employees';
    protected $fillable = [ 'name',	'department',	'salary' , 'department_id' , 'image' ] ;

    function department(){
        return $this->belongsTo(department::class);
    }
}
