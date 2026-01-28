<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TalentCategoryController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: TalentCategoryController@{$name}", 200);
    }

    public function categoryById(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@categoryById', 200);
    }

    public function contactMe(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@contactMe', 200);
    }

    public function futureStarrMarketplace(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@futureStarrMarketplace', 200);
    }

    public function postTalentAward(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@postTalentAward', 200);
    }

    public function postTalentRider(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@postTalentRider', 200);
    }

    public function reportSeller(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@reportSeller', 200);
    }

    public function talentAwardListing(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@talentAwardListing', 200);
    }

    public function talentRiderListing(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@talentRiderListing', 200);
    }

    public function talentsByCategory(Request $request)
    {
        return response('Placeholder route: TalentCategoryController@talentsByCategory', 200);
    }

}
