@extends('layouts.dashboard')

@section('title')
Read & Initial
@endsection

@section('content')
@include('inc.header', ['title' => 'Read & Initial'])

<livewire:controller-read-initial>
@endsection
