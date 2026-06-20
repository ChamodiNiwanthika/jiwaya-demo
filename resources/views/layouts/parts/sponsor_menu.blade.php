<!-- Menu: main ul -->
@if (auth()->user()->is_active == 1)
<ul class="menu-list flex-grow-1 mt-3">
    <li>
        <a class="m-link {{ Request::routeIs('bloodcamp.create') ? 'active' : '' }}" href="{{route('bloodcamp.create', ["sponsor_id"=>auth()->user()->id])}}">
        <i class="icofont-first-aid fs-5"></i><span>Request Blood Camp</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('bloodcamp.index') ? 'active' : '' }}" href="{{route('bloodcamp.index')}}">
            <i class="icofont-attachment fs-5"></i><span>Request Camp Details</span></a>
    </li>

    <li>
        <a class="m-link {{ Request::routeIs('sponsor.*') ? 'active' : '' }}" href="{{ route('sponsor.edit', ["sponsor_id"=>auth()->user()->id])}}">
        <i class="icofont-edit fs-5"></i><span>Update Proflie</span></a>
    </li>

</ul>
@endif
