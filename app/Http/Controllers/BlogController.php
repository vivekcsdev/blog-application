<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::orderBy('id','DESC')->with('user')
        ->paginate(10);
        //return $blogs;
        return view('blog.index',compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = $request->validate([
            'title' => 'required|min:3',
            'content' => 'required',
            
        ]);

        $data['user_id'] = request()->user()->id;

        Blog::create($data);

        return redirect()->route('blog.index')->with('status','Blog Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $blog = Blog::find($id);
        return view('blog.show',compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blog = Blog::find($id);
        return view('blog.edit',compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $blog = Blog::find($id);

        $request->validate([
            'title' => 'required|min:3',
            'content' => 'required'
        ]);

        $blog->title = $request->title;
        $blog->content = $request->content;
        
       
        
        $blog->save();

        return redirect()->route('blog.index')->with('status','Blog Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::find($id);
        
        $blog->delete();

        return redirect()->route('blog.index')->with('status','Blog deleted Successfully');
    }
}
