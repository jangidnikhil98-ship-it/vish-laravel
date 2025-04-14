<?php

namespace App\Http\Controllers\Frontend\Supplier;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrders;
use App\Models\SupplierInvoice;
use Illuminate\Support\Facades\Auth;
use App\Services\XeroService;
use Illuminate\Http\Request;
use ZipArchive;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;


class SupplierInvoicesController extends Controller
{
    protected $xeroService;

    public function __construct(XeroService $xeroService)
    {
        $this->xeroService = $xeroService;
    }

    public function invoices()
    {
        $purchessOrderData = PurchaseOrders::where('supplier_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        return view('frontend.supplier.supplier_invoices', compact('purchessOrderData'));
    }

    public function downloadPurchaseOrder($purchaseOrderNumber, XeroService $xeroService)
    {
        try {
            $customTempDir = public_path('temp');
            if (!file_exists($customTempDir)) {
                mkdir($customTempDir, 0777, true);
            }
            $config = \XeroAPI\XeroPHP\Configuration::getDefaultConfiguration();
            $config->setTempFolderPath($customTempDir);
            $pdfContent = $xeroService->downloadPurchaseOrderPdf($purchaseOrderNumber);
            $tempFile = $customTempDir . '/Purchase-order-' . $purchaseOrderNumber . '.pdf';
            if ($pdfContent instanceof \SplFileObject) {
                $fileContents = '';
                while (!$pdfContent->eof()) {
                    $fileContents .= $pdfContent->fgets();
                }
                file_put_contents($tempFile, $fileContents);
            } else {
                file_put_contents($tempFile, $pdfContent);
            }
            return response()->download($tempFile)->deleteFileAfterSend(true);
        } catch (\XeroAPI\XeroPHP\ApiException $e) {
            \Log::error('Error fetching purchase order PDF: ' . $e->getMessage());
            return redirect()->back()->withErrors('Failed to fetch purchase order PDF: ' . $e->getMessage());
        }
    }

    public function poDataSupplier(Request $request)
    {
        $input = $request->all();
        $perPage = 20;
        $orderItems = null;
        $supplierId = Auth::user()->id;
        $searchOrderId = isset($input['orderId']) ? $input['orderId'] : null;
        $query = PurchaseOrders::where('supplier_id', $supplierId);
        if ($searchOrderId) {
            $query->where(function ($q) use ($searchOrderId) {
                $q->where('order_id', 'like', '%' . $searchOrderId . '%')
                    ->orWhere('purchase_order_no', 'like', '%' . $searchOrderId . '%');
            });
        }
        $query->orderBy('created_at', 'desc');
        $orderItems = $query->paginate($perPage);

        return response()->json([
            'poDaata' => $orderItems->items(),
            'pagination' => [
                'current_page' => $orderItems->currentPage(),
                'total_pages' => $orderItems->lastPage(),
                'next_page_url' => $orderItems->nextPageUrl(),
                'prev_page_url' => $orderItems->previousPageUrl()
            ],
        ]);
    }

    public function invoiceDataSupplier(Request $request)
    {
        $input = $request->all();
        $perPage = 20;
        $supplierId = Auth::user()->id;
        $searchOrderId = $input['orderId'] ?? null;

        $query = SupplierInvoice::with('order')->where('supplier_id', $supplierId);

        // Search by related order_id
        if ($searchOrderId) {
            $query->whereHas('order', function ($q) use ($searchOrderId) {
                $q->where('order_id', 'like', '%' . $searchOrderId . '%');
            });
        }

        $query->orderBy('created_at', 'desc');
        $invoiceItems = $query->paginate($perPage);

        return response()->json([
            'invoiceData' => $invoiceItems->items(),
            'pagination' => [
                'current_page' => $invoiceItems->currentPage(),
                'total_pages' => $invoiceItems->lastPage(),
                'next_page_url' => $invoiceItems->nextPageUrl(),
                'prev_page_url' => $invoiceItems->previousPageUrl()
            ],
        ]);
    }

    public function downloadInvoice($id)
    {
        $invoice = SupplierInvoice::findOrFail($id);

        if (!$invoice || !Storage::exists(str_replace('storage/', 'public/', $invoice->invoice_url))) {
            return abort(404, 'Invoice not found');
        }
        return response()->download(storage_path('app/public/' . str_replace('storage/', '', $invoice->invoice_url)));
    }

    public function downloadSelectedPOs(Request $request, XeroService $xeroService)
    {
        $input = $request->all();
        $downloadData = $input['selectedPOs'];

        try {
            foreach ($downloadData as $data) {
                // Create the temp directory if it doesn't exist
                $customTempDir = public_path('temp');
                if (!file_exists($customTempDir)) {
                    mkdir($customTempDir, 0777, true);
                }

                // Set the temp folder for Xero API
                $config = \XeroAPI\XeroPHP\Configuration::getDefaultConfiguration();
                $config->setTempFolderPath($customTempDir);

                // Download the purchase order PDF
                $pdfContent = $xeroService->downloadPurchaseOrderPdf($data);

                if ($pdfContent instanceof \SplFileObject) {
                    $fileContents = '';
                    while (!$pdfContent->eof()) {
                        $fileContents .= $pdfContent->fgets();
                    }
                } else {
                    $fileContents = $pdfContent;
                }

                // Save the file in your custom directory
                $tempFile = $customTempDir . '/Purchase-order-' . $data . '.pdf';
                file_put_contents($tempFile, $fileContents);

                // Return the response
                return response()->download($tempFile)->deleteFileAfterSend(true);
            }
        } catch (\XeroAPI\XeroPHP\ApiException $e) {
            \Log::error('Error fetching purchase order PDF: ' . $e->getMessage());
            return redirect()->back()->withErrors('Failed to fetch purchase order PDF: ' . $e->getMessage());
        }
    }

    public function downloadMultipleInvoices(Request $request)
    {
        $invoiceIds = $request->input('invoice_ids');

        if (!$invoiceIds) {
            return response()->json(['error' => 'No invoices selected.'], 400);
        }

        $downloadUrls = [];

        foreach ($invoiceIds as $id) {
            $invoice = SupplierInvoice::find($id);

            if ($invoice && Storage::exists(str_replace('storage/', 'public/', $invoice->invoice_url))) {
                $downloadUrls[] = asset('storage/' . str_replace('storage/', '', $invoice->invoice_url));
            }
        }

        return response()->json(['downloadUrls' => $downloadUrls]);
    }

}
