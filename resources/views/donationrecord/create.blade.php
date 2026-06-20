@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row g-3">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="card teacher-card  mb-3">
            <div class="card-body d-flex teacher-fulldeatil">
                <div class="teacher-info border-start ps-xl-4 ps-md-4 ps-sm-4 ps-4 w-100">
                    <h6  class="mb-0 mt-2  fw-bold d-block fs-6">Donor Details</h6>
                    <hr>
                    <div class="row g-2 pt-2">
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Donor Name</b> - {{$donor_rec->name}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Gender</b> - {{$donor_rec->gender}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>NIC</b> - {{$donor_rec->nic}}</span>
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>Blood Group</b> - {{$donor_rec->blood_group}}</span>
                            </div>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Create Donation Record</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('donationrecord.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label class="form-label">Blood Bank</label>
                            <select name="bank_name" id="bank_name" class="form-select">
                                <option value="">Select</option>
                                @foreach ($bld_bnk_tbl as $ky => $item)
                                    <option {{ old("bank_name")==$item->blood_bank_id?"selected":"" }} value="{{$item->blood_bank_id}}">{{$item->bank_name}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('bank_name') }}</span>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Blood Camp</label>
                                <label class="container">Yes
                                <input type="radio" id="radio" value="yes" name="radio">
                                </label>
                                <label class="container">No
                                <input type="radio" id="radio" value="no" name="radio">
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6 camp" style="display:none">
                            <div class="form-group">
                                <label for="blood_camp_list" class="form-label">Select Blood Camp</label>
                                <input type="text" list="blood_camp_list" name="blood_camp_list" class="form-select blood_camp_list">
                                    <datalist id="blood_camp_list">
                                        @foreach ($bld_camp_tbl as $ky => $item)
                                            <option {{ old("blood_camp_list")==$item->camp_id?"selected":"" }} data-value={{$item->camp_id}}>
                                                {{$item->camp_name}}
                                            </option>
                                        @endforeach
                                    </datalist>
                                <span class="parsley-required">{{ $errors->first('blood_camp_list') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="time" class="form-label">Time</label>
                                <input type="time" class="form-control" name="time" id="time" value="{{ old("time") }}">
                                <span class="parsley-required">{{ $errors->first('time') }}</span>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">
                                <input id="camp_name" name="camp_name" type="hidden">
                                <input type="hidden" class="form-control" name="donor_id" id="donor_id" value="{{ $donor_rec->donor_id }}">
                                <input type="hidden" name="blood_group_id" id="blood_group_id" value="{{ $donor_rec->blood_group_id }}">
                                <input type="hidden" name="gender_id" id="gender_id" value="{{ $donor_rec->gender }}">
                                <input type="hidden" name="ehr_id" id="ehr_id" value="{{ $ehr_id }}">
                                <input type="hidden" name="system_admin_id" id="system_admin_id" value="{{ $system_admin_id }}">
                                <input type="hidden" name="date" id="date" value="{{ $date }}">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Create Record</button>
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
        $(document).ready(function(){
            document.getElementById('camp_name').value = 0;
            $('input[type="radio"]').on('click', function() {
                if ( this.value == 'yes')
                {
                    $(".camp").show();
                }
                else
                {
                    $(".camp").hide();
                }
            });
        });
        $(function() {
            // initialize after multiselect
            $('#basic-form').parsley();
        });

        document.querySelector('.blood_camp_list').addEventListener('input', function(e) {
                var input = e.target,
                list = input.getAttribute('list'),
                options = document.querySelectorAll('#' + list + ' option'),
                hiddenInput = document.getElementById('camp_name'),
                inputValue = input.value;
                hiddenInput.value = 0;

            for(var i = 0; i < options.length; i++) {
                var option = options[i];
                if(option.innerText.trim() === inputValue.trim()) {
                    hiddenInput.value = option.getAttribute('data-value');
                    console.log(hiddenInput.value);
                    break;
                }
            }
        });
    </script>
@endpush
