<?php
namespace App\Http\Controllers\backendcontroller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TalentMallController--OLD17 extends Controller
{
    protected function respondStub(string $method, array $params = [])
    {
        return response()->json([
            'ok'      => false,
            'stub'    => true,
            'class'   => __CLASS__,
            'method'  => $method,
            'message' => 'Temporarily stubbed controller; real implementation pending.',
        ], 501);
    }

    public function __call($method, $params)
    {
        return $this->respondStub($method, $params);
    }

    public function index(Request $request)
    {
        return $this->respondStub(__FUNCTION__, func_get_args());
    }
}
