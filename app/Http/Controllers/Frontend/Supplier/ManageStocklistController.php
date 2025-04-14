<?php

namespace App\Http\Controllers\Frontend\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductImages;
use App\Models\ProductMediaLibrary;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



class ManageStocklistController extends Controller
{
    /**
     * Method productDetailWithoutLogin
     * @param Request null
     * Desc - view the product detail page without login
     *  return view
     */
    public function manageStocklist()
    {
        $mediaLibery = ProductMediaLibrary::orderBy('created_at', 'desc')->where('user_id',Auth::user()->id)->get();
        $productStocklist = Products::orderBy('created_at', 'desc')->where('user_id', Auth::user()->id)->limit(20)->get();
        $products = Products::where('user_id', Auth::user()->id)
        ->where(function ($query) {
            $query->where('status', 'VERIFIED')
                  ->orWhere('status', 'APPROVED');
        })
        ->with('productImage')
        ->paginate(20);
        $groupedMedia = $mediaLibery->groupBy(function ($item) {
            return $item->created_at->format('d/m/Y');
        });
        return view('frontend.supplier.manage_stocklist', compact('groupedMedia', 'productStocklist', 'products'));
    }
    public function stocklistcsvUploadedData(Request $request)
    {

        if ($request->tabId == 'manage-stocklist') {
            $query = Products::where('user_id', Auth::user()->id)->with('productImage');
            if ($request->input('fabricType') !== 'undefined' && $request->filled('fabricType')) {
                $query->where('fabric_type', $request->input('fabricType'));
            }
            if ($request->input('fabricColor') !== null && $request->filled('fabricColor')) {
                $query->where('colour', $request->input('fabricColor'));
            }
            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }
            if ($request->filled('pcId')) {
                $query->where('pc_id', $request->input('pcId'));
            }
            if ($request->filled('sku')) {
                $query->where('sku', 'like', '%' . $request->input('sku') . '%');
            }
            $products = $query->paginate(20);


            $products->getCollection()->transform(function ($item) {
                $item->currency_symbol = get_currency_symbol($item->currency); // Call PHP function
                return $item;
            });

            $products->setCollection($products->getCollection());

            $tbody = 'manageStocklistTab';
        } else if ($request->tabId == 'published-stocklist') {
             $query = Products::where('user_id', Auth::user()->id)
                    ->whereIn('status', ['VERIFIED', 'APPROVED']) // OR condition
                    ->with('productImage');
            if ($request->input('fabricType') !== 'undefined' && $request->filled('fabricType')) {
                $query->where('fabric_type', $request->input('fabricType'));
            }
            if ($request->input('fabricColor') !== null && $request->filled('fabricColor')) {
                $query->where('colour', $request->input('fabricColor'));
            }
            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }
            if ($request->filled('pcId')) {
                $query->where('pc_id', $request->input('pcId'));
            }
            if ($request->filled('sku')) {
                $query->where('sku', 'like', '%' . $request->input('sku') . '%');
            }
            $products = $query->paginate(20);
            $products->getCollection()->transform(function ($item) {
                $item->currency_symbol = get_currency_symbol($item->currency); // Call PHP function
                return $item;
            });

            $products->setCollection($products->getCollection());


