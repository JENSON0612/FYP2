<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Furniture extends Model
{
    use HasFactory;
    protected $fillable = [
        'Fname',
        'Fdescription',
        'Fprice',
        'Fimage',
        'Ftags',
        'F3dModel',
        'Fheight',
        'Flength',
        'Fwidth',
    ];
}
