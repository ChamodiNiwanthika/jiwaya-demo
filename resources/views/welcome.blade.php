@extends('layouts.app')

@section('content')

<div class="w-100 card border-5 bg-dark text-light px-4" style="max-width: 30rem;">
    <div class="g-1 p-3 p-md-4">
        <div class="row">
        <div class="col-12 text-center mb-5">
                <div class="mb-2">
                    <h1>Welcome</h1>
                </div>
            </div>
            <div class="col-12 text-center mb-5">
                <img src="{{asset('assets/images/welcome.jpg')}}" alt="login-img" width="350" hight="500">
            </div>
        </div>
        <div class="row">
            <div class="col-12 text-center mb-5">
                @auth
                    <div class="row  mb-3">
                        <a href="{{ url('/home') }}" class="btn btn-dark btn-lg float-end text-light">Home</a>
                    </div>
                @else
                    <div class="row  mb-3">
                        <a href="{{ route('login') }}" class="btn btn-success btn-lg fw-bold text-light">Login</a>
                    </div>
                    @if (Route::has('register'))
                        <div class="row  mb-3">
                            <a href="{{ route('register') }}" class="btn btn-info btn-lg float-end fw-bold text-light">Register as Donor</a>
                        </div>
                        <div class="row  mb-3">
                            <a href="{{ route('sponsor.create') }}" class="btn btn-warning btn-lg float-end fw-bold text-light">Register as Sponsor</a>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
