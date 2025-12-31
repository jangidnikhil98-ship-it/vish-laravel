<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blogs;
use Illuminate\Http\Request;
use App\Repositories\Backend\EnquiryRepository;
use Illuminate\Support\Str;

class ContactUsController extends Controller
{

    public function __construct(EnquiryRepository $enquiryRepository)
    {
        $this->enquiryRepository = $enquiryRepository;
    }
    // Display a listing of News
    public function index()
    {
        return view('backend.blogs.index')
            ->withenquiryList($this->enquiryRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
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
}
