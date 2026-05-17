@extends('layouts')

@section('content')

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h3>ADD RECORDS</h3>
                </div>

                <div class="card-body">
                    {{-- Use route() helper for correct form action --}}
                    <form method="POST" action="{{ route('records.store') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- Title field --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="Enter title" required>
                        </div>

                        {{-- Description field --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter details"></textarea>
                        </div>

                        {{-- File upload field --}}
                        <div class="mb-3">
                            <label for="file" class="form-label">Attach File</label>
                            <input type="file" id="file" name="file" class="form-control">
                        </div>

                        {{-- Submit button --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-danger">Save Record</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
