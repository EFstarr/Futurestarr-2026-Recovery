<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class PaymentController extends Controller {
    public function __call($n, $a) { return response("Restored: PaymentController", 200); }
}
