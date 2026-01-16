<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class UserBlogController extends Controller
{
    // Show all blogs to users
     public function index()
    {
        $blogs = Blog::latest()->get();
        return view('users.blogs.index', compact('blogs'));
    }

    // Show single blog
    public function show(Blog $blog)
    {
        return view('users.blogs.show', compact('blog'));
    }
}
