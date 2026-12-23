@extends('layouts.dashboard')

@section('title')
{{ $doc->title }} Initials
@endsection

@section('content')
@include('inc.header', ['title' => $doc->title . ' Initials'])

<div class="container">
    <a href="/dashboard/admin/files/readinitial" class="btn btn-primary mb-4"><i class="fas fa-arrow-left"></i> Back</a>
    <div class="card mb-4">
        <div class="card-body">
            @if(is_null($doc->associatedFile))
                <h6 class="card-subtitle mb-2 text-muted float-end">{{ $doc->formatted_date }}</h6>
            @else
                <h6 class="card-subtitle mb-2 text-muted float-end">{{ $doc->formatted_date }} - {{ $doc->associatedFile->name }}</h6>
            @endif
            <p class="card-text">{!! $doc->memo !!}<p>
        </div>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Controller ID</th>
                <th scope="col">Controller Name</th>
                <th scope="col">Initials</th>
                <th scope="col">Initialed Date & Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach($doc->initials as $initial)
                <tr>
                    <td>{{ $initial->controller->id }}</td>
                    <td>{{ $initial->controller->full_name }}</td>
                    <td>{{ $initial->controller->initials }}</td>
                    <td>{{ $initial->formatted_initialed_date }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
