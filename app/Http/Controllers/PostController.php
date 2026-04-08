<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use phpDocumentor\Reflection\Types\Nullable;
use Illuminate\Support\Facades\Storage;
class PostController extends Controller
{
//CRUD (Create,Read, Update,Delete)

//get all data in laravel use index or somthing
public function index(){
    $posts = Post::all();
    response()->json([
    'message' => 'success',
    'data'=> $posts
    ]);
   }

//create posts 
   public function store(Request $request){

   $request->validate([
        'title'=>'required',
        'body'=>'required',
        'image_url' => 'required|image|mimes:jpg,png,jpg,gif|max:2048'
   ]);
   $data = $request->all();
   if($request->hasFile('image_url')){
    $path = $request->file('image_url')->store('images','public');
    $data['image_url'] = $path;

   }

   //use model Post
  $post =  Post::create($data);
   return response()->json([
        'message'=>'success',
        'data' => $post
   ]);
   }

   //update post
  public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required',
        'body' => 'required',
        'image_url' => 'nullable|image|mimes:jpg,png,gif|max:2048'
    ]);

    $post = Post::findOrFail($id);

    $data = [
        'title' => $request->title,
        'body'  => $request->body,
    ];

    if ($request->hasFile('image_url')) {
        if ($post->image_url) {
            Storage::disk('public')->delete($post->image_url);
        }

        $data['image_url'] = $request->file('image_url')->store('posts','public');
    }

    $post->update($data);

    return response()->json([
        'message' => 'Update successful',
        'data' => $post
    ], 200);
}
    public function destroy($id){
        $post = Post::findOrFail($id);
        if($post->image_url){
            Storage::disk('public')->delete($post->image_url);

        }
        $post->delete();
        return response()->json([
        'message' => 'Post deleted successful'
        ],200);
    }
}
