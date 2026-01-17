<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="/home">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>
      @if (Auth::user()->hasRole('User')) 
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav" href="/pengajuan-cuti/create">
          <i class="bi bi-journal-text"></i><span>Pelaporan Cuti</span>
        </a>
      </li>
      <li class="nav-item">
            <a class="nav-link collapsed" href="/contact">
              <i class="bi bi-envelope"></i>
              <span>Contact</span>
            </a>
      </li><!-- End Contact Page Nav -->
      @endif

      @if (Auth::user()->hasRole('Admin')) 
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav" href="{{ route('data-cutii.index') }}">
          <i class="bi bi-journal-text"></i><span>Data Cuti</span>
        </a>
      </li>
      @endif

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('logout') }}"
        onclick="event.preventDefault();
                          document.getElementById('logout-form').submit();">
          <i class="bi bi-box-arrow-right"></i>
          <span>Log Out</span>
        </a>

      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
          @csrf
      </form>
      </li><!-- End Login Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->