<?php

namespace App\Http\Controllers\Frontend\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;

class BuyerCircularMarketPlaceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function circularMarketPlace()
    {
        $products = Products::with('favouriteProduct')->paginate(20);
        return view('frontend.buyer.circular_market_place',compact('products'));
    }
    public function circularMarketPlaceData(Request $request)
    {
        $query = Products::query();
        $query->with('productImage');
        $query->with('favouriteProduct');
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

        // Filter by material type if provided
        if ($request->has('materialType') && !empty($request->materialType)) {
            $materialTypes = explode(',', urldecode($request->materialType));
            $query->whereIn('material_type', $materialTypes);
        }

         // Filter by country type if provided
         if ($request->has('countryType') && !empty($request->countryType)) {
            $countryTypes = explode(',', urldecode($request->countryType));
            $query->whereIn('location_country', $countryTypes);
        }

        // Filter by fabric type if provided
        if ($request->has('fabricType') && !empty($request->fabricType)) {
            $fabricTypes = explode(',', urldecode($request->fabricType));
            $query->whereIn('fabric_type', $fabricTypes);
        }


        // Filter by fabric pattern  if provided
        if ($request->has('fabricPattern') && !empty($request->fabricPattern)) {
            $fabricPattern = explode(',', urldecode($request->fabricPattern));
            $query->whereIn('fabric_pattern', $fabricPattern);
        }

        // Filter by Dyed  if provided
        if ($request->has('dyed') && !empty($request->dyed)) {
            $dyed = explode(',', urldecode($request->dyed));
            $query->whereIn('dyed', $dyed);
        }

         // Filter by colour if provided
        if ($request->has('colour') && !empty($request->colour)) {
            $colours = explode(',', urldecode($request->colour));
            $query->whereIn('colour', $colours);
        }

         // Filter by Fabric Formation if provided
        if ($request->has('fabricFormation') && !empty($request->fabricFormation)) {
            $fabricFormations = explode(',', urldecode($request->fabricFormation));
            $query->whereIn('fabric_formation', $fabricFormations);
        }

        // Filter by Stretch if provided
        if ($request->has('stretch') && !empty($request->stretch)) {
            $stretch = explode(',', urldecode($request->stretch));
            $query->whereIn('stretch', $stretch);
        }

        // Filter by Sample Offering if provided
        if ($request->has('sample') && !empty($request->sample)) {
            $sample_offering = $request->sample =='Yes' ? '1' : '0';
            $query->where('sample_offering', $sample_offering);
        }

        // Filter by MOQ if provided
        $moqRanges = [
            'Over 1000m' => [1001, 10000],
            'Over 500m'  => [501, 1000],
            'Over 100m'  => [101, 500],
            'Under 100m' => [51, 100],
            'Under 50m'  => [0, 50],
        ];

        if ($request->has('moq') && !empty($request->moq)) {
            $moqRangeKey = $request->moq;

            if (array_key_exists($moqRangeKey, $moqRanges)) {
                [$minMoq, $maxMoq] = $moqRanges[$moqRangeKey];
                $query->whereBetween('minimum_order_quantity', [$minMoq, $maxMoq]);
            }
        }

        // Filter By Width
        if (!empty($request->widthFrom) || !empty($request->widthTo)) {

            $widthFrom = $request->input('widthFrom', 0); // Default to 0 if not provided
            $widthTo = $request->input('widthTo') ?? 10000; // Default to max value if not provided

            // Ensure widthTo is greater than or equal to widthFrom
            if ($widthFrom > $widthTo) {
                $temp = $widthFrom;
                $widthFrom = $widthTo;
                $widthTo = $temp;
            }

            $query->whereBetween('width', [$widthFrom, $widthTo]);
        }

        // Filter By Price
        if (!empty($request->priceFrom) || !empty($request->priceTo)) {

            $priceFrom = $request->input('priceFrom', 0); // Default to 0 if not provided
            $priceTo = $request->input('priceTo') ?? 10000; // Default to max value if not provided

            // Ensure priceTo is greater than or equal to widthFrom
            if ($priceFrom > $priceTo) {
                $temp = $priceFrom;
                $priceFrom = $priceTo;
                $priceTo = $temp;
            }

            $query->whereBetween('price', [$priceFrom, $priceTo]);
        }

        if ($request->has('searchTerm') && !empty($request->searchTerm)) {
            $searchTerm = $request->searchTerm;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('product_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('location_country', 'like', '%' . $searchTerm . '%')
                ->orWhere('material_type', 'like', '%' . $searchTerm . '%')
                ->orWhere('use_of_fabrics', 'like', '%' . $searchTerm . '%')
                ->orWhere('fabric_type', 'like', '%' . $searchTerm . '%')
                ->orWhere('fabric_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('colour', 'like', '%' . $searchTerm . '%')
                ->orWhere('location_city_region', 'like', '%' . $searchTerm . '%')
                ->orWhere('pc_id', 'like', '%' . $searchTerm . '%')
                ->orWhere('sku', 'like', '%' . $searchTerm . '%');
            });
        }

        $perPage = $request->has('perPage') ? (int) $request->perPage :25;

        $products = $query->paginate($perPage);

        return response()->json([
            'products' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'total_pages' => $products->lastPage(),
                'next_page_url' => $products->nextPageUrl(),
                'prev_page_url' => $products->previousPageUrl(),
                'total_items' => $products->total(),
                'per_page' => $perPage,
                'showing_items' => (($products->currentPage() - 1) * $perPage + 1) . ' – ' . min($products->total(), $products->currentPage() * $perPage) . ' of ' . $products->total() . ' items',
            ],
        ]);
        // Paginate the results
        // $products = $query->paginate(20);


        // return response()->json([
        //     'products' => $products->items(),
        //     'pagination' => [
        //         'current_page' => $products->currentPage(),
        //         'total_pages' => $products->lastPage(),
        //         'next_page_url' => $products->nextPageUrl(),
        //         'prev_page_url' => $products->previousPageUrl()
        //     ],
        // ]);
    }

    public function circularMarketPlaceDataMap(Request $request)
    {
        $query = Products::query();
        $query->with('productImage', 'favouriteProduct');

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

        // Filters
        if ($request->filled('materialType')) {
            $query->whereIn('material_type', explode(',', urldecode($request->materialType)));
        }

        if ($request->filled('countryType')) {
            $query->whereIn('location_country', explode(',', urldecode($request->countryType)));
        }

        if ($request->filled('fabricType')) {
            $query->whereIn('fabric_type', explode(',', urldecode($request->fabricType)));
        }

        if ($request->filled('fabricPattern')) {
            $query->whereIn('fabric_pattern', explode(',', urldecode($request->fabricPattern)));
        }

        if ($request->filled('dyed')) {
            $query->whereIn('dyed', explode(',', urldecode($request->dyed)));
        }

        if ($request->filled('colour')) {
            $query->whereIn('colour', explode(',', urldecode($request->colour)));
        }

        if ($request->filled('fabricFormation')) {
            $query->whereIn('fabric_formation', explode(',', urldecode($request->fabricFormation)));
        }

        if ($request->filled('stretch')) {
            $query->where('stretch', $request->stretch);
        }

        if ($request->filled('sample')) {
            $query->where('sample_offering', $request->sample == 'Yes' ? '1' : '0');
        }

        // MOQ Filter
        $moqRanges = [
            'Over 1000m' => [1001, 10000],
            'Over 500m'  => [501, 1000],
            'Over 100m'  => [101, 500],
            'Under 100m' => [51, 100],
            'Under 50m'  => [0, 50],
        ];

        if ($request->filled('moq') && isset($moqRanges[$request->moq])) {
            [$minMoq, $maxMoq] = $moqRanges[$request->moq];
            $query->whereBetween('minimum_order_quantity', [$minMoq, $maxMoq]);
        }

        // Width Filter
        if ($request->filled('widthFrom') || $request->filled('widthTo')) {
            $widthFrom = $request->input('widthFrom', 0);
            $widthTo = $request->input('widthTo', 10000);
            if ($widthFrom > $widthTo) [$widthFrom, $widthTo] = [$widthTo, $widthFrom];
            $query->whereBetween('width', [$widthFrom, $widthTo]);
        }

        // Price Filter
        if ($request->filled('priceFrom') || $request->filled('priceTo')) {
            $priceFrom = $request->input('priceFrom', 0);
            $priceTo = $request->input('priceTo', 10000);
            if ($priceFrom > $priceTo) [$priceFrom, $priceTo] = [$priceTo, $priceFrom];
            $query->whereBetween('price', [$priceFrom, $priceTo]);
        }

        // Search Term
        if ($request->filled('searchTerm')) {
            $searchTerm = $request->searchTerm;
            $query->where(function ($q) use ($searchTerm) {
                 $q->where('product_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('location_country', 'like', '%' . $searchTerm . '%')
                ->orWhere('material_type', 'like', '%' . $searchTerm . '%')
                ->orWhere('use_of_fabrics', 'like', '%' . $searchTerm . '%')
                ->orWhere('fabric_type', 'like', '%' . $searchTerm . '%')
                ->orWhere('fabric_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('colour', 'like', '%' . $searchTerm . '%')
                ->orWhere('location_city_region', 'like', '%' . $searchTerm . '%')
                ->orWhere('pc_id', 'like', '%' . $searchTerm . '%')
                ->orWhere('sku', 'like', '%' . $searchTerm . '%');
            });
        }
        $products = $query->get();

        return response()->json([
            'products' => $products, // Return all products instead of paginated items
        ]);
        //dd($products);

        // Pagination
        //$perPage = $request->input('perPage', 10); // Default to 10 items per page
       // $products = $query->paginate($perPage);

        // return response()->json([
        //     'products' => $products,
        // ]);
    }


}
