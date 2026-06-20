@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@endpush
@section('content')
    <div class="body d-flex py-3">
        <div class="container-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div
                        class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="fw-bold mb-0">Electronic Health Record Details</h3>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row mb-3">
                <div class="card">
                    <div class="card-body">
                        <table id="ehr-table" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Blood Pressure</th>
                                    <th>Weight</th>
                                    <th>Blood Density Status</th>
                                    <th>Patient Examination Note</th>
                                    <th>Create Donation Record</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listdata as $index=>$data)
                                <tr>
                                    <td>{{$data->date}}</td>
                                    <td>{{$data->blood_pressure}}</td>
                                    <td>{{$data->weight}}</td>
                                    <td>{{$data->blood_density_status}}</td>
                                    <td>{{$data->patient_examination_note}}</td>
                                    <td>
                                        <a href="{{route('donationrecord.create', ["donor_id"=>$data->donor_id, "ehr_id"=>$data->ehr_id, "date"=>$data->date, "system_admin_id"=>$data->system_admin_id])}}" class="btn btn-success btn-sm fw-bold">Create</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#ehr-table')
                .addClass('nowrap')
                .dataTable({
                    responsive: true,
                    columnDefs: [{
                        targets: [-1, -3],
                        className: 'dt-body-right'
                    }]
                });
        });
    </script>
@endpush
