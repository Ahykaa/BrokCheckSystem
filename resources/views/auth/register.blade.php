@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="firstName" class="col-md-4 col-form-label text-md-end">{{ __('First Name') }}</label>

                            <div class="col-md-6">
                                <input id="firstName" type="text" class="form-control @error('name') is-invalid @enderror" name="firstName" value="{{ old('firstName') }}" required autocomplete="firstName" autofocus>

                                @error('firstName')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="middleName" class="col-md-4 col-form-label text-md-end">{{ __('Middle Name') }}</label>

                            <div class="col-md-6">
                                <input id="middleName" type="text" class="form-control @error('name') is-invalid @enderror" name="middleName" value="{{ old('middleName') }}" autocomplete="middleName" autofocus>

                                @error('middleName')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>    

                        <div class="row mb-3">
                            <label for="lastName" class="col-md-4 col-form-label text-md-end">{{ __('Last Name') }}</label>

                            <div class="col-md-6">
                                <input id="lastName" type="text" class="form-control @error('name') is-invalid @enderror" name="lastName" value="{{ old('lastName') }}" required autocomplete="lastName" autofocus>

                                @error('lastName')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="suffix" class="col-md-4 col-form-label text-md-end">{{ __('Suffix') }}</label>

                            <div class="col-md-6">
                                <input id="suffix" type="text" class="form-control @error('name') is-invalid @enderror" name="suffix" value="{{ old('suffix') }}" autocomplete="suffix" autofocus>

                                @error('suffix')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="gender" class="col-md-4 col-form-label text-md-end">{{ __('Gender') }}</label>

                            <div class="col-md-6">
                                <select id="gender" class="form-control @error('gender') is-invalid @enderror" name="gender" required>
                                    <option value="">Select your gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                </select>

                                @error('gender')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="idNum" class="col-md-4 col-form-label text-md-end">{{ __('School ID Number') }}</label>

                            <div class="col-md-6">
                                <input id="idNum" type="idNum" class="form-control @error('idNum') is-invalid @enderror" name="idNum" value="{{ old('idNum') }}" required autocomplete="idNum" pattern="[89]\d{5}">

                                @error('idNum')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __(' Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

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
                            <label for="course" class="col-md-4 col-form-label text-md-end">{{ __('Course') }}</label>
                            <div class="col-md-6">
                                <select id="course" class="form-control @error('course') is-invalid @enderror" name="course" required>
                                <option value="">Select your course</option>
                                </select>
                                @error('course')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            </div>

                                <script>
                                const courseSelect = document.getElementById('course');
                                const departmentSelect = document.getElementById('department');

                                function updateCourseOptions() {
                                    const department = departmentSelect.value;
                                    courseSelect.innerHTML = ''; // Clear existing options

                                    switch (department) {
                                    case 'SoMedicine':
                                        addCourseOption('School of Medicine');
                                        break;
                                    case 'SoNursing':
                                        addCourseOption('School of Nursing');
                                        break;
                                    case 'AllHealth':
                                        addCourseOption('Bachelor of Science in Pharmacy');
                                        addCourseOption('Bachelor in Medical Laboratory');
                                        break;
                                    case 'ASBME':
                                        addCourseOption('AB Theology');
                                        addCourseOption('BS in Psychology');
                                        addCourseOption('BS in Information Technology');
                                        addCourseOption('BS of Secondary Education');
                                        addCourseOption('BS of Early childhood education');
                                        addCourseOption('BS in Business Administration');
                                        addCourseOption('BS in Hotel & Restaurant Management');
                                        break;
                                    case 'BasicEd':
                                        addCourseOption('Senior High School');
                                        addCourseOption('Junior High School');
                                        break;
                                    default:
                                        // Do nothing
                                        break;
                                    }
                                }

                                function addCourseOption(text) {
                                    const option = document.createElement('option');
                                    option.text = text;
                                    courseSelect.add(option);
                                }

                                // Attach event listener to update options whenever the department select changes
                                departmentSelect.addEventListener('change', updateCourseOptions);
                                </script>

                                
                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                            {{ __('Register') }}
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
