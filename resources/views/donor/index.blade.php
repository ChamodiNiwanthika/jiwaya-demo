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
                        <h3 class="fw-bold mb-0">Donor Details</h3>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row mb-3">
                <div class="card">
                    <div class="card-body">
                        <table id="donor-table" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>NIC Number</th>
                                    <th>Name</th>
                                    @if(auth()->user()->user_role_id == 4)
                                    <th>Email</th>
                                    @endif
                                    <th>Gender</th>
                                    <th>Blood Group</th>
                                    @if(auth()->user()->user_role_id == 4)
                                        <th>Contact Number</th>
                                        <th>Address</th>
                                        <th>Date of Birth</th>
                                        <th>Province</th>
                                        <th>District</th>
                                        <th>Action</th>
                                    @endif
                                    @if(auth()->user()->user_role_id == 5)
                                        <th>Create EHR</th>
                                        <th>Edit Donor Details</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listdata as $index=>$data)
                                <tr>
                                    <td>{{$data->nic}}</td>
                                    <td>{{$data->name}}</td>
                                    @if(auth()->user()->user_role_id == 4)
                                        <td>{{$data->email}}</td>
                                    @endif
                                    <td>{{$data->gender}}</td>
                                    <td>{{$data->blood_group}}</td>
                                    @if(auth()->user()->user_role_id == 4)
                                        <td>{{$data->contact_number}}</td>
                                        <td>{{$data->address}}</td>
                                        <td>{{$data->date_of_birth}}</td>
                                        <td>{{$data->province}}</td>
                                        <td>{{$data->district}}</td>
                                        </td>
                                        <td>
                                            @if($data->is_active == 1)
                                                <a href="{{ route('donor.update_status', ["donor_id"=>$data->id, "status"=>2]) }}" class="btn btn-danger btn-sm fw-bold">Deactivate</a>
                                            @elseif($data->is_active == 0 || $data->is_active == 2)
                                                <a href="{{ route('donor.update_status', ["donor_id"=>$data->id, "status"=>1]) }}" class="btn btn-danger btn-sm fw-bold">Activate</a>
                                            @endif
                                        </td>
                                    @endif
                                    @if(auth()->user()->user_role_id == 5)
                                    <td>
                                        <a href="{{route('ehr.create', ["donor_id"=>$data->id])}}" class="btn btn-success btn-sm fw-bold">Create</a>
                                    </td>
                                    <td>
                                        <a href="{{route('donor.editgroup', ["donor_id"=>$data->id])}}" class="btn btn-success btn-sm fw-bold">edit</a>
                                    </td>
                                    @endif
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
            $('#donor-table')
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
