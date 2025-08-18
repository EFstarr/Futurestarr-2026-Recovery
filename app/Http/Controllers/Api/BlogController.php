<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    protected function respondStub(string $method, array $params = [])
    {
        return response()->json([
            'ok'      => false,
            'stub'    => true,
            'class'   => __CLASS__,
            'method'  => $method,
            'message' => 'Temporarily stubbed Blog API; real implementation pending.',
        ], 501);
    }

    public function __call($method, $params)
    {
        return $this->respondStub($method, $params);
    }

    public function addComment(Request $request, ...$rest)
    {
        return $this->respondStub(__FUNCTION__, func_get_args());
    }

    public function blogById(Request $request, ...$rest)
    {
        return $this->respondStub(__FUNCTION__, func_get_args());
    }

    public function blogCategory(Request $request, ...$rest)
    {
        return $this->respondStub(__FUNCTION__, func_get_args());
    }

    public function blogs(Request $request, ...$rest)
    {
        return $this->respondStub(__FUNCTION__, func_get_args());
    }

    public function blogSubscribe(Request $request, ...$rest)
    {
        return $this->respondStub(__FUNCTION__, func_get_args());
    }

    public function getComment(Request $request, ...$rest)
    {
        return $this->respondStub(__FUNCTION__, func_get_args());
    }

    public function relatedBlogs(Request $request, ...$rest)
    {
        return $this->respondStub(__FUNCTION__, func_get_args());
    }
}
