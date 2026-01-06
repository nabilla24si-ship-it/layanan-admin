<!-- Volt CSS -->
    <link type="text/css" href="{{ asset('assets-admin/css/volt.css') }}" rel="stylesheet">

    <style>
/* Custom sidebar width */
.sidebar {
    width: 250px;
}

/* Content adjustment */
.content {
    margin-left: 250px;
    width: calc(100% - 250px);
}

/* Mobile responsive */
@media (max-width: 991.98px) {
    .sidebar {
        width: 100%;
        position: fixed;
        z-index: 1050;
    }
    .content {
        margin-left: 0;
        width: 100%;
    }
}

/* Animation for sidebar collapse */
.sidebar.collapse:not(.show) {
    display: none;
}

.sidebar.collapsing {
    position: fixed;
    height: 100vh !important;
    transition: none;
}

/* Smooth transition for main content */
.content {
    transition: margin-left 0.3s ease;
}

/* Active menu highlight */
.nav-item.active > .nav-link {
    background-color: rgba(66, 153, 225, 0.1);
    border-left: 3px solid #4299e1;
}

/* Submenu active */
.multi-level .nav-item.active > .nav-link {
    background-color: rgba(66, 153, 225, 0.15);
    color: #4299e1;
}

/* Card styles matching dashboard */
.card {
    border: 0;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

/* Table styles matching dashboard */
.table th {
    font-weight: 600;
    color: #6c757d;
    background-color: #f8f9fa;
}

/* Badge styles */
.badge {
    font-weight: 500;
}
</style>