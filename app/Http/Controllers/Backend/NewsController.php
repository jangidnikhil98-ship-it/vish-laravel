<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use App\Repositories\Backend\NewsRepository;

class NewsController extends Controller
{

    public function __construct(NewsRepository $newsRepository)
    {
        $this->newsRepository = $newsRepository;
    }
    // Display a listing of News
    public function index()
    {
        return view('backend.news.index')
            ->withnewsList($this->newsRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    // Show the form for creating a new News
    public function create()
    {
        return view('backend.news.create');
    }

    // Store a newly created News
    public function store(Request $request)
    {
        // Validate form data, including the image
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author' => 'required|string',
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
            $imageName = 'news-' . time() . '.' . $image->getClientOriginalExtension();

            $image->storeAs('public/news', $imageName);

            $data = $request->all();
            $data['image'] = 'storage/news/' . $imageName;
            $data['date'] =  date('Y-m-d');
            News::create($data);
        } else {
            News::create($request->all());
        }
        return redirect()->route('admin.news.index')->with('success', 'News created successfully.');
    }


    // Show the form for editing an News
    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('backend.news.edit', compact('news'));
    }

    // Update the specified News
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author' => 'required|string',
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
            if ($news->image && file_exists(public_path($news->image))) {
                unlink(public_path($news->image));
            }

            // Store the new image
            $image = $request->file('image');
            $imageName = 'news-' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/news', $imageName);

            // Update the image path in the database
            $news->image = 'storage/news/' . $imageName;
        }

        // Update other fields
        $news->title = $request->title;
        $news->description = $request->description;
        $news->author = $request->author;
        $news->published_at = $request->published_at;
        $news->is_active = $request->is_active;

        $news->save();

        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }


    // Delete an News
    public function delete($id)
    {
        $news = News::findOrFail($id);
        if ($news->image && file_exists(public_path($news->image))) {
            // Delete the image file
            unlink(public_path($news->image));
        }

        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News and associated image deleted successfully.');
    }

    public function view($id)
    {
        $news = News::find($id);

        if (!$news) {
            return redirect()->route('admin.news.index')->with('error', 'News not found.');
        }
        return view('backend.news.view', compact('news'));
    }
}
