<div class="d-flex flex-column flex-shrink-0 p-3 w-100 shadow h-100 bg-light text-nowrap sidebar">
    <div class="d-flex gap-2 align-items-center">
        <span class="flex-grow-1 fs-5 text-decoration-none">
            <a class="text-decoration-none text-dark" href="{{ route('web.home') }}">BLOGS.PH</a>
            <span class="badge text-bg-primary align-middle">User Portal</span>
        </span>
        <button
            class="d-flex d-md-none text-muted border-0 rounded justify-content-center align-items-center bg-dark-subtle sidebar-toggle">
            <i class="bi bi-arrow-bar-left"></i>
        </button>
    </div>

    <hr>

    <small class="ps-3 mb-1 fw-medium text-primary" title="An overview of the User Portal">OVERVIEW</small>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('portal.dashboard.index') }}" title="See your account overview and shortcuts"
                class="nav-link text-dark rounded {{ $title_page === 'Dashboard' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Dashboard' ? 'page' : 'false' }}">
                <i class="bi bi-house"></i>
                Dashboard
            </a>
        </li>
    </ul>

    <hr>

    <small class="ps-3 mb-1 fw-medium text-primary" title="Stories you write for the public website">CONTENT</small>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('portal.articles.index') }}" title="Write and manage your articles"
                class="nav-link text-dark rounded {{ $title_page === 'My Articles' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'My Articles' ? 'page' : 'false' }}">
                <i class="bi bi-journal-text"></i>
                My Articles
            </a>
        </li>
    </ul>

    <hr>

    <small class="ps-3 mb-1 fw-medium text-primary">ACCOUNT</small>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('portal.profile.index') }}" title="Manage your name, photo, email, and password"
                class="nav-link text-dark rounded {{ $title_page === 'Profile' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Profile' ? 'page' : 'false' }}">
                <i class="bi bi-person-square"></i>
                Profile
            </a>
        </li>
    </ul>
</div>
