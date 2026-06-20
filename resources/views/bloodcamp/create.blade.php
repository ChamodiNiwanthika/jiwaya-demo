@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Request Blood Camp</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('bloodcamp.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="camp_name" class="form-label">Camp Name</label>
                                <input type="text" class="form-control" name="camp_name" id="camp_name" value="{{ old("camp_name") }}">
                                <span class="parsley-required">{{ $errors->first('camp_name') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" id="datee" value="{{ old("date") }}">
                                <span class="parsley-required">{{ $errors->first('date') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="contact_number" class="form-label">Address</label>
                                <input type="text" class="form-control" name="address" id="address" value="{{ old("address") }}">
                                <span class="parsley-required">{{ $errors->first('address') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="start_time" class="form-label">Start Time</label>
                                <input type="time" class="form-control" name="start_time" id="start_time" value="{{ old("start_time") }}">
                                <span class="parsley-required">{{ $errors->first('start_time') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="end_time" class="form-label">End Time</label>
                                <input type="time" class="form-control" name="end_time" id="end_time" value="{{ old("end_time") }}">
                                <span class="parsley-required">{{ $errors->first('end_time') }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-2">
                                <label class="form-label">Province</label>
                                <select name="province" id="province" class="form-select">
                                    <option value="">Select</option>
                                    @foreach ($province as $ky => $item)
                                        <option {{ old("province")==$item->province_id?"selected":"" }} value="{{$item->province_id}}">{{$item->province}}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="parsley-required">{{ $errors->first('province') }}</span>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mb-2">
                                <label class="form-label">District</label>
                                <select name="district" id="district" class="form-select">
                                        <option value="">Select</option>
                                </select>
                                <span class="parsley-required">{{ $errors->first('district') }}</span>
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <input type="hidden" class="form-control" name="sponsor_id" id="sponsor_id" value="{{ $sponsor_rec->sponsor_id }}">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Request Blood Camp</button>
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

    <script>
        $(document).ready(function() {

            district_by_province("{{ old('province') }}");

            $("#province").on("change",function(){
                console.log($(this).val());
                district_by_province($(this).val());
            });

            function district_by_province(province_id){
                $.ajax({
                    url: "{{ route('ajax.district_by_province') }}",
                    type:'POST',
                    data: {
                        _token:"{{ csrf_token() }}",
                        province_id:province_id
                    },
                    success: function(data) {
                        if (data.length>0) {
                            var ret = "<option value=''>Select</option>";
                            $.each(data,function(ind,el){
                                ret += "<option value="+el.district_id+">"+el.district+"</option>";
                            });
                            $("#district").html(ret);
                        }
                        $("#district option[value='{{ old('district') }}']").attr("selected", "selected");
                    }
                });
            }
        });
    </script>
@endpush
