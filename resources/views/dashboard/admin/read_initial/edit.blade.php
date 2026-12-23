@extends('layouts.dashboard')

@section('title')
Read & Initial Edit
@endsection

@section('content')
@include('inc.header', ['title' => 'Read & Initial Edit'])

<div class="container">
    {{ html()->form()->route('readInitialAdminEdit', $read_initial->id)->open() }}
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            {{ html()->text('title', $read_initial->title)->class(['form-control'])->placeholder('Required') }}
        </div>
        <div class="form-group">
            <label for="memo">Memo</label>
            {{ html()->textarea('memo', $read_initial->memo)->class(['form-control', 'text-editor'])->placeholder('Required') }}
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-6">
                    <label for="file_id">Associated File</label>
                    {{ html()->select('file_id', $files, $read_initial->file_id)->class(['form-control']) }}
                </div>
                <div class="col-md-6">
                    <label for="group">Controller Group</label>
                    {{ html()->select('group', App\ReadAndInitialDoc::$FormGroup, $read_initial->group)->class(['form-control']) }}
                </div>
            </div>
        </div>
        <div class="form-group">
            <div>
                {{ html()->checkbox('is_shown', $read_initial->is_shown)->class(['form-check-input'])->id('is_shown_check')->attribute('onclick', 'updateChecks(this)') }}
                <label for="is_shown" class="ms-2">Shown?</label>
            </div>
            <div>
                {{ html()->checkbox('is_active', $read_initial->is_active)->disabled(! $read_initial->is_shown)->class(['form-check-input'])->id('is_active_check') }}
                <label for="is_active" class="ms-2">Active?</label>
            </div>
        </div>
        <button class="btn btn-success me-2" action="submit">Submit</button>
        <a class="btn btn-danger" href="/dashboard/admin/files/readinitial">Cancel</a>
    {{ html()->form()->close() }}
</div>
@vite('resources/assets/js/readinitial_admin.js')
@endsection
