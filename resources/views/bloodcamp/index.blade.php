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
                        <h3 class="fw-bold mb-0">Blood Camp Details</h3>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row mb-3">
                <div class="card">
                    <div class="card-body">
                        <table id="camp-table" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Camp Name</th>
                                    <th>Address</th>
                                    <th>District</th>
                                    <th>Province</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Status</th>
                                    @if(auth()->user()->user_role_id == 4)
                                        <th>Assign Blood Bank</th>
                                        <th>Assign</th>
                                    @endif
                                    @if(auth()->user()->user_role_id == 3)
                                    <th>Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listdata as $index=>$data)
                                <tr>
                                    <td>{{$data->date}}</td>
                                    <td>{{$data->camp_name}}</td>
                                    <td>{{$data->address}}</td>
                                    <td>{{$data->district}}</td>
                                    <td>{{$data->province}}</td>
                                    <td>{{$data->start_time}}</td>
                                    <td>{{$data->end_time}}</td>
                                    <td>
                                        @if($data->status == 0)
                                            <span class="badge bg-primary">Pending</span>
                                        @elseif($data->status == 1)
                                            <span class="badge bg-warning">In Progress</span>
                                        @elseif($data->status == 2)
                                            <span class="badge bg-info">Accepted</span>
                                        @elseif($data->status == 4)
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    @if(auth()->user()->user_role_id == 4)
                                        <td>
                                            @if($data->assign_bloodbank == null)
                                                <span class="badge bg-warning ">Not Assign</span>
                                            @else
                                                {{$data->assign_bloodbank}}
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->status == 0 || $data->status == 4)
                                                <a href="{{route('bloodcamp.show', ["camp_id"=>$data->camp_id])}}" class="btn btn-danger btn-sm fw-bold">Assign</a>
                                            @else
                                                <span class="badge bg-warning ">Assign Success</span>
                                            @endif
                                        </td>
                                    @endif
                                    @if(auth()->user()->user_role_id == 3)
                                    <td>
                                        @if($data->status == 1)
                                            <a href="{{ route('bloodcamp.update_status', ["camp_id"=>$data->camp_id, "status"=>4]) }}" class="btn btn-danger btn-sm fw-bold">Rejected</a>
                                            <a href="{{ route('bloodcamp.update_status', ["camp_id"=>$data->camp_id, "status"=>2]) }}" class="btn btn-info btn-sm fw-bold">Accepted</a>
                                            @elseif($data->status == 2)
                                            <a href="{{ route('bloodcamp.update_status', ["camp_id"=>$data->camp_id, "status"=>1]) }}" class="btn btn-primary btn-sm fw-bold">Pending</a>
                                            @elseif($data->status == 4)
                                            <a href="{{ route('bloodcamp.update_status', ["camp_id"=>$data->camp_id, "status"=>1]) }}" class="btn btn-primary btn-sm fw-bold">Pending</a>
                                        @endif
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
            $('#camp-table')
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
