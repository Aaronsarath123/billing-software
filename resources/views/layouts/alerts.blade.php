@if(Session::has('success'))
        <div id="flashMessage" class="alert alert-success solid alert-rounded "><strong>Success!</strong> {{ Session::get('success') }}</div>

        @endif

        @if(Session::has('error'))

        <div id="flashMessage" class="alert alert-danger solid alert-rounded "><strong>Error!</strong> {{ Session::get('error') }}.</div>
        @endif

        