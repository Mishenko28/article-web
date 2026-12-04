@extends('backoffice._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Creating a user account',
            'guide_text' =>
                'The user signs in to the User Portal with these details. Share the email and password with the user securely.',
        ])

        <a class="mb-3 btn btn-secondary" href="{{ route('backoffice.user-management.index') }}">
            <i class="bi bi-arrow-90deg-left"></i>
            Go back
        </a>
        <div class="card">
            <div class="card-header">
                Create User Account
            </div>
            <div class="card-body">
                <form method="POST" class="form">
                    @csrf

                    <div class="row">
                        <div class="col-sm-4 mb-3">
                            <label for="create-firstname" class="form-label">
                                First Name
                                <span>*</span>
                            </label>
                            <input required type="text"
                                class="form-control text-uppercase @error('first_name') is-invalid @enderror"
                                name="first_name" id="create-firstname" placeholder="Juan"
                                value="{{ old('first_name') }}" />
                            @include('backoffice._components.field-error', ['field' => 'first_name'])
                        </div>

                        <div class="col-sm-4 mb-3">
                            <label for="create-middlename" class="form-label">Middle Name</label>
                            <input type="text"
                                class="form-control text-uppercase @error('middle_name') is-invalid @enderror"
                                name="middle_name" id="create-middlename" placeholder="Tolentino"
                                value="{{ old('middle_name') }}" />
                            @include('backoffice._components.field-error', ['field' => 'middle_name'])
                        </div>

                        <div class="col-sm-4 mb-3">
                            <label for="create-lastname" class="form-label">
                                Last Name
                                <span>*</span>
                            </label>
                            <input required type="text"
                                class="form-control text-uppercase @error('last_name') is-invalid @enderror"
                                name="last_name" id="create-lastname" placeholder="Dela Cruz"
                                value="{{ old('last_name') }}" />
                            @include('backoffice._components.field-error', ['field' => 'last_name'])
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="create-email" class="form-label">
                            Email
                            <span>*</span>
                        </label>
                        <input required type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" id="create-email" placeholder="juandelacruz@email.com"
                            aria-describedby="help-user-email" value="{{ old('email') }}" />
                        @include('backoffice._components.field-error', ['field' => 'email'])
                        <div id="help-user-email" class="form-text">Used to sign in to the User Portal.</div>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="create-password" class="form-label">
                                Password
                                <span>*</span>
                            </label>
                            <input required type="password" class="form-control @error('password') is-invalid @enderror"
                                name="password" id="create-password" aria-describedby="help-user-password" />
                            @include('backoffice._components.field-error', ['field' => 'password'])
                            <div id="help-user-password" class="form-text">At least 8 characters.</div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <label for="create-password-confirmation" class="form-label">
                                Confirm Password
                                <span>*</span>
                            </label>
                            <input required type="password" class="form-control" name="password_confirmation"
                                id="create-password-confirmation" />
                        </div>
                    </div>

                    <button type="submit" class="mb-3 btn btn-primary submit-btn">Create User Account</button>
                    <a class="mb-3 btn btn-danger" href="{{ route('backoffice.user-management.index') }}">
                        Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const submitBtn = document.querySelector('.submit-btn');
            const form = submitBtn.closest('form');
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to create this user account with the provided information?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#dc3545',
                    confirmButtonText: 'Yes, create it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
