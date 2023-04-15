@extends('layouts.app')

@section('content')
@include('sidebar')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                {{ __('Add Event') }}
                </div>

                <div class="col-md-6-center">
                    <input id="event" type="text" placeholder ="Event Name" class="form-control" required autofocus>
                </div>

                <button type="button" class="btn btn-outline-success">Submit</button>
            </div>
        </div>
    </div>
</div>
@endsection
