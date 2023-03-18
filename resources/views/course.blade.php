@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">{{ __('Adding Department & Course') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf


                        	<!--add department-->

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Add Department') }}</label>


                            <div class="col-md-6">
                                <input id="department" type="text" class="form-control"required autocomplete="name" autofocus>
                            </div>
                        </div>

                        	

                        	<div class="row mb-5">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                            {{ __('Add Department') }}
                                    </button>
                                </div>
                            </div>


                        <!--Choose Department-->

                        <div class="row mb-3">
                            <label for="department" class="col-md-4 col-form-label text-md-end">{{ __('Department') }}</label>

                                <div class="col-md-6">
                                    <select id="department" class="form-control @error('department') is-invalid @enderror" name="department" required>
                                        <option value="">Select your department</option>
                                        <option value="SoMedicine">School of Medicine</option>
                                        <option value="SoNursing">School of Nursing</option>
                                        <option value="AllHealth">Allied Health</option>
                                        <option value="ASBME">Arts & Sciences and Business Management & Education</option>
                                        <option value="BasicEd">Basic Education</option>

                                    </select>

                                    @error('department')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                        </div>

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Add Course') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                            </div>
                        </div>

                   

                                
                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                            {{ __('Add Course') }}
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
