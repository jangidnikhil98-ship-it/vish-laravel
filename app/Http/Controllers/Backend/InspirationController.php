<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inspirations;
use App\Repositories\Backend\InspirationRepository;

class InspirationController extends Controller
{
    public function __construct(InspirationRepository $inspirationRepository)
    {
        $this->inspirationRepository = $inspirationRepository;
    }
    // Display a listing of News
    public function index()
    {
        return view('backend.inspiration.index')
            ->withinspirationList($this->inspirationRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    public function create()
    {
        return view('backend.inspiration.create');
    }

    // Store a newly created Inspiration
    public function store(Request $request)
    {
        // Validate form data, including the image
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'is_active' => 'required|boolean',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ], [], [
            'is_active' => 'status',
            'image' => 'image', // Alias for image field
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = 'inspiration-' . time() . '.' . $image->getClientOriginalExtension();

            $image->storeAs('public/inspiration', $imageName);

            $data = $request->all();
            $data['image'] = 'storage/inspiration/' . $imageName;
            $data['date'] =  date('Y-m-d');
            Inspirations::create($data);
        } else {
            Inspirations::create($request->all());
        }
        return redirect()->route('admin.inspiration.index')->with('success', 'Inspiration created successfully.');
    }


    // Show the form for editing an Inspiration
    public function edit($id)
    {
        $inspiration = Inspirations::findOrFail($id);
        return view('backend.inspiration.edit', compact('inspiration'));
    }

    // Update the specified Inspiration
    public function update(Request $request, $id)
    {
        $inspiration = Inspirations::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Allow nullable for optional image upload
        ], [], [
            'is_active' => 'status',
            'image' => 'image', // Alias for image field
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($inspiration->image && file_exists(public_path($inspiration->image))) {
                unlink(public_path($inspiration->image));
            }

            // Store the new image
            $image = $request->file('image');
            $imageName = 'inspiration-' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/inspiration', $imageName);

            // Update the image path in the database
            $inspiration->image = 'storage/inspiration/' . $imageName;
        }

        // Update other fields
        $inspiration->title = $request->title;
        $inspiration->description = $request->description;
        $inspiration->author = $request->author;
        $inspiration->is_active = $request->is_active;

        $inspiration->save();

        return redirect()->route('admin.inspiration.index')->with('success', 'Inspiration updated successfully.');
    }


    // Delete an inspiration
    public function delete($id)
    {
        $inspiration = Inspirations::findOrFail($id);
        if ($inspiration->image && file_exists(public_path($inspiration->image))) {
            // Delete the image file
            unlink(public_path($inspiration->image));
        }

        $inspiration->delete();
        return redirect()->route('admin.inspiration.index')->with('success', 'Inspiration and associated image deleted successfully.');
    }

    public function view($id)
    {
        $inspiration = Inspirations::find($id);

        if (!$inspiration) {
            return redirect()->route('admin.inspiration.index')->with('error', 'Inspiration not found.');
        }
        return view('backend.inspiration.view', compact('inspiration'));
    }
}
