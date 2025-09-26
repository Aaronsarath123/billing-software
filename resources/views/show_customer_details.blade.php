
@extends('layouts.app')

      @section('content')

	<div id="app" class="app">
		 
	<div id="content" class="app-content">
			@include('layouts.alerts')
								<div class="d-flex align-items-center justify-content-between mb-3">
									
									<div>
										<ol class="breadcrumb">
											<li class="breadcrumb-item"><a href="javascript:;">PAGES</a></li>
											<li class="breadcrumb-item active">CUSTOMER DETAILS</li>
										</ol>
										<h1 class="page-header mb-0">Customer Details</h1>
									</div>
									
									<div>
										<a href="{{ route('add_customer') }}" class="btn btn-primary">
											<i class="bi bi-plus-circle"></i> Customers
										</a>
									</div>
								</div>								
								<div class="row gx-4">
									<div class="col-lg-12">
										<div class="card mb-4">
											<div class="card-header d-flex align-items-center bg-inverse bg-opacity-10 fw-400">
												Customer Details
											</div>
											@csrf
											<div class="card-body">
											<div class="table-responsive">
							<table class="table table-bordered ">
								<thead class="thead-dark">
									<tr>
										<th>#</th>
										<th>Customer Name</th>
										<th>Phone</th>
										               
										<th>Actions</th>
									</tr>
								</thead>
								<tbody>
									@foreach($customers as $index => $customer)
									<tr>
										<td>{{ $index + 1 }}</td>
										<td>{{ $customer->name }}</td>
                                        <td>{{ $customer->mobile }}</td>
										
										
										<td>
											<a href="{{route('edit_customer',$customer->id)}}" class="btn btn-sm btn-primary">Edit</a>
											<button onclick="deleteCustomer({{ $customer->id }})" class="btn btn-sm btn-danger">Delete</button>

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
     function deleteCustomer(id) {
    if (confirm("Are you sure you want to delete this Customer?")) {
        $.ajax({
            url: '/delete_customer/' + id,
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
