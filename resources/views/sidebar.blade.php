<!-- Sidebar -->
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link{{ Request::routeIs('#') ? ' active' : '' }}" href="{{ route('home') }}">
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link{{ Request::routeIs('course') ? ' active' : '' }}" href="{{ route('course') }}">
                    Add Course / department
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link{{ Request::is('add-event*') ? ' active' : '' }}" href="{{ route('event') }}">
                    Add Event 
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link{{ Request::is('list-student*') ? ' active' : '' }}" href="#">
                    List of Student
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link{{ Request::is('fines*') ? ' active' : '' }}" href="#">
                    Fines
                </a>
            </li>
        </ul>
    </div>
</nav>