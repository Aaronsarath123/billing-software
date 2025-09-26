
@extends('layouts.app')

      @section('content')

	<div id="app" class="app">
	
							<div id="content" class="app-content">
										@include('layouts.alerts')

								<div class="d-flex align-items-center justify-content-between mb-3">
									<div>
										<ol class="breadcrumb">
											<li class="breadcrumb-item"><a href="javascript:;">PAGES</a></li>
											<li class="breadcrumb-item active">PRODUCT DETAILS</li>
										</ol>
										<h1 class="page-header mb-0">Product Details</h1>
									</div>
									
									<div>
										<a href="{{ route('add') }}" class="btn btn-primary">
											<i class="bi bi-plus-circle"></i> Add Product
										</a>
									</div>
								</div>								
								<div class="row gx-4">
									<div class="col-lg-12">
										<div class="card mb-4">
											<div class="card-header d-flex align-items-center bg-inverse bg-opacity-10 fw-400">
												Product Details
											</div>
											@csrf
											<div class="card-body">
											<div class="table-responsive">
							<table class="table table-bordered ">
								<thead class="thead-dark">
									<tr>
										<th>#</th>
										<th>Product Title</th>
										<th>Price</th>
										<th>Tax</th>
										<th>Status</th>                  
										<th>Actions</th>
									</tr>
								</thead>
								<tbody>
									@foreach($products as $index => $product)
									<tr>
										<td>{{ $index + 1 }}</td>
										<td>{{ $product->title }}</td>
										<td>{{ number_format($product->price, 2) }}</td>
										<td>{{ number_format($product->tax, 2) }}</td>
										<td>  @if($product->status == 1) Active @else InActive @endif</td>
										
										<td>
											<a href="{{ route('editProducts',$product->id) }}" class="btn btn-sm btn-primary">Edit</a>
											<button onclick="deleteProduct({{ $product->id }})" class="btn btn-sm btn-danger">Delete</button>

											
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
     function deleteProduct(id) {
    if (confirm("Are you sure you want to delete this product?")) {
        $.ajax({
            url: '/delete_products/' + id,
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