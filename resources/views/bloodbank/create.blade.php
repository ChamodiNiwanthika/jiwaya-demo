@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Create New Blood Bank Account</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('bloodbank.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bank_name" class="form-label">Bank Name</label>
                                <input type="text" class="form-control" name="bank_name" id="bank_name" value="{{ old("bank_name") }}">
                                <span class="parsley-required">{{ $errors->first('bank_name') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" value="{{ old("email") }}">
                                <span class="parsley-required">{{ $errors->first('email') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="address" class="form-label">Address</label>
                                <input type="address" class="form-control" name="address" id="address" value="{{ old("address") }}">
                                <span class="parsley-required">{{ $errors->first('address') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="contact_number" class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" id="contact_number" value="{{ old("contact_number") }}">
                                <span class="parsley-required">{{ $errors->first('contact_number') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hospital Name</label>
                            <select name="hospital_name" id="hospital_name" class="form-select">
                                <option value="">Select</option>
                                @foreach ($hospitals as $ky => $item)
                                    <option {{ old("hospital_name")==$item->hospital_id?"selected":"" }} value="{{$item->hospital_id}}">{{$item->hospital_name}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('hospital_name') }}</span>
                        </div>

                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Create Account</button>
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
