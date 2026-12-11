<!-- navbar -->
<nav class="navbar navbar-expand-lg bg-danger" data-bs-theme="dark">
    <div class="container-fluid">
          <!-- logo -->
          <a class="navbar-brand" href="#">
              <img src="/ninjago/logo.svg" alt="ninjago logo" style="filter: brightness(0) invert(1);">
              <b>MyBlog</b>
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
          </button>

          <!-- 4 navlinks -->
          <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
              <ul class="navbar-nav">
                <li class="nav-item">
                      <a class="nav-link {{ request()->routeIs('users.show') ? 'active fw-bold ' : 'text-white-50'}}" aria-current="page" 
                        href="{{route('users.show')}}">Users</a>
                </li>
                <li class="nav-item">
                      <a class="nav-link {{ request()->routeIs('newblog.show') ? 'active fw-bold ' : 'text-white-50'}}" aria-current="page" 
                        href="{{route('newblog.show')}}">New Blog</a>
                </li>
                <li class="nav-item">
                      <a class="nav-link {{ request()->routeIs('blogs.show') ? 'active fw-bold ' : 'text-white-50'}}" aria-current="page" 
                        href="{{route('blogs.show')}}">Blogs</a>
                </li>
                <li class="nav-item">
                      <a class="nav-link {{ request()->routeIs('trash.show') ? 'active fw-bold ' : 'text-white-50'}}" aria-current="page" 
                        href="{{route('trash.show')}}">Trash</a>
                </li>
              </ul>
          </div>
    </div>
</nav>