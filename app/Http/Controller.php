<?php
namespace App\Http;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class Controller extends Controller {
    public function __call($n, $a) { return response("Restored: Controller", 200); }
}
