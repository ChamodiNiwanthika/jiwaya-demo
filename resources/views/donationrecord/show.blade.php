@extends('layouts.default')

@section('content')
<div class="row g-3">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="card teacher-card  mb-3">
            <div class="card-body d-flex teacher-fulldeatil">
                <div class="teacher-info border-start ps-xl-4 ps-md-4 ps-sm-4 ps-4 w-100">
                    <h6  class="mb-0 mt-2  fw-bold d-block fs-6">Donor Details</h6>
                    <hr>
                    <div class="row g-2 pt-2">
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Donor Name</b> - {{$ehr_rec->name}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Gender</b> - {{$ehr_rec->gender}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>NIC</b> - {{$ehr_rec->nic}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Blood Group</b> - {{$ehr_rec->blood_group}}</span>
                            </div>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="card teacher-card  mb-3">
            <div class="card-body d-flex teacher-fulldeatil">
                <div class="teacher-info border-start ps-xl-4 ps-md-4 ps-sm-4 ps-4 w-100">
                    <h6  class="mb-0 mt-2  fw-bold d-block fs-6">Electronic Health Record Details</h6>
                    <hr>
                    <div class="row g-2 pt-2">
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Weight</b> - {{$ehr_rec->weight}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Blood Pressure</b> - {{$ehr_rec->blood_pressure}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Blood Density Status</b> - {{$ehr_rec->blood_density_status}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Patient Examination Note</b> - {{$ehr_rec->patient_examination_note}}</span>
                            </div>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="order-0 col-lg-4 col-md-4 col-sm-12 col-12 mb-3 mb-md-0 ">
        <div class="input-group flex-nowrap input-group-lg">
            <a href="{{url()->previous()}}" class="btn btn-dark btn-lg icofont-arrow-left fw-bold"> Back</a>
        </div>
    </div>
</div>
@endsection
