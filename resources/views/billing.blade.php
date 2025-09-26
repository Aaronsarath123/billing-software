

@extends('layouts.app')

      @section('content')
      @push('head-scripts')
<style>
.select2-container--default .select2-selection--single {
    background-color: white !important;
    color: black !important;
    border: 1px solid #ced4da; /* Bootstrap border */
    height: 38px; /* match Bootstrap form-control height */
    display: flex;
    align-items: center;
}

/* Style the selected option text */
.select2-container--default .select2-selection__rendered {
    color: black !important;
    line-height: 36px;
}

/* Style the dropdown list */
.select2-container--default .select2-results > .select2-results__options {
    background-color: white !important;
    color: black !important;
}

/* Style highlighted option */
.select2-container--default .select2-results__option--highlighted {
    background-color: #007bff !important; /* Bootstrap primary */
    color: white !important;
}
</style>
@endpush
	<div id="app" class="app">
		
		<div id="content" class="app-content">
             @include('layouts.alerts')
			<div class="d-flex align-items-center mb-3">
				<div>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="javascript:;">PAGES</a></li>
						<li class="breadcrumb-item active">Billing</li>
					</ol>
					<h1 class="page-header mb-0">Choose Products</h1>
				</div>
			</div>
			
			<div class="row gx-4">
				<div class="col-lg-12">
					<div class="card mb-4">
						<div class="card-header d-flex align-items-center bg-inverse bg-opacity-10 fw-400">
							Choose Products
						</div>
					<form action="{{route('storeBilling')}}" method="post">
						@csrf
						<div class="card-body">
						<div class="mb-3">
							<label class="form-label">Customer Name <span class="text-danger">*</span></label>
							<select id="customerSelect"   class="form-control" name="customerSelect"  required></select>						
						
						</div>
						
	
						<table class="table table-bordered" id="billingTable">
						<thead>
							<tr>
								<th>Product</th>
								<th>Qty</th>
								<th>Price</th>
								<th>Tax</th>
								<th>Total</th>
								<th><button type="button" id="addRow" class="btn btn-success">+</button></th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>
								 <select class="form-control productSelect" name="product_id[]" required></select>
								</td>
								<td><input type="number" name="qty[]" class="form-control qty" value="1"></td>
								<td><input type="number" name="price[]" class="form-control price"></td>
								<td><input type="number" name="tax[]" class="form-control tax"></td>
								<td><input type="text" name="total[]" class="form-control total" readonly></td>
								<td><button type="button" class="btn btn-danger removeRow">X</button></td>
							</tr>
						</tbody>
					</table>

					
                  <div class="mb-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Grand Total: <span id="grandTotal">0</span></h4>
                    <input type="hidden" id="g_total" name="g_total">
                    <button type="submit" class="btn btn-primary">Save Invoice</button>
                </div>
                </div>
					 



				</form>	
					</div>
					
				</div>
			
			</div>
		</div>	
	</div>

@endsection
@push('foot-scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script>
  $(document).ready(function () {
   function initProductSelect(element) {
    element.select2({
        placeholder: 'Keyword...',
        ajax: {
            type: 'GET',
            url: "{{ url('/get-cat-data') }}",
            dataType: 'json',
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            text: item.title,
                            id: item.id
                        };
                    })
                };
            }
        }
    });
}

initProductSelect($('.productSelect')); // first row

$(document).on('change', '.productSelect', function (e) {
	 let select = $(this); 
    let id = select.val();
 
	  let row = select.closest('tr'); 

        $.post("{{ route('getPriceFromProducts') }}", { 
            id: id, 
            _token: '{{ csrf_token() }}' 
        }, function(response) {
		
			row.find('.price').val(response.price);
            row.find('.tax').val(response.tax);
            calculateRowTotal(row);
            calculateGrandTotal();
         

        }).fail(function(xhr) {
            console.log(xhr.responseJSON?.message || 'Something went wrong!');
        });
    
});


function calculateRowTotal(row) {
        let qty   = parseFloat(row.find('.qty').val())   || 0;
        let price = parseFloat(row.find('.price').val()) || 0;
        let tax   = parseFloat(row.find('.tax').val())   || 0;

        let total = (qty * price) + tax;
        row.find('.total').val(total.toFixed(2));
    }


	function calculateGrandTotal() {
        let grand = 0;
        $('.total').each(function () {
            grand += parseFloat($(this).val()) || 0;
        });
        $('#grandTotal').text(grand.toFixed(2));
       $('#g_total').val(grand.toFixed(2));
    }

	   $(document).on('input', '.qty, .price, .tax', function () {
        let row = $(this).closest('tr');
        calculateRowTotal(row);
        calculateGrandTotal();
    });





$(document).on('click', '.removeRow', function () {
    $(this).closest('tr').remove(); // remove the row
    calculateGrandTotal(); // recalculate grand total after removal
});


 const customerSelect1 = $('#customerSelect');

    customerSelect1.select2({
      placeholder: 'Keyword...',
      ajax: {
        type: 'GET',
        url: "{{ url('/get-cust-data') }}",
        dataType: 'json',
        processResults: function (data) {
          return {
            results: $.map(data, function (item) {
              console.log(item);
              return {
                text: item.name,
                id: item.id
              };
            })
          };
        }
      }
    });

	
$('#addRow').on('click', function () {
   
     let newrow = `
        <tr>
            <td>
                <select class="form-control productSelect" name="product_id[]" required></select>
            </td>
            <td><input type="number" name="qty[]" class="form-control qty" value="1"></td>
            <td><input type="number" name="price[]" class="form-control price"></td>
            <td><input type="number" name="tax[]" class="form-control tax"></td>
            <td><input type="text" name="total[]" class="form-control total" readonly></td>
            <td><button type="button" class="btn btn-danger removeRow">X</button></td>
        </tr>
    `;

    $("#billingTable tbody").append(newrow);

     initProductSelect($("#billingTable tbody tr:last").find(".productSelect"));
});


  });
</script>

@endpush
