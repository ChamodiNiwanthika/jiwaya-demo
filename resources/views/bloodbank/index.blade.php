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
                        <h3 class="fw-bold mb-0">Blood Bank Details</h3>
                        @if(auth()->user()->user_role_id == 4)
                        <a href="{{ route('bloodbank.create') }}" class="btn btn-info icofont-ui-add btn-lg fw-bold"> New Blood Bank</a>
                        @endif
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row mb-3">
                <div class="card">
                    <div class="card-body">
                        <table id="sponsor-table" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Bank Name</th>
                                    <th>Email</th>
                                    <th>Contact Number</th>
                                    <th>Address</th>
                                    <th>Hospital Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listdata as $index=>$data)
                                <tr>
                                    <td>{{$data->bank_name}}</td>
                                    <td>{{$data->email}}</td>
                                    <td>{{$data->contact_number}}</td>
                                    <td>{{$data->address}}</td>
                                    <td>{{$data->hospital_name}}</td>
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
            $('#sponsor-table')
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
