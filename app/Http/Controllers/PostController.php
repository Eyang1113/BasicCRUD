<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use function Symfony\Component\String\s;

class PostController extends Controller
{
    public function createPost(Request $request){
        $incomingData = $request->validate([
            'title' => ['required'],
            'body' => ['required']
        ]);

        $incomingData['title']= strip_tags($incomingData['title']);
        $incomingData['body']= strip_tags($incomingData['body']);
        $incomingData['user_id'] = auth()->id();

        // Create a new post
        Post::create($incomingData);

        return redirect('/');
    }

    public function editPost(Post $post){
        if ($post->user_id !== auth()->id()) {
            return redirect('/')->with('error', 'Unauthorized action.');
        }

        return view('edit-post', ['post' => $post]);
    }

    public function UpdatePost(Request $request, Post $post){
        // Check if the post belongs to the authenticated user
        if ($post->user_id !== auth()->id()) {
            return redirect('/')->with('error', 'Unauthorized action.');
        }

        $incomingData = $request->validate([
            'title' => ['required'],
            'body' => ['required']
        ]);

        $incomingData['title'] = strip_tags($incomingData['title']);
        $incomingData['body'] = strip_tags($incomingData['body']);

        // Update the post
        $post->update($incomingData);

        return redirect('/');
    }

    public function deletePost(Post $post){
        // Check if the post belongs to the authenticated user
        if ($post->user_id !== auth()->id()) {
            return redirect('/')->with('error', 'Unauthorized action.');
        }

        // Delete the post
        $post->delete();

        return redirect('/');
    }
}
