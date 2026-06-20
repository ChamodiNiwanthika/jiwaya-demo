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
                        <h3 class="fw-bold mb-0">Donation Record Details</h3>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row mb-3">
                <div class="card">
                    <div class="card-body">
                        <table id="record-table" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>EHR Record</th>
                                    <th>Camp Name</th>
                                    @if(auth()->user()->user_role_id == 1)
                                    <th>Feedback</th>
                                    @endif
                                    @if(auth()->user()->user_role_id == 1 || auth()->user()->user_role_id == 4)
                                    <th>Donation certificate</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listdata as $index=>$data)
                                <tr>
                                    <td>{{$data->date}}</td>
                                    <td>{{$data->time}}</td>
                                    <td>
                                        <a class="link-primary" href="{{route('donationrecord.show', ["ehr_id"=>$data->ehr_id])}}" >EHR Record</a>
                                    </td>
                                    <td>
                                        @if($data->camp_id == 0)
                                            <span>-</span>
                                        @else
                                            {{$data->camp_name}}
                                        @endif
                                    </td>
                                    @if(auth()->user()->user_role_id == 1)
                                    <td><a class="link-primary" href="{{route('feedback.create', ["donor_id"=>auth()->user()->id, "date"=>$data->date])}}">Feedback</a></td>
                                    @endif

                                    @if(auth()->user()->user_role_id == 1 || auth()->user()->user_role_id == 4)
                                    <td>
                                        <a class="link-primary" href="{{route('donationrecord.certificate_show', ["donation_record_id"=>$data->donation_record_id])}}" >Donation Certificate</a>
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
            $('#record-table')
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
