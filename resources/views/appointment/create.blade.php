@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Request Appointment</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('appointment.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label class="form-label">Nearest Blood Bank</label>
                            <select name="bank_name" id="bank_name" class="form-select">
                                <option value="">Select</option>
                                @foreach ($bld_bnk_tbl as $ky => $item)
                                    <option {{ old("bank_name")==$item->blood_bank_id?"selected":"" }} value="{{$item->blood_bank_id}}">{{$item->bank_name}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('bank_name') }}</span>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" id="date" value="{{ old("date") }}">
                                <span class="parsley-required">{{ $errors->first('date') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="blood_density_status" class="form-label">Time</label>
                                <input type="time" class="form-control" name="time" id="time" value="{{ old("time") }}">
                                <span class="parsley-required">{{ $errors->first('time') }}</span>
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <input type="hidden" class="form-control" name="donor_id" id="donor_id" value="{{ $donor_rec->donor_id }}">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Request Appointment</button>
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
