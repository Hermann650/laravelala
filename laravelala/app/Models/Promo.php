<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model {
    public static function getPromo(): array {
        return ["15% discount for All Drinks", "Buy 2 snack get free fries"];
    }
}