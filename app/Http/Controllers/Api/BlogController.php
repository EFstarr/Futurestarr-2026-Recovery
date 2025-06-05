<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests;
use App\Models\BlogComment;
use App\Models\BlogContent;
use App\Models\BlogSubscription;
use App\Models\TalentCatagory;
use App\Traits\MailsendTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Exception;

class BlogController extends ApiController
{
    use MailsendTrait;

    public function blogCategory()
    {
        try {
            $categories = TalentCatagory::all();
            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Blog Categories!',
                'file_url' => env('APP_FILE_URL', 'http://www.futurestarr.com/'),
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
            $per_page = $request->per_page ?? 10;

            $where = ['blog_status' => 1];
            if ($catid) {
                $where['cat_id'] = $catid->id;
            }

            $data['blogs'] = BlogContent::with('getBlogCatagories')
                ->select('id', 'cat_id', 'title', 'slug', 'canonical_url', 'blog_img', 'author_first_name', 'author_last_name', 'blog_video', 'alt', 'author_image', 'meta_tags', 'meta_keywords', 'meta_description', 'blog_status', 'date')
                ->where($where)
                ->paginate($per_page);

            $data['latest_blog'] = BlogContent::with('getBlogCatagories')
                ->select('id', 'cat_id', 'title', 'slug', 'canonical_url', 'blog_img', 'author_first_name', 'author_last_name', 'blog_video', 'alt', 'author_image', 'meta_tags', 'meta_keywords', 'meta_description', 'blog_status', 'date')
                ->where($where)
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
                'file_url' => env('APP_FILE_URL', 'http://www.futurestarr.com/'),
                'data' => $data,
                'notification' => $notification
            ]);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    public function relatedBlogs(Request $request, $slug = '')
    {
        try {
            $per_page = $request->per_page ?? 10;
            $catid = TalentCatagory::where('slug', $slug)->first();
            $where = ['cat_id' => $catid->id ?? 0, 'blog_status' => 1];

            $data['blogs'] = BlogContent::with('getBlogCatagories')
                ->select('id', 'cat_id', 'title', 'slug', 'canonical_url', 'blog_img', 'author_first_name', 'author_last_name', 'blog_video', 'alt', 'author_image', 'meta_tags', 'meta_keywords', 'meta_description', 'blog_status', 'date')
                ->where($where)
                ->where('id', '!=', $request->current_blog_id)
                ->paginate($per_page);

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Related Blogs',
                'file_url' => env('APP_FILE_URL', 'http://www.futurestarr.com/'),
                'data' => $data
            ]);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    public function blogById(Request $request, $cat_slug = '', $blog_slug = '')
    {
        try {
            $blogData = BlogContent::with(['getBlogCatagories'])
                ->where(['slug' => $blog_slug])
                ->first();

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Blog detailed data!',
                'file_url' => env('APP_FILE_URL', 'http://www.futurestarr.com/'),
                'data' => $blogData
            ]);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    public function getComment(Request $request, $cat, $slug)
    {
        try {
            $per_page = $request->per_page ?? 10;
            $blog = BlogContent::where('slug', $slug)->first();

            $comments = BlogComment::with('getCommentUser')
                ->where('blog_id', $blog->id)
                ->where('status', 1)
                ->paginate($per_page);

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Blog Comments',
                'file_url' => env('APP_FILE_URL', 'http://www.futurestarr.com/'),
                'data' => $comments
            ]);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    public function addComment(BlogRequest $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'blog_id' => 'required|numeric|min:1',
                'message' => 'required|string'
            ]);

            if ($validator->fails()) {
                return $this->respondValidationError('Fields Validation Failed.', $validator);
            }

            $comment = BlogComment::create([
                'blog_id' => $request->blog_id,
                'message' => $request->message,
                'user_id' => Auth::id(),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id()
            ]);

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Add Blog Comment',
                'file_url' => env('APP_FILE_URL', 'http://www.futurestarr.com/'),
                'data' => $comment
            ]);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    public function blogSubscribe(BlogSubscribeRequest $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'email' => 'required|email'
            ]);

            if ($validator->fails()) {
                return $this->respondValidationError('Fields Validation Failed.', $validator);
            }

            $sub = BlogSubscription::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email
            ]);

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Add blog subscribe',
                'file_url' => env('APP_FILE_URL', 'http://www.futurestarr.com/'),
                'data' => $sub
            ]);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }
}
