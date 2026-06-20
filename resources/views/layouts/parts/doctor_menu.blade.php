<!-- Menu: main ul -->
@if (auth()->user()->is_active == 1)
<ul class="menu-list flex-grow-1 mt-3">
    <li>
        <a class="m-link {{ Request::routeIs('donor.*') ? 'active' : '' }}" href="{{route('donor.index')}}">
        <i class="icofont-pen-alt-4 fs-5"></i><span>Create Electronic Health Record</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('ehr.*') ? 'active' : '' }}" href="{{route('ehr.index')}}">
        <i class="icofont-heartbeat fs-5"></i><span>Electronic Health Record Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('donationrecord.*') ? 'active' : '' }}" href="{{route('donationrecord.index')}}">
        <i class="icofont-license fs-5"></i><span>Donation Record Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.edit', ["system_admin_id"=>auth()->user()->id])}}">
        <i class="icofont-edit fs-5"></i><span>Update Proflie</span></a>
    </li>
</ul>
@endif
