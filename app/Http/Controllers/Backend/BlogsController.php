<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blogs;
use Illuminate\Http\Request;
use App\Repositories\Backend\BlogsRepository;

class BlogsController extends Controller
{

    public function __construct(BlogsRepository $blogsRepository)
    {
        $this->blogsRepository = $blogsRepository;
    }
    // Display a listing of News
    public function index()
    {
        return view('backend.blogs.index')
            ->withblogsList($this->blogsRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    // Show the form for creating a new News
    public function create()
    {
        return view('backend.blogs.create');
    }

    // Store a newly created News
    public function store(Request $request)
    {
        // Validate form data, including the image
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'published_at' => 'required|string',
            'is_active' => 'required|boolean',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ], [], [
            'is_active' => 'status',
            'image' => 'image', // Alias for image field
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = 'blogs-' . time() . '.' . $image->getClientOriginalExtension();

            $image->storeAs('public/blogs', $imageName);

            $data = $request->all();
            $data['image'] = 'storage/blogs/' . $imageName;
            $data['published_date'] =  $request->published_at; // Assuming you want to store the published date
            Blogs::create($data);
        } else {
            Blogs::create($request->all());
        }
        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully.');
    }


    // Show the form for editing an News
    public function edit($id)
    {
        $blogs = Blogs::findOrFail($id);
        return view('backend.blogs.edit', compact('blogs'));
    }

    // Update the specified News
    public function update(Request $request, $id)
    {
        $blogs = Blogs::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'published_at' => 'required|string',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Allow nullable for optional image upload
        ], [], [
            'is_active' => 'status',
            'image' => 'image', // Alias for image field
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($blogs->image && file_exists(public_path($blogs->image))) {
                unlink(public_path($blogs->image));
            }

            // Store the new image
            $image = $request->file('image');
            $imageName = 'blogs-' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/blogs', $imageName);

            // Update the image path in the database
            $blogs->image = 'storage/blogs/' . $imageName;
        }

        // Update other fields
        $blogs->title = $request->title;
        $blogs->description = $request->description;
        $blogs->published_date = $request->published_at;
        $blogs->is_active = $request->is_active;

        $blogs->save();

        return redirect()->route('admin.blogs.index')->with('success', 'blog updated successfully.');
    }
    
    // Delete an News
    public function delete($id)
    {
        $blogs = Blogs::findOrFail($id);
        if ($blogs->image && file_exists(public_path($blogs->image))) {
            // Delete the image file
            unlink(public_path($blogs->image));
        }
        $blogs->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog and associated image deleted successfully.');
    }

    public function view($id)
    {
        $blogs = Blogs::find($id);

        if (!$blogs) {
            return redirect()->route('admin.blogs.index')->with('error', 'blog not found.');
        }
        return view('backend.blogs.view', compact('blogs'));
    }
}
