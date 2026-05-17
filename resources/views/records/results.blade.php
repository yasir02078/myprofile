@extends('layouts')

@section("title",'RESULTS')

@section('content')
<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <div class="card shadow">
                <div class="card-header text-center fw-bold">
                    ALL RECORDS
                </div>

                <div class="card-body">
                    @if($records->count())
                        <table class="table table-bordered table-striped text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Attachment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($records as $record)
                                    <tr>
                                        <td>{{ $record->title }}</td>
                                        <td>{{ $record->description }}</td>
                                        <td>
                                            @if($record->file)
                                                <a href="{{ asset('storage/uploads/'.$record->file) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                    View
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-center text-muted">No Record Found</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
