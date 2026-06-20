@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Edit Details of {{$admin->name}}</h6></h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{route("admin.update", ['system_admin_id'=>$admin->id])}}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name" value="{{ old("name", $admin->name) }}">
                                <span class="parsley-required">{{ $errors->first('name') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="contact_number" class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" id="contact_number" value="{{ old("contact_number", $admin->contact_number) }}">
                                <span class="parsley-required">{{ $errors->first('contact_number') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="contact_number" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" value="{{ old("email", $admin->email) }}">
                                <span class="parsley-required">{{ $errors->first('email') }}</span>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <button type="submit" class="btn btn-success btn-lg icofont-tick-boxed fw-bold"> Update Details</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="input-group flex-nowrap input-group-lg">
            <a href="{{url()->previous()}}" class="btn btn-dark btn-lg icofont-arrow-left fw-bold"> Back</a>
        </div>
    </div>
</div><!-- Row end  -->

@endsection

@push("scripts")
    <script src="{{ asset('assets/plugin/parsleyjs/js/parsley.js') }}"></script>
@endpush
