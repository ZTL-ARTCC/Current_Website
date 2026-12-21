@extends('layouts.dashboard')

@section('title')
Read & Initial
@endsection

@vite('resources/assets/sass/readinitial.scss')

@section('content')
@include('inc.header', ['title' => 'Read & Initial'])

<div class="container">
    <a href="/dashboard/controllers/files" class="btn btn-primary mb-4"><i class="fas fa-arrow-left"></i> Back</a>
    @if(Auth::user()->isAbleTo('staff'))
        <a href="/dashboard/admin/files/readinitial" class="btn btn-primary mb-4 ms-1">Manage</a>
    @endif
    <livewire:controller-read-initial>
</div>
@endsection
