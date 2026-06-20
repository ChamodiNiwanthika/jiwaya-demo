@extends('layouts.default')

@section('content')
    <div class="body d-flex py-3">
        <div class="container-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div
                        class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="fw-bold mb-0">Blood Camp Smart Report</h3>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row g-3 mb-3 row-deck">
                <div class="col-lg-12 col-xl-12">
                    <div class="card">
                        <div class="card-header py-3 d-flex justify-content-between bg-transparent border-bottom-0">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <h6 class="form-label fw-bold">Select Blood Camp</h6>
                                        <select name="camp_name" id="camp_name" class="form-select">
                                            <option value="0">All Blood Camp</option>
                                            @foreach ($bld_camp_tbl as $ky => $item)
                                                <option {{ old("camp_name")==$item->camp_id?"selected":"" }} value="{{$item->camp_id}}">{{$item->camp_name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    <span class="parsley-required">{{ $errors->first('camp_name') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3 row-deck">
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Donors</h6>
                                            <span class="text-success fw-bold fs-3"><i class="text-info icofont-users-alt-6"></i><span id="donors">{{$current_stats['total_donors']}}</span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Male Donors</h6>
                                            <span class="text-success fw-bold fs-3"><i class="text-info icofont-man-in-glasses"></i><span id="male">{{$current_stats['total_male']}}</span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total Female Donors</h6>
                                            <span class="text-success fw-bold fs-3"><i class="text-info icofont-woman-in-glasses"></i><span id="female">{{$current_stats['total_female']}}</span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total A+ Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="apos">{{$current_stats['total_A_positive']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total A- Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="anaga">{{$current_stats['total_A_nagative']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total B+ Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="bpos">{{$current_stats['total_B_positive']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total B- Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="bnaga">{{$current_stats['total_B_nagative']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total AB+ Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="abpos">{{$current_stats['total_AB_positive']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total AB- Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="abnaga">{{$current_stats['total_AB_nagative']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total O+ Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="opos">{{$current_stats['total_O_positive']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body ">
                                            <h6 class="mt-3 mb-0 fw-bold small-14">Total O- Donors</h6>
                                            <span class="text-danger fw-bold fs-3"><i class="text-success icofont-tack-pin"></i><span id="obnaga">{{$current_stats['total_O_nagative']}}</span></span><span class="text-danger fw-bold fs-5"> Paint</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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
            $("#camp_name").on("change",function(){
                blood_count_by_bld_stock($(this).val());
        });

        function blood_count_by_bld_stock(camp_id){
            $.ajax({
                url: "{{ route('ajax.blood_count_by_bld_stock') }}",
                type:'POST',
                data: {
                    _token:"{{ csrf_token() }}",
                    camp_id:camp_id
                },
                success: function(data) {
                    if (data) {
                        document.getElementById("donors").textContent = data["total_donors"];
                        document.getElementById("male").textContent = data["total_male"];
                        document.getElementById("female").textContent = data["total_female"];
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
