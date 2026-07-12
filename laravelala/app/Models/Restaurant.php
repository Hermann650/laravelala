<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model {
    public static function getRestaurantName(): string {
        return "Restaurant A";
    }

    public static function getRestaurantAddress(): object {
        return (object) [
            "streetname" => "Jl. Melati 24",
            "cityname" => "South Jakarta"
        ];
    }
}