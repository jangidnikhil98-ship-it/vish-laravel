<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductImages;
use App\Repositories\Backend\ProductsRepository;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{

    public function __construct(ProductsRepository $productsRepository)
    {
        $this->productsRepository = $productsRepository;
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
        $products = Products::findOrFail($id);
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
        $product = Products::find($request->id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found.']);
        }

        $product->status = $request->status;
        $product->save();

        return response()->json(['success' => true, 'message' => 'Product status updated successfully.']);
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

    public function update(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'weight' => 'required|numeric',
            'price' => 'required|numeric',
            'discount' => 'required|numeric',
            'width' => 'required|numeric',
            'height' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Find the product to update
        $product = Products::findOrFail($id);

        // Update basic fields
        $product->title = $validatedData['title'];
        $product->description = $validatedData['description'];
        $product->weight = $validatedData['weight'];
        $product->price = $validatedData['price'];
        $product->discount = $validatedData['discount'];
        $product->width = $validatedData['width'];
        $product->height = $validatedData['height'];
        $product->stock_quantity = $validatedData['stock_quantity'];
        $product->is_active = $validatedData['is_active'];

        // Handle image upload if a new image was provided
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            // Store the new image
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = 'storage/' . $imagePath;
        }

        // Save the updated product
        $product->save();

        // Redirect with success message
        return redirect()->route('admin.products.index')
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
            // Create the product
            $product = Products::create([
                'product_name' => $validated['productName'], // Fixed from productName to title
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
                $mainImageName = time() . '_' . uniqid() . '.' . $mainImage->getClientOriginalExtension();
                $mainImagePath = 'productMediaLibrary/' . $mainImageName;

                // Resize and save the main image
                $image = Image::make($mainImage)->resize(800, 800, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
                Storage::disk('public')->put($mainImagePath, (string) $image->encode('jpg', 90));

                // Save main image to ProductImages table with image_type = 1
                ProductImages::create([
                    'product_id' => $product->id,
                    'image_url' => $mainImagePath,
                    'image_type' => 1, // Main image
                ]);
            }

            // Handle additional images
            if ($request->hasFile('additional_images')) {
                foreach ($request->file('additional_images') as $additionalImage) {
                    $additionalImageName = time() . '_' . uniqid() . '.' . $additionalImage->getClientOriginalExtension();
                    $additionalImagePath = 'productMediaLibrary/' . $additionalImageName;

                    // Resize and save additional image
                    $image = Image::make($additionalImage)->resize(800, 800, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                    Storage::disk('public')->put($additionalImagePath, (string) $image->encode('jpg', 90));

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
