<?php
namespace UniSharp\LaravelFilemanager\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class UploadController extends Controller
{
    public function upload(...$args): Response
    {
        return response()->json(['stub' => 'UniSharp\LaravelFilemanager\Controllers\UploadController@upload'], 501);
    }
}
