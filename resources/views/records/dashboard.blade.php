@extends('layouts')

@section('content')

<div class="container justify-content-center align-items-center d-flex mt-3">
<div class= "">

    <a class="btn btn-success me-2" href="{{ route('records.create') }}" >Add Any Records</a>

</div>

<div class=''>

    <a class="btn btn-info" href="{{ route('searchForm') }}" >Search Record</a>

</div>
</div>
@endsection