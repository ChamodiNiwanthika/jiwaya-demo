<!-- Menu: main ul -->
@if (auth()->user()->is_active == 1)
<ul class="menu-list flex-grow-1 mt-3">
    <li class="collapsed">
        <a class="m-link {{ Request::routeIs('bloodcamp') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-outstock" href="#">
        <i class="icofont-bars fs-5"></i><span>Blood Stock Details</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
        <!-- Menu: Sub menu ul -->
        <ul class="sub-menu collapse" id="menu-outstock">
            <li>
                <a class="m-link {{ Request::routeIs('bloodstock.*') ? 'active' : '' }}" href="{{route('bloodstock.index')}}">
                <span>Blood Stock Details</span></a>
            </li>
            <li>
                <a class="m-link {{ Request::routeIs('bloodoutstock.*') ? 'active' : '' }}" href="{{route('bloodoutstock.create')}}">
                <span>Update Stock</span></a>
            </li>
        </ul>
    </li>

    <li class="collapsed">
        <a class="m-link {{ Request::routeIs('bloodcamp') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-bloodcamp" href="#">
        <i class="icofont-icu fs-5"></i><span>Request Blood Camp Details</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
        <!-- Menu: Sub menu ul -->
        <ul class="sub-menu collapse" id="menu-bloodcamp">
            <li>
                <a class="m-link {{ Request::routeIs('bloodcamp.bnkcreate') ? 'active' : '' }}" href="{{route('bloodcamp.bnkcreate')}}">
                <span>Request Blood Camp</span></a>
            </li>
            <li>
                <a class="m-link {{ Request::routeIs('bloodcamp.bnkindex') ? 'active' : '' }}" href="{{route('bloodcamp.bnkindex')}}">
                <span>Request Camp Details</span></a>
            </li>
        </ul>
    </li>

    <li class="collapsed">
        <a class="m-link {{ Request::routeIs('bloodrequest') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-blood" href="#">
        <i class="icofont-color-picker fs-5"></i><span>Blood Request</span><span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
        <!-- Menu: Sub menu ul -->
        <ul class="sub-menu collapse" id="menu-blood">
            <li>
                <a class="m-link {{ Request::routeIs('bloodrequest.create') ? 'active' : '' }}" href="{{ route('bloodrequest.create')}}">
                <span>Blood Request</span></a>
            </li>
            <li>
                <a class="m-link {{ Request::routeIs('bloodrequest.index') ? 'active' : '' }}" href="{{route('bloodrequest.index')}}">
                <span>Blood Request Details</span></a>
            </li>
        </ul>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('bloodrequest') ? 'active' : '' }}" href="{{route('bloodrequest.assign_index')}}">
        <i class="icofont-license fs-5"></i><span>Assigned Blood Requests</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('appointment.*') ? 'active' : '' }}" href="{{route('appointment.assign_index')}}">
        <i class="icofont-clip-board fs-5"></i><span>Assigned Appointment Requests</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('bloodcamp') ? 'active' : '' }}" href="{{route('bloodcamp.assign_index')}}">
        <i class="icofont-first-aid fs-5"></i><span><span>Assigned Blood Camp Requests</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.edit', ["system_admin_id"=>auth()->user()->id])}}">
        <i class="icofont-edit fs-5"></i><span>Update Proflie</span></a>
    </li>

</ul>
@endif
