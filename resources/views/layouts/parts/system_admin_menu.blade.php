<!-- Menu: main ul -->
@if (auth()->user()->is_active == 1)
<ul class="menu-list flex-grow-1 mt-3">
    <li>
        <a class="m-link {{ Request::routeIs('dashboard.*') ? 'active' : '' }}" href="{{ route('dashboard.index')}}">
        <i class="icofont-home fs-5"></i><span>Dashboard</span></a>
    </li>

    <li class="collapsed">
        <a class="m-link {{ Request::routeIs('admin.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-Admin" href="#">
        <i class="icofont-live-support fs-5"></i> <span>Admin Details</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
        <!-- Menu: Sub menu ul -->
        <ul class="sub-menu collapse" id="menu-Admin">
            <li>
                <a class="m-link {{ Request::routeIs('admin.index') ? 'active' : '' }}" href="{{route('admin.index')}}">
                <span>Active Admins</span></a>
            </li>
            <li>
                <a class="m-link {{ Request::routeIs('admin.inactive') ? 'active' : '' }}" href="{{route('admin.inactive')}}">
                <span>Inactive Admins</span></a>
            </li>
        </ul>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('hospital.*') ? 'active' : '' }}" href="{{route('hospital.index')}}">
        <i class="icofont-medical-sign fs-5"></i><span>Hospital Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('bloodbank.*') ? 'active' : '' }}" href="{{route('bloodbank.index')}}">
        <i class="icofont-hospital fs-5"></i><span>Blood Bank Details</span></a>
    </li>

    <li class="collapsed">
        <a class="m-link {{ Request::routeIs('donor.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-Donor" href="#">
        <i class="icofont-street-view fs-5"></i><span>Donor Details</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
        <!-- Menu: Sub menu ul -->
        <ul class="sub-menu collapse" id="menu-Donor">
            <li>
                <a class="m-link {{ Request::routeIs('donor.index') ? 'active' : '' }}" href="{{route('donor.index')}}">
                <span>Active Donors</span></a>
            </li>
            <li>
                <a class="m-link {{ Request::routeIs('donor.inactive') ? 'active' : '' }}" href="{{route('donor.inactive')}}">
                <span>Inactive Donors</span></a>
            </li>
        </ul>
    </li>


    <li class="collapsed">
        <a class="m-link {{ Request::routeIs('sponsor.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-Sponsor" href="#">
        <i class="icofont-business-man fs-5"></i><span>Sponsor Details</span><span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
        <!-- Menu: Sub menu ul -->
        <ul class="sub-menu collapse" id="menu-Sponsor">
            <li>
                <a class="m-link {{ Request::routeIs('sponsor.index') ? 'active' : '' }}" href="{{route('sponsor.index')}}">
                <span>Active Sponsor</span></a>
            </li>
            <li>
                <a class="m-link {{ Request::routeIs('sponsor.inactive') ? 'active' : '' }}" href="{{route('sponsor.inactive')}}">
                <span>Inactive Sponsors</span></a>
            </li>
        </ul>
    </li>

    <li class="collapsed">
        <a class="m-link {{ Request::routeIs('advertisement.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-Advertisement" href="#">
        <i class="icofont-file-tiff fs-5"></i><span>Advertisement Details</span><span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
        <!-- Menu: Sub menu ul -->
        <ul class="sub-menu collapse" id="menu-Advertisement">
            <li>
                <a class="m-link {{ Request::routeIs('advertisement.index') ? 'active' : '' }}" href="{{route('advertisement.index')}}">
                <span>Active Ads</span></a>
            </li>
            <li>
                <a class="m-link {{ Request::routeIs('advertisement.inactive') ? 'active' : '' }}" href="{{route('advertisement.inactive')}}">
                <span>Inactive Ads</span></a>
            </li>
        </ul>
    </li>

    <li class="collapsed">
        <a class="m-link {{ Request::routeIs('bloodcamp.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-camp" href="#">
        <i class="icofont-icu fs-5"></i><span>Request Camp Details</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
        <!-- Menu: Sub menu ul -->
        <ul class="sub-menu collapse" id="menu-camp">
            <li>
                <a class="m-link {{ Request::routeIs('bloodcamp.index') ? 'active' : '' }}" href="{{route('bloodcamp.index')}}">
                <span>Request Camp from Sponsor</span></a>
            </li>
            <li>
                <a class="m-link {{ Request::routeIs('bloodcamp.bnkindex') ? 'active' : '' }}" href="{{route('bloodcamp.bnkindex')}}">
                <span>Request Blood Camp from Bank</span></a>
            </li>
        </ul>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('bloodrequest.*') ? 'active' : '' }}" href="{{route('bloodrequest.index')}}">
        <i class="icofont-color-picker fs-5"></i><span>Blood Request Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('appointment.*') ? 'active' : '' }}" href="{{route('appointment.index')}}">
        <i class="icofont-clip-board fs-5"></i><span>Appointment Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('bloodstock.*') ? 'active' : '' }}" href="{{route('bloodstock.index')}}">
        <i class="icofont-bars fs-5"></i><span>Blood Stock Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('donationrecord.*') ? 'active' : '' }}" href="{{route('donationrecord.index')}}">
        <i class="icofont-license fs-5"></i><span>Donation Record Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('feedback.*') ? 'active' : '' }}" href="{{route('feedback.index')}}">
        <i class="icofont-card fs-5"></i><span>Feedback Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('report.*') ? 'active' : '' }}" href="{{ route('report.index')}}">
        <i class="icofont-list fs-5"></i><span>Report</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.edit', ["system_admin_id"=>auth()->user()->id])}}">
        <i class="icofont-edit fs-5"></i><span>Update Profile</span></a>
    </li>
</ul>
@endif
