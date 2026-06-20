@extends('layouts.default')

@section('content')
    <div class="body d-flex py-3">
        <div class="container-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="fw-bold mb-0">Advertisement Details</h3>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row mb-3">
                <div class="card">
                    <div class="card-body">
                        @foreach($listdata as $index=>$data)
                            <div class="row mb-3">
                              <div class="col-lg-12">
                                <a target="blank" href="{{ URL::asset('storage/'.$data->image) }}"><img width="60%" class="shadow-1-strong rounded" src="{{ URL::asset('storage/'.$data->image) }}"></a>
                            </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

