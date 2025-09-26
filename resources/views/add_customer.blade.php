

@extends('layouts.app')

      @section('content')
	
	<div id="app" class="app">

		<div id="content" class="app-content">
			  @include('layouts.alerts')
			<div class="d-flex align-items-center mb-3">
				<div>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="javascript:;">PAGES</a></li>
						<li class="breadcrumb-item active">ADD CUSTOMERS</li>
					</ol>
					<h1 class="page-header mb-0">Add  Customer Details..</h1>
				</div>
			</div>
			
			<div class="row gx-4">
				<div class="col-lg-12">
					<div class="card mb-4">
						<div class="card-header d-flex align-items-center bg-inverse bg-opacity-10 fw-400">
							Product Information
						</div>
						<form action="{{route('save_customer')}}" method="post">
						@csrf

						<div class="card-body">
							<div class="mb-3">
								<label class="form-label">Name <span class="text-danger">*</span></label>
								<input type="text" class="form-control" name="name" placeholder="Add name here..">
							@error('name')
								<div class="text-danger">{{ $message }}</div>
							@enderror
							</div>
							<div class="mb-3">
								<label class="form-label">Phone Number <span class="text-danger">*</span></label>
								<input type="text" class="form-control" name="phone" placeholder="Phone Number">
							@error('phone')
								<div class="text-danger">{{ $message }}</div>
							@enderror
							</div>
							
							
							<div class="mb-3">
								
								<input type="submit" class="btn btn-success" name="submit" value="ADD">
							</div>
							
						</div>
					</form>
					</div>
					
				</div>
			
			</div>
		</div>

	</div>
	@endsection
	

