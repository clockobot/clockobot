@extends('layouts.dashboard')

@section('content')
    @livewire('projects.project-show-time-entries', ['project' => $project])
@endsection
