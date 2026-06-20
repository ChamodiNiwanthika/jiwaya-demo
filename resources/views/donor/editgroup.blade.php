@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Edit Details of {{$donor->name}}</h6></h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{route("donor.updategroup", ['donor_id'=>$donor->id])}}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-6">
                            <div class="mb-2">
                                <label class="form-label">Blood Type</label>
                                <select name="blood_type" id="blood_type" class="form-select">
                                    <option value="">Select</option>
                                    @foreach ($bloodgroup as $ky => $item)
                                        <option {{ old("blood_type", $donor->blood_group_id)==$item->blood_group_id?"selected":"" }} value="{{$item->blood_group_id}}">{{$item->blood_group}}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="parsley-required">{{ $errors->first('blood_type') }}</span>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <input type="hidden" class="form-control" name="system_admin_id" id="system_admin_id" value="{{ $user_system_admin_id }}">
                                <button type="submit" class="btn btn-success btn-lg icofont-tick-boxed fw-bold"> Update Details</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div><!-- Row end  -->

@endsection

@push("scripts")
    <script src="{{ asset('assets/plugin/parsleyjs/js/parsley.js') }}"></script>
@endpush
