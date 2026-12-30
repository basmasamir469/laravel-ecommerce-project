<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Contracts\ProductRepositoryInterface;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $products;

    public function __construct(ProductRepositoryInterface $products)
    {
        $this->products = $products;
    }

    public function index()
    {
        $products = $this->products->getByStatus([
            ProductStatus::HIDDEN,
            ProductStatus::ACTIVE,
        ], 5);

        return view('dashboards.admin.Products.index')->with('Products', $products);
    }

    public function recyclebin()
    {
        $products = $this->products->getByStatus(ProductStatus::RECYCLED, 10);

        return view('dashboards.admin.Products.bin')->with('Products', $products);
    }

    public function edit($id)
    {
        $product = $this->products->getById($id);

        return view('dashboards.admin.Products.edit')->with('Products', $product);
    }

    public function Store(Request $request)
    {
        $this->products->create($request->all(), $request->allFiles());

        return redirect()->back()->with('status', 'Product Data Added Successfully');
    }

    public function update(Request $request, $id)
    {
        $this->products->update($id, $request->all(), $request->allFiles());

        return redirect()->back()->with('status', 'Product Data Updated Successfully Successfully');
    }

    public function deleteproduct(Request $request, $id)
    {
        $this->products->moveToRecycleBin($id);

        return redirect()->back()->with('status', 'Products Moved to Recycle Bin');
    }

    public function restore(Request $request, $id)
    {
        $this->products->restore($id);

        return redirect()->back()->with('status', 'Products Restored Succesfully');
    }

    public function confirmdelete(Request $request, $id)
    {
        $this->products->delete($id);

        return redirect()->back()->with('status', 'Product Permanently Deleted  Successfully !!');
    }
}
