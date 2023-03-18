@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">{{ __('Remove Course & Department') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        	<!--add department-->
                        
                            <table class="table">
                              <thead>
                                <tr>
                                  <th scope="col">Course</th>
                                  <tbody>
                                <tr>
                                  <td><div class="row mb-5">
                            <label for="department" class="col-md-4 col-form-label text-md-end">{{ __('Course') }}</label>

                                <div class="col-md-6">
                                    <select id="department" class="form-control @error('course') is-invalid @enderror" name="course" required>
                                        <option value="">Select your course</option>
                                        <option value="SoMedicine">School of Medicine</option>
                                        <option value="SoNursing">School of Nursing</option>
                                        <option value="AllHealth">Allied Health</option>
                                        <option value="ASBME">Arts & Sciences and Business Management & Education</option>
                                        <option value="BasicEd">Basic Education</option>

                                    </select></td>
                                  <th><button type="button" class="btn btn-success">Delete</button></th>
                                </tr>

                              </tbody>
                                </tr>
                                <tr>


                                  <th scope="col">Department</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr>
                                  <td><div class="row mb-1">
                            <label for="department" class="col-md-4 col-form-label text-md-end">{{ __('Department') }}</label>

                                <div class="col-md-6">
                                    <select id="department" class="form-control @error('department') is-invalid @enderror" name="department" required>
                                        <option value="">Select your department</option>
                                        <option value="SoMedicine">School of Medicine</option>
                                        <option value="SoNursing">School of Nursing</option>
                                        <option value="AllHealth">Allied Health</option>
                                        <option value="ASBME">Arts & Sciences and Business Management & Education</option>
                                        <option value="BasicEd">Basic Education</option>

                                    </select></td>
                                  <th><button type="button" class="btn btn-success">Delete</button></th>
                                </tr>

                              </tbody>
                            </table>
                        

                        
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
