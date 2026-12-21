@extends('layouts.dashboard')

@section('title')
Read & Initial
@endsection

@section('content')
@include('inc.header', ['title' => 'Read & Initial'])

<div class="container">
    <a href="/dashboard/controllers/files" class="btn btn-primary mb-4"><i class="fas fa-arrow-left"></i> Back</a>
    <livewire:controller-read-initial>
</div>
@endsection