            $tbody = 'published-stocklist';
        } else if ($request->tabId == 'marketplace-preview') {
            $query = Products::where('user_id', Auth::user()->id)
                ->where(function ($query) {
                    $query->where('status', 'VERIFIED')
                        ->orWhere('status', 'APPROVED');
                })
                ->with('productImage');
            switch ($request->sortBy) {
                case 'materials-by-a-z':
                    $query->orderBy('product_name', 'asc');
                    break;
                case 'materials-by-z-a':
                    $query->orderBy('product_name', 'desc');
                    break;
                case 'price-lowest-to-highest':
                    $query->orderBy('price', 'asc');
                    break;

                case 'price-highest-to-lowest':
                    $query->orderBy('price', 'desc');
                    break;

                case 'most-popular':
                    $query->orderBy('product_name', 'desc');
                    break;
                case 'oldest-to-newest':
                    $query->orderBy('created_at', 'asc');
                    break;

                case 'newest-to-oldest':
                    $query->orderBy('created_at', 'desc');
                    break;

                default:
                    break;
            }

            // Fetch products with pagination
            //$products = $query->paginate(24);


            $perPage = $request->has('perPage') ? (int) $request->perPage :24;


            $products = $query->paginate($perPage);

            $products->getCollection()->transform(function ($item) {
                $item->currency_symbol = get_currency_symbol($item->currency); // Call PHP function
                return $item;
            });

            $products->setCollection($products->getCollection());

            // Optional: handle the view and tbody
            $tbody = 'marketplace-preview';
            $view = $request->view;
        }

        if($request->tabId ==='marketplace-preview'){
            $pageData =[
                'current_page' => $products->currentPage(),
                'total_pages' => $products->lastPage(),
                'next_page_url' => $products->nextPageUrl(),
                'prev_page_url' => $products->previousPageUrl(),
                'total_items' => $products->total(),
                'per_page' => $perPage,
                'showing_items' => (($products->currentPage() - 1) * $perPage + 1) . ' – ' . min($products->total(), $products->currentPage() * $perPage) . ' of ' . $products->total() . ' items',
            ];
        }else{
            $pageData =[
                    'current_page' => $products->currentPage(),
                    'total_pages' => $products->lastPage(),
                    'next_page_url' => $products->nextPageUrl(),
                    'prev_page_url' => $products->previousPageUrl()
            ];
        }


        return response()->json([
            'orders' => $products->items(),
            'view' => $view ?? null,
            // 'pagination' => [
            //     'current_page' => $products->currentPage(),
            //     'total_pages' => $products->lastPage(),
            //     'next_page_url' => $products->nextPageUrl(),
            //     'prev_page_url' => $products->previousPageUrl()
            // ],
            'pagination' =>  $pageData,
            'tbody' => $tbody,
        ]);
    }


    public function productImageupload(Request $request)
    {
        $request->validate([
            'images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:20480', // Allow webp images
            'videos.*' => 'mimes:mp4,webm,ogg|max:51200', // 50MB max per video
        ]);

        $uploadedMedia = [];

        try {
            // Handle Images
            if ($request->hasFile('images') && is_array($request->file('images'))) {
                foreach ($request->file('images') as $image) {
                    $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = strtolower($image->getClientOriginalExtension());

                    // Convert WebP to JPG
                    if ($extension === 'webp') {
                        $imageName = 'product-media-library-' . Str::uuid() . '.jpg'; // Convert to JPG
                        $tempPath = storage_path('app/public/productMediaLibrary/' . $imageName);

                        $img = Image::make($image);
                        $img->encode('jpg', 90); // Convert to JPEG (90% quality)
                        $img->resize(800, 600, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });

                        $img->save($tempPath);
                    } else {
                        // Other image formats
                        $imageName = 'product-media-library-' . Str::uuid() . '.' . $extension;
                        $image->storeAs('public/productMediaLibrary', $imageName);
                    }

                    // Save in Database
                    $mediaRecord = ProductMediaLibrary::create([
                        'user_id' => Auth::user()->id,
                        'media_type' => 'image',
                        'image' => $imageName,
                        'image_name' => $originalName,
                    ]);

                    $uploadedMedia[] = [
                        'id' => $mediaRecord->id,
                        'image_name' => $mediaRecord->image_name,
                        'url' => asset('storage/productMediaLibrary/' . $imageName),
                        'date' => $mediaRecord->created_at->format('d/m/Y'),
                        'type' => 'image',
                    ];
                }
            }

            // Handle Videos
            if ($request->hasFile('videos') && is_array($request->file('videos'))) {
                foreach ($request->file('videos') as $video) {
                    $videoName = 'product-media-library-' . Str::uuid() . '.' . $video->getClientOriginalExtension();
                    $originalName = pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME);

                    $video->storeAs('public/productMediaLibrary', $videoName);

                    $mediaRecord = ProductMediaLibrary::create([
                        'user_id' => Auth::user()->id,
                        'media_type' => 'video',
                        'image' => $videoName,
                        'image_name' => $originalName,
                    ]);

                    $uploadedMedia[] = [
                        'id' => $mediaRecord->id,
                        'image_name' => $mediaRecord->image_name,
                        'url' => asset('storage/productMediaLibrary/' . $videoName),
                        'date' => $mediaRecord->created_at->format('d/m/Y'),
                        'type' => 'video',
                    ];
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while uploading media: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Media uploaded and saved successfully!',
            'media' => $uploadedMedia,
        ]);
    }


    public function uploadCsv(Request $request)
    {
        // Validate the file
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:2048',
        ]);

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $fileSizeInBytes = $file->getSize();
        if ($fileSizeInBytes < 1024 * 1024) {
            // If less than 1 MB, display in KB
            $fileSizeDisplay = number_format($fileSizeInBytes / 1024, 2) . ' KB';
        } else {
            // If 1 MB or more, display in MB
            $fileSizeDisplay = number_format($fileSizeInBytes / (1024 * 1024), 2) . ' MB';
        }
        $data = [];

        try {
            if ($extension === 'csv') {
                // Process CSV file
                $path = $file->getRealPath();
                $csvData = array_map('str_getcsv', file($path));
                $data = array_slice($csvData, 4);
                $header = array_map('trim', array_shift($data));
            } elseif (in_array($extension, ['xls', 'xlsx'])) {
                // Process Excel file
                $spreadsheet = IOFactory::load($file->getRealPath());
                $sheet = $spreadsheet->getActiveSheet();
                $excelData = $sheet->toArray(null, true, true, true);
                $data = array_slice($excelData, 4);
                $headerRow = array_shift($data);
                $header = array_map('trim', $headerRow);
            } else {
                return response()->json(['success' => false, 'message' => 'Unsupported file format']);
            }

            if (empty($data)) {
                return response()->json(['success' => false, 'message' => 'The uploaded file is empty. Please upload a file with data.']);
            }


            // Track product number for unique numbering
            $productNumber = Products::latest('id')->pluck('id')->first();;
            $uploadDate = now()->format('dmy'); // Get upload date in the format DDMMYY
            $totalRows = count($data); // Get total number of rows

            foreach ($data as $rowIndex => $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Map row data dynamically to the header
                $rowData = array_combine($header, $row);


                // Increment product number
                $productNumber++;

                // Generate pc_id
                $companyInitials = strtoupper(substr($rowData['Company Name'] ?? 'Procure Circular', 0, 3)); // First 3 letters of the company name
                $colorInitial = strtoupper(substr($rowData['Colour'] ?? '', 0, 1)); // First letter of the color
                $pcId = sprintf('%s%05d%s%s', $companyInitials, $productNumber, $colorInitial, $uploadDate);

                $productNameInitials = strtoupper(substr($rowData['Description (within 150 characters)'] ?? '', 0, 2));
                $productTypeInitial = strtoupper(substr($rowData['Product type'] ?? '', 0, 1));
                $sku = sprintf('%s%s%03d', $productNameInitials, $productTypeInitial, $productNumber);


                $sku = trim(strtolower($sku));
                $customerSku = trim(strtolower($rowData['Customer Product SKU #'] ?? ''));

                $duplicate = Products::where(function ($query) use ($sku, $customerSku) {
                    $query->whereRaw("LOWER(TRIM(sku)) = ?", [$sku])
                        ->orWhereRaw("LOWER(TRIM(sku)) = ?", [$customerSku]);
                })->exists();

                if ($duplicate) {
                    continue; // Skip this row if a duplicate SKU is found
                }


                if (!empty($rowData['Location - Country'])) {
                    $countryLatLng = json_encode(getLatLong($rowData['Location - Country']));
                } else {
                    $countryLatLng = null;
                }
                if (!empty($rowData['Location - City/Region'])) {
                    $cityLatLng =  json_encode(getLatLong($rowData['Location - City/Region']));
                } else {
                    $cityLatLng = null;
                }
                // Save to database
                Products::firstOrCreate([
                    'user_id' => Auth::user()->id ?? 0,
                    'company_name' => $rowData['Company Name'] ?? 'Procure Circular',
                    'pc_id' => $rowData['PC ID #']  ?? $pcId,
                    // 'sku' => $sku,
                    'sku' => $rowData['Customer Product SKU #'] ?? $sku,
                    'lca_carbon' => $rowData['LCA - Carbon (kgCO₂eq)'] ?? null,
                    'lca_water' => $rowData['LCA -Water (kg)'] ?? null,
                    'lca_chemical' => $rowData['LCA - Chemical (kg)'] ?? null,
                    'product_type' => $rowData['Product type'] ?? null,
                    'fabric_name' => $rowData['Fabric Name (within 50 characters)'] ?? $rowData['Fabric Name'] ?? null,
                    'product_name' => $rowData['Fabric Name (within 50 characters)'] ?? $rowData['Fabric Name'] ?? null,
                    'fabric_type' => $rowData['Fabric type'] ?? null,
                    'material_type' => $rowData['Material Type'] ?? null,
                    'fabric_formation' => $rowData['Fabric formation'] ?? null,
                    'fabric_pattern' => $rowData['Fabric pattern'] ?? null,
                    'fibre_name_1' => $rowData['Fibre name 1'] ?? null,
                    'fibre_1_percentage' => isset($rowData['Fibre 1 percentage']) ? (int) str_replace('%', '', $rowData['Fibre 1 percentage']) : null,
                    'fibre_name_2' => $rowData['Fibre name 2'] ?? null,
                    'fibre_2_percentage' => isset($rowData['Fibre 2 percentage']) ? (int) str_replace('%', '', $rowData['Fibre 2 percentage']) : null,
                    'fibre_name_3' => $rowData['Fibre name 3'] ?? null,
                    'fibre_3_percentage' => isset($rowData['Fibre 3 percentage']) ? (int) str_replace('%', '', $rowData['Fibre 3 percentage']) : null,
                    'fibre_name_4' => $rowData['Fibre name 4'] ?? null,
                    'fibre_4_percentage' => isset($rowData['Fibre 4 percentage']) ? (int) str_replace('%', '', $rowData['Fibre 4 percentage']) : null,
                    'fibre_name_5' => $rowData['Fibre name 5'] ?? null,
                    'fibre_5_percentage' => isset($rowData['Fibre 5 percentage']) ? (int) str_replace('%', '', $rowData['Fibre 5 percentage']) : null,
                    'weight' => $rowData['Weight (g/m²)'] ?? null,
                    'price' => $rowData['Price (currency per meter)'] ?? null,
                    'trade_price' => $rowData['Trade Price (currency per meter)'] ?? null,
                    'discount' => $rowData['Discount(%)'] ?? 0,
                    'currency' => $rowData['Currency'] ?? null,
                    'colour' => $rowData['Colour'] ?? null,
                    'dyed' => strtolower($rowData['Dyed/Non-dyed'] ?? ''),
                    'depth_of_shade' => $rowData['Depth of Shade (%)'] ?? null,
                    'country_of_origin' => $rowData['Country of Origin'] ?? null,
                    'material_certification_1' => $rowData['Material Certification 1'] ?? null,
                    'material_certification_2' => $rowData['Material Certification 2 - optional'] ?? null,
                    'material_certification_3' => $rowData['Material Certification 3 - optional'] ?? null,
                    'minimum_order_quantity' => $rowData['Minimum Order Quantity (Meters)'] ?? null,
                    'stock_quantity' => $rowData['Stock Quantity (Meters)'] ?? null,
                    'sample_offering' => strtolower($rowData['Sample offering'] ?? '') === 'yes',
                    'sample_in_showroom' => strtolower($rowData['Sample in showroom'] ?? '') === 'yes',
                    'sample_order_quantity' => $rowData['Sample order quantity (Meters)'] ?? null,
                    'sample_price' => $rowData['Sample Price (currency per Meter)'] ?? null,
                    'wash_dry_clean' => $rowData['Wash/Dry Clean'] ?? null,
                    'tumble_dry' => strtolower($rowData['Tumble Dry'] ?? '') === 'yes',
                    'iron_temperature' => $rowData['Iron Temperature'] ?? null,
                    'bleaching' => $rowData['Bleaching'] ?? null,
                    'additional_cleaning_instructions' => $rowData['Additional Cleaning Instructions'] ?? null,
                    'location_country' => $rowData['Location - Country'] ?? null,
                    'location_countrylatlag' => $countryLatLng,
                    'location_city_region' => $rowData['Location - City/Region'] ?? null,
                    'location_city_regionlatlang' => $cityLatLng,
                    'comment_for_approval' => $rowData['Comment for Approval'] ?? null,
                    'width' => (int) ($rowData['Width (cm)'] ?? 0),
                    'stretch' => $rowData['Stretch'] ?? null,
                    'description' =>$rowData['Description'] ?? null,
                ]);

                // Calculate and update progress
                $progress = ($rowIndex + 1) / $totalRows * 100;
                event('uploadProgress', ['progress' => $progress]); // Dispatch event
            }

            return response()->json(['success' => true, 'message' => 'File uploaded and data saved successfully.', 'fileName' => $fileName, 'fileSize' => $fileSizeDisplay]);
        } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'fileName' => $fileName,
                    'fileSize' => $fileSizeDisplay,
                    'message' => 'The file data is incorrect. Please check it and upload again.',
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString() // <-- Full error trace for debugging
                ]);
            }
    }

    public function deleteProduct(Request $request)
    {
        $productId = $request->input('product_id');
        if (!$productId) {
            return response()->json(['success' => false, 'message' => 'Product ID is required.']);
        }
        $product = Products::find($productId);

        if ($product) {
            $product->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'Product not found.']);
    }
    public function updateStockQuantity(Request $request)
    {
        $validatedData = $request->validate([
            'stock_quantity' => 'required|integer|min:0',
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Products::findOrFail($request->product_id);
        $product->stock_quantity = $validatedData['stock_quantity'];
        $product->save();

        return response()->json(['success' => true, 'message' => 'Stock quantity updated successfully']);
    }


    public function uploadProductMedia(Request $request)
{
    try {
        // Validate inputs
        $request->validate([
            'product_id' => 'required|integer',
            'main_image' => 'required|string',
            'additional_images' => 'array',  // Ensure additional_images is always an array
            'additional_images.*' => 'string',  // Validate each additional image is a valid URL
            'video' => 'nullable|string',  // Handle video if needed
        ]);

        // Retrieve the main image URL
        $mainImageUrl = $request->main_image;
        $mainImageFilename = basename(parse_url($mainImageUrl, PHP_URL_PATH));

        // Ensure that additional_images is always an array (empty if no images are provided)
        $additionalImages = $request->additional_images ?? [];  // Default to an empty array
        $additionalImageFilenames = array_map(function ($url) {
            return basename(parse_url($url, PHP_URL_PATH));
        }, $additionalImages);

        // Check if the main image already exists for the product
        $existingMainImage = ProductImages::where('product_id', $request->product_id)
            ->where('image_url', $mainImageFilename)
            ->first();

        if ($existingMainImage) {
            // Update the existing main image if needed
            $existingMainImage->image_url = $mainImageFilename;
            $existingMainImage->save();
        } else {
            // If the main image doesn't exist, create a new record
            // ProductImages::create([
            //     'image_url' => $mainImageFilename,
            //     'product_id' => $request->product_id,

            // ]);

            // Retrieve the first image for this product
                $firstImage = ProductImages::where('product_id', $request->product_id)->first();

                // Insert new image first
                $newImage = ProductImages::create([
                    'image_url' => $mainImageFilename,
                    'product_id' => $request->product_id,
                ]);

                // If a first image existed, insert it again after the new one
                if ($firstImage) {
                    ProductImages::create([
                        'image_url' => $firstImage->image_url,
                        'product_id' => $firstImage->product_id,
                    ]);

                    // Delete the old first image
                    $firstImage->delete();
                }
        }

        if ($request->video) {
            $videoUrl = $request->video;
            $videoFilename = basename(parse_url($videoUrl, PHP_URL_PATH));

            // Check if a video already exists for the product
            $existingVideo = ProductImages::where('product_id', $request->product_id)
                ->where('image_url', $videoFilename)
                ->first();

            if ($existingVideo) {
                // Update the existing video if needed
                $existingVideo->image_url = $videoFilename;
                $existingVideo->save();
            } else {
                // If the video doesn't exist, create a new record
                ProductImages::create([
                    'image_url' => $videoFilename,
                    'product_id' => $request->product_id,
                ]);
            }
        }

        // Process additional images and either create or update them
        foreach ($additionalImageFilenames as $imageFilename) {
            $existingAdditionalImage = ProductImages::where('product_id', $request->product_id)
                ->where('image_url', $imageFilename)
                ->first();

            if ($existingAdditionalImage) {
                // If the image already exists, update it (or leave it as is if no change needed)
                $existingAdditionalImage->image_url = $imageFilename;
                $existingAdditionalImage->save();
            } else {
                // If the image doesn't exist, create a new record
                ProductImages::create([
                    'image_url' => $imageFilename,
                    'product_id' => $request->product_id,
                ]);
            }
        }

        return response()->json(['message' => 'Media uploaded/updated successfully']);
    } catch (\Exception $e) {
        // If there is an error, return a JSON response with the error message
        return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}




    public function addProduct(Request $request)
    {
        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();
        return view('frontend.supplier.add_product', compact('countryList'));
    }

    public function storeProduct(Request $request)
    {
        if (!empty($request->input('specify_county'))) {
            $countryLatLng = json_encode(getLatLong($request->input('specify_county')));
        } else {
            $countryLatLng = null;
        }
        if (!empty($request->input('city'))) {
            $cityLatLng =  json_encode(getLatLong($request->input('city')));
        } else {
            $cityLatLng = null;
        }

        // Store the product in the database
        $product = Products::create([
            'user_id' => Auth::id() ?? 0,
            'company_name' => $request->input('company_name') ?? null,
            'pc_id' => $request->input('pc_id') ?? null,
            'sku' => $request->input('sku') ?? null,
            'lca_carbon' => $request->input('lca_carbon') ?? null,
            'lca_water' => $request->input('lca_water') ?? null,
            'lca_chemical' => $request->input('lca_chemical') ?? null,
            'product_type' => $request->input('product_type') ?? null,
            'fabric_name' => $request->input('fabric_name') ?? null,
            'product_name' => $request->input('fabric_name') ?? null,
            'fabric_type' => $request->input('fabric_type') ?? null,
            'fibre_type' => $request->input('fabric_type') ?? null,
            'material_type' => $request->input('material_type') ?? null,
            'fabric_formation' => $request->input('fabric_formation') ?? null,
            'fabric_pattern' => $request->input('fabric_pattern') ?? null,
            'fibre_name_1' => $request->input('fiber_1') ?? null,
            'fibre_1_percentage' => $request->input('fabric_percentage_1') ?? null,
            'fibre_name_2' => $request->input('fiber_2') ?? null,
            'fibre_2_percentage' => $request->input('fabric_percentage_2') ?? null,
            'fibre_name_3' => $request->input('fiber_3') ?? null,
            'fibre_3_percentage' => $request->input('fabric_percentage_3') ?? null,
            'fibre_name_4' => $request->input('fiber_4') ?? null,
            'fibre_4_percentage' => $request->input('fabric_percentage_4') ?? null,
            'fibre_name_5' => $request->input('fiber_5') ?? null,
            'fibre_5_percentage' => $request->input('fabric_percentage_5') ?? null,
            'weight' => $request->input('weight') ?? null,
            'price' => $request->input('price') ?? null,
            'discount' => $request->input('discount') ?? 0,
            'currency' => $request->input('currency') ?? null,
            'colour' => $request->input('colour') ?? null,
            'dyed' => strtolower($request->input('dyed') ?? ''),
            'depth_of_shade' => $request->input('depth_of_shade') ?? null,
            'country_of_origin' => $request->input('country_of_origin') ?? null,
            'material_certification_1' => $request->input('certificate_name_1') ?? null,
            'material_certification_2' => $request->input('certificate_name_2') ?? null,
            'material_certification_3' => $request->input('certificate_name_3') ?? null,
            'minimum_order_quantity' => $request->input('minimum_order_quantity') ?? null,
            'stock_quantity' => $request->input('stock_quantity') ?? null,
            'sample_offering' => strtolower($request->input('sample_offering') ?? '') === 'yes',
            'sample_order_quantity' => $request->input('sample_order_quantity') ?? null,
            'sample_price' => $request->input('sample_price') ?? null,
            'wash_dry_clean' => $request->input('wash_dry_clean') ?? null,
            'tumble_dry' => strtolower($request->input('tumble_dry') ?? ''),
            'iron_temperature' => $request->input('iron_temperature') ?? null,
            'bleaching' => $request->input('bleaching') ?? null,
            'additional_cleaning_instructions' => $request->input('additional_cleaning_instructions') ?? null,
            'location_country' => $request->input('specify_county') ?? null,
            'location_city_region' => $request->input('city') ?? null,
            'description' => $request->input('description') ?? null,
            'width' => $request->input('width') ?? null,
            'stretch' => $request->input('stretch') ?? null,
            'location_countrylatlag'=>$countryLatLng,
            'location_city_regionlatlang'=> $cityLatLng
        ]);

        if ($request->hasFile('upload_file')) {
            $directory = 'public/productMediaLibrary';
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
            }
    
            foreach ($request->file('upload_file') as $file) {
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = strtolower($file->getClientOriginalExtension());
                $mimeType = $file->getMimeType();
                $isVideo = str_contains($mimeType, 'video');
    
                // Handle images (including WebP conversion)
                if (!$isVideo) {
                    // Convert WebP to JPG if needed
                    if ($extension === 'webp') {
                        $fileName = 'product-media-library-' . Str::uuid() . '.jpg';
                        $tempPath = storage_path('app/' . $directory . '/' . $fileName);
    
                        $img = Image::make($file);
                        $img->encode('jpg', 90); // Convert to JPEG (90% quality)
                        $img->resize(800, 600, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });
                        $img->save($tempPath);
                    } else {
                        // For other image formats
                        $fileName = 'product-media-library-' . Str::uuid() . '.' . $extension;
                        $file->storeAs($directory, $fileName);
                    }
                } 
                // Handle videos
                else {
                    $fileName = 'product-media-library-' . Str::uuid() . '.' . $extension;
                    $file->storeAs($directory, $fileName);
                }

                ProductImages::create([
                    'product_id' => $product->id,
                    'image_url' => $fileName,
                ]);
            }
        }
        return response()->json([
            'success' => true,
            'message' => 'Product added successfully!',
            'product_id' => $product->id,
        ]);
    }

    public function exportProductsExcel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $columns = [
            'A' => 'Company Name',
            'B' => 'PC ID #',
            'C' => 'LCA - Carbon (kgCO₂eq)',
            'D' => 'LCA - Water (kg)',
            'E' => 'LCA - Chemical (kg)',
            'F' => 'Product type',
            'G' => 'Fabric Name (within 50 characters)',
            'H' => 'Description (within 150 characters)',
            'I' => 'Customer Product SKU #',
            'J' => 'Material Type',
            'K' => 'Fabric type',
            'L' => 'Fabric formation',
            'M' => 'Fabric pattern',
            'N' => 'Fibre name 1',
            'O' => 'Fibre 1 percentage',
            'P' => 'Fibre name 2',
            'Q' => 'Fibre 2 percentage',
            'R' => 'Fibre name 3',
            'S' => 'Fibre 3 percentage',
            'T' => 'Fibre name 4',
            'U' => 'Fibre 4 percentage',
            'V' => 'Fibre name 5',
            'W' => 'Fibre 5 percentage',
            'X' => 'Weight (g/m²)',
            'Y' => 'Width (cm)',
            'Z' => 'Stretch',
            'AA' => 'Colour',
            'AB' => 'Dyed/Non-dyed',
            'AC' => 'Depth of Shade (%)',
            'AD' => 'Country of origin',
            'AE' => 'Material Certification 1',
            'AF' => 'Material Certification 2 - optional',
            'AG' => 'Material Certification 3 - optional',
            'AH' => 'Use of fabrics',
            'AI' => 'Minimum Order Quantity (meters)',
            'AJ' => 'Stock Quantity (meters)',
            'AK' => 'Price (currency per meter)',
            'AL' => 'Trade Price',  // Moved Trade Price here (Previously AY)
            'AM' => 'Discount(%)',
            'AN' => 'Currency',
            'AO' => 'Sample offering',
            'AP' => 'Sample order quantity (meters)',
            'AQ' => 'Sample Price (currency per meter)',
            'AR' => 'Wash/Dry Clean',
            'AS' => 'Tumble Dry',
            'AT' => 'Iron Temperature',
            'AU' => 'Bleaching',
            'AV' => 'Additional Cleaning Instructions',
            'AW' => 'Location - Country',
            'AX' => 'Location - City/Region',
            'AY' => 'Comment for Approval',
            'AZ' => 'Comment for Approval'
        ];

        // Apply column headings
        foreach ($columns as $col => $heading) {
            $sheet->setCellValue($col . '1', $heading);
        }

        // Fetch products and populate data
        $products = Products::whereIn('status', ['APPROVED', 'VERIFIED'])->get();
        $row = 2; // Start from the second row
        foreach ($products as $product) {
            $sheet->setCellValue('A' . $row, $product->company_name);
            $sheet->setCellValue('B' . $row, $product->pc_id);
            $sheet->setCellValue('C' . $row, $product->lca_carbon);
            $sheet->setCellValue('D' . $row, $product->lca_water);
            $sheet->setCellValue('E' . $row, $product->lca_chemical);
            $sheet->setCellValue('F' . $row, $product->product_type);
            $sheet->setCellValue('G' . $row, $product->fabric_name);
            $sheet->setCellValue('H' . $row, $product->description);
            $sheet->setCellValue('I' . $row, $product->sku);
            $sheet->setCellValue('J' . $row, $product->material_type);
            $sheet->setCellValue('K' . $row, $product->fabric_type);
            $sheet->setCellValue('L' . $row, $product->fabric_formation);
            $sheet->setCellValue('M' . $row, $product->fabric_pattern);
            $sheet->setCellValue('N' . $row, $product->fibre_name_1);
            $sheet->setCellValue('O' . $row, $product->fibre_1_percentage);
            $sheet->setCellValue('P' . $row, $product->fibre_name_2);
            $sheet->setCellValue('Q' . $row, $product->fibre_2_percentage);
            $sheet->setCellValue('R' . $row, $product->fibre_name_3);
            $sheet->setCellValue('S' . $row, $product->fibre_3_percentage);
            $sheet->setCellValue('T' . $row, $product->fibre_name_4);
            $sheet->setCellValue('U' . $row, $product->fibre_4_percentage);
            $sheet->setCellValue('V' . $row, $product->fibre_name_5);
            $sheet->setCellValue('W' . $row, $product->fibre_5_percentage);
            $sheet->setCellValue('X' . $row, $product->weight);
            $sheet->setCellValue('Y' . $row, $product->width);
            $sheet->setCellValue('Z' . $row, $product->stretch);
            $sheet->setCellValue('AA' . $row, $product->colour);
            $sheet->setCellValue('AB' . $row, $product->dyed);
            $sheet->setCellValue('AC' . $row, $product->depth_of_shade);
            $sheet->setCellValue('AD' . $row, $product->country_of_origin);
            $sheet->setCellValue('AE' . $row, $product->material_certification_1);
            $sheet->setCellValue('AF' . $row, $product->material_certification_2);
            $sheet->setCellValue('AG' . $row, $product->material_certification_3);
            $sheet->setCellValue('AH' . $row, $product->use_of_fabrics);
            $sheet->setCellValue('AI' . $row, $product->minimum_order_quantity);
            $sheet->setCellValue('AJ' . $row, $product->stock_quantity);
            $sheet->setCellValue('AK' . $row, $product->price);
            $sheet->setCellValue('AL' . $row, $product->trade_price); // Trade Price moved here
            $sheet->setCellValue('AM' . $row, $product->discount);
            $sheet->setCellValue('AN' . $row, $product->currency);
            $sheet->setCellValue('AO' . $row, $product->sample_offering);
            $sheet->setCellValue('AP' . $row, $product->sample_order_quantity);
            $sheet->setCellValue('AQ' . $row, $product->sample_price);
            $sheet->setCellValue('AR' . $row, $product->wash_dry_clean);
            $sheet->setCellValue('AS' . $row, $product->tumble_dry);
            $sheet->setCellValue('AT' . $row, $product->iron_temperature);
            $sheet->setCellValue('AU' . $row, $product->bleaching);
            $sheet->setCellValue('AV' . $row, $product->additional_cleaning_instructions);
            $sheet->setCellValue('AW' . $row, $product->location_country);
            $sheet->setCellValue('AX' . $row, $product->location_city_region);
            $sheet->setCellValue('AY' . $row, $product->comment_for_approval);
            $sheet->setCellValue('AZ' . $row, $product->comment_for_approval);

            $row++;
        }
        
        $writer = new Xlsx($spreadsheet);
        $fileName = 'products.xlsx';
    
        // Ensure the directory exists
        $directory = storage_path('app/public/exports');
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
    
        $filePath = $directory . '/' . $fileName;
        $writer->save($filePath);
    
        // Return the file as a response
        return response()->download($filePath, $fileName)->deleteFileAfterSend(true);
    }


    public function getProductImage(Request $request)
    {
        $getProductImages = ProductImages::where('product_id', $request->productId)->get();
        if ($getProductImages->isEmpty()) {
            return response()->json(['message' => 'No images found for this product.','images' => $getProductImages]);
        }
        return response()->json(['images' => $getProductImages]);
    }

    public function deleteProductImage(Request $request)
    {

        $imageId = $request->imageId;
        $image = ProductImages::find($imageId);
        if ($image) {
            $image->delete();

            // Get the first available image after deletion
            $firstImage = ProductImages::first();

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully',
                'first_image' => $firstImage ? $firstImage->toArray() : null
            ]);
            //return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Image not found'], 404);
        }
    }

    public function mediaDestroy(Request $request)
    {
        $mediaItem = ProductMediaLibrary::find($request->mediaId);
        if ($mediaItem) {
            $filePath = storage_path('app/public/productMediaLibrary/' . $mediaItem->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $mediaItem->delete();
            return response()->json([
                'success' => true,
                'message' => 'Media item deleted successfully.'
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'Media item not found.'
        ]);
    }


}
