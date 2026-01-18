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

            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'additional_images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Products::findOrFail($id);

        /* ---------------- PRODUCT UPDATE ---------------- */
        $product->update([
            'product_name'    => $request->productName,
            'description'     => $request->description,
            'weight'          => $request->weight,
            'stock_quantity'  => $request->stock_quantity,
            'is_active'       => $request->is_active,
            'product_type'    => $request->product_type,
        ]);

        /* ---------------- SIZE BASED PRICING ---------------- */
        $existingSizeIds = $product->sizes()->pluck('id')->toArray();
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

            // UPDATE EXISTING SIZE
            if (!empty($size['id'])) {
                $product->sizes()
                    ->where('id', $size['id'])
                    ->update($data);

                $submittedSizeIds[] = $size['id'];
            }
            // CREATE NEW SIZE
            else {
                $newSize = $product->sizes()->create($data);
                $submittedSizeIds[] = $newSize->id;
            }
        }

        /* ---------------- DELETE REMOVED SIZES ---------------- */
        $sizesToDelete = array_diff($existingSizeIds, $submittedSizeIds);
        if (!empty($sizesToDelete)) {
            $product->sizes()->whereIn('id', $sizesToDelete)->delete();
        }

        /* ---------------- MAIN IMAGE ---------------- */
        if ($request->hasFile('main_image')) {

            $oldMain = ProductImages::where('product_id', $product->id)
                ->where('image_type', 1)
                ->first();

            if ($oldMain) {
                Storage::disk('public')->delete($oldMain->image_url);
                $oldMain->delete();
            }

            $file = $request->file('main_image');
            $name = time() . '_' . uniqid() . '.jpg';
            $path = 'productMediaLibrary/' . $name;

            $image = $this->imageManager
                ->read($file)
                ->resize(800, 800);

            Storage::disk('public')->put($path, $image->toJpeg(90));

            ProductImages::create([
                'product_id' => $product->id,
                'image_url'  => $path,
                'image_type' => 1,
            ]);
        }

        /* ---------------- ADDITIONAL IMAGES ---------------- */
        if ($request->hasFile('additional_images')) {

            $count = ProductImages::where('product_id', $product->id)
                ->where('image_type', 2)
                ->count();

            foreach ($request->file('additional_images') as $file) {
                if ($count >= 3) break;

                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = 'productMediaLibrary/' . $name;

                $image = $this->imageManager
                    ->read($file)
                    ->resize(800, 800);

                Storage::disk('public')->put($path, $image->toJpeg(90));

                ProductImages::create([
                    'product_id' => $product->id,
                    'image_url'  => $path,
                    'image_type' => 2,
                ]);

                $count++;
            }
        }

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

            'main_image' => 'required|image',
            'additional_images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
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

                $mainImage = $request->file('main_image');
                $name = time() . '_' . uniqid() . '.jpg';
                $path = 'productMediaLibrary/' . $name;

                $image = $this->imageManager
                    ->read($mainImage)
                    ->resize(800, 800);

                Storage::disk('public')->put($path, $image->toJpeg(90));

                ProductImages::create([
                    'product_id' => $product->id,
                    'image_url'  => $path,
                    'image_type' => 1, // MAIN
                ]);
            }

            /* ---------------------------------
         | ADDITIONAL IMAGES
         |---------------------------------*/
            if ($request->hasFile('additional_images')) {

                foreach ($request->file('additional_images') as $img) {

                    $name = time() . '_' . uniqid() . '.jpg';
                    $path = 'productMediaLibrary/' . $name;

                    $image = $this->imageManager
                        ->read($img)
                        ->resize(800, 800);

                    Storage::disk('public')->put($path, $image->toJpeg(90));

                    ProductImages::create([
                        'product_id' => $product->id,
                        'image_url'  => $path,
                        'image_type' => 2, // EXTRA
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
