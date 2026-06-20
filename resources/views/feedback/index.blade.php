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
                        <h3 class="fw-bold mb-0">Feedback Details</h3>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row mb-3">
                <div class="card">
                    <div class="card-body">
                        <table id="feedback-table" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Donation Date</th>
                                    <th>Donor NIC</th>
                                    <th>System Service</th>
                                    <th>Attentiveness</th>
                                    <th>Service During Donation</th>
                                    <th>Service After Donation</th>
                                    <th>comments</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listdata as $index=>$data)
                                <tr>
                                    <td>{{$data->date}}</td>
                                    <td>{{$data->nic}}</td>
                                    <td>
                                        @if($data->system_service == 1)
                                            Poor
                                        @elseif($data->system_service == 2)
                                            Fair
                                        @elseif($data->system_service == 3)
                                            Good
                                        @elseif($data->system_service == 4)
                                            Very Good
                                        @elseif($data->system_service == 5)
                                           Excellent
                                        @endif
                                    </td>
                                    <td>
                                        @if($data->attentiveness == 1)
                                            Poor
                                        @elseif($data->attentiveness == 2)
                                            Fair
                                        @elseif($data->attentiveness == 3)
                                            Good
                                        @elseif($data->attentiveness == 4)
                                            Very Good
                                        @elseif($data->attentiveness == 5)
                                           Excellent
                                        @endif
                                    </td>
                                    <td>
                                        @if($data->service_during_donation == 1)
                                            Poor
                                        @elseif($data->service_during_donation == 2)
                                            Fair
                                        @elseif($data->service_during_donation == 3)
                                            Good
                                        @elseif($data->service_during_donation == 4)
                                            Very Good
                                        @elseif($data->service_during_donation == 5)
                                           Excellent
                                        @endif
                                    </td>
                                    <td>
                                        @if($data->service_after_donation == 1)
                                            Poor
                                        @elseif($data->service_after_donation == 2)
                                            Fair
                                        @elseif($data->service_after_donation == 3)
                                            Good
                                        @elseif($data->service_after_donation == 4)
                                            Very Good
                                        @elseif($data->service_after_donation == 5)
                                           Excellent
                                        @endif
                                    </td>
                                    <td>
                                        @if($data->comments == 0)
                                            <span>No Comments</span>
                                        @else
                                            {{$data->comments}}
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
            $('#feedback-table')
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
