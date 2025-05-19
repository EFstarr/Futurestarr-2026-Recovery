<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests;
use App\Repository\Apis\UserApi;
use Illuminate\Support\Str;
use Mail;
use Illuminate\Http\Request;
use JWTAuth;
use Response;
use \Illuminate\Http\Response as Res;
use Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use PhpParser\Node\Stmt\TryCatch;
use PHPUnit\Framework\Exception;
use URL;
use File;
use DB;
use App\Traits\MailsendTrait;
use App\Models\BlogContent;
use App\Models\BlogComment;
use App\Models\TalentCatagory;
use App\Models\BlogSubscription;
use Auth;

class BlogController extends ApiController
{
    use MailsendTrait;

    public function blogCategory(){
        try{
            $categories = TalentCatagory::all();
            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Blog Categories!',
                'file_url' => env('APP_FILE_URL','http://www.futurestarr.com/'),
                'data' => $categories
            ]);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

      public function blogs(Request $request, $slug = '')
    {
        try {
            $catid = TalentCatagory::where('slug', $slug)->first();
            $per_page = $request->per_page ? $request->per_page : 10;
            
            if ($catid != null) {                
                $where_condition = ['cat_id' => $catid['id'], 'blog_status' => 1];
            } else {
                $where_condition = ['blog_status' => 1];
            }

            $data['blogs'] = BlogContent::with('getBlogCatagories')
                ->select('id', 'cat_id', 'title', 'slug', 'canonical_url', 'blog_img', 'author_first_name', 'author_last_name', 'blog_video', 'alt', 'author_image', 'meta_tags', 'meta_keywords', 'meta_description', 'blog_status', 'date')
                ->where($where_condition)
                ->paginate($per_page);

            $data['latest_blog'] = BlogContent::with('getBlogCatagories')
                ->select('id', 'cat_id', 'title', 'slug', 'canonical_url', 'blog_img', 'author_first_name', 'author_last_name', 'blog_video', 'alt', 'author_image', 'meta_tags', 'meta_keywords', 'meta_description', 'blog_status', 'date')
                ->where($where_condition)
                ->latest()
                ->first();

            $notification = [
                "home" => "0",
                "dashboard" => "1",
                "starrsearch" => "2",
                "talentmall" => "3",
                "socialbuzz" => "4"
            ];

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Blog listing!',
                'file_url' => env('APP_FILE_URL','http://www.futurestarr.com/'),
                'data' => $data,
                'notification' => $notification
            ]);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    // Other methods remain unchanged...
}
