<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Habitat extends Model
{
    use HasFactory;

    protected $table = 'habitat';
    protected $primaryKey = 'id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id', 'name', 'location', 'description', 'capacity', 'status', 'note'
    ];

    public static function getRandom() {
        return self::inRandomOrder()->value('id');
    }
}
