@extends('layouts')

@section("content")


<div class="container mt-5">

<div class="row justify-content-center">
    <div class="col-12 col-md-6">
        <div class="card shadow">
            <div class="card-header text-center">
                <h2>Search Here</h2>
            </div>
<div class="card-body">
        <form method="post" action="{{ route('showRecords') }}">
            @csrf
        
          <div>  
            <input type="text" name='query' placeholder="Search here" class="form-control"/>
        </div>
        

          <div class=" mt-3  text-center">  
            <button type="submit" class=" btn btn-danger" >SEARCH</button>
        </div>
    </div>


</div>
</div>
</div>

</div>


@endsection