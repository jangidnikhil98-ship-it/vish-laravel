<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use App\Repositories\Backend\EnquiryRepository;

class EnquiryController extends Controller
{
    public function __construct(EnquiryRepository $newsRepository)
    {
        $this->enquiryRepository = $newsRepository;
    }
    // Display a listing of News
    public function index()
    {
        return view('backend.enquiry.index')
            ->withenquiryList($this->enquiryRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    public function view($id)
    {
        $enquiry = Enquiry::find($id);

        if (!$enquiry) {
            return redirect()->route('admin.enquiry.index')->with('error', 'Enquiry not found.');
        }
        return view('backend.enquiry.view', compact('enquiry'));
    }

    // Delete an Enquiry
    public function delete($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();
        return redirect()->route('admin.enquiry.index')->with('success', 'Enquiry deleted successfully.');
    }
}
