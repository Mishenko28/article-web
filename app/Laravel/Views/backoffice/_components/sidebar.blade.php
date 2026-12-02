<div class="d-flex flex-column flex-shrink-0 p-3 w-100 shadow h-100 text-nowrap text-bg-dark overflow-y-auto sidebar">
    <div class="d-flex gap-2 align-items-center">
        <span class="flex-grow-1 fs-5 text-decoration-none">
            <a class="text-decoration-none text-light" href="{{ route('web.home') }}">BLOGS.PH</a>
            <span class="badge text-bg-light align-middle">Admin Portal</span>
        </span>
        <button
            class="d-flex d-md-none text-muted border-0 rounded justify-content-center align-items-center sidebar-toggle">
            <i class="bi bi-arrow-bar-left"></i>
        </button>
    </div>

    <hr>

    <small class="ps-3 mb-1 fw-medium text-primary" title="An overview of the Admin Portal">OVERVIEW</small>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('backoffice.dashboard.index') }}" title="See a quick start guide and account shortcuts"
                class="nav-link text-light rounded {{ $title_page === 'Dashboard' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Dashboard' ? 'page' : 'false' }}">
                <i class="bi bi-house"></i>
                Dashboard
            </a>
        </li>
    </ul>

    <hr>

    <small class="ps-3 mb-1 fw-medium text-primary" title="These pages appear on the public website">
        WEBSITE CONTENT
    </small>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('backoffice.cms.home.index') }}" title="Edit the Home page of the public website"
                class="nav-link text-light rounded {{ $title_page === 'Home' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Home' ? 'page' : 'false' }}">
                <i class="bi bi-house"></i>
                Home
            </a>
        </li>
        <li>
            <a href="{{ route('backoffice.cms.about.index') }}" title="Edit the About page of the public website"
                class="nav-link text-light rounded {{ $title_page === 'About' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'About' ? 'page' : 'false' }}">
                <i class="bi bi-file-earmark-person"></i>
                About
            </a>
        </li>
        <li>
            <a href="{{ route('backoffice.cms.contact.index') }}" title="Edit the Contact page of the public website"
                class="nav-link text-light rounded {{ $title_page === 'Contact' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Contact' ? 'page' : 'false' }}">
                <i class="bi bi-telephone"></i>
                Contact
            </a>
        </li>
        <li>
            <a href="{{ route('backoffice.cms.articles.index') }}"
                title="Edit the newsletter block on the public Articles page"
                class="nav-link text-light rounded {{ $title_page === 'Articles' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Articles' ? 'page' : 'false' }}">
                <i class="bi bi-card-text"></i>
                Articles Page
            </a>
        </li>
    </ul>

    <hr>

    <small class="ps-3 mb-1 fw-medium text-primary" title="Stories written by users in the User Portal">
        CONTENT
    </small>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('backoffice.articles.index') }}"
                title="Review articles, set active/inactive, and choose the featured story"
                class="nav-link text-light rounded {{ $title_page === 'Article List' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Article List' ? 'page' : 'false' }}">
                <i class="bi bi-collection"></i>
                Article List
            </a>
        </li>
    </ul>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('backoffice.contacts.index') }}" title="Review messages"
                class="nav-link text-light rounded {{ $title_page === 'Contact Messages' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Contact Messages' ? 'page' : 'false' }}">
                <i class="bi bi-collection"></i>
                Contact Messages
            </a>
        </li>
    </ul>

    <hr>

    <small class="ps-3 mb-1 fw-medium text-primary" title="People who use the platform">ACCOUNT MANAGEMENT</small>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('backoffice.user-management.index') }}"
                title="Manage users who sign in to the User Portal"
                class="nav-link text-light rounded {{ $title_page === 'User Management' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'User Management' ? 'page' : 'false' }}">
                <i class="bi bi-people"></i>
                User Accounts
            </a>
        </li>

        <li>
            <a href="{{ route('backoffice.admin-management.index') }}"
                title="Manage admins who can sign in to the Admin Portal"
                class="nav-link text-light rounded {{ $title_page === 'Admin Management' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Admin Management' ? 'page' : 'false' }}">
                <i class="bi bi-person-gear"></i>
                Admin Accounts
            </a>
        </li>
    </ul>

    <hr>

    <small class="ps-3 mb-1 fw-medium text-primary">ACCOUNT</small>
    <ul class="flex-column nav">
        <li class="nav-item">
            <a href="{{ route('backoffice.profile.index') }}"
                title="Manage your own admin name, photo, email, and password"
                class="nav-link text-light rounded {{ $title_page === 'Profile' ? 'active' : '' }}"
                aria-current="{{ $title_page === 'Profile' ? 'page' : 'false' }}">
                <i class="bi bi-person-square"></i>
                Profile
            </a>
        </li>
    </ul>
</div>
