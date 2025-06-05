<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\{
    Talents, TalentView, PurchasedProduct, LivestreamVideo, TalentCatagory,
    TalentAwards, TalentRiders, BuyerContacts, UserCarts, Fanbase, Metatags
};
use Illuminate\Support\Facades\{
    Auth, Response, Validator, Crypt, DB, Session
};
use Carbon\Carbon;

class TalentMallController extends Controller
{
    public function index()
    {
        $categories = TalentCatagory::all();
        $metaTags = Metatags::where('page_title', 'Talent Mall')->first();

        return view('frontend.talentmall.index', compact('categories', 'metaTags'));
    }

    public function show(Request $request, $slug = '')
    {
        if ($request->ajax() || $request->has(['price', 'categories', 'stars'])) {
            $query = Talents::with('user', 'commercialMedia', 'sampleMedia')->approvedActive();

            if ($request->filled('categories')) {
                $query->whereIn('talent_category_id', $request->categories);
            }
            if ($request->filled('price')) {
                $query->whereBetween('price', [0, $request->price]);
            }
            if ($request->filled('stars')) {
                $query->whereIn('avg_rating', $request->stars);
            }

            $talents = $query->latest()->limit(9)->get();
            $totalCount = $query->count();

            return Response::json([
                'talents' => view('frontend.talentmall.ajax-list', compact('talents'))->render(),
                'load_more' => view('frontend.talentmall.show-more-button', compact('totalCount', 'talents'))->render(),
                'customClass' => $talents->isEmpty() ? 'talent_list' : ''
            ]);
        } else {
            $categories = TalentCatagory::all();
            $category = TalentCatagory::where('slug', $slug)->firstOrFail();

            $talents = Talents::with('user', 'commercialMedia', 'sampleMedia')
                ->approvedActive()
                ->where('talent_category_id', $category->id)
                ->latest()->limit(9)->get();

            $metaTags = Metatags::where(['type' => 'Categories', 'page_title' => $category->name])->first();
            $totalCount = Talents::approvedActive()->where('talent_category_id', $category->id)->count();

            return view('frontend.talentmall.info', compact('categories', 'talents', 'metaTags', 'category', 'totalCount'));
        }
    }



public function productInfo(Request $request, $slug)
{
    $talent = Talents::withCount(['getTalentRiders', 'getTalentAwards', 'getDownloads'])
        ->with([
            'commercialMedia', 'sampleMedia', 'productMedia', 'talentComments',
            'getUserData', 'getTalentAwards', 'getTalentRiders', 'getDownloads',
            'alreadyAwarded', 'selfRider'
        ])
        ->approvedActive()
        ->where('slug', $slug)
        ->firstOrFail();

    $ip = $request->ip();
    TalentView::firstOrCreate(['ip_address' => $ip, 'talent_id' => $talent->id]);
    $talent->increment('view');

    // Continue with rest of your logic...
}
// 🎯 Get similar talents from same category, excluding the current one

}
    // Fetch talent
{
    // Safely fetch the talent by slug or fail immediately
    $talent = Talents::with(['commercialMedia', 'sampleMedia'])
        ->where('slug', $slug)
        ->firstOrFail();

    // Record view if it doesn't already exist for this IP address
    TalentView::firstOrCreate([
        'ip_address' => $request->ip(),
        'talent_id'  => $talent->id,
    ]);

    // Increment view count directly on the talent
    $talent->increment('view');

    // Retrieve related, active talents excluding the current one
    $similarTalents = Talents::with(['commercialMedia', 'sampleMedia'])
        ->where('talent_category_id', $talent->talent_category_id)
        ->where('id', '!=', $talent->id)
        ->where('active', 'Active')
        ->where('approved', 1)
        ->inRandomOrder()
        ->limit(6)
        ->get();

    return view('frontend.talentmall.product-info', compact('talent', 'similarTalents'));
}

    // ✅ FIXED: Safe cart check only if user is logged in
    $checkItemInCart = 0;
    if (Auth::check()) {
        $checkItemInCart = PurchasedProduct::where([
            'talent_id'   => $talent->id,
            'user_id'     => Auth::id(),
            'delete_flag' => 0,
        ])->count();
    }

    // Prepare meta tags
    $metaTags = [
        'title'       => $talent->title,
        'description' => $talent->product_info,
        'keywords'    => $talent->title,
        'og_image'    => optional($talent->commercialMedia->first())->image_path ?? '',
        'og_video'    => optional($talent->sampleMedia->first())->path_name ?? ''
    ];

    // Livestream data
    $livestream_data_get = LivestreamVideo::where('user_id', $talent->getUserData->id ?? null)->first();

    // Return view
    return view('frontend.talentmall.product-info', compact(
        'talent', 'similarTalent', 'checkItemInCart', 'metaTags', 'livestream_data_get'
    ));

    {
        if (!Auth::check()) {
            Session::flash('info', 'You must be logged in.');
            return redirect('/');
        }

        try {
            $talentId = Crypt::decryptString($request->talent_id);
            $userId = Auth::id();

            if (!TalentAwards::where(['talent_id' => $talentId, 'user_id' => $userId])->exists()) {
                TalentAwards::create([
                    'talent_id' => $talentId,
                    'user_id' => $userId,
                    'awards' => 1
                ]);
            }

            $awardCount = TalentAwards::where('talent_id', $talentId)->count();
            Talents::where('id', $talentId)->update(['award' => min($awardCount, 5)]);

            return Response::json(['success' => 'Award added successfully.']);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Unable to process award.']);
        }
    }

    {
        if (!Auth::check()) {
            Session::flash('info', 'You must be logged in.');
            return redirect(url()->full());
        }

        try {
            $talentId = Crypt::decryptString($request->talent_id);
            $userId = Auth::id();
            $talentBy = Talents::where('id', $talentId)->value('user_id');

            if (!TalentRiders::where(['user_id' => $userId, 'talent_id' => $talentId])->exists()) {
                TalentRiders::create([
                    'talent_id' => $talentId,
                    'talent_by' => $talentBy,
                    'user_id' => $userId,
                    'rider' => 1
                ]);

                Fanbase::firstOrCreate(['follower' => $userId, 'following' => $talentBy]);

                $message = [
                    'sender' => Auth::user()->name,
                    'name' => Talents::find($talentId)->getUserData->name ?? '',
                    'email' => Talents::find($talentId)->getUserData->email ?? '',
                    'content' => ''
                ];
                $this->triggerRiderEmail($message);

                return Response::json(['success' => 'Rider added successfully.']);
            }

            return Response::json(['info' => 'You are already a rider for this talent.']);
        } catch (\Exception $e) {
            return Response::json(['error' => 'An error occurred.']);
        }
    }

    {
        if (!Auth::check()) {
            Session::flash('info', 'You must be logged in.');
            return redirect('/');
        }

        if ($request->ajax()) {
            $request->validate([
                'message_title' => 'required|string|max:255',
                'message' => 'required|string|max:1000',
                'talent_id' => 'required|exists:talents,id'
            ]);

            $messageData = [
                'user_id' => Auth::id(),
                'talent_id' => $request->talent_id,
                'msg_title' => $request->message_title,
                'message' => $request->message,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id()
            ];

            BuyerContacts::create($messageData);

            ChatMessage::create([
                'sent_by' => Auth::id(),
                'received_by' => Talents::find($request->talent_id)->user_id,
                'message' => $request->message
            ]);

            return Response::json(['success' => 'Message sent successfully.']);
        }

        return Response::json(['error' => 'Bad request.']);
    }

    {
        if (!Auth::check()) {
            Session::flash('info', 'You must be logged in.');
            return redirect('/');
        }

        $talent = Talents::findOrFail($request->talent_id);
        $userId = Auth::id();

        if (PurchasedProduct::where(['talent_id' => $talent->id, 'user_id' => $userId])->exists()) {
            return Response::json(['info' => 'Already purchased.']);
        }

        $cart = UserCarts::firstOrCreate(
            ['user_id' => $userId, 'active' => 0, 'status_id' => 1],
            ['title' => 'cart_' . $userId, 'quantity' => 0, 'total_amount' => 0]
        );

        PurchasedProduct::firstOrCreate([
            'user_id' => $userId,
            'cart_id' => $cart->id,
            'talent_id' => $talent->id,
            'title' => $talent->title,
            'unit_price' => $talent->price,
            'quantity' => 1,
            'total_amount' => $talent->price
        ]);

        return Response::json(['success' => 'Product added to cart.']);
    }

    {
        if ($request->filled('id')) {
            return Response::json([
                'url' => route('talent.productInfo', Crypt::encryptString($request->id))
            ]);
        }

        return Response::json(['error' => 'Missing product ID.']);
    }
