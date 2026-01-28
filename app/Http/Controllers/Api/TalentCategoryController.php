<?php

namespace App\Http\Controllers\Api;

use App\Models\BuyerContacts;
use App\Models\BuyerProducts;
use App\Models\ContactUs;
use App\Models\PurchasedProduct;
use App\Models\SellerReport;
use App\Models\TalentAwards;
use App\Models\TalentCatagory;
use App\Models\TalentRiders;
use App\Models\Talents;
use App\Models\UserCarts;
use App\Traits\MailsendTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TalentCategoryController extends ApiController
{
    use MailsendTrait;

    private function fileUrl(): string
    {
        return (string) config('app.file_url', env('APP_FILE_URL', 'https://futurestarr.com'));
    }

    /** Category listing (id + name) */
    public function category(Request $request): JsonResponse
    {
        try {
            $categories = TalentCatagory::query()->select(['id', 'name'])->get();

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Category listing!',
                'data' => $categories,
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@category failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to load categories.');
        }
    }

    /** Marketplace categories (random 8, excluding ids 17/18) */
    public function futureStarrMarketplace(Request $request): JsonResponse
    {
        try {
            $rows = TalentCatagory::query()
                ->select(['id', 'name', 'slug', 'catagory_image_path', 'catagory_desc'])
                ->whereNotIn('id', [17, 18])
                ->inRandomOrder()
                ->limit(8)
                ->get();

            $data = $rows->map(static function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'catagory_image_path' => $category->catagory_image_path
                        ? 'assets/' . ltrim((string) $category->catagory_image_path, '/')
                        : null,
                    'catagory_desc' => Str::limit(strip_tags((string) $category->catagory_desc), 200),
                ];
            })->values();

            return response()->json([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Future starr marketplace listing!',
                'file_url' => $this->fileUrl(),
                'data' => $data,
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@futureStarrMarketplace failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to load marketplace categories.');
        }
    }

    /** Single category by id */
    public function categoryById(Request $request, $id = null): JsonResponse
    {
        try {
            if (empty($id)) {
                return $this->respondValidationError('Fields Validation Failed.', [
                    'id' => ['The id field is required.'],
                ]);
            }

            $category = TalentCatagory::query()->where('id', $id)->first();

            return response()->json([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Category info!',
                'file_url' => $this->fileUrl(),
                'data' => $category,
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@categoryById failed', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to load category.');
        }
    }

    /** Talents listing by category slug */
    public function talentsByCategory(Request $request, $slug = null): JsonResponse
    {
        try {
            if (empty($slug)) {
                return $this->respondValidationError('Fields Validation Failed.', [
                    'slug' => ['The slug field is required.'],
                ]);
            }

            $category = TalentCatagory::query()->select(['id'])->where('slug', $slug)->first();

            $talents = collect();
            if ($category) {
                $talents = Talents::with(['user', 'commercialMedia', 'sampleMedia'])
                    ->where([
                        'talent_category_id' => $category->id,
                        'approved' => 1,
                        'active' => 'Active',
                        'delete_flag' => '0',
                    ])
                    ->get();
            }

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Talent listing by category',
                'file_url' => $this->fileUrl(),
                'data' => $talents,
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@talentsByCategory failed', [
                'slug' => $slug,
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to load talents for category.');
        }
    }

    /** Single product info (talent by slug) */
    public function productByCategory(Request $request, $id = null): JsonResponse
    {
        try {
            if (empty($id)) {
                return $this->respondValidationError('Fields Validation Failed.', [
                    'id' => ['The id field is required.'],
                ]);
            }

            $talent = Talents::withCount(['getTalentRiders', 'getTalentAwards', 'getDownloads', 'talentComments'])
                ->with([
                    'commercialMedia',
                    'sampleMedia',
                    'productMedia',
                    'talentComments',
                    'getUserData',
                    'getTalentAwards',
                    'getTalentRiders',
                    'getDownloads',
                    'alreadyAwarded',
                    'selfRider',
                ])
                ->where(['slug' => $id, 'approved' => 1, 'active' => 'Active'])
                ->first();

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Product information!',
                'file_url' => $this->fileUrl(),
                'data' => $talent,
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@productByCategory failed', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to load product information.');
        }
    }

    /** Post talent award */
    public function postTalentAward(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'talent_id' => ['required', 'integer'],
                'user_id' => ['required', 'integer'],
            ]);

            if ($validator->fails()) {
                return $this->respondValidationError('Fields Validation Failed.', $validator->errors());
            }

            $check = TalentAwards::where([
                'user_id' => (int) $request->user_id,
                'talent_id' => (int) $request->talent_id,
            ])->first();

            if ($check) {
                return $this->respond([
                    'status' => 'success',
                    'status_code' => $this->getStatusCode(),
                    'message' => 'Already awarded this talent.',
                ]);
            }

            TalentAwards::create([
                'user_id' => (int) $request->user_id,
                'talent_id' => (int) $request->talent_id,
                'awards' => 1,
            ]);

            $awardCount = TalentAwards::where('talent_id', (int) $request->talent_id)->count();
            $talent = Talents::find((int) $request->talent_id);
            if ($talent) {
                $talent->award = $awardCount;
                $talent->save();
            }

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Award Added Successfully.',
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@postTalentAward failed', [
                'payload' => $request->all(),
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to post award.');
        }
    }

    /** Award listing */
    public function talentAwardListing($id = null): JsonResponse
    {
        try {
            if (empty($id)) {
                return $this->respondValidationError('Fields Validation Failed.', [
                    'id' => ['The id field is required.'],
                ]);
            }

            $list = TalentAwards::with(['awardBy'])->where('talent_id', (int) $id)->get();

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Talent Awards!',
                'file_url' => $this->fileUrl(),
                'data' => $list,
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@talentAwardListing failed', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to load awards.');
        }
    }

    /** Post rider */
    public function postTalentRider(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'talent_id' => ['required', 'integer'],
                'user_id' => ['required', 'integer'],
            ]);

            if ($validator->fails()) {
                return $this->respondValidationError('Fields Validation Failed.', $validator->errors());
            }

            $exists = TalentRiders::where([
                'user_id' => (int) $request->user_id,
                'talent_id' => (int) $request->talent_id,
            ])->first();

            if ($exists) {
                return $this->respond([
                    'status' => 'success',
                    'status_code' => $this->getStatusCode(),
                    'message' => 'You are already a rider.',
                ]);
            }

            $talentBy = Talents::where('id', (int) $request->talent_id)->pluck('user_id')->first();

            TalentRiders::create([
                'user_id' => (int) $request->user_id,
                'talent_id' => (int) $request->talent_id,
                'talent_by' => $talentBy,
                'rider' => '1',
            ]);

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Rider Added Successfully.',
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@postTalentRider failed', [
                'payload' => $request->all(),
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to post rider.');
        }
    }

    /** Rider listing */
    public function talentRiderListing($id = null): JsonResponse
    {
        try {
            if (empty($id)) {
                return $this->respondValidationError('Fields Validation Failed.', [
                    'id' => ['The id field is required.'],
                ]);
            }

            $list = TalentRiders::with(['rideBy'])->where('talent_id', (int) $id)->get();

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Talent Riders!',
                'file_url' => $this->fileUrl(),
                'data' => $list,
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@talentRiderListing failed', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to load riders.');
        }
    }

    /** Contact Me from product info */
    public function contactMe(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => ['required', 'string', 'max:255'],
                'message' => ['required', 'string'],
                'talent_id' => ['required', 'integer'],
                'user_id' => ['required', 'integer'],
            ]);

            if ($validator->fails()) {
                return $this->respondValidationError('Fields Validation Failed.', $validator->errors());
            }

            BuyerContacts::create([
                'msg_title' => (string) $request->title,
                'message' => (string) $request->message,
                'user_id' => (int) $request->user_id,
                'talent_id' => (int) $request->talent_id,
                'created_by' => (int) $request->user_id,
                'updated_by' => (int) $request->user_id,
            ]);

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Message sent successfully!',
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@contactMe failed', [
                'payload' => $request->all(),
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to send message.');
        }
    }

    /** Contact Us */
    public function contactus(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:50'],
                'phone' => ['required', 'numeric'],
                'email' => ['required', 'email'],
                'message' => ['required', 'string'],
                'g-recaptcha-response' => ['required'],
            ]);

            if ($validator->fails()) {
                return $this->respondValidationError('Fields Validation Failed.', $validator->errors());
            }

            ContactUs::create([
                'name' => (string) $request->name,
                'phone' => (string) $request->phone,
                'email' => (string) $request->email,
                'message' => (string) $request->message,
            ]);

            // best-effort notifications (non-fatal)
            try {
                $this->sendConfirmationMail((string) $request->email, (string) $request->name);
                $this->sendContactRequestMailToAdmin('custserv@futurestarr.com', 'Futurestarr', $request);
            } catch (\Throwable $ignored) {
            }

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Message sent successfully!',
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@contactus failed', [
                'payload' => $request->all(),
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to send message.');
        }
    }

    /** Report Seller */
    public function reportSeller(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'talent_id' => ['required', 'integer'],
                'user_id' => ['required', 'integer'],
                'comment' => ['required', 'string'],
            ]);

            if ($validator->fails()) {
                return $this->respondValidationError('Fields Validation Failed.', $validator->errors());
            }

            $check = SellerReport::where([
                'talent_id' => (int) $request->talent_id,
                'user_id' => (int) $request->user_id,
            ])->first();

            if ($check) {
                return $this->respond([
                    'status' => 'success',
                    'status_code' => $this->getStatusCode(),
                    'message' => 'You have already reported this seller.',
                ]);
            }

            SellerReport::create([
                'talent_id' => (int) $request->talent_id,
                'user_id' => (int) $request->user_id,
                'comment' => (string) $request->comment,
            ]);

            // best-effort notifications (non-fatal)
            try {
                $reporter = \App\User::find((int) $request->user_id);
                $reportName = $reporter ? trim(($reporter->first_name ?? '') . ' ' . ($reporter->last_name ?? '')) : '';
                $reportEmail = $reporter->email ?? null;

                $talent = Talents::with(['getUserData'])->find((int) $request->talent_id);
                $sellerEmail = $talent?->getUserData?->email ?? null;
                $sellerName = ($talent && $talent->getUserData)
                    ? trim(($talent->getUserData->first_name ?? '') . ' ' . ($talent->getUserData->last_name ?? ''))
                    : '';

                if ($sellerEmail) {
                    $this->sendSellerReportMailToAdmin(
                        $sellerEmail,
                        $sellerName,
                        (string) $request->comment,
                        $reportName,
                        $reportEmail
                    );
                }
            } catch (\Throwable $ignored) {
            }

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Seller Reported Successfully!.',
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@reportSeller failed', [
                'payload' => $request->all(),
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to report seller.');
        }
    }

    /** Add to cart */
    public function addtoCart(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'talent_id' => ['required', 'integer'],
                'user_id' => ['required', 'integer'],
            ]);

            if ($validator->fails()) {
                return $this->respondValidationError('Fields Validation Failed.', $validator->errors());
            }

            $userId = (int) $request->user_id;
            $talentId = (int) $request->talent_id;

            $talent = Talents::find($talentId);
            if (!$talent) {
                return $this->respondWithError('Talent not found.');
            }

            $alreadyPurchased = BuyerProducts::where([
                'buyer_id' => $userId,
                'talent_id' => $talentId,
                'active' => 1,
            ])->exists();

            if ($alreadyPurchased) {
                return $this->respond([
                    'status' => 'Info',
                    'status_code' => $this->getStatusCode(),
                    'message' => 'You have already purchased this product.',
                ]);
            }

            $cart = UserCarts::where([
                'status_id' => 1,
                'user_id' => $userId,
                'active' => 0,
            ])->where('status_id', '<>', 3)->first();

            if (!$cart) {
                $cart = UserCarts::create([
                    'user_id' => $userId,
                    'title' => 'cart_' . $userId,
                    'quantity' => 0,
                    'total_amount' => 0,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);
            }

            $exists = PurchasedProduct::where([
                'talent_id' => $talentId,
                'user_id' => $userId,
                'delete_flag' => 0,
            ])->exists();

            if ($exists) {
                return $this->respond([
                    'status' => 'Info',
                    'status_code' => $this->getStatusCode(),
                    'message' => 'Product already in the cart.',
                ]);
            }

            PurchasedProduct::create([
                'user_id' => $userId,
                'cart_id' => $cart->id,
                'talent_id' => $talentId,
                'title' => (string) $talent->title,
                'unit_price' => (float) $talent->price,
                'quantity' => 1,
                'total_amount' => (float) $talent->price,
            ]);

            $items = PurchasedProduct::where([
                'user_id' => $userId,
                'delete_flag' => '0',
            ])->get();

            UserCarts::where([
                'id' => $cart->id,
                'user_id' => $userId,
                'active' => 0,
            ])->where('status_id', '<>', 3)->update([
                'quantity' => (int) $items->sum('quantity'),
                'total_amount' => (float) $items->sum('total_amount'),
                'updated_at' => Carbon::now(),
            ]);

            return $this->respond([
                'status' => 'success',
                'status_code' => $this->getStatusCode(),
                'message' => 'Product added to cart.',
            ]);
        } catch (\Throwable $e) {
            Log::error('TalentCategoryController@addtoCart failed', [
                'payload' => $request->all(),
                'error' => $e->getMessage(),
            ]);

            return $this->respondWithError('Unable to add product to cart.');
        }
    }
}

