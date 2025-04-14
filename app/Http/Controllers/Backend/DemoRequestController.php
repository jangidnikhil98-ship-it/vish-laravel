<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookDemo;
use App\Repositories\Backend\DemoRequestRepository;

class DemoRequestController extends Controller
{
    public function __construct(DemoRequestRepository $demoRequestRepository)
    {
        $this->demoRequestRepository = $demoRequestRepository;
    }
    // Display a listing of News
    public function index()
    {
        return view('backend.demo_request.index')
            ->withrequestList($this->demoRequestRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    public function view($id)
    {
        $demoRequest = BookDemo::find($id);

        if (!$demoRequest) {
            return redirect()->route('admin.demo-request.index')->with('error', 'Request not found.');
        }
        return view('backend.demo_request.view', compact('demoRequest'));
    }

    // Delete an Enquiry
    public function delete($id)
    {
        $demoRequest = BookDemo::findOrFail($id);
        $demoRequest->delete();
        return redirect()->route('admin.demo-request.index')->with('success', 'Request deleted successfully.');
    }
}
