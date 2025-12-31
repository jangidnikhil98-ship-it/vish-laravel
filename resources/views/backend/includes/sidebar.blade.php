<div class="sidebar-wrapper" data-layout="stroke-svg">
    <div>
        <div class="logo-wrapper">
            <a href="{{route('admin.dashboard')}}"> <img class="img-fluid for-light" style="max-width:160px;" src="{{ asset('img/frontend/logo.png')}}"
                    alt=""><img class="img-fluid for-dark" src="{{ asset('img/frontend/logo.png')}}" alt=""></a>
            <div class="toggle-sidebar">
                <svg class="sidebar-toggle">
                    <use href="{{ asset('backend/svg/icon-sprite.svg#toggle-icon')}}"></use>
                </svg>
            </div>
        </div>
        <div class="logo-icon-wrapper"><a href="{{route('admin.dashboard')}}"><img class="img-fluid"
                    src="{{ asset('backend/images/logo/favicon.png')}}" alt=""></a></div>
        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn">
                        <a href="{{route('admin.dashboard')}}"><img class="img-fluid" src="{{ asset('backend/images/logo/favicon.png')}}"
                                alt=""></a>
                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                aria-hidden="true"></i></div>
                    </li>
                    <li class="sidebar-main-title">
                        <div>
                            <h6 class="lan-1">General</h6>
                        </div>
                    </li>

                    <li class="sidebar-list"><a
                            class="sidebar-link sidebar-title link-nav {{ request()->routeIs('admin.dashboard') ? 'active-menu' : '' }}"
                            href="{{route('admin.dashboard')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-home')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-home')}}"></use>
                            </svg>
                            <span>Dashboard</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/user*') ? 'active-menu' : '' }}"
                            href="{{route('admin.user.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-user')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-user')}}"></use>
                            </svg><span>Users</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/products*') ? 'active-menu' : '' }}"
                            href="{{route('admin.products.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-ecommerce')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-ecommerce')}}"></use>
                            </svg><span>Products</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/orders*') ? 'active-menu' : '' }}"
                            href="{{route('admin.orders.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-job-search')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-job-search')}}"></use>
                            </svg><span>Orders</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/transaction*') ? 'active-menu' : '' }}"
                            href="{{route('admin.transactions.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-job-search')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-job-search')}}"></use>
                            </svg><span>Transactions</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/blogs*') ? 'active-menu' : '' }}"
                            href="{{route('admin.blogs.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-editors')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-editors')}}"></use>
                            </svg><span>Blogs</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/contact-us*') ? 'active-menu' : '' }}"
                            href="{{route('admin.contactus.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-editors')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-editors')}}"></use>
                            </svg><span>inquiries</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </nav>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const currentPath = window.location.pathname;
    const sidebarItems = document.querySelectorAll('.sidebar-list');

    sidebarItems.forEach(item => {
        const submenuLinks = item.querySelectorAll('.sidebar-submenu a');

        submenuLinks.forEach(link => {
            const linkPath = new URL(link.href).pathname; // Get the pathname part of the link

            // Check if the current URL contains the base path of the link, ignoring dynamic parts like 'view/{id}'
            if (currentPath.startsWith(linkPath)) {
                item.classList.add('active-menu');
                link.classList.add('active-submenu');
                const submenu = item.querySelector('.sidebar-submenu');
                if (submenu) {
                    submenu.style.display = 'block';
                }
            }
        });
    });
});

</script>
