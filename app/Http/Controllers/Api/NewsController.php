<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\User;
use App\Posttag;
use App\Post;
use App\Tag;
use App\State;
use App\City;
use App\Category;
use App\Postcategory;
use App\Postsubcategory;
use App\Subcategory;
use App\PostBookmarkLike;
use App\PostComment;
use App\CommentReply;
use App\CommentLike;
use App\ReplyLike;
use Illuminate\Support\Str;
use Mail;
use DB;
use Image;
use App\Helpers\TranslateHelper;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\DatabaseNotification;


class NewsController extends Controller
{
    public function postNews(Request $request)
    {
        $user =  Auth::user();
        $userid = $user->id;
        $requestData = $request->all();
        //$requestData['slug'] = Str::slug($request->slug, '-');
        $request->replace($requestData);
        $validator = Validator::make($requestData, [
            'title'=>'required|unique:posts',
            //'slug' => 'required|max:255|unique:posts',
            'content' => 'required',
           
            'video' => 'nullable|max:255',
            // 'metatitle' => 'required|max:70',
            // 'metadescription' => 'required|max:160',
            // 'metakeyword' => 'required|max:255',
            'category'=>'required',
            'subcategory'=>'nullable',
            'image'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            //'imagetag'=>'nullable',
            'recommended_tag' => 'required_without:new_tag', 
            'new_tag' => 'required_without:recommended_tag'
        ], 
        [  
            'recommended_tag.required_without' => 'Please enter recommended tags or add new tags.', 
            'new_tag.required_without' => 'Please add new tags or recommended tags.', 
        ] 
    );
        if ($validator->fails()) {
            return response()->json(['status'=>false, 'message'=> TranslateHelper::batchTranslate('Invalid Post Request'), 'data'=> $validator->errors()], 401);
        }
        try {
            if(isset($request->city) && $request->city !='')
            {
                $city = City::where('id', $request->city)->first();
                $cname = $city->name ?? '';
            }
            else
            {
                $cname='';
            }
            
            $data=array(
                'user_id'=>$userid,
                'title'=>$request->title,
                'city_id'=>$request->city ?? 0,
                'city'=>$cname,
                'state'=>$request->state ?? 0,

                'slug'=>Str::slug(TranslateHelper::titleTranslate($request->title), '-'),
                'content'=>$request->content,
                'video'=>$request->video,
                // 'metatitle'=>$request->metatitle,
                // 'metadescription'=>$request->metadescription,
                // 'metakeyword'=>$request->metakeyword,
            );
            if($request->hasFile('image')){
                $data['image']=$request->image->store('posts');
               // $data['imagetag']=$request->imagetag;
                $imagehash=$request->image->hashName();
                $path = storage_path('app/public/posts/'.$imagehash);
                Image::make($request->image)->resize(600,600,function($constraint){
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($path);
            }
            else
            {
                
                $url = env('APP_URL').'public/front/images/ppn-logo.jpg';
                $contents = $this->curl_get_file_contents($url);
                $name = time().'ppn-logo.jpg';
                
                Storage::put('posts/'.$name, $contents);
                 $data['image'] = 'posts/'.$name;
            }
            $data['status']='pending';
            
            $post=Post::create($data);
            $postnumber='PN'.str_pad($post->id, 5, "0", STR_PAD_LEFT);
            Post::where('id',$post->id)->update([
                'postnumber' => $postnumber,
            ]);
            foreach(explode(',',$request->category) as $category_id){
                Postcategory::create([
                    'post_id'=>$post->id,
                    'category_id'=>$category_id,
                ]);
            }
            if(isset($request->subcategory)){
                foreach(explode(',',$request->subcategory) as $subcategory_id){
                    Postsubcategory::create([
                        'post_id'=>$post->id,
                        'subcategory_id'=>$subcategory_id,
                    ]);
                }
            }
            foreach(explode(',',$request->recommended_tag) as $tag_id){
                Posttag::create([
                    'post_id'=>$post->id,
                    'tag_id'=>$tag_id,
                ]);
            }

            if(isset($request->new_tag) && $request->new_tag !='')
            {
                $tagsVal = ltrim($request->new_tag, ',');

                foreach(explode(',',$tagsVal) as $newtag){
                    $tagSlug = Str::slug($newtag, '-');
                    $existtag = Tag::where('slug', $tagSlug)->first();
                    if(empty($existtag))
                    {
                        $tagSave = Tag::create([
                            'name'=>$newtag,
                            'slug'=>$tagSlug,
                            'metatitle'=>$newtag,
                            'metadescription'=>$newtag,
                            'metakeyword'=>$newtag
                        ]);

                        Posttag::create([
                            'post_id'=>$post->id,
                            'tag_id'=>$tagSave->id,
                        ]);
                    }
                    

                }
            }
            
            DB::commit();
            return response()->json(['status'=>true, 'message' => TranslateHelper::batchTranslate('Post news successfully'), 'data'=>$post]);

        } catch(\Exception $ex) {
            DB::rollback();
            return response()->json(['status'=>false, 'message'=> 'Error', 'data'=> $ex->getMessage()], 400);
        }
    }

    public function updateNews(Request $request)
    {
        $user =  Auth::user();
        $userid = $user->id;
        $checkUserPost = Post::where('user_id', $userid)->where('id', $request->id)->first();
        if(empty($checkUserPost))
        {
            return response()->json(['status'=>false, 'message'=> TranslateHelper::batchTranslate('You are not authorized to edit this post'), 'data'=> []], 401);
        }
        $requestData = $request->all();
        //$requestData['slug'] = Str::slug($request->slug, '-');
        $request->replace($requestData);
        $validator = Validator::make($requestData, [
            'id'=>'required|exists:posts',
            'title'=>["required",Rule::unique('posts')->ignore($request->id)],
           
           // "slug"=>["required",Rule::unique('posts')->ignore($request->id)],
            'content' => 'required',
            'video' => 'nullable|max:255',
            // 'metatitle' => 'required|max:70',
            // 'metadescription' => 'required|max:160',
            // 'metakeyword' => 'required|max:255',
            'category'=>'required',
            'subcategory'=>'nullable',
            'image'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            //'imagetag'=>'nullable',
            'recommended_tag' => 'required_without:new_tag', 
            'new_tag' => 'required_without:recommended_tag'
        ], 
        [  
            'recommended_tag.required_without' => 'Please enter recommended tags or add new tags.', 
            'new_tag.required_without' => 'Please add new tags or recommended tags.', 
        ]);
        if ($validator->fails()) {
            return response()->json(['status'=>false, 'message'=> TranslateHelper::batchTranslate('Invalid Post Request'), 'data'=> $validator->errors()], 401);
        }
        try {
             if(isset($request->city) && $request->city !='')
            {
                $city = City::where('id', $request->city)->first();
                $cname = $city->name ?? '';
            }
            else
            {
                $cname='';
            }
            $post=Post::findOrFail($request->id);
            $data=array(
                'title'=>$request->title,
                'slug'=>Str::slug(TranslateHelper::titleTranslate($request->title), '-'),
                'city_id'=>$request->city ?? 0,
                'city'=>$cname,
                'state'=>$request->state ?? 0,
                'content'=>$request->content,
                'video'=>$request->video,
                // 'metatitle'=>$request->metatitle,
                // 'metadescription'=>$request->metadescription,
                // 'metakeyword'=>$request->metakeyword,
            );
            if($request->hasFile('image')){
                $data['image']=$request->image->store('posts');
                $imagehash=$request->image->hashName();
                $path = storage_path('app/public/posts/'.$imagehash);
                Image::make($request->image)->resize(600,600,function($constraint){
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($path);
            }
            Post::where('id',$request->id)->update($data);
            Postcategory::where('post_id',$request->id)->delete();
            foreach(explode(',',$request->category) as $category_id){
                Postcategory::create([
                    'post_id'=>$request->id,
                    'category_id'=>$category_id,
                ]);
            }
            Postsubcategory::where('post_id',$request->id)->delete();
            if(isset($request->subcategory)){
                foreach(explode(',',$request->subcategory) as $subcategory_id){
                    Postsubcategory::create([
                        'post_id'=>$request->id,
                        'subcategory_id'=>$subcategory_id,
                    ]);
                }
            }
            Posttag::where('post_id',$request->id)->delete();
            foreach(explode(',',$request->recommended_tag) as $tag_id){
                Posttag::create([
                    'post_id'=>$request->id,
                    'tag_id'=>$tag_id,
                ]);
            }
            if(isset($request->new_tag) && $request->new_tag !='')
            {
                $tagsVal = ltrim($request->new_tag, ',');

                foreach(explode(',',$tagsVal) as $newtag){
                    $tagSlug = Str::slug($newtag, '-');
                    $existtag = Tag::where('slug', $tagSlug)->first();
                    if(empty($existtag))
                    {
                        $tagSave = Tag::create([
                            'name'=>$newtag,
                            'slug'=>$tagSlug,
                            'metatitle'=>$newtag,
                            'metadescription'=>$newtag,
                            'metakeyword'=>$newtag
                        ]);

                        Posttag::create([
                            'post_id'=>$post->id,
                            'tag_id'=>$tagSave->id,
                        ]);
                    }
                    

                }
            }
            DB::commit();
            $post=Post::findOrFail($request->id);
            return response()->json(['status'=>true, 'message' => TranslateHelper::batchTranslate('News updated successfully'), 'data'=>$post]);

        } catch(\Exception $ex) {
            DB::rollback();
            return response()->json(['status'=>false, 'message'=> 'Error', 'data'=> $ex->getMessage()], 400);
        }
    }

    public function getUserPost()
    {
        $user =  Auth::user();
        $url = env('APP_URL').'/storage/app/public/';
        $posts = Post::select("posts.*", DB::raw("CONCAT('".$url."', posts.image) as image"))
                    ->where('user_id', $user->id)
                    ->orderBy('id', 'desc')
                    ->withCount('postcomments as total_post_comments')
                    ->get();

        
        if($user)
        {
            if(isset($posts) && count($posts) > 0)
            {
                $posts = $posts->map(function ($row, $key)use($user) {

                    $categories = Postcategory::with(['category' =>function ($q){
                        $q->select("categories.id", "categories.name", "categories.slug");
                    }])->where('post_id', $row->id)->select('id', 'post_id', 'category_id')->get();
    
                    $row->categories = $categories;
                    
                    $tags = Posttag::with(['tag' =>function ($q){
                        $q->select("tags.id", "tags.name", "tags.slug");
                    }])->where('post_id', $row->id)->select('id', 'post_id', 'tag_id')->get();
    
                    $row->tags = $tags;

                    $existData = PostBookmarkLike::where('user_id', $user->id)->where('post_id', $row->id)->first();
                    if(!empty($existData))
                    {
                        $like = $existData->likes;
                        $bookmark = $existData->bookmark;
                    }
                    else
                    {
                        $like = 0;
                        $bookmark = 0;
                    }
                    if($row->image == '')
                    {
                        $row->image = env('APP_URL').'/public/front/images/icons/ppn-logo.jpg';
                    }
                    $row->user_like = $like;
                    $row->bookmark = $bookmark;
                    
                    return $row;
                });
            }
            
        }
        
        
        return response()->json(['status'=>true, 'message' => 'Posts', 'data'=>$posts]);
    }


    public function deleteNews(Request $request)
    {
        $user =  Auth::user();
        $userid = $user->id;
        $checkUserPost = Post::where('user_id', $userid)->where('id', $request->id)->first();
        if(empty($checkUserPost))
        {
            return response()->json(['status'=>false, 'message'=> TranslateHelper::batchTranslate('You are not authorized to delete this post'), 'data'=> []], 401);
        }
        $requestData = $request->all();
        $request->replace($requestData);
        $validator = Validator::make($requestData, [
            'id'=>'required|exists:posts',
    
        ]);
        if ($validator->fails()) {
            return response()->json(['status'=>false, 'message'=> TranslateHelper::batchTranslate('Invalid Post Request'), 'data'=> $validator->errors()], 401);
        }
        try {
            $post=Post::findOrFail($request->id);
            $image = $post->image_name;
            if($post->delete())
            {
                if(isset($image) && $image !='' && file_exists(storage_path('app/public/posts/'.$image))){
                    unlink(storage_path('app/public/posts/'.$image));
                }

                Postcategory::where('post_id',$request->id)->delete();
                Postsubcategory::where('post_id',$request->id)->delete();
                Posttag::where('post_id',$request->id)->delete();
               
                PostBookmarkLike::where('post_id',$request->id)->delete();
                PostComment::where('post_id',$request->id)->delete();
            }
            return response()->json(['status'=>true, 'message' => TranslateHelper::batchTranslate('News deleted successfully'), 'data'=>[]]);

        } catch(\Exception $ex) {
             return response()->json(['status'=>false, 'message'=> 'Error', 'data'=> $ex->getMessage()], 400);
        }
    }

    public function userNewsProfile()
    {
        $user =  Auth::user();
        $url = env('APP_URL').'/storage/app/public/';
        $userProfile = User::where('id', $user->id)
                    ->select("users.id", "users.name", DB::raw("CONCAT('".$url."', users.image) as profile_pic"))
                    ->withCount('posts as news')
                    ->withCount('userComment as comments')
                    ->withCount('userLike as likes')
                    ->first();

        
        return response()->json(['status'=>true, 'message' => TranslateHelper::batchTranslate('User News Profile'), 'data'=>$userProfile]);
    }


    public function markRead(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'notification_id' => 'required|exists:notifications,id',
           ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false, 'message'=> TranslateHelper::batchTranslate('Invalid Post Request'), 'data'=> $validator->errors()], 401);
        }
        $notificationId = $request->notification_id;
        $user =  Auth::user();
        $userUnreadNotification = Auth::user()
                            ->unreadNotifications
                            ->where('id', $notificationId)
                            ->first();

        if($userUnreadNotification) {
            $userUnreadNotification->markAsRead();
            
        }
        return response()->json(['status'=>true, 'message' => TranslateHelper::batchTranslate('Notification mark as read'), 'data'=>[]]);
        
    }

    public function markAllRead(Request $request)
    {
        $user =  Auth::user();
        Auth::user()->unreadnotifications->map(function($n) {
            $n->markAsRead();
        });

        return response()->json(['status'=>true, 'message' => TranslateHelper::batchTranslate('Notifications mark as read'), 'data'=>[]]);
        
    }

    public function getNotifications()
    {
        $user =  Auth::user();
        $notifications = $user->notifications()
                               ->orderBy('created_at', 'desc')
                               ->select('id', 'msg_text', 'profile_pic', 'read_at', 'created_at')
                               ->get();
       
        $unread = Auth::user()->unreadnotifications->count();

        return response()->json(['status'=>true, 'message' => TranslateHelper::batchTranslate('Notifications List'), 'Unread Notifications' => $unread, 'data'=> $notifications]);
        
    }

    public function deleteAllNotifications()
    {
        $user =  Auth::user();
        $notifications = $user->notifications()
                               ->delete();
       
        return response()->json(['status'=>true, 'message' => TranslateHelper::batchTranslate('Notifications deleted successfully.'), 'data'=> []]);
        
    }


    public function getallcomments(Request $request)
    {
        $requestData = $request->query();
        $request->replace($requestData);
        $user =  Auth::user();
        $url = env('APP_URL').'/storage/app/public/';
        $filter=Null;
        $keyword=Null;
        if($request->has('keyword')){
            $keyword=$request->query('keyword');

            $comments = PostComment::with(['post' => function($query)use($url){
                $query->select("posts.id", "posts.title");
            }])->has('post')
            ->where('user_id', $user->id)
            ->where('comment', 'like', '%'.$keyword.'%')->get();
        } 
        elseif($request->has('filter')){
            $filter=$request->query('filter');
        }
        else{
            $comments = PostComment::with(['post' => function($query)use($url){
                $query->select("posts.id", "posts.title");
            }])->has('post')
            ->where('user_id', $user->id)
            ->get();
        }
            return response()->json(['status'=>true, 'message' => 'Comments', 'data'=>$comments]);
        
    }
    function curl_get_file_contents($URL)
    {
        $c = curl_init();
        curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($c, CURLOPT_URL, $URL);
        $contents = curl_exec($c);
        curl_close($c);
    
        if ($contents) return $contents;
        else return FALSE;
    }
    
    public function getunReadNotificationsCount()
    {
        $user =  Auth::user();
        if($user)
        {
            $unread = Auth::user()->unreadnotifications->count();
            return response()->json(['status'=>true, 'message' => 'Notifications Count', 'data'=> $unread]);            
        }
        else
        {
            return response()->json(['status'=>true, 'message' => 'Notifications Count', 'data'=> 0]);   
        }
        
    }
}