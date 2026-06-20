@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Request Blood</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('bloodrequest.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-6">
                            <div class="mb-2">
                                <label class="form-label">Blood Type</label>
                                <select name="blood_type" id="blood_type" class="form-select">
                                    <option value="">Select</option>
                                    @foreach ($bloodgroup as $ky => $item)
                                        <option {{ old("blood_type")==$item->blood_group_id?"selected":"" }} value="{{$item->blood_group_id}}">{{$item->blood_group}}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="parsley-required">{{ $errors->first('blood_type') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="request_date" class="form-label">Request Date</label>
                                <input type="date" class="form-control" name="request_date" id="request_date" value="{{ old("request_date") }}">
                                <span class="parsley-required">{{ $errors->first('request_date') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" class="form-control" name="quantity" id="quantity" value="{{ old("quantity") }}">
                                <span class="parsley-required">{{ $errors->first('quantity') }}</span>
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <input type="hidden" class="form-control" name="blood_bank_id" id="blood_bank_id" value="{{ $user_blood_bnk_id }}">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Request Blood</button>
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
