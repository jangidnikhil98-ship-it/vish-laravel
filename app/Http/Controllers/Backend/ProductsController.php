<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductImages;
use App\Models\ProductSize;
use App\Repositories\Backend\ProductsRepository;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class ProductsController extends Controller
{

    protected ImageManager $imageManager;

    public function __construct(ProductsRepository $productsRepository)
    {
        $this->productsRepository = $productsRepository;
        $this->imageManager = new ImageManager(new Driver());
    }

    private function generateUniqueSlug($productName)
    {
        $slug = Str::slug($productName); // wooden-photo-frame
        $originalSlug = $slug;
        $count = 1;

        while (Products::where('product_name_slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count; // wooden-photo-frame-1
            $count++;
        }

        return $slug;
    }



    /**
     * Method index
     * @param Request null
     * Desc - Get all products list
     *  return view
     */
    public function index()
    {
        return view('backend.products.index')
            ->withproductsList($this->productsRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    public function addProduct()
    {
        return view('backend.products.addProduct');
    }
    public function editProduct($id)
    {
        $products = Products::with(['productImage', 'sizes'])->findOrFail($id);

        $products->mainImage = $products->productImage->where('image_type', 1)->first();
        $products->additionalImages = $products->productImage->where('image_type', 2);

        return view('backend.products.edit', compact('products'));
    }



    /**
     * Method view
     * @param Request id
     * Desc - Get details of single product
     *  return view
     */
    public function view($id)
    {

        $product = Products::with('productImage')->find($id);

        if (!$product) {
            return redirect()->route('admin.products.index')->with('error', 'Products not found.');
        }
        $product->productImage->map(function ($image) {
            $image->url = asset('storage/' . $image->image_url);
            return $image;
        });
        return view('backend.products.view', compact('product'));
    }

    public function changeStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:products,id',
            'status' => 'required|in:0,1',
        ]);

        $product = Products::findOrFail($request->id);

        // map 0/1 to string
        $product->status = $request->status == 1 ? 'active' : 'inactive';
        $product->save();

        return response()->json([
            'success' => true,
            'status' => $product->status
        ]);
    }



    public function deleteProduct($id)
    {
        $product = Products::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully.');
    }


    public function deleteImage(Request $request)
    {
        $image = ProductImages::find($request->image_id);

        if (!$image) {
            return response()->json(['success' => false, 'message' => 'Image not found']);
        }

        Storage::disk('public')->delete($image->image_url);
        $image->delete();

        return response()->json(['success' => true]);
    }




    public function update(Request $request, $id)
    {
        $request->validate([

            'productName' => 'required|string|max:255',
            'description' => 'required|string',
            'product_type' => 'required|string',
            'weight' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'is_active' => 'required|boolean',

            'sizes' => 'required|array|min:1',
            'sizes.*.label' => 'required|string',
            'sizes.*.value' => 'required|string',
            'sizes.*.price' => 'required|numeric|min:0',
            'sizes.*.discount' => 'nullable|numeric|min:0|max:100',

            // 🔥 STRICT WEBP VALIDATION
            'main_image' => 'nullable|mimetypes:image/webp|max:512',
            'additional_images' => 'nullable|array|max:3',
            'additional_images.*' => 'mimetypes:image/webp|max:512',
        ]);


        DB::transaction(function () use ($request, $id) {

            // eager load sizes to avoid extra queries
            $product = Products::with('sizes')->findOrFail($id);

            /*
        |--------------------------------------------------------------------------
        | PRODUCT UPDATE
        |--------------------------------------------------------------------------
        */

            $product->update([
                'product_name'    => $request->productName,
                'description'     => $request->description,
                'weight'          => $request->weight,
                'stock_quantity'  => $request->stock_quantity,
                'is_active'       => $request->is_active,
                'status'          => $request->is_active ? 'active' : 'inactive',
                'product_type'    => $request->product_type,
            ]);


            /*
        |--------------------------------------------------------------------------
        | SIZE UPDATE
        |--------------------------------------------------------------------------
        */

            $existingSizeIds = $product->sizes->pluck('id')->toArray();
            $submittedSizeIds = [];

            foreach ($request->sizes as $index => $size) {

                $finalPrice = $size['price'] -
                    ($size['price'] * ($size['discount'] ?? 0) / 100);

                $data = [
                    'label'       => $size['label'],
                    'value'       => $size['value'],
                    'price'       => $size['price'],
                    'discount'    => $size['discount'] ?? 0,
                    'final_price' => $finalPrice,
                    'is_default'  => ($request->default_size == $index) ? 1 : 0,
                ];

                // UPDATE
                if (!empty($size['id'])) {

                    $product->sizes()
                        ->where('id', $size['id'])
                        ->update($data);

                    $submittedSizeIds[] = $size['id'];
                }
                // CREATE
                else {

                    $newSize = $product->sizes()->create($data);
                    $submittedSizeIds[] = $newSize->id;
                }
            }


            /*
        |--------------------------------------------------------------------------
        | DELETE REMOVED SIZES
        |--------------------------------------------------------------------------
        */

            $sizesToDelete = array_diff($existingSizeIds, $submittedSizeIds);

            if (!empty($sizesToDelete)) {
                $product->sizes()
                    ->whereIn('id', $sizesToDelete)
                    ->delete();
            }



            /*
        |--------------------------------------------------------------------------
        | MAIN IMAGE
        |--------------------------------------------------------------------------
        */

            if ($request->hasFile('main_image')) {

                // delete old
                $oldMain = ProductImages::where('product_id', $product->id)
                    ->where('image_type', 1)
                    ->first();

                if ($oldMain) {
                    Storage::disk('public')->delete($oldMain->image_url);
                    $oldMain->delete();
                }

                // ultra-fast stream upload
                $path = Storage::disk('public')
                    ->putFile('productMediaLibrary', $request->file('main_image'));

                ProductImages::create([
                    'product_id' => $product->id,
                    'image_url'  => $path,
                    'image_type' => 1,
                ]);
            }



            /*
        |--------------------------------------------------------------------------
        | ADDITIONAL IMAGES (MAX 3)
        |--------------------------------------------------------------------------
        */

            if ($request->hasFile('additional_images')) {

                // optional: delete old extras first
                $oldExtras = ProductImages::where('product_id', $product->id)
                    ->where('image_type', 2)
                    ->get();

                foreach ($oldExtras as $img) {
                    Storage::disk('public')->delete($img->image_url);
                    $img->delete();
                }

                foreach ($request->file('additional_images') as $file) {

                    $path = Storage::disk('public')
                        ->putFile('productMediaLibrary', $file);

                    ProductImages::create([
                        'product_id' => $product->id,
                        'image_url'  => $path,
                        'image_type' => 2,
                    ]);
                }
            }
        });


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully');
    }



    public function store(Request $request)
    {
        // Validate the incoming request

        $validated = $request->validate([
            'productName' => 'required|string|max:255',
            'description' => 'required|string',
            'product_type' => 'required|string',
            'weight' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'is_active' => 'required|boolean',

            'sizes' => 'required|array|min:1',
            'sizes.*.label' => 'required|string|max:50',
            'sizes.*.value' => 'required|string|max:20',
            'sizes.*.price' => 'required|numeric|min:0',
            'sizes.*.discount' => 'nullable|numeric|min:0|max:100',

            'default_size' => 'required|integer',

            'main_image' => 'required|mimes:webp|max:512',
            'additional_images.*' => 'image|mimes:webp|max:512',
            'product_for' => 'required|string|in:round,square',

        ]);


        try {

            /* ---------------------------------
         | PRODUCT CREATE
         |---------------------------------*/
            $sku  = 'PRD-' . strtoupper(Str::random(6));
            $slug = $this->generateUniqueSlug($validated['productName']);

            $product = Products::create([
                'product_name'        => $validated['productName'],
                'sku'                 => $sku,
                'product_name_slug'   => $slug,
                'description'         => $validated['description'],
                'weight'              => $validated['weight'],
                'width'               => $validated['width'] ?? null,
                'height'              => $validated['height'] ?? null,
                'stock_quantity'      => $validated['stock_quantity'],
                'is_active'           => $validated['is_active'],
                'product_type'        => $validated['product_type'],
                'status'              => $validated['is_active'] ? 'active' : 'inactive',
                'product_for'         => $validated['product_for'],
            ]);

            /* ---------------------------------
         | SAVE SIZE PRICES
         |---------------------------------*/
            foreach ($request->sizes as $index => $size) {

                $price = $size['price'];
                $discount = $size['discount'] ?? 0;
                $finalPrice = $price - ($price * $discount / 100);

                ProductSize::create([
                    'product_id' => $product->id,
                    'label' => $size['label'],
                    'value' => $size['value'],
                    'price'       => $size['price'],
                    'final_price' => $finalPrice,
                    'discount' => $discount,
                    'is_default' => ($request->default_size == $index),
                ]);
            }

            /* ---------------------------------
         | MAIN IMAGE
         |---------------------------------*/
            if ($request->hasFile('main_image')) {

                $file = $request->file('main_image');

                $name = time() . '_' . uniqid() . '.webp';

                $path = Storage::disk('public')
                    ->putFile('productMediaLibrary', $name);

                ProductImages::create([
                    'product_id' => $product->id,
                    'image_url'  => $path,
                    'image_type' => 1,
                ]);
            }


            /* ---------------------------------
         | ADDITIONAL IMAGES
         |---------------------------------*/
            if ($request->hasFile('additional_images')) {

                foreach ($request->file('additional_images') as $file) {

                    $name = time() . '_' . uniqid() . '.webp';

                    $path = Storage::disk('public')
                        ->putFile('productMediaLibrary', $name);

                    ProductImages::create([
                        'product_id' => $product->id,
                        'image_url'  => $path,
                        'image_type' => 2,
                    ]);
                }
            }


            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product added successfully');
        } catch (\Exception $e) {

            dd($e->getMessage());
            return back()
                ->withErrors(['error' => 'Something went wrong. Please try again'])
                ->withInput();
        }
    }
}
