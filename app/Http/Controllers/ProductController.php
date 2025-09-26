<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

class ProductController extends Controller
{
   public function addProducts(Request $request, $id = '')
{
    $request->validate([
        'title' => 'required|string|max:255|unique:products,title,' . $id,
        'price' => 'required|numeric',
        'tax' => 'required|numeric',
        'status' => 'required|in:0,1',
    ]);

    if($id){
        $products = Product::find($id);
        if(!$products){
            return redirect()->route('list_products')->with('error', 'Product not found.');
        }
    } else {
        $products = new Product;
    }

    $products->title  = $request->title;
    $products->price  = $request->price;
    $products->tax    = $request->tax;
    $products->status = $request->status;

    $products->save();

    $message = $id ? 'Product Updated Successfully.' : 'Product Added Successfully.';
    return redirect()->route('list_products')->with('success', $message);
}


    
    public function showProducts(Request $request){
        
       $products = Product::All();        
        return view('show_product_details', compact('products'));
        
    
    }
    
    public function editProducts($id){
        
        $item_details = Product::find($id);      
        return view('edit_product_details', compact('item_details'));
        
    }
    
    public function deleteProducts(Request $request,$id){
        $product = Product::findOrFail($id);
        $product->status = 0;
        
        $product->save();
        return redirect()->route('list_products')->with('success', 'Product deleted successfully!');

    }
}
   