<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Country;
use App\City;
use App\State;
use App\SiteIntro;
use App\Postcategory;
use App\Post;
use App\Tag;
use App\Ad;
use App\Aboutus;
use App\ContactusContent;
use App\Cookiepolicy;
use App\Privacypolicy;
use App\Termsofuse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\SiteIntroResource;
use App\Http\Resources\AboutusResource;
use App\Http\Resources\TermsofuseResource;
use App\Http\Resources\PrivacypolicyResource;
use App\Http\Resources\CookiepolicyResource;
use App\Http\Resources\ContactusContentResource;
use App\Http\Resources\PostResource;


class ApiController extends Controller
{
    public function intro()
    {
        $url = env('APP_URL').'/storage/app/public/intro/';
        $data = SiteIntroResource::collection(SiteIntro::select("site_intro.id", "site_intro.heading", "site_intro.short_description",DB::raw("CONCAT('".$url."', site_intro.image) as image"))
        ->orderBy('id', 'desc')
        ->take(3)->get());            
        return response()->json(['status'=>true, 'message' => 'Introduction', 'data'=>$data]);
    }
    public function aboutusContent()
    {
        $data = new AboutusResource(Aboutus::select('id', 'content1','content2','address','contact1','contact2','map')->first());            
        return response()->json(['status'=>true, 'message' => 'About Us Page Content', 'data'=>$data]);
    }
    public function termOfUse()
    {
        $data = new TermsofuseResource(Termsofuse::first());            
        return response()->json(['status'=>true, 'message' => 'Term Of Use Page Content', 'data'=>$data]);
    }
    public function privacyPolicyContent()
    {
        $data = new PrivacypolicyResource(Privacypolicy::first());            
        return response()->json(['status'=>true, 'message' => 'Privacy Policy Page Content', 'data'=>$data]);
    }
    public function cookiePolicyContent()
    {
        $data = new CookiepolicyResource(Cookiepolicy::first());            
        return response()->json(['status'=>true, 'message' => 'Cookie Policy Page Content', 'data'=>$data]);
    }
    public function contactUsContent()
    {
        $url = env('APP_URL').'/storage/app/public/banner/';
        $data = new ContactusContentResource(ContactusContent::select("contactus_contents.id", "contactus_contents.heading", "contactus_contents.text",DB::raw("CONCAT('".$url."', contactus_contents.banner) as banner"))
        ->first());            
        return response()->json(['status'=>true, 'message' => 'Contact Us Page Content', 'data'=>$data]);
    }
    
    public function country()
    {
        $url = env('ASSET_URL').'/flags/';
        $ext = '.png';
        $countries = Country::select('id', 'code', 'name', 'phonecode', DB::raw("CONCAT(CONCAT('".$url."', LOWER(countries.code)),'".$ext."') as flag"))->get();
        return response()->json(['status'=>true, 'message' => 'Country List', 'data'=>$countries]);
    }

    public function state($id)
    {
        $url = env('APP_URL');
        if($id != '')
        {
            $states = State::select('id', 'name')->where('country_id', $id)->get();
            return response()->json(['status'=>true, 'message' => 'State List', 'data'=>$states]);
        }
        else{
            return response()->json(['status'=>false, 'message' => 'Please enter valid country id', 'data'=>[]]);
        }
    }

    public function city($id)
    {
        $url = env('APP_URL');
        if($id != '')
        {
            $cities = City::select('id', 'name')->where('state_id', $id)->get();
            return response()->json(['status'=>true, 'message' => 'City List', 'data'=>$cities]);
        }
        else{
            return response()->json(['status'=>false, 'message' => 'Please enter valid country id', 'data'=>[]]);
        }
    }
    
     public function getMarqueeData()
    {
        $breaking_news_ids = Postcategory::latest('id')->where('category_id',14)->limit(10)->pluck('post_id')->toArray();
        $breakingnews = Post::latest('id')->select(['id','slug','title'])->whereIn('id',$breaking_news_ids)->where('status','published')->take(10)->get();
        
        return response()->json(['status'=>true, 'message' => 'Marquee Data', 'data'=>$breakingnews]);
    }
    
    public function getAdsData()
    {
        $data = array();
        $today=now()->toDateString();
        $uppersidebar300x250=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','uppersidebar300x250')->where('status','active')->get();
        $middlesidebar300x250=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','middlesidebar300x250')->where('status','active')->get();
        $lowersidebar300x250=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','lowersidebar300x250')->where('status','active')->get();
        $uppersidebar300x600=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','uppersidebar300x600')->where('status','active')->get();
        $middlesidebar300x600=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','middlesidebar300x600')->where('status','active')->get();
        // print_r($middlesidebar300x600);
        $lowersidebar300x600=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','lowersidebar300x600')->where('status','active')->get();
        $upperbanner728x90=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','upperbanner728x90')->where('status','active')->get();
        $middlebanner728x90=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','middlebanner728x90')->where('status','active')->get();
        $lowerbanner728x90=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','lowerbanner728x90')->where('status','active')->get();
        $lowestbanner728x90=Ad::whereDate('startdate','<=',$today)->whereDate('enddate','>=',$today)->where('page','homepage')->where('position','lowestbanner728x90')->where('status','active')->get();
        
        
        
        $data['uppersidebar300x250'] = $uppersidebar300x250;
        $data['middlesidebar300x250'] = $middlesidebar300x250;
        $data['lowersidebar300x250'] = $lowersidebar300x250;
        $data['uppersidebar300x600'] = $uppersidebar300x600;
        $data['middlesidebar300x600'] = $middlesidebar300x600;
        $data['lowersidebar300x600'] = $lowersidebar300x600;
        $data['upperbanner728x90'] = $upperbanner728x90;
        $data['middlebanner728x90'] = $middlebanner728x90;
        $data['lowerbanner728x90'] = $lowerbanner728x90;
        $data['lowestbanner728x90'] = $lowestbanner728x90;
        return response()->json(['status'=>true, 'message' => 'Banner and Ads Data', 'data'=>$data]);
    }



   
    
}