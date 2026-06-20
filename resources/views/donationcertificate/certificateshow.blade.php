@extends('layouts.default')
@push('styles')
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.esm.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.js"></script>
@endpush
@section('content')
<div class="row g-3">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="card teacher-card  mb-3" id="photo">
            <div class="card-body d-flex teacher-fulldeatil">
                <div class="teacher-info border-start ps-xl-12 ps-md-4 ps-sm-4 ps-4 w-100">
                    <img src="{{asset('assets/images/donation.png')}}" alt="login-img" width="800" hight="500">
                    <hr>
                    <div class="row g-2 pt-4">
                        <div class="col-xl-12">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b><h5>We hereby express our sincere gratitude to</h5></b></span>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b>{{$certificate_rec->name}}</b></span>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="d-flex align-items-center">
                                <span class="ms-2"><b><h5>in appreciation of your donation to help the patient</h5></b></span>
                            </div>
                        </div>
                        <div class="row g-2 pt-4">
                            <div class="col-xl-8">
                                <div class="d-flex align-items-center">
                                    <span class="ms-2"><b>Date</b> - {{$certificate_rec->date}}</span>
                                </div>
                            </div>
                            <div class="col-xl-2">
                                <img src="{{asset('assets/images/certificate.jpg')}}" alt="login-img" width="100" hight="70">
                            </div>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="d-flex float-end align-items-right">
                <button id="download" class="btn btn-success btn-lg fw-bold">Download Certificate</button>
            </div>
            <div class="input-group flex-nowrap input-group-lg">
                <a href="{{url()->previous()}}" class="btn btn-dark btn-lg icofont-arrow-left fw-bold"> Back</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push("scripts")
<script type="text/javascript">

   jQuery(document).ready(function(){
       jQuery("#download").click(function(){
		   screenshot();
	   });
   });

   function screenshot(){
	   html2canvas(document.getElementById("photo")).then(function(canvas){
          downloadImage(canvas.toDataURL(),"DonationCertificate.png");
	   });
   }

   function downloadImage(uri, filename){
	 var link = document.createElement('a');
	 if(typeof link.download !== 'string'){
        window.open(uri);
	 }
	 else{
		 link.href = uri;
		 link.download = filename;
		 accountForFirefox(clickLink, link);
	 }
   }

   function clickLink(link){
	   link.click();
   }

   function accountForFirefox(click){
	   var link = arguments[1];
	   document.body.appendChild(link);
	   click(link);
	   document.body.removeChild(link);
   }
</script>
@endpush