use App\Http\Controllers\Controller;

use App\Traits\MailsendTrait;
use App\User;

{

/**
 * Display the talent mall homepage.
 *
 * @return \Illuminate\View\View
 */

{
    $categories = TalentCategory::whereNotIn('id', [17, 18])->get();
    $metaTags   = Metatags::where('page_title', 'Talent Mall')->first();

    return view('frontend.talentmall.index', [
        'categories' => $categories,
        'metaTags'   => $metaTags,
    ]);
}
}


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    {
        //
    }

    
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    {
        if(!empty($request->all()) && $request->has('page') == '') {
            
            $talentList = '';
            $talentListArr = [];
            $price = !empty($request['price'])?$request['price']:0;
            $categories = !empty($request['categories'])?$request['categories']:0;
            $star = !empty($request['stars'])?$request['stars']:0;
            $min_price = 0;
            $max_price = $price;
            $condition = ['approved' => 1 , 'active' =>'Active'];
            
            if(empty($price) && empty($star)) {
                
                //DB::enableQueryLog();
                $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','userLivestream','commercialMedia','sampleMedia')->where($condition)->WhereIn('talent_category_id',$categories)->limit(9)->orderBy('id', 'DESC')->get();
                $query = DB::getQueryLog();
                //dd($query);
                $totalCount = Talents::where($condition)->WhereIn('talent_category_id',$categories)->get();
        
             } else if(!empty($price) && empty($star)) {
                
                //DB::enableQueryLog();
                $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','userLivestream','commercialMedia','sampleMedia')->where($condition)->WhereIn('talent_category_id',$categories)->whereBetween('price', [$min_price, $max_price])->limit(9)->orderBy('id', 'DESC')->get();
                $query = DB::getQueryLog();
                //dd($query);
                $totalCount = Talents::where($condition)->WhereIn('talent_category_id',$categories)->whereBetween('price', [$min_price, $max_price])->get();


             } else if(empty($price) && !empty($star)) {
                 
                 //DB::enableQueryLog();
                 $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','userLivestream','commercialMedia','sampleMedia')->WhereIn('award',$star)->where($condition)->WhereIn('talent_category_id',$categories)->limit(9)->orderBy('id', 'DESC')->get();
                //$query = DB::getQueryLog();
                //dd($query);
                $totalCount = Talents::where($condition)->WhereIn('talent_category_id',$categories)->WhereIn('avg_rating', $star)->get();

             } else {
                
                $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','userLivestream','commercialMedia','sampleMedia')->where($condition)->WhereIn('award',$star)->WhereIn('talent_category_id',$categories)->whereBetween('price', [$min_price, $max_price])->limit(9)->orderBy('id', 'DESC')->get();
               
               $totalCount = Talents::where($condition)->WhereIn('talent_category_id',$categories)->WhereIn('avg_rating', $star)->whereBetween('price', [$min_price, $max_price])->get();
                
             }
             $livestream_data_get = LivestreamVideo::all();
             $return = [];
             $return[] = view('frontend.talentmall.ajax-list')->with(['talents' => $talents, 'livestream_data_get' => $livestream_data_get])->render();
            
            $return1 = [];
            $return1[] = view('frontend.talentmall.show-more-button')->with(['totalCount' => $totalCount, 'talents' => $talents ])->render();
            

            if(count($talents) == 0 ) {
                $customClass= "talent_list";
            } else {
                $customClass = "";
            }
            
            $response = ['talnets' => $return, 'customClass' => $customClass, 'load_more' => $return1 ];
            return Response::json($response);
        
        } else {

            $catagories = TalentCatagory::all();
            $talent_category_id  = TalentCatagory::where('slug','=',$slug)->first();

            if(!empty($talent_category_id)) 
            {

                $id = $talent_category_id['id'];
                $condition = ['talent_category_id' => $id ,'approved' => 1 ,'active' =>'Active'];
                $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','commercialMedia','sampleMedia')->where($condition)->limit(9)->orderBy('id', 'DESC')->get();
                // return $talents;
                $category = TalentCatagory::find($id);
                $whereArr =  ['type'=>'Talent Mall','page_title'=> $category['name']];
                $metaTags =  Metatags::where($whereArr)->first();
                $totalCount = Talents::where($condition)->get();

                $livestream_data_get = LivestreamVideo::all();

                return view('frontend.talentmall.info',compact('catagories','id','talents','metaTags','category', 'totalCount','livestream_data_get'));
            } else {
                abort('404');
            }
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
      
        if($request->ajax()) {
            
             $price = !empty($request['price'])?$request['price']:0;
             $categories = !empty($request['categories'])?$request['categories']:0;
             $star = !empty($request['stars'])?$request['stars']:0;
             $min_price = 0;
             $max_price = $price;
             $condition = ['approved' => 1 , 'active' =>'Active'];
             
            if(empty($price) && empty($star)) {
                
                //DB::enableQueryLog();
                $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','commercialMedia','sampleMedia')->where('id', '<', $request->talent_id)->where($condition)->WhereIn('talent_category_id',$categories)->limit(9)->orderBy('id', 'DESC')->get();
                $query = DB::getQueryLog();
                //dd($query);
                $totalCount = Talents::where('id', '<', $request->talent_id)->where($condition)->WhereIn('talent_category_id',$categories)->get();
        
             } else if(!empty($price) && empty($star)) {
                
                //DB::enableQueryLog();
                $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','commercialMedia','sampleMedia')->where('id', '<', $request->talent_id)->where($condition)->WhereIn('talent_category_id',$categories)->whereBetween('price', [$min_price, $max_price])->limit(9)->orderBy('id', 'DESC')->get();
                $query = DB::getQueryLog();
                //dd($query);
                $totalCount = Talents::where('id', '<', $request->talent_id)->where($condition)->WhereIn('talent_category_id',$categories)->whereBetween('price', [$min_price, $max_price])->get();


             } else if(empty($price) && !empty($star)) {
                 
                 //DB::enableQueryLog();
                 $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','commercialMedia','sampleMedia')->where('id', '<', $request->talent_id)->where($condition)->WhereIn('talent_category_id',$categories)->WhereIn('avg_rating', $star)->limit(9)->orderBy('id', 'DESC')->get();
                //$query = DB::getQueryLog();
                //dd($query);
                $totalCount = Talents::where('id', '<', $request->talent_id)->where($condition)->WhereIn('talent_category_id',$categories)->WhereIn('avg_rating', $star)->get();

             } else {
                
                $talents = Talents::withCount('talentComments', 'getTalentAwards')->with('user','commercialMedia','sampleMedia')->where('id', '<', $request->talent_id)->where($condition)->WhereIn('talent_category_id',$categories)->WhereIn('avg_rating', $star)->whereBetween('price', [$min_price, $max_price])->limit(9)->orderBy('id', 'DESC')->get();
               
               $totalCount = Talents::where('id', '<', $request->talent_id)->where($condition)->WhereIn('talent_category_id',$categories)->WhereIn('avg_rating', $star)->whereBetween('price', [$min_price, $max_price])->get();
                
             }

             $return = [];
             $return[] = view('frontend.talentmall.ajax-list')->with(['talents' => $talents])->render();
            
             $return1 = [];
             $return1[] = view('frontend.talentmall.show-more-button')->with(['totalCount' => $totalCount, 'talents' => $talents ])->render();
             
            if(count($talents) == 0 ) {
                $customClass= "talent_list";
            } else {
                $customClass = "";
            }

            $response = ['talnets' => $return, 'customClass' => $customClass, 'load_more' => $return1 ];
            return Response::json($response);

        }
    

    /**
     * Display the specified resource with ajax. 
     * @param  int  $id
     * @return \Illuminate\Http\Response
    */

    {
        if($request->ajax()){
            $talents = Talents::with('user','commercialMedia')->whereIn('catagory_id',$request->selectedCat)->paginate(10);
            
            return view('frontend.talentmall.ajax-list',compact('talents'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
    */
    
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    {
        //->where('talents.approved', '=', '1')
    }
    
    {
        printf("assdsadasdsad");
        printf("assdsadasdsad");
        printf("assdsadasdsad");
        printf("assdsadasdsad");
        print_r("assdsadasdsad");
        
        if(!empty($id) && is_string($id)) 
        {

            $checkItemInCart = [];

            $talent  = Talents::where('slug', $id)->first();
           
            if(empty($talent)) {
                return redirect('/talent-mall', 301); 
               
            }

            /******** update product view's ********/
            
		  $ip = (isset($_SERVER['HTTP_CLIENT_IP']) ? $_SERVER['HTTP_CLIENT_IP'] : isset($_SERVER['HTTP_X_FORWARDED_FOR']) ) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];
          // dd($ip);
            $whereCondition = ['ip_address' => $ip, 'talent_id' => $talent['id'] ];
            $talentView = TalentView::where($whereCondition)->first();
            
            if(empty($talentView)) {

                  $talentViewArray = ['talent_id' => $talent['id'] , 'ip_address' => $ip ];
                  $talentUpdated = TalentView::insert($talentViewArray);

                  $viewCount = $talent['view'];
                  $updatedCount = $viewCount + 1; 
                  $talentArray = ['view' => $updatedCount];
                  $updated = Talents::where('id', $talent['id'])->update($talentArray);
        
            }

            //$id = Crypt::decryptString($id);
            $condition = ['slug' => $id ,'approved' => 1 ,'active' =>'Active'];


            $talent = Talents::withCount(['talentComments', 'talentRatingComments', 'getTalentAwards', 'getTalentRiders', 'getDownloads'])->with('commercialMedia','sampleMedia', 'productMedia', 'talentComments', 'talentRatingComments', 'getUserData', 'getTalentAwards', 'getTalentRiders','getDownloads','alreadyAwarded','selfRider')->where($condition)->first();

            if(!empty($talent)) {
                $talentInformation = $talent;
            } else {
                return redirect('/talent-mall', 301);
            }

            $similarTalentCondition = ['talent_category_id' => $talentInformation['talent_category_id'], 'approved' => '1', 'active' =>'Active' ];
            $similarTalent = Talents::withCount('talentComments', 'getTalentAwards')->with('commercialMedia','sampleMedia')->where($similarTalentCondition)->where('slug','!=',$id)->whereHas('commercialMedia', function ($query) {
                $query->where('commercial_media.talent_id', '!=', '');})->inRandomOrder()->limit(6)->get();
            // dd($similarTalent);
            if(!empty(Auth::check())) {
               
               $cartCondition = ['talent_id'=> $talentInformation['id'], 'user_id'=> Auth::user()->id, 'delete_flag'=> 0, 'purchased' => null];
               $checkItemInCart = PurchasedProduct::where($cartCondition)->count();
            }
            // return $talentInformation;
            
            $metaTags = [];
            $metaTags = [
                'title'       => $talentInformation['title'], 
                'description' => $talentInformation['product_info'], 
                'keywords'    => $talentInformation['title'], 
                'og_image'    => asset($talentInformation['commercialMedia'][0]->image_path),
                'og_video'    => asset($talentInformation['sampleMedia'][0]->path_name)
            ];
            // Get User Stream Status
        $stream_user_id = $talentInformation['getUserData']['id'];
        $livestream_data_get = LivestreamVideo::where('user_id',$stream_user_id)->first();
            // Get User Stream Status
            // return $metaTags;
        // dd($talentInformation);

            return view('frontend.talentmall.product-info', compact('talentInformation','similarTalent','checkItemInCart', 'metaTags','livestream_data_get'));
        }
        
    }

    /**
     * Add award to specified talent.
     *
     * @param  post data
     * @return \Illuminate\Http\Response
     */
       
        if(!empty(Auth::check())) {
            try{
            $awardArray = [
                       'talent_id' => Crypt::decryptString($request['talent_id']), 
                       'user_id' => Auth::user()->id, 
                       'awards' =>  1, 
                   ];
            $condition = ['user_id' => Auth::user()->id,'talent_id' => Crypt::decryptString($request['talent_id']) ];
            $checkExist = TalentAwards::where($condition)->first();
            if(empty($checkExist)) {
                $insertedId  = TalentAwards::create($awardArray);
                if(!empty($insertedId)){
                    $award = TalentAwards::where('talent_id', $request->talent_id)->count();
                    if ($award > 5) {
                        $award = 5;
                    }
                    $tt = Talents::where('id', $request->talent_id)
                            ->update([
                                'award' => $award
                            ]);
                    // $tt = Talents::where('id', $request->talent_id)->first();
                    // $tt->award = $award;
                    // return $tt->award;
                    // $tt->save();
                    $response = ['success' => 'Award Added Successfully.'];
                    return Response::json($response);
                } else {
                    $response = ['error' => 'Something went wrong.'];
                    return Response::json($response);
                }
            } else {
                $award = TalentAwards::where('talent_id', $request->talent_id)->count();
                if ($award > 5) {
                    $award = 5;
                }
                 $tt = Talents::where('id', $request->talent_id)
                            ->update([
                                'award' => $award
                            ]);
                // $tt = Talents::where('id', $request->talent_id)->first();
                // $tt->award = $award;
                // $tt->save();
                $response = ['info' => 'You have already awarded this talent.'];
                    return Response::json($response);
                }
            
        } catch(ModelNotFoundException $err){
            $response = ['warning' => 'Somethingwent wrong.unable to add the award at a moment.'];
            return Response::json($response);
        }  
        } else {
             Session::flash('info', 'You must be login firstly.');
             return redirect('/');
        }

    /**
     * Add rider to specified talent.
     *
     * @param  post data
     * @return \Illuminate\Http\Response
     */

        if(!empty(Auth::check())) {
            
            try{
                
                $talent_by = Talents::where('id', Crypt::decryptString($request['talent_id']) )->pluck('user_id')->first();
                
                $riderArray = [
                           'talent_id' => Crypt::decryptString($request['talent_id']),
                           'talent_by' => $talent_by, 
                           'user_id' => Auth::user()->id, 
                           'rider' =>  1, 
                 ];
                 
                $condition = ['user_id' => Auth::user()->id,'talent_id' => Crypt::decryptString($request['talent_id']) ];

                $checkExist = TalentRiders::where($condition)->first();

                if(empty($checkExist)) {
                    $insertedId  = TalentRiders::create($riderArray);
                   

                    if(!empty($insertedId)){
                        
                        $posted_by = Talents::where('id', Crypt::decryptString($request['talent_id']) )->pluck('user_id')->first();

                        $fan_where =  ['follower' => Auth::user()->id, 'following' => $posted_by ];
                        $checkFanbase = Fanbase::where($fan_where)->first();

                        if(empty($checkFanbase)) {
                            $fanbase = ['follower' => Auth::user()->id, 'following' => $posted_by ];
                            $insert = Fanbase::create($fanbase);

                        }

                        $user = User::where('id', $talent_by)->first();
                        $message = [];
                        $name = $user->first_name.' '.$user->last_name;
                        $sender = Auth::user()->first_name.' '.Auth::user()->last_name;
                        $message = ['sender'=> $sender, 'name' => $name, 'email' => $user->email, 'content' => ''];
                        $sendOrfail = $this->triggerRiderEmail($message);

                        $response = ['success' => 'Rider Added Successfully.'];
                        return Response::json($response);
                    } else {
                        $response = ['error' => 'Something went wrong.'];
                        return Response::json($response);
                    }
                } else  {
                    $response = ['info' => 'You are already a rider to this talent.'];
                        return Response::json($response);
                    }

            } catch(ModelNotFoundException $err){
                $response = ['warning' => 'Somethingwent wrong.unable to add the award at a moment.'];
                return Response::json($response);
            }             
        } else {
              Session::flash('info', 'You must be login firstly.');
              return redirect(url()->full());
        }
 
    /**
     * Add the Buyer messages to talent..
     *
     * @param  request all
     * @return \Illuminate\Http\Response
     */

        if (!empty(Auth::check())) {
            if ($request->ajax()) {
                //dd($request->all());
                $rules = array('message_title' => 'required', 'message' => 'required');
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return Response::json(array('validation_errors' => $validator->getMessageBag()->toArray()), 400);
                } else {
                    $id = !empty(Auth::user()->id) ? Auth::user()->id : '';

                    $messageArray = ['user_id' => $id, 'talent_id' => $request['talent_id'], 'msg_title' => $request['message_title'], 'message' => $request['message'], 'created_by' => $id, 'updated_by' => $id];
                    
                    $buyerContacts = BuyerContacts::create($messageArray);

                    $talent = Talents::where('id', $request['talent_id'])->first();
                    $mess = new ChatMessage;
                    $mess->sent_by = Auth::id();
                    $mess->received_by = $talent->user_id;
                    $mess->message = $request->message;
                    $mess->save();

                    if (!empty($buyerContacts)) {

                        $user = User::where('id', $talent->user_id)->first();
                        $message = [];
                        $name = $user->first_name.' '.$user->last_name;
                        $sender = Auth::user()->first_name.' '.Auth::user()->last_name;
                        $message = ['sender'=> $sender, 'name' => $name, 'email' => $user->email, 'message' => $request->message];
                        $sendOrfail = $this->sendChatMessageNotification($message);

                        $response = ['success' => 'Message added successfully!!'];
                        return Response::json($response);
                    } else {
                        $response = ['error' => 'Error while adding message.'];
                        return Response::json($response);
                    }
                }
            } else {
                $response = ['error' => 'Bad Request'];
                return Response::json($response);
            }
        } else {
            Session::flash('info', 'You must be login firstly.');
            return redirect('/');
        }

        if(!empty(Auth::check())) {

             if(!empty($request->all())) {

                 $talent = Talents::where('id','=',$request['talent_id'])->first();
                 $title = $talent['title'];
                 $amount = $talent['price'];
                 $condition = ['buyer_id' => Auth::user()->id, 'talent_id'=> $request['talent_id'], 'active'=> 1];
                 $checkAlreadyPurhased = BuyerProducts::where($condition)->count();

                 if(!empty($checkAlreadyPurhased)) {

                    $response = ['info' => 'You have already purchased this product.'];
                    return Response::json($response);

                 } else {

                    $cartCondition = ['status_id'=>1, 'user_id'=>Auth::user()->id, 'active'=>0];
                    $checkCart = UserCarts::where($cartCondition)->where('status_id','<>','3')->get();
                   
                    if(count($checkCart)==0) {
                        
                        $userCartArray = ['user_id'=> Auth::user()->id, 'title'=>'cart_'.Auth::user()->id,'quantity'=>1, 'total_amount'=>$amount, 'created_by'=> Auth::user()->id, 'updated_by'=> Auth::user()->id];
                        $checkUserCart = UserCarts::create($userCartArray);

                        if(!empty($checkUserCart)) {

                          $whereCondition = ['talent_id' => $request['talent_id'],'user_id'=> Auth::user()->id, 'delete_flag'=>0];
                          $purchasedProductCart = PurchasedProduct::where($whereCondition)->get();

                          if(empty($purchasedProductCart)) {

                               $purchasedProductArray = ['user_id'=>Auth::user()->id, 'cart_id'=> $checkUserCart['id'], 'title'=> $title,'unit_price'=> $amount, 'quantity'=>1, 'total_amount' =>$amount];
                               $created = PurchasedProduct::create($purchasedProductArray);
                          }
                        }
                    }

                    /************ check cart again *********/
                    $cartCondition = ['status_id'=>1, 'user_id'=>Auth::user()->id, 'active'=>0];
                    $checkCart = UserCarts::where($cartCondition)->first();
                    if(!empty($checkCart)){

                        $whereCondition = ['talent_id' => $request['talent_id'],'user_id'=> Auth::user()->id, 'delete_flag'=>0, 'purchased' => null];
                        $purchasedProductCart = PurchasedProduct::where($whereCondition)->count();

                        if(empty($purchasedProductCart)) {

                           $createArray = ['talent_id' => $request['talent_id'], 'user_id'=> Auth::user()->id, 'cart_id'=> $checkCart['id'], 'title'=> $title, 'unit_price'=> $amount, 'quantity'=> 1, 'total_amount'=> $amount];

                           $addedToCart = PurchasedProduct::insertGetId($createArray);

                           if(!empty($addedToCart)) {
                            
                              $condition = ['user_id'=>Auth::user()->id, 'delete_flag'=>'0'];
                              $data = PurchasedProduct::where($condition)->get();
                              $total_amount = $data->sum('total_amount');
                              $quantity = $data->sum('quantity');
                              $updateArray = ['quantity' =>$quantity, 'total_amount'=>$total_amount, 'updated_at' =>Carbon::now()];
                              $whereCondition = ['id' => $data[0]->cart_id, 'user_id'=>Auth::user()->id, 'active'=> 0];
                              $update = UserCarts::where($whereCondition)->where('status_id','<>',3)->update($updateArray);
                              $response = ['success' => 'Product added to cart.'];
                              return Response::json($response);
                           }
                        } else {
                              $response = ['info' => 'Product already in cart.'];
                              return Response::json($response);
                        }
                    } 
                 }
             }
        } else {
            Session::flash('info', 'You must be login firstly.');
            return redirect('/');
        }

        if(!empty($request->all())) {
             
             $product_url = route('talent.productInfo', Crypt::encryptString($request->id));
             $response = ['url' => $product_url];
             return Response::json($response);

        }


