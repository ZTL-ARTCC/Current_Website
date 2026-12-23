@extends('layouts.dashboard')

@section('title')
Read & Initial Admin
@endsection

@section('content')
@include('inc.header', ['title' => 'Read & Initial Admin'])

<div class="container">
    <a href="/dashboard/controllers/files/readinitial" class="btn btn-primary mb-4"><i class="fas fa-arrow-left"></i> Back</a>
    <a href="/dashboard/admin/files/readinitial/create" class="btn btn-primary mb-4 ms-1">New Notice</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Linked File</th>
                <th scope="col">Published By</th>
                <th scope="col">Publish Date</th>
                <th scope="col">Status</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($read_initial_docs as $doc)
                <tr>
                    <td>
                        <p class="m-0">{{ $doc->title }}</p>
                        <p class="m-0"><small><i>{{ $doc->group_name }}</i></small></p>
                    </td>
                    <td>{{ is_null($doc->associatedFile) ? 'N/A' : $doc->associatedFile->name }}</td>
                    <td>{{ $doc->published_by_name }}</td>
                    <td>{{ $doc->formatted_date }}</td>
                    <td>{{ ($doc->is_shown ? 'Shown, ' : 'Hidden, ') . ($doc->is_active ? 'Active' : 'Inactive') }}</td>
                    <td>
                        <div class="btn-group" role="group" aria-label="Actions">
                            @if($doc->is_active)
                                <a href="/dashboard/admin/files/readinitial/hide/{{ $doc->id }}" class="btn btn-danger" title="Hide" data-bs-toggle="tooltip"><i class="fa-solid fa-eye-slash"></i></a>
                                <a href="/dashboard/admin/files/readinitial/deactivate/{{ $doc->id }}" class="btn btn-danger" title="Deactivate" data-bs-toggle="tooltip"><i class="fa-solid fa-times"></i></a>
                            @elseif($doc->is_shown)
                                <a href="/dashboard/admin/files/readinitial/hide/{{ $doc->id }}" class="btn btn-danger" title="Hide" data-bs-toggle="tooltip"><i class="fa-solid fa-eye-slash"></i></a>
                                <a href="/dashboard/admin/files/readinitial/activate/{{ $doc->id }}" class="btn btn-success" title="Activate" data-bs-toggle="tooltip"><i class="fa-solid fa-check"></i></a>
                            @elseif(! $doc->is_shown)
                                <a href="/dashboard/admin/files/readinitial/show/{{ $doc->id }}" class="btn btn-success" title="Show" data-bs-toggle="tooltip"><i class="fa-solid fa-eye"></i></a>
                                <button class="btn btn-success disabled"><i class="fa-solid fa-check"></i></button>
                            @endif
                            <a href="/dashboard/admin/files/readinitial/initials/{{ $doc->id }}" class="btn btn-warning" title="View Initials" data-bs-toggle="tooltip"><i class="fa-solid fa-signature"></i></a>
                            <a href="/dashboard/admin/files/readinitial/edit/{{ $doc->id }}" class="btn btn-primary" title="Edit" data-bs-toggle="tooltip"><i class="fa-solid fa-pencil"></i></a>
                            <a href="/dashboard/admin/files/readinitial/delete/{{ $doc->id }}" class="btn btn-danger" title="Delete" data-bs-toggle="tooltip"><i class="fa-solid fa-times"></i></a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $read_initial_docs->links() }}
</div>
@endsection
