<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    // Handle dynamic methods to prevent crashes
    public function __call($name, $arguments) {
        return response("Placeholder: BuyerController@{$name}", 200);
    }
    
    // Explicit index method usually required by routes
    public function index(Request $request) {
        return response("Placeholder: BuyerController@index", 200);
    }
}
