@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Create New Hospital Account</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('hospital.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Hospital Name</label>
                                <input type="text" class="form-control" name="hospital_name" id="name" value="{{ old("hospital_name") }}">
                                <span class="parsley-required">{{ $errors->first('hospital_name') }}</span>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mb-2">
                                <label class="form-label">Province</label>
                                <select name="province" id="province" class="form-select">
                                    <option value="">Select</option>
                                    @foreach ($provinces as $ky => $item)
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
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Create Account</button>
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
