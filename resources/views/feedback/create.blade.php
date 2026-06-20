@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Give Us Feedback</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Please rate the work of our service on a scale of 1-5, where five is best.</h5>
                <form id="basic-form" method="post" action="{{ route('feedback.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-4">
                            <label class="form-label">System Service</label>
                            <select name="system_service" id="system_service" class="form-select">
                                <option value="">Select</option>
                                @foreach ($feedbacks as $ky => $item)
                                    <option {{ old("system_service")==$item->feedback_rating_id?"selected":"" }} value="{{$item->feedback_rating_id}}">{{$item->rating_feedback}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('system_service') }}</span>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Personnel Politeness and Attentiveness</label>
                            <select name="attentiveness" id="attentiveness" class="form-select">
                                <option value="">Select</option>
                                @foreach ($feedbacks as $ky => $item)
                                    <option {{ old("attentiveness")==$item->feedback_rating_id?"selected":"" }} value="{{$item->feedback_rating_id}}">{{$item->rating_feedback}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('attentiveness') }}</span>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Service During the Blood Donation</label>
                            <select name="service_during_donation" id="service_during_donation" class="form-select">
                                <option value="">Select</option>
                                @foreach ($feedbacks as $ky => $item)
                                    <option {{ old("service_during_donation")==$item->feedback_rating_id?"selected":"" }} value="{{$item->feedback_rating_id}}">{{$item->rating_feedback}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('service_during_donation') }}</span>
                        </div>

                        <div class="col-4">
                            <label class="form-label">Service After Donation</label>
                            <select name="service_after_donation" id="service_after_donation" class="form-select">
                                <option value="">Select</option>
                                @foreach ($feedbacks as $ky => $item)
                                    <option {{ old("service_after_donation")==$item->feedback_rating_id?"selected":"" }} value="{{$item->feedback_rating_id}}">{{$item->rating_feedback}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('service_after_donation') }}</span>
                        </div>

                        <div class="col-12">
                            <div class="mb-2">
                                <label for="comments" class="form-label">Your comments, complaints or acknowledgments</label>
                                <textarea rows="2" type="text" class="form-control" name="comments" id="comments">{{ old("comments") }}</textarea>
                                <span class="parsley-required">{{ $errors->first('comments') }}</span>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <input type="hidden" class="form-control" name="donor_id" id="donor_id" value="{{ $donor_rec->donor_id }}">
                                <input type="hidden" name="date" id="date" value="{{ $date }}">

                                <button type="submit" class="btn btn-success btn-lg fw-bold">Submit</button>
                            </div>
                        </div>
                        <div class="input-group flex-nowrap input-group-lg">
                            <a href="{{url()->previous()}}" class="btn btn-dark btn-lg icofont-arrow-left fw-bold"> Back</a>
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
