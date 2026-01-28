<?php
namespace UniSharp\LaravelFilemanager\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class DownloadController extends Controller
{
    public function getDownload(...$args): Response
    {
        return response()->json(['stub' => 'UniSharp\LaravelFilemanager\Controllers\DownloadController@getDownload'], 501);
    }
}
