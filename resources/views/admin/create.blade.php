@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0">Create New Admin Account</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('admin.store') }}">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name" value="{{ old("name") }}">
                                <span class="parsley-required">{{ $errors->first('name') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="contact_number" class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" id="contact_number" value="{{ old("contact_number") }}">
                                <span class="parsley-required">{{ $errors->first('contact_number') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" value="{{ old("email") }}">
                                <span class="parsley-required">{{ $errors->first('email') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">User Role</label>
                            <select name="user_role" id="user_role" class="form-select">
                                <option value="">Select</option>
                                @foreach ($user_roles as $ky => $item)
                                    <option {{ old("user_role")==$item->user_role_id?"selected":"" }} value="{{$item->user_role_id}}">{{$item->user_role}}
                                    </option>
                                @endforeach
                            </select>
                            <span class="parsley-required">{{ $errors->first('user_role') }}</span>
                        </div>

                        <div class="col-md-6 bank" style="display:none">
                            <div class="form-group">
                                <label for="blood_bank_list" class="form-label">Select Bank</label>
                                <input type="text" list="blood_bank_list" name="blood_bank_list" class="form-select blood_bank_list">
                                    <datalist id="blood_bank_list">
                                        @foreach ($blood_banks as $ky => $item)
                                            <option {{ old("blood_bank_list")==$item->blood_bank_id?"selected":"" }} data-value={{$item->blood_bank_id}}>
                                                {{$item->bank_name}}
                                            </option>
                                        @endforeach
                                    </datalist>
                                <span class="parsley-required">{{ $errors->first('blood_bank_list') }}</span>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <input id="bank_name" name="bank_name" type="hidden">
                            <div class="d-flex float-end align-items-right">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Create Admin Account</button>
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
        $(document).ready(function(){
            document.getElementById('bank_name').value = 0;
            $('#user_role').on('change', function() {
            if ( this.value == '3')
            {
                $(".bank").show();
            }
            else
            {
                $(".bank").hide();
            }
            });
        });
        $(function() {
            // initialize after multiselect
            $('#basic-form').parsley();
        });

        document.querySelector('.blood_bank_list').addEventListener('input', function(e) {
                var input = e.target,
                list = input.getAttribute('list'),
                options = document.querySelectorAll('#' + list + ' option'),
                hiddenInput = document.getElementById('bank_name'),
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
