@extends('layouts.app')

@section('content')
<div class="w-100 card border-0 bg-dark text-light px-4" style="max-width: 75rem;">
    <!-- Form -->
    <form class="g-1 p-3 p-md-4" method="POST" action="{{ route('sponsor.store') }}">
        @csrf
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h1>Create your account</h1>
                <span>Register As Sponsor</span>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="Name *" name="name" id="name" value="{{ old("name") }}">
                    <span class="parsley-required">{{ $errors->first('name') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="Contact Number *" name="contact_number" id="contact_number" value="{{ old("contact_number") }}">
                    <span class="parsley-required">{{ $errors->first('contact_number') }}</span>
                </div>
            </div>
            <div class="col-12">
                <div class="mb-2">
                    <input type="email" class="form-control" placeholder="Email *" name="email" id="email" value="{{ old("email") }}">
                    <span class="parsley-required">{{ $errors->first('email') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <input type="password" class="form-control" placeholder="Password *" name="password" id="password">
                    <span class="parsley-required">{{ $errors->first('password') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <input type="password" class="form-control" placeholder="Confirm Password *" name="password_confirmation" id="password_confirmation">
                    <span class="parsley-required">{{ $errors->first('password_confirmation') }}</span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                <div class="d-grid">
                    <button type="submit" class="btn btn-light btn-lg float-end">Sign Up</button>
                </div>
            </div>
        </div>
        <div class="col-12 text-center mt-4">
            <span>Already have an account? <a href="{{route('login')}}" title="Sign in" >Sign in here</a></span>
        </div>
    </form>
    <!-- End Form -->
</div>
@endsection

