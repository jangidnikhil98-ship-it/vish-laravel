<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StaticPage;
use Illuminate\Support\Str;
use App\Repositories\Backend\StaticPageRepository;

class StaticPageController extends Controller
{
    public function __construct(StaticPageRepository $staticPageRepository)
    {
        $this->staticPageRepository = $staticPageRepository;
    }
    // Display a listing of News
    public function index()
    {
        return view('backend.static_pages.index')
            ->withstaticPageList($this->staticPageRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    public function create()
    {
        return view('backend.static_pages.create');
    }

    // Store a newly created static page in the database
    public function store(Request $request)
    {        
        // Validate the request data
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'string|unique:static_pages,slug|max:255',
            'content' => 'required|string',
            'is_active' => 'required|nullable|boolean',
        ]);
        
        try {
            StaticPage::create([
                'title' => $request->title,
                'slug' => $this->generateUniqueSlug($request->title),
                'content' => $request->content,
                'is_active' => $request->is_active ?? 1,
            ]);

            return redirect()->route('admin.static-pages.index')->with('success', 'Static page created successfully!');

        } catch (QueryException $e) {
            // Check if the error is related to a duplicate entry
            if ($e->getCode() === "23000") { // SQLSTATE code for integrity constraint violation
                return redirect()->back()->withInput()->withErrors([
                    'title' => 'A static page with a similar title already exists. Please choose a different title.',
                ]);
            }

            // Re-throw other exceptions
            throw $e;
        }

        return redirect()->route('admin.static-pages.index')->with('success', 'Static page created successfully!');
    }

    // Show the form for editing the specified static page
    public function edit($id)
    {
        $page = StaticPage::findOrFail($id);
        return view('backend.static_pages.edit', compact('page'));
    }

    // Update the specified static page in the database
    public function update(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'string|unique:static_pages,slug,' . $id . '|max:255',
            'content' => 'required|string',            
            'is_active' => 'required|nullable|boolean',
        ]);

        $page = StaticPage::findOrFail($id);
     
        // Update the static page
        $page->update([
            'title' => $request->title,           
            'content' => $request->content,
            'is_active' => $request->is_active ?? 1,
        ]);

        return redirect()->route('admin.static-pages.index')->with('success', 'Static page updated successfully!');
    }

    // Remove the specified static page from the database
    public function delete($id)
    {
        $page = StaticPage::findOrFail($id);      
        $page->delete();

        return redirect()->route('admin.static-pages.index')->with('success', 'Static page deleted successfully!');
    }

    public function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $count = StaticPage::where('slug', 'LIKE', "{$slug}%")->count();

        return $count ? "{$slug}-{$count}" : $slug;
    }

    public function view($id)
    {
        $pageDetail = StaticPage::find($id);

        if (!$pageDetail) {
            return redirect()->route('admin.static-pages.index')->with('error', 'Page not found.');
        }
        return view('backend.static_pages.view', compact('pageDetail'));
    }
}
