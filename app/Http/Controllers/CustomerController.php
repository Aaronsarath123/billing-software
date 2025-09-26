<?php

namespace App\Http\Controllers;
use App\Models\Customer;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    
    public function addCustomer(Request $request){

        return view('add_customer');
    }

    public function saveCustomer(Request $request, $id = '')
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required',
        ]);

        if($id){
            $customer_details = Customer::find($id);
            if(!$customer_details){
                return redirect()->route('list_customer')->with('error', 'Customer not found.');
            }
        } else {
            $customer_details = new Customer;
        }

        $customer_details->name  = $request->name;
        $customer_details->mobile  = $request->phone;
       

        $customer_details->save();

        $message = $id ? 'Customer Details Updated Successfully.' : 'Customer Details Added Successfully.';
        return redirect()->route('listCustomer')->with('success', $message);
    }
    
    public function listCustomer(Request $request){
        
       $customers = Customer::All();        
        return view('show_customer_details', compact('customers'));
        
    
    }
    
     public function editCustomer($id){
        
        $customer_details = Customer::find($id);      
        return view('edit_customer_details', compact('customer_details'));
        
    }
    
     public function deleteCustomer(Request $request,$id){
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->route('listCustomer')->with('success', 'Customer deleted successfully!');

    }
}
