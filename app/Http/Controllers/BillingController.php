<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;

class BillingController extends Controller
{
    
    public function billProducts(){
        
        $products = Product::all();
        return view('billing',compact('products'));

    }
    public function search1(Request $request)
    {
        
        $products = Product::where('title', 'like', '%'.$request->term.'%')->select('id', 'title')->get();
        return response()->json($products);
    }
    public function getCustomerSelect(Request $request)
    {
        
        $customers = Customer::where('name', 'like', '%'.$request->term.'%')->select('id', 'name')->get();
        return response()->json($customers);
    }
    
    public function getPriceFromProducts(Request $request)
    {
        $product = Product::select('price', 'tax')
                      ->where('id', $request->id)
                      ->first();

        if ($product) {
            return response()->json([
                'price' => $product->price,
                'tax'   => $product->tax,
            ]);
        }else{
            return response()->json(['price' => 0, 'tax' => 0]);
        }

        
    }
    
    public function storeBillingData(Request $request)
    {
       
  
       $request->validate([
        'customerSelect'   => 'required|integer|exists:customers,id',
        'product_id'       => 'required|array',
        'product_id.*'     => 'required|integer|exists:products,id',
        'qty'              => 'required|array',
        'qty.*'            => 'required|numeric|min:1',
        'price'            => 'required|array',
        'price.*'          => 'required|numeric|min:0',
        'tax'              => 'required|array',
        'tax.*'            => 'required|numeric|min:0',
        'total'            => 'required|array',
        'total.*'          => 'required|numeric|min:0',
        'g_total'            => 'required',
    ]);


          $invoice = Invoice::create([
                
                'customer_id' => $request->customerSelect,
                'grand_total' =>$request->g_total
            ]);

       foreach ($request->product_id as $index => $productId) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $productId,
                'qty' => $request->qty[$index],
                'price' => $request->price[$index],
                'tax' => $request->tax[$index],
                'total' => $request->total[$index]
                
            ]);
        }

        return redirect()->back()->with('success', 'Invoice saved successfully!');

}
    
}
