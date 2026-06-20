@extends('layouts.app')

@section('content')
<div class="w-100 card border-0 bg-dark text-light px-4" style="max-width: 75rem;">
    <!-- Form -->
    <form class="g-1 p-3 p-md-4" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h1>Create your account</h1>
                <span>Register As Donor</span>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="NIC Number *" name="nic" id="nic" value="{{ old("nic") }}">
                    <span class="parsley-required">{{ $errors->first('nic') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="Full Name *" name="name" id="name" value="{{ old("name") }}">
                    <span class="parsley-required">{{ $errors->first('name') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <label class="form-label">Gender</label>
                    <select name="gender" id="gender" class="form-select">
                        <option value="">Select</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    </select>
                    <span class="parsley-required">{{ $errors->first('gender') }}</span>
                </div>
            </div>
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
            <div class="col-6">
                <div class="mb-2">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" name="date_of_birth" id=date_of_birth" value="{{ old("date_of_birth") }}">
                    <span class="parsley-required">{{ $errors->first('date_of_birth') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <label class="form-label">Contact Number</label>
                    <input type="text" class="form-control" placeholder="Contact Number *" name="contact_number" id="contact_number" value="{{ old("contact_number") }}">
                    <span class="parsley-required">{{ $errors->first('contact_number') }}</span>
                </div>
            </div>
            <div class="col-12">
                <div class="mb-2">
                    <input type="email" class="form-control" placeholder="E-mail *" name="email" id="email" value="{{ old("email") }}">
                    <span class="parsley-required">{{ $errors->first('email') }}</span>
                </div>
            </div>
            <div class="col-12">
                <div class="mb-2">
                    <textarea rows="2" type="text" class="form-control" placeholder="Address *" name="address" id="address">{{ old("address") }}</textarea>
                    <span class="parsley-required">{{ $errors->first('address') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <input type="password" class="form-control" placeholder="Password *" name="password" id="password">
                    <span class="parsley-required">{{ $errors->first('password') }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="mb-2">
                    <input type="password" class="form-control" placeholder="Confirm Password *" name="password_confirmation" id="password_confirmation">
                    <span class="parsley-required">{{ $errors->first('password_confirmation') }}</span>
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

        </div>
        <div class="row">

            <div class="col-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="term_and_condition" id="term_and_condition">
                    <label class="form-check-label" for="flexCheckDefault">
                        I accept the <a href="{{route('donor.conditions')}}" title="Terms and Conditions">Terms and Conditions</a>
                    </label><br>
                    <span class="parsley-required">{{ $errors->first('term_and_condition') }}</span>
                </div>
            </div>

            <div class="col-6">
                <div class="d-grid">
                    <button type="submit" class="btn btn-light btn-lg float-end">Sign Up</button>
                </div>
            </div>
        </div>
        <div class="col-12 text-center mt-4">
            <span>Already have an account? <a href="{{route('login')}}" title="Sign in" >Sign in here</a></span>
        </div>
    </form>
    <!-- End Form -->

</div>
@endsection


@push("scripts")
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

