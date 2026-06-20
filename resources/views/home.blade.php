@extends('layouts.default')

@section('content')
<div class="container">
    @if (auth()->user()->is_active == 0 || auth()->user()->is_active == 2)
        <div class="body d-flex py-3">
            <div class="container-xxl">
                <div class="row align-items-center">
                    <div class="border-0 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div role="alert" class="alert alert-danger">
                                    <div class="row align-items-center text-center text-dark">
                                        @if (auth()->user()->is_active == 0)
                                            <h1 class="border-0 mb-4">Your account is under review!</h1>
                                            <h3>Please wait! Our staff is reviewing your details and will activate the profile soon!</h3>
                                        @elseif(auth()->user()->is_active == 2)
                                            <h1 class="border-0 mb-4">Your account is deactivated!</h1>
                                            <h3>Your account has been deactivated! If you think this is wrong, contact our admin from jiwayaBDMS@gmail.com</h3>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- Row end  -->
            </div>
        </div>
    @else
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in!') }}
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
