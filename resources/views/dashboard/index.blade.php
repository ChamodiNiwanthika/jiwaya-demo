@extends('layouts.default')

@section('content')
    <div class="body d-flex py-3">
        <div class="container-xxl">
            @if (auth()->user()->user_role_id == 4)
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div
                        class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="fw-bold mb-0">Dashboard</h3>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row g-3 mb-3 row-deck">
                <div class="col-lg-12 col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row g-3 row-deck">
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Active Male Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-male"></i>{{$current_stats['active_males']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Active Female Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-female"></i>{{$current_stats['active_females']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Active Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-people"></i>{{$current_stats['active_donors']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Active Sponsors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-people"></i>{{$current_stats['active_sponsors']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Donor Registered</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-info icofont-people"></i>{{$current_stats['total_donors']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Sponsor Registered</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-info icofont-people"></i>{{$current_stats['total_sponsors']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Inactive Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-primary icofont-people"></i>{{$current_stats['total_pending_donors']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Inactive Sponsors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-primary icofont-people"></i>{{$current_stats['total_pending_sponsors']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Camps</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-home"></i>{{$current_stats['total_camps']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Pending Camps</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-warning icofont-home"></i>{{$current_stats['total_pending_camps']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Appointment</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-list"></i>{{$current_stats['total_appointment']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Pending Appointment</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-warning icofont-list"></i>{{$current_stats['total_pending_appointment']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Rejected Bloodrequest</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-primary icofont-patient-file"></i>{{$current_stats['total_rejected_bloodrequest']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Pending Bloodrequest</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-primary icofont-patient-file"></i>{{$current_stats['total_pending_bloodrequest']}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
                <div class="row justify-content-center">
                    <div class="col-md-15">
                        <div class="card">
                            <div class="card-body">
                                @if (session('status'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                @endif
                               <span class="text-danger fw-bold fs-3"> Welcome to Jiwaya Blood Donation Management System </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
