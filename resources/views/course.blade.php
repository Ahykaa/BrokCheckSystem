@extends('layouts.app')

@section('content')
@include('sidebar')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">{{ __('Adding Department & Program') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('course') }}">
                        @csrf
                        	<!-- add department -->

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Add Department') }}</label>


                            <div class="col-md-6">
                            <input id="deptName" type="text" class="form-control @error('name') is-invalid @enderror" name="deptName" value="{{ old('deptName') }}" autocomplete="deptName" autofocus>
                        </div>

                        	

                        	<div class="row mb-5">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                            {{ __('Add Department') }}
                                    </button>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
