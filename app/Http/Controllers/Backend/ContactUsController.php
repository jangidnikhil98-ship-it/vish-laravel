<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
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
        return view('backend.contact_us.index')
            ->withenquiryList($this->enquiryRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    // Delete an News
    public function delete($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();
        return redirect()->route('admin.contactus.index')->with('success', 'Enquiry deleted successfully.');
    }
}
