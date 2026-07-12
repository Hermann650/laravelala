<?php
namespace App\Http\Controllers;

// Call the model
use App\Models\Menu;
use App\Models\Promo;
use App\Models\Restaurant;


class HomepageController extends Controller {
    private $restoModel;
    private $menuModel;
    private $promoModel;

    public function __construct() {
        $this->menuModel = new Menu();
        $this->restoModel = new Restaurant();
        $this->promoModel = new Promo();
    }

    public function index() {
        // Consume the model method and store into a variable
        $resto = $this->restoModel->getRestaurantName();
        $promo = $this->promoModel->getPromo();
        $menu = $this->menuModel->getMenu();
        $address = $this->restoModel->getRestaurantAddress();

        // Call the view with stored data 
        return view('welcome')
            ->with("resto", $resto)
            ->with("promo", $promo)
            ->with("menu", $menu)
            ->with("address", $address);
    } 
}