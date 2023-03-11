@extends('layouts.app')

@section('title', 'Success')

@section('content')
    <div class="alert alert-success text-center" role="alert">
        {{ $status }}
    </div>
@endsection