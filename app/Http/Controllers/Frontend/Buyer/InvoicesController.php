<?php

namespace App\Http\Controllers\Frontend\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Invoices;
use Illuminate\Support\Facades\Auth;
use App\Services\XeroService;
use Illuminate\Http\Request;

class InvoicesController extends Controller
{
    protected $xeroService;

    public function __construct(XeroService $xeroService)
    {
        $this->xeroService = $xeroService;
    }

    public function invoices(XeroService $xeroService)
    {
        $invoiceData = Invoices::where('buyer_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        return view('frontend.buyer.buyer_invoices', compact('invoiceData'));
    }

    public function invoicesDownload(XeroService $xeroService, $invoiceNumber)
    {
        try {
            $customTempDir = public_path('temp');
            if (!file_exists($customTempDir)) {
                mkdir($customTempDir, 0777, true);
            }
            $config = \XeroAPI\XeroPHP\Configuration::getDefaultConfiguration();
            $config->setTempFolderPath($customTempDir);
            $pdfContent = $xeroService->downloadInvoicePdf($invoiceNumber);
            if ($pdfContent instanceof \SplFileObject) {
                $tempFile = $customTempDir . '/Invoice-' . $invoiceNumber . '.pdf';
                $fileContents = '';
                while (!$pdfContent->eof()) {
                    $fileContents .= $pdfContent->fgets();
                }
                file_put_contents($tempFile, $fileContents);
            } else {
                // Handle other response types
                $tempFile = $customTempDir . '/Invoice-' . $invoiceNumber . '.pdf';
                file_put_contents($tempFile, $pdfContent);
            }
            return response()->download($tempFile)->deleteFileAfterSend(true);
        } catch (\XeroAPI\XeroPHP\ApiException $e) {
            \Log::error('Error fetching invoice PDF: ' . $e->getMessage());
            return redirect()->back()->withErrors('Failed to fetch invoice PDF: ' . $e->getMessage());
        }
    }


    public function invoiceData(Request $request)
    {
        $input = $request->all();
        $perPage = 20;
        $orderItems = null;
        $buyerId = Auth::user()->id;
        $searchOrderId = isset($input['orderId']) ? $input['orderId'] : null;
        $query = Invoices::where('buyer_id', $buyerId);
        if ($searchOrderId) {
            $query->where(function ($q) use ($searchOrderId) {
                $q->where('order_id', 'like', '%' . $searchOrderId . '%')
                    ->orWhere('invoice_no', 'like', '%' . $searchOrderId . '%');
            });
        }
        $query->orderBy('created_at', 'desc');
        $orderItems = $query->paginate($perPage);
       
        return response()->json([
            'invoiceDaata' => $orderItems->items(),
            'pagination' => [
                'current_page' => $orderItems->currentPage(),
                'total_pages' => $orderItems->lastPage(),
                'next_page_url' => $orderItems->nextPageUrl(),
                'prev_page_url' => $orderItems->previousPageUrl()
            ],
        ]);
    }
}
