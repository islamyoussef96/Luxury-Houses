<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        return view('AdminDashboard.blogs', compact('blogs'));
    }

    /**
     * Display approved blogs for public viewing
     */
    public function viewApprovedBlogs()
    {
        $blogs = Blog::where('AdminApproval', 1)
                     ->orderBy('created_at', 'desc')
                     ->get();
        return view('Blog.ViewBlogs', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Blog.addBlog');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'Title' => 'required|string|max:255',
            'Description' => 'required|string',
            'Image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('Image')) {
            $imagePath = $request->file('Image')->store('blogs', 'public');
        }

        Blog::create([
            'Title' => $request->Title,
            'Description' => $request->Description,
            'Image' => $imagePath,
            'AdminApproval' => 0, // Default to pending approval
        ]);

        return redirect()->back()->with('success', 'Blog post submitted successfully! Waiting for admin approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $blog = Blog::where('id', $id)
                    ->where('AdminApproval', 1)
                    ->firstOrFail();
        
        // Get recent blogs excluding the current one
        $recentBlogs = Blog::where('AdminApproval', 1)
                          ->where('id', '!=', $id)
                          ->orderBy('created_at', 'desc')
                          ->take(5)
                          ->get();
        
        return view('Blog.ShowBlogDetails', compact('blog', 'recentBlogs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        // Delete the image file if it exists
        if ($blog->Image) {
            Storage::disk('public')->delete($blog->Image);
        }
        
        $blog->delete();
        
        return redirect()->back()->with('success', 'Blog deleted successfully!');
    }

    /**
     * Approve a blog post
     */
    public function approve($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->AdminApproval = 1;
        $blog->save();

        return redirect()->back()->with('success', 'Blog approved successfully!');
    }

    /**
     * Reject a blog post
     */
    public function reject($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->AdminApproval = 0;
        $blog->save();

        return redirect()->back()->with('success', 'Blog rejected successfully!');
    }
}
