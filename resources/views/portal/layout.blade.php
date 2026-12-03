<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>UCC IT Portal</title><link rel="stylesheet" href="{{ asset('portal.css') }}?v=2">@PwaHead</head><body class="{{ request()->is('admin','admin/*') ? 'admin-layout' : '' }}">@if(request()->is('admin','admin/*'))<aside class="app-sidebar" id="admin-menu"><a class="portal-brand" href="/"><span class="portal-mark">IT</span><span>IT Department<small>UCC · Administration</small></span></a><p class="menu-caption">MANAGE PORTAL</p><nav class="sidebar-links"><a href="/admin"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>Dashboard</a><a href="/admin/courses"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h6a3 3 0 0 1 3 3v14a4 4 0 0 0-4-2H4zM13 7a3 3 0 0 1 3-3h5v15h-5a4 4 0 0 0-3 2"/></svg>Courses</a><a href="/admin/staff"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M17 5a3 3 0 0 1 0 6M18 15a5 5 0 0 1 3 5"/></svg>Staff members</a><a href="/admin/messages"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg>Contact messages</a></nav><div class="sidebar-bottom"><a href="/">View public website</a><p>Signed in as<br><strong>{{ auth()->user()->name }}</strong></p><form method="POST" action="{{ route('logout') }}">@csrf<button>Sign out</button></form></div></aside><header class="app-topbar"><div class="app-heading"><button type="button" class="nav-icon admin-menu-toggle" aria-label="Open admin navigation" aria-controls="admin-menu" aria-expanded="false"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>Administration</div><a href="/courses">Browse course catalogue</a></header><button type="button" class="menu-shade" aria-label="Close admin navigation"></button>@else<div class="university-strip"><div class="container">University of the Commonwealth Caribbean <span>Department of Information Technology</span></div></div><header class="portal-header"><div class="container portal-header-inner"><a class="portal-brand" href="/"><span class="portal-mark">IT</span><span>IT Department<small>Learn. Connect. Build.</small></span></a><button type="button" class="nav-icon public-menu-toggle" aria-controls="public-menu" aria-label="Open site navigation" aria-expanded="false"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><nav class="portal-menu" id="public-menu" aria-label="Main navigation"><a class="portal-menu-link" href="/">Home</a><details class="portal-dropdown"><summary>Explore <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 10 4 4 4-4"/></svg></summary><div class="portal-dropdown-panel"><span class="menu-caption">OUR DEPARTMENT</span><a href="/courses"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h6a3 3 0 0 1 3 3v14a4 4 0 0 0-4-2H4zM13 7a3 3 0 0 1 3-3h5v15h-5a4 4 0 0 0-3 2"/></svg><span><strong>Course catalogue</strong><small>Search courses by code or name</small></span></a><a href="/staff"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M17 5a3 3 0 0 1 0 6M18 15a5 5 0 0 1 3 5"/></svg><span><strong>Faculty & staff</strong><small>Find departmental contacts</small></span></a></div></details><details class="portal-dropdown"><summary>Student services <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 10 4 4 4-4"/></svg></summary><div class="portal-dropdown-panel"><span class="menu-caption">INFORMATION & SUPPORT</span><a href="/admissions"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg><span><strong>Admissions</strong><small>Entry requirements and applications</small></span></a><a href="/contact"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg><span><strong>Contact the HOD</strong><small>Send a question to the department</small></span></a><a href="/social"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M17 5a3 3 0 0 1 0 6M18 15a5 5 0 0 1 3 5"/></svg><span><strong>Social media</strong><small>Stay connected with UCC</small></span></a></div></details></nav><div class="portal-header-actions"><a class="nav-search-link" href="/courses#course-search"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="10" r="6"/><path d="m15 15 5 5"/></svg><span>Find a course</span></a><a class="portal-admin-link" href="{{ auth()->check() ? url('/admin') : route('login') }}">{{ auth()->check() ? 'Dashboard' : 'Admin sign in' }} <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg></a></div></div></header>@endif<main id="content">@if(session('status'))<div class="container notice">{{ session('status') }}</div>@endif @if($errors->any())<div class="container error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif @if(request()->is('/')) @yield('content') @else <div class="container">@yield('content')</div> @endif</main><footer class="site-footer"><div class="container"><p>&copy; {{ date('Y') }} IT Department Portal. All Rights Reserved.</p><p>University of the Commonwealth Caribbean</p></div></footer><a class="fab" aria-label="Email the HOD" href="mailto:Iseymour@ucconline.ucc.edu.jm">✉</a><script src="{{ asset('portal-navigation.js') }}" defer></script>
<style>
    .delete-modal {
        width: 90%;
        max-width: 420px;
        border: none;
        border-radius: 18px;
        padding: 30px;
        background: white;
        color: #173e36;
        text-align: center;
        box-shadow: 0 20px 60px #0003;
    }

    .delete-modal::backdrop {
        background: rgba(0, 0, 0, 0.55);
        backdrop-filter: blur(4px);
    }

    .delete-icon {
        background: #fee2e2;
        color: #b91c1c;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        margin: 0 auto 15px;
        font-size: 30px;
    }

    .delete-modal p {
        color: #66756f;
        line-height: 1.6;
    }

    .modal-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
    }

    .modal-actions button {
        flex: 1;
        padding: 12px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
    }

    .modal-cancel {
        background: #f5f5ee;
        color: #173e36;
        border: 1px solid #173e36;
    }

    .modal-delete {
        background: #b91c1c;
        color: white;
        border: none;
    }
</style>

<!-- Custom delete confirmation popup -->
<dialog id="deleteModal" class="delete-modal"
        aria-labelledby="deleteTitle">

    <div class="delete-icon" aria-hidden="true">!</div>

    <h2 id="deleteTitle">Confirm Deletion</h2>

    <p id="deleteMessage">
        Are you sure you want to delete this record?
        This action cannot be undone.
    </p>

    <div class="modal-actions">

        <button type="button" class="modal-cancel"
                onclick="closeDeleteModal()" autofocus>
            Cancel
        </button>

        <button type="button" class="modal-delete"
                onclick="confirmDelete()">
            Yes, Delete
        </button>

    </div>
</dialog>

<script>
    let selectedDeleteForm = null;

    // Open the custom confirmation popup
    function openDeleteModal(form, message) {
        selectedDeleteForm = form;

        document.getElementById('deleteMessage').textContent =
            message + ' This action cannot be undone.';

        document.getElementById('deleteModal').showModal();

        return false;
    }

    // Cancel the deletion
    function closeDeleteModal() {
        selectedDeleteForm = null;
        document.getElementById('deleteModal').close();
    }

    // Delete the selected record after confirmation
    function confirmDelete() {
        if (selectedDeleteForm) {
            const form = selectedDeleteForm;
            closeDeleteModal();
            HTMLFormElement.prototype.submit.call(form);
        }
    }

    // Clear the selected form when the popup closes
    document.getElementById('deleteModal')
        .addEventListener('close', function () {
            selectedDeleteForm = null;
        });
</script>
@RegisterServiceWorkerScript</body></html>