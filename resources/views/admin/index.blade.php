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
                        <h3 class="fw-bold mb-0">Admin Details</h3>
                        @if(auth()->user()->user_role_id == 4)
                        <a href="{{ route('admin.create') }}" class="btn btn-info icofont-ui-add btn-lg fw-bold"> New Admin</a>
                        @endif
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row mb-3">
                <div class="card">
                    <div class="card-body">
                        <table id="admin-table" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>User Role</th>
                                    <th>Email</th>
                                    <th>Contact Number</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listdata as $index=>$data)
                                <tr>
                                    <td>{{$data->name}}</td>
                                    <td>{{$data->user_role}}</td>
                                    <td>{{$data->email}}</td>
                                    <td>{{$data->contact_number}}</td>
                                    <td>
                                        @if($data->is_active == 1)
                                            <a href="{{ route('admin.update_status', ["admin_id"=>$data->id, "status"=>2]) }}" class="btn btn-danger btn-sm fw-bold">Deactivate</a>
                                        @elseif($data->is_active == 2)
                                            <a href="{{ route('admin.update_status', ["admin_id"=>$data->id, "status"=>1]) }}" class="btn btn-danger btn-sm fw-bold">Activate</a>
                                        @endif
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
            $('#admin-table')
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
