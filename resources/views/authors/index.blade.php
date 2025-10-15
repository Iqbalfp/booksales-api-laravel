@extends('layouts.app')

@section('content')
<h2>Authors</h2>
<div class="row">
@foreach($authors as $author)
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>{{ $author->name }}</h5>
                <p>{{ $author->bio }}</p>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
