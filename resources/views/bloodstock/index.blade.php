@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@endpush
@section('content')
    <div class="body d-flex py-3">
        <div class="container-xxl">
            @if (auth()->user()->user_role_id == 3 || auth()->user()->user_role_id == 4)
                <div class="row align-items-center">
                    <div class="border-0 mb-4">
                        <div
                            class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                            <h3 class="fw-bold mb-0">Blood Stock Details</h3>
                        </div>
                    </div>
                </div> <!-- Row end  -->
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-lg-12 col-xl-12">
                        <div class="card">
                            <div class="card-header py-3 d-flex justify-content-between bg-transparent border-bottom-0">
                                @if (auth()->user()->user_role_id == 4)
                                    <div class="col-md-6">
                                        <h6 class="form-label fw-bold">Select Blood Bank</h6>
                                        <select name="bank_name" id="bank_name" class="form-select">
                                            <option value="0">All Blood Banks</option>
                                            @foreach ($bld_bnk_tbl as $ky => $item)
                                                <option {{ old('bank_name') == $item->blood_bank_id ? 'selected' : '' }}
                                                    value="{{ $item->blood_bank_id }}">{{ $item->bank_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="parsley-required">{{ $errors->first('bank_name') }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="row g-3 row-deck">
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <div class="card-body ">
                                                <h6 class="mt-3 mb-0 fw-bold small-14">Total A+</h6>
                                                <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="apos">{{$current_stats['total_A_positive']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <div class="card-body ">
                                                <h6 class="mt-3 mb-0 fw-bold small-14">Total A-</h6>
                                                <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="anaga">{{$current_stats['total_A_nagative']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <div class="card-body ">
                                                <h6 class="mt-3 mb-0 fw-bold small-14">Total B+</h6>
                                                <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="bpos">{{$current_stats['total_B_positive']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <div class="card-body ">
                                                <h6 class="mt-3 mb-0 fw-bold small-14">Total B-</h6>
                                                <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="bnaga">{{$current_stats['total_B_nagative']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <div class="card-body ">
                                                <h6 class="mt-3 mb-0 fw-bold small-14">Total AB+</h6>
                                                <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="abpos">{{$current_stats['total_AB_positive']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <div class="card-body ">
                                                <h6 class="mt-3 mb-0 fw-bold small-14">Total AB-</h6>
                                                <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="abnaga">{{$current_stats['total_AB_nagative']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <div class="card-body ">
                                                <h6 class="mt-3 mb-0 fw-bold small-14">Total O+</h6>
                                                <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="opos">{{$current_stats['total_O_positive']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card">
                                            <div class="card-body ">
                                                <h6 class="mt-3 mb-0 fw-bold small-14">Total O-</h6>
                                                <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="obnaga">{{$current_stats['total_O_nagative']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugin/parsleyjs/js/parsley.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#stock-table')
                .addClass('nowrap')
                .dataTable({
                    responsive: true,
                    columnDefs: [{
                        targets: [-1, -3],
                        className: 'dt-body-right'
                    }]
                });
            $("#bank_name").on("change", function() {
                blood_count_by_bld_bnk($(this).val());
            });

            function blood_count_by_bld_bnk(blood_bank_id) {
                $.ajax({
                    url: "{{ route('ajax.blood_count_by_bld_bnk') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        blood_bank_id: blood_bank_id
                    },
                    success: function(data) {
                        if (data) {
                            document.getElementById("apos").textContent = data["total_A_positive"];
                            document.getElementById("anaga").textContent = data["total_A_nagative"];
                            document.getElementById("bpos").textContent = data["total_B_positive"];
                            document.getElementById("bnaga").textContent = data["total_B_nagative"];
                            document.getElementById("abpos").textContent = data["total_AB_positive"];
                            document.getElementById("abnaga").textContent = data["total_AB_nagative"];
                            document.getElementById("opos").textContent = data["total_O_positive"];
                            document.getElementById("obnaga").textContent = data["total_O_nagative"];
                        }
                    }
                });
            }
        });
    </script>
@endpush
