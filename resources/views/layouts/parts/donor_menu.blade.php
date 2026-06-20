<!-- Menu: main ul -->
@if (auth()->user()->is_active == 1)
<ul class="menu-list flex-grow-1 mt-3">
    <li>
        <a class="m-link {{ Request::routeIs('advertisement.show_index') ? 'active' : '' }}" href="{{route('advertisement.show_index')}}">
        <i class="icofont-file-tiff fs-5"></i><span>Advertisement</span></a>
    </li>
    <li>
        <a class="m-link {{ Request::routeIs('appointment.create') ? 'active' : '' }}" href="{{route('appointment.create', ["donor_id"=>auth()->user()->id])}}">
        <i class="icofont-prescription fs-5"></i><span>Appointment</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('appointment.index') ? 'active' : '' }}" href="{{route('appointment.index')}}">
        <i class="icofont-card fs-5"></i><span>Appointment Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('donationrecord.*') ? 'active' : '' }}" href="{{route('donationrecord.donor_index')}}">
        <i class="icofont-license fs-5"></i><span>Donation Record Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('donor.*') ? 'active' : '' }}" href="{{ route('donor.edit', ["donor_id"=>auth()->user()->id])}}">
        <i class="icofont-edit fs-5"></i><span>Update Proflie</span></a>
    </li>

</ul>
@endif
