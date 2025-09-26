<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use DB;

class InvoiceController extends Controller
{
     public function getInvoiceSummary(){
        
        $invoice = Invoice::all();
        $invoice = DB::table('invoices')
            ->join('customers', 'invoices.customer_id', '=', 'customers.id')
            ->select('invoices.*', 'customers.name as customer_name')
            ->get();

        return view('invoice_summary',compact('invoice'));

    }
    
     public function deleteInvoice(Request $request,$id){
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();
        return redirect()->route('getInvoiceSummary')->with('success', 'Invoice deleted successfully!');

    }

    
}
