<?php
namespace Alexusmai\LaravelFileManager\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class FileManagerController extends Controller
{
    public function ckeditor(...$args): Response
    {
        return response()->json(['stub' => 'Alexusmai\LaravelFileManager\Controllers\FileManagerController@ckeditor'], 501);
    }
}
