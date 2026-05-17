@extends('layouts')


@section('content')
<div class="container">


    <div class="row justify-content-center">
<div class="col-12 col-md-6">
    <div class="card shadow" >

        <div class="card-header">
            <h1 class="text-center">LOGIN </h1>
        </div>
@if(session('error'))<div class="alrt alert-danger">{{ session('error')}}</div>@endif
        <div class="card-body">
            <form action="{{ route('auth.store') }}" method="POST"> @csrf 
            <div>
                
                    <label>Email</label>
                    <input type="email" required name="email" class="form-control">

                    @error('email')
                        {{$message}}
                    @enderror
            </div>

             <div>
                
                    <label>Password</label>
                    <input type="password" required name="password" class="form-control">
                    @error('password')
                        {{$message}}
                    @enderror
            </div>

                    <input type="submit" class="btn btn-danger" required value="Login" class="form-control">
            </div>
        </form>
        </div>

    </div>
</div>

    </div>
</div>

@endsection