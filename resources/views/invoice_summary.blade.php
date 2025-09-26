
@extends('layouts.app')

      @section('content')
	            <div id="app" class="app">

							<div id="content" class="app-content">
                                 @include('layouts.alerts')
								<div class="d-flex align-items-center justify-content-between mb-3">
									<div>
										<ol class="breadcrumb">
											<li class="breadcrumb-item"><a href="javascript:;">PAGES</a></li>
											<li class="breadcrumb-item active">INVOICE SUMMARY</li>
										</ol>
										<h1 class="page-header mb-0">Invoice Details</h1>
									</div>
									
									<!-- <div>
										<a href="{{ route('add') }}" class="btn btn-primary">
											<i class="bi bi-plus-circle"></i> Invoice
										</a>
									</div> -->
								</div>								
								<div class="row gx-4">
									<div class="col-lg-12">
										<div class="card mb-4">
											<div class="card-header d-flex align-items-center bg-inverse bg-opacity-10 fw-400">
												Invoice Details
											</div>
											@csrf
											<div class="card-body">
											<div class="table-responsive">
							<table class="table table-bordered ">
								<thead class="thead-dark">
									<tr>
										<th>#</th>
										<th>Invoice ID</th>
										<th>Customer Name</th>
										
										<th>Grand Total</th> 
                                        <th>Invoice Date</th>                 
                                        <th>Actions </th>
									</tr>
								</thead>
								<tbody>
									@foreach($invoice as $index => $invoice)
									<tr>
										<td>{{ $index + 1 }}</td>
										<td>{{ $invoice->id}}</td>
                                        <td>{{ $invoice->customer_name}}</td>
                                        <td>{{ number_format($invoice->grand_total, 2) }}</td>
                                        <td>{{ $invoice->created_at}}</td>
                                        
										
										
										<td>
											<!-- <a href="" class="btn btn-sm btn-primary">Edit</a> -->
    										<button onclick="deleteInvoice({{ $invoice->id }})" class="btn btn-sm btn-danger">Delete</button>

											
										</td>
									</tr>
									@endforeach
								</tbody>
							</table>
						</div>
							
						</div>
					</div>
					
				</div>
			
			</div>
		</div>
	
	
	</div>

	  <script>
     function deleteInvoice(id) {
    if (confirm("Are you sure you want to delete this Invoice?")) {
        $.ajax({
            url: '/delete_invoice/' + id,
            type: 'post',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                alert("Deleted successfully!");
                location.reload();
            }
        });
    }
}
</script>

@endsection