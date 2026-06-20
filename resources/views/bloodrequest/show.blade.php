@extends('layouts.default')

@section('content')
<div class="row g-3">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="card teacher-card  mb-3">
            <div class="card-body d-flex teacher-fulldeatil">
                <div class="teacher-info border-start ps-xl-4 ps-md-4 ps-sm-4 ps-4 w-100">
                    <h6  class="mb-0 mt-2  fw-bold d-block fs-6">Blood Request from {{$bld_req->bank_name}}</h6>
                    <hr>
                    <div class="row g-2 pt-2">
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Blood Group</b> - {{$bld_req->blood_group}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Request Date</b> - {{$bld_req->request_date}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Quantity</b> - {{$bld_req->quantity}}</span>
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
                <form id="basic-form" method="post" action="{{ route('bloodrequest.assign_bnk') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label class="form-label">Assign Blood Bank</label>
                            <select name="bank_name" id="bank_name" class="form-select">
                                <option value="">Select</option>
                                @foreach ($bld_bnk_list as $ky => $item)
                                    <option {{ $bld_req->assigned_bloodbank_id==$item->blood_bank_id?"selected":"" }} value="{{$item->blood_bank_id}}">{{$item->bank_name}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('bank_name') }}</span>
                        </div>

                        <div class="col-xl-12">
                            <input type="hidden" name="blood_request_id" id="blood_request_id" value="{{$bld_req->blood_request_id}}"
                            <div class="d-flex float-end align-items-right">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Assign</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="input-group flex-nowrap input-group-lg">
                <a href="{{url()->previous()}}" class="btn btn-dark btn-lg icofont-arrow-left fw-bold"> Back</a>
            </div>
        </div>
    </div>
</div>
@endsection
