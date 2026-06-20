@extends('layouts.default')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/parsleyjs/css/parsley.css') }}">
@endpush
@section('content')
<div class="row align-items-center">
    <div class="border-0 mb-4">
        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
            <h3 class="fw-bold mb-0"> New Advertisement</h3>
        </div>
    </div>
</div> <!-- Row end  -->
<div class="row align-item-center">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <form id="basic-form" method="post" action="{{ route('advertisement.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" id="title" value="{{ old("title") }}">
                                <span class="parsley-required">{{ $errors->first('title') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" id="date" value="{{ old("date") }}">
                                <span class="parsley-required">{{ $errors->first('date') }}</span>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mb-2">
                                <label class="form-label">Advertisement Image</label>
                                <input class="form-control" type="file" id="add_image" name="add_image" value="{{ old("add_image") }}">
                                <span class="parsley-required">{{ $errors->first('add_image') }}</span>
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="d-flex float-end align-items-right">

                                <button type="submit" class="btn btn-success btn-lg fw-bold">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="input-group flex-nowrap input-group-lg">
            <a href="{{url()->previous()}}" class="btn btn-dark btn-lg icofont-arrow-left fw-bold"> Back</a>
        </div>
    </div>
</div><!-- Row end  -->

@endsection

@push("scripts")
    <script src="{{ asset('assets/plugin/parsleyjs/js/parsley.js') }}"></script>
@endpush
