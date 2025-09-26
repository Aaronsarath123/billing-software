@extends('layouts.app')

      @section('content')
	<div id="app" class="app">
		<div id="content" class="app-content">
			 @include('layouts.alerts')
			<div class="d-flex align-items-center mb-3">
				<div>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="javascript:;">PAGES</a></li>
						<li class="breadcrumb-item active">CUSTOMER DETAILS</li>
					</ol>
					<h1 class="page-header mb-0">Customer Details</h1>
				</div>
			</div>
			
			<div class="row gx-4">
				<div class="col-lg-12">
					<div class="card mb-4">
						<div class="card-header d-flex align-items-center bg-inverse bg-opacity-10 fw-400">
							Customer Details
						</div>
						
						<div class="card-body">
                            <form action="{{route('updateCustomer',$customer_details->id)}}" method="post">
                            @csrf

                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Customer Name</label>
                                    <input type="text" class="form-control" name="name" id="name"  value="{{ old('name', $customer_details->name) }}" placeholder="Enter Name" required>
                                </div>
                            </div>

                           

                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone" id="phone"  value="{{ old('mobile', $customer_details->mobile) }}" placeholder="Enter Mobile Number" required>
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