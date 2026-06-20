@extends('layouts.default')

@section('content')
<div class="row g-3">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="card teacher-card  mb-3">
            <div class="card-body d-flex teacher-fulldeatil">
                <div class="teacher-info border-start ps-xl-4 ps-md-4 ps-sm-4 ps-4 w-100">
                    <hr>
                    <div class="row g-2 pt-2">
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Camp Name</b> - {{$bld_camp->camp_name}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Date</b> - {{$bld_camp->date}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Address</b> - {{$bld_camp->address}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Start Time</b> - {{$bld_camp->start_time}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>End Time</b> - {{$bld_camp->end_time}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Province</b> - {{$bld_camp->province}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>District</b> - {{$bld_camp->district}}</span>
                            </div>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('bloodcamp.assign_bnk') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label class="form-label">Assign Blood Bank</label>
                            <select name="bank_name" id="bank_name" class="form-select">
                                <option value="">Select</option>
                                @foreach ($bloodbank as $ky => $item)
                                    <option {{ $bld_camp->assigned_bloodbank_id==$item->blood_bank_id?"selected":"" }} value="{{$item->blood_bank_id}}">{{$item->bank_name}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('bank_name') }}</span>
                        </div>

                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <input type="hidden" name="camp_id" id="camp_id" value="{{$bld_camp->camp_id}}"/>
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Assign</button>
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
</div>
@endsection
