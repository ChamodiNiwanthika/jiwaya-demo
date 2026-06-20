@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Create Electronic Health Record</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('ehr.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" id="date" value="{{ old("date") }}">
                                <span class="parsley-required">{{ $errors->first('date') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="blood_pressure" class="form-label">Blood Pressure</label>
                                <input type="text" class="form-control" name="blood_pressure" id="blood_pressure" value="{{ old("blood_pressure") }}">
                                <span class="parsley-required">{{ $errors->first('blood_pressure') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="weight" class="form-label">Weight</label>
                                <input type="text" class="form-control" name="weight" id="weight" value="{{ old("weight") }}">
                                <span class="parsley-required">{{ $errors->first('weight') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="blood_density_status" class="form-label">Blood Density Status</label>
                                <input type="text" class="form-control" name="blood_density_status" id="blood_density_status" value="{{ old("blood_density_status") }}">
                                <span class="parsley-required">{{ $errors->first('blood_density_status') }}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-2">
                                <label for="patient_examination_note" class="form-label">Patient Examination Note</label>
                                <textarea rows="2" type="text" class="form-control" name="patient_examination_note" id="patient_examination_note">{{ old("patient_examination_note") }}</textarea>
                                <span class="parsley-required">{{ $errors->first('patient_examination_note') }}</span>
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <input type="hidden" class="form-control" name="donor_id" id="donor_id" value="{{ $donor_rec->donor_id }}">
                                <input type="hidden" class="form-control" name="system_admin_id" id="system_admin_id" value="{{ $user_system_admin_id }}">

                                <button type="submit" class="btn btn-success btn-lg fw-bold">Create Record</button>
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
