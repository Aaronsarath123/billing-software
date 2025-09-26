@extends('layouts.app')

      @section('content')
	<div id="app" class="app">
		
		<div id="content" class="app-content">
             @include('layouts.alerts')
			<div class="d-flex align-items-center mb-3">
				<div>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="javascript:;">PAGES</a></li>
						<li class="breadcrumb-item active">PRODUCT DETAILS</li>
					</ol>
					<h1 class="page-header mb-0">Product Details</h1>
				</div>
			</div>
			
			<div class="row gx-4">
				<div class="col-lg-12">
					<div class="card mb-4">
						<div class="card-header d-flex align-items-center bg-inverse bg-opacity-10 fw-400">
							Product Details
						</div>
						
						<div class="card-body">
                            <form action="{{route('updateProduct',$item_details->id)}}" method="post">
                            @csrf

                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Product Title</label>
                                    <input type="text" class="form-control" name="title" id="title"  value="{{ old('title', $item_details->title) }}" placeholder="Enter Product title" required>
                                </div>
                            </div>

                           

                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Price</label>
                                    <input type="text" class="form-control" name="price" id="price"  value="{{ old('price', $item_details->price) }}" placeholder="Enter price" required>
                                    <small class="form-text text-muted">
                                        The minimum amount for processing a transaction through Stripe in USD is $0.50.
                                    </small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Tax</label>
                                    <input type="number" class="form-control" name="tax" id="tax"  value="{{ old('tax', $item_details->tax) }}" placeholder="Enter Tax" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Status</label>
                                    <select class="form-control" name="status">
									<option value="1"  style="color: #000;" {{ old('status', $item_details->status ?? '') == 1 ? 'selected' : '' }}>Active</option>
									<option value="0"  style="color: #000;" {{ old('status', $item_details->status ?? '') == 0 ? 'selected' : '' }}>InActive</option>
								</select>	
                                </div>
                            </div>
                          

                            <br>
                            <button type="submit" class="btn btn-primary">Update</button>

                            </form>


                        </div>
					</div>
					
				</div>
			
			</div>
		</div>
		
	
	
	</div>
@endsection