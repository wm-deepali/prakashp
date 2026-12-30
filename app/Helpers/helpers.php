<?php
  
use Carbon\Carbon;
use App\Post;
  
/**
 * Write code on Method
 *
 * @return response()
 */
function latestpost()
{

    $posts = Post::select(['id','slug','image','title'])->whereHas('categories')->where('status','published')->orderBy('id','desc')->take(3)->get();
   // $posts = Post::select(['id','title'])->latest('id')->where('status','published')->take(3)->get();
    return $posts;
}