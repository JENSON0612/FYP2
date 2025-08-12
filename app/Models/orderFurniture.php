<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orderFurniture extends Model
{
    use HasFactory;
    protected $fillable =[
        'Fid',
        'Fname',
        'Fprice',
        'Fcustomization',
        'Fappointment',
    ];
}
