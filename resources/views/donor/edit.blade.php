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
                <form id="basic-form" method="post" action="{{route("donor.update", ['donor_id'=>$donor->id])}}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name" value="{{ old("name", $donor->name) }}">
                                <span class="parsley-required">{{ $errors->first('name') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="contact_number" class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" id="contact_number" value="{{ old("contact_number", $donor->contact_number) }}">
                                <span class="parsley-required">{{ $errors->first('contact_number') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" value="{{ old("email", $donor->email) }}">
                                <span class="parsley-required">{{ $errors->first('email') }}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-2">
                                <label for="address" class="form-label">Address</label>
                                <textarea rows="2" type="text" class="form-control" placeholder="Address *" name="address" id="address">{{ old("address", $donor->address) }}</textarea>
                                <span class="parsley-required">{{ $errors->first('address') }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-2">
                                <label class="form-label">Province</label>
                                <select name="province" id="province" class="form-select">
                                    <option value="">Select</option>
                                    @foreach ($province as $ky => $item)
                                        <option {{ old("province", $donor->province_id)==$item->province_id?"selected":"" }} value="{{$item->province_id}}">{{$item->province}}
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

    <script>
        $(document).ready(function() {


            district_by_province("{{ $donor->province_id }}");

            $("#province").on("change",function(){
                console.log($(this).val());
                district_by_province($(this).val());
            });

            function district_by_province(province_id){
                console.log(province_id);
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
                            console.log({{$donor->district_id}});
                            $.each(data,function(ind,el){
                                if(el.district_id == {{$donor->district_id}})
                                {
                                    ret += "<option value="+el.district_id+" selected>"+el.district+"</option>";
                                }
                                else{
                                    ret += "<option value="+el.district_id+" selected>"+el.district+"</option>";
                                }
                            });
                            $("#district").html(ret);
                        }
                    }
                });
            }
        });
    </script>
@endpush
