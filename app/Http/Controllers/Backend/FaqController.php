<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

use App\Models\Faq;
use Illuminate\Http\Request;
use App\Repositories\Backend\FaqRepository;

class FaqController extends Controller
{
    public function __construct(FaqRepository $faqRepository)
    {
        $this->faqRepository = $faqRepository;
    }
    // Display a listing of News
    public function index()
    {

        return view('backend.faqs.index')
            ->with('faqList', $this->faqRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }


    // Show the form for creating a new FAQ
    public function create()
    {
        return view('backend.faqs.create');
    }

    // Store a newly created FAQ
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'is_active' => 'required|boolean',
        ]);

        Faq::create($request->all());
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created successfully.');
    }

    // Show the form for editing an FAQ
    public function edit($id)
    {
        $faq = Faq::findOrFail($id);
        return view('backend.faqs.edit', compact('faq'));
    }

    // Update the specified FAQ
    public function update(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);

        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'is_active' => 'required|boolean',
        ]);

        $faq->update($request->all());
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    // Delete an FAQ
    public function delete($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted successfully.');
    }

    public function view($id)
    {
        $faq = Faq::find($id);

        if (!$faq) {
            return redirect()->route('admin.faqs.index')->with('error', 'Faqs not found.');
        }
        return view('backend.faqs.view', compact('faq'));
    }
}
