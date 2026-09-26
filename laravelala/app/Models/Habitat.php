<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Habitat extends Model
{
    public $timestamps = false; // set this as false, if your table doesnt have created at and updated at field or you just want to populate it manually
    protected $table = 'habitat';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name', 'location', 'description', 'capacity', 'status', 'note'
    ];

    public static function getHabitatStat()
    {
        return Habitat::select('name', 'capacity')
        ->where('status', 'operational')
        ->orderBy('capacity', 'desc')
        ->get();
    }

    public static function getNameLocationDescription()
    {
        return Habitat::select('name', 'location', 'description')
        ->orderBy('capacity', 'desc')
        ->limit(2)
        ->get();
    }

    public static function getHabCapStat()
    {
        return Habitat::select('name', 'capacity', 'status')
        ->orderBy('name', 'desc')
        ->first();
    }
}
