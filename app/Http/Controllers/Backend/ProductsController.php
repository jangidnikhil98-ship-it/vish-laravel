<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductImages;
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
        $products = Products::with('productImage')->findOrFail($id);

        // Separate main & additional images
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
            'price' => 'required|numeric',
            'discount' => 'required|numeric',
            'width' => 'required|numeric',
            'height' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'is_active' => 'required|boolean',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'additional_images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Products::findOrFail($id);

        /* ---------------- PRODUCT FIELDS ---------------- */
        $product->update([
            'product_name' => $request->productName,
            'description' => $request->description,
            'weight' => $request->weight,
            'price' => $request->price,
            'discount' => $request->discount,
            'width' => $request->width,
            'height' => $request->height,
            'stock_quantity' => $request->stock_quantity,
            'is_active' => $request->is_active,
            'product_type' => $request->product_type,
        ]);

        /* ---------------- MAIN IMAGE ---------------- */
        if ($request->hasFile('main_image')) {

            // delete old main image
            $oldMain = ProductImages::where('product_id', $product->id)
                ->where('image_type', 1)
                ->first();

            if ($oldMain) {
                Storage::disk('public')->delete($oldMain->image_url);
                $oldMain->delete();
            }

            // save new main image
            $mainImage = $request->file('main_image');
            $name = time() . '_' . uniqid() . '.jpg';
            $path = 'productMediaLibrary/' . $name;

            $image = $this->imageManager
                ->read($mainImage)
                ->resize(800, 800);

            Storage::disk('public')->put($path, $image->toJpeg(90));

            ProductImages::create([
                'product_id' => $product->id,
                'image_url' => $path,
                'image_type' => 1,
            ]);
        }

        /* ---------------- ADDITIONAL IMAGES ---------------- */
        if ($request->hasFile('additional_images')) {

            $existingCount = ProductImages::where('product_id', $product->id)
                ->where('image_type', 2)
                ->count();

            foreach ($request->file('additional_images') as $file) {

                if ($existingCount >= 3) break;

                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = 'productMediaLibrary/' . $name;

                $image = $this->imageManager
                    ->read($file)
                    ->resize(800, 800);

                Storage::disk('public')->put($path, $image->toJpeg(90));

                ProductImages::create([
                    'product_id' => $product->id,
                    'image_url' => $path,
                    'image_type' => 2,
                ]);

                $existingCount++;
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
            'price' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0|max:100',
            'width' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
            'main_image' => 'required|file', // most basic check
            'additional_images' => 'nullable|array|max:3', // Up to 3 additional images
            'additional_images.*' => 'image|mimes:jpeg,png,jpg|max:2048', // Each image max 2MB
        ]);

        try {
            $sku = 'PRD-' . strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
            $slug = $this->generateUniqueSlug($validated['productName']);
            // Create the product
            $product = Products::create([
                'product_name' => $validated['productName'],
                'sku'            => $sku,
                'product_name_slug'  => $slug,
                'description' => $validated['description'],
                'weight' => $validated['weight'],
                'price' => $validated['price'],
                'discount' => $validated['discount'],
                'width' => $validated['width'],
                'height' => $validated['height'],
                'stock_quantity' => $validated['stock_quantity'],
                'is_active' => $validated['is_active'],
                'product_type' => $validated['product_type'],

            ]);

            // Handle main image upload
            if ($request->hasFile('main_image')) {
                $mainImage = $request->file('main_image');
                $mainImageName = time() . '_' . uniqid() . '.jpg';
                $mainImagePath = 'productMediaLibrary/' . $mainImageName;

                $image = $this->imageManager
                    ->read($mainImage)
                    ->resize(800, 800);

                Storage::disk('public')->put(
                    $mainImagePath,
                    $image->toJpeg(90)
                );

                ProductImages::create([
                    'product_id' => $product->id,
                    'image_url' => $mainImagePath,
                    'image_type' => 1,
                ]);
            }

            // Handle additional images
            if ($request->hasFile('additional_images')) {
                foreach ($request->file('additional_images') as $additionalImage) {
                    $additionalImageName = time() . '_' . uniqid() . '.' . $additionalImage->getClientOriginalExtension();
                    $additionalImagePath = 'productMediaLibrary/' . $additionalImageName;

                    // Resize and save additional image
                    $image = $this->imageManager
                        ->read($additionalImage)
                        ->resize(800, 800);

                    Storage::disk('public')->put(
                        $additionalImagePath,
                        $image->toJpeg(90)
                    );

                    Storage::disk('public')->put($additionalImagePath, (string) $image->toJpeg(90));

                    // Save additional image to ProductImages table with image_type = 2
                    ProductImages::create([
                        'product_id' => $product->id,
                        'image_url' => $additionalImagePath,
                        'image_type' => 2, // Additional image
                    ]);
                }
            }

            // Redirect with success message
            return redirect()->route('admin.products.index')->with('success', 'Product added successfully!');
        } catch (\Exception $e) {
            // Log the error
            dd($e->getMessage());
            Log::error('Error storing product: ' . $e->getMessage());

            // Redirect back with error message
            return back()->withErrors(['error' => 'Failed to add product. Please try again: ' . $e->getMessage()])->withInput();
        }
    }
}
