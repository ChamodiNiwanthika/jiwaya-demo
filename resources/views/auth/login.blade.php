@extends('layouts.app')

@section('content')
<div class="w-100 card border-0 bg-dark text-light px-4" style="max-width: 30rem;">
    <!-- Form -->
    <form class="g-1 p-3 p-md-4" method="POST" action="{{ route('login') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12 text-center mb-5">
                                <h1>Sign in</h1>
                            </div>
                            <div class="col-12 text-center mb-5">
                                <div class="mb-2">
                                    <input type="email" class="form-control" placeholder="E-mail *" name="email" id="email" value="{{ old("email") }}">
                                    <span class="parsley-required">{{ $errors->first('email') }}</span>
                                </div>
                            </div>
                            <div class="col-12 text-center mb-5">
                                <div class="mb-2">
                                    <input type="password" class="form-control" placeholder="Password *" name="password" id="password">
                                    <span class="parsley-required">{{ $errors->first('password') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 text-center mb-5">
                                <div class="d-grid">
                                    <button class="btn btn-light btn-lg float-end">Sign In</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <span>Don't have an account? <a href="/">Register here</a></span>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <span>Forgot Password? <a href="{{route('password.request')}}" title="Forgot Password" >Click here</a></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
