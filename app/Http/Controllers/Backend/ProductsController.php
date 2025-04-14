<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Repositories\Backend\ProductsRepository;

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

    public function changeStatus(Request $request){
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
}
