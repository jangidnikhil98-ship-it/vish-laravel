<div class="sidebar-wrapper" data-layout="stroke-svg">
    <div>
        <div class="logo-wrapper">
            <a href="{{route('admin.dashboard')}}"> <img class="img-fluid for-light" style="max-width:160px;" src="{{ asset('backend/images/logo/logo.svg')}}"
                    alt=""><img class="img-fluid for-dark" src="{{ asset('backend/images/logo/logo.svg')}}" alt=""></a>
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

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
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
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title {{ request()->is('admin/user*') ? 'active-menu' : '' }}" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-user')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-user')}}"></use>
                            </svg>
                            <span>Users</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                        <ul class="sidebar-submenu"
                            style="{{ request()->is('admin/user/suppliers/*', 'admin/user/buyers/*', 'admin/user/buyer-supplier/*') ? 'display: block;' : '' }}">
                            <li><a class="{{ request()->is('admin/user/suppliers/*') ? 'active-submenu' : '' }}" href="{{route('admin.suppliers-list')}}">Suppliers</a></li>
                            <li><a class="{{ request()->is('admin/user/buyers/*') ? 'active-submenu' : '' }}" href="{{route('admin.buyers-list')}}">Buyers</a></li>
                            <li><a class="{{ request()->is('admin/user/buyer-supplier/*') ? 'active-submenu' : '' }}" href="{{route('admin.buyer-supplier-list')}}">Both</a></li>
                        </ul>
                    </li>

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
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

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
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

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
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

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/subscriptions*') ? 'active-menu' : '' }}"
                            href="{{route('admin.subscriptions.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-job-search')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-job-search')}}"></use>
                            </svg><span>Subscriptions</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/faqs*') ? 'active-menu' : '' }}"
                            href="{{ route('admin.faqs.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-faq')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-faq')}}"></use>
                            </svg><span>FAQ</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>



                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/news*') ? 'active-menu' : '' }}"
                            href="{{route('admin.news.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-editors')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-editors')}}"></use>
                            </svg><span>News</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/inspiration*') ? 'active-menu' : '' }}"
                            href="{{route('admin.inspiration.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-blog')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-blog')}}"></use>
                            </svg><span>Inspirations</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/enquiry*') ? 'active-menu' : '' }}"
                            href="{{route('admin.enquiry.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-learning')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-learning')}}"></use>
                            </svg><span>Enquiry</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>


                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/demo-request*') ? 'active-menu' : '' }}"
                            href="{{route('admin.demo-request.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-internationalization')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-internationalization')}}"></use>
                            </svg><span>Demo Request</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>


                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('admin/static-pages*') ? 'active-menu' : '' }}" href="{{route('admin.static-pages.index')}}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-sample-page')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-sample-page')}}"></use>
                            </svg><span>Static pages</span>
                            <div class="according-menu"><i class="fa fa-angle-right"></i></div>
                        </a>
                    </li>



                    {{-- <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-widget')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-widget')}}"></use>
                            </svg>
                            <span class="lan-6">Widgets</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li><a href="general-widget.html">General</a></li>
                            <li> <a href="chart-widget.html">Chart</a></li>
                        </ul>
                    </li> --}}
                    {{-- <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-layout')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-layout')}}"></use>
                            </svg>
                            <span class="lan-7">Page layout</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li><a href="box-layout.html">Boxed</a></li>
                            <li><a href="layout-rtl.html">RTL</a></li>
                            <li><a href="layout-dark.html">Dark Layout</a></li>
                            <li><a href="hide-on-scroll.html">Hide Nav Scroll</a></li>
                            <li><a href="footer-light.html">Footer Light</a></li>
                            <li><a href="footer-dark.html">Footer Dark</a></li>
                            <li><a href="footer-fixed.html">Footer Fixed</a></li>
                        </ul>
                    </li> --}}
                    {{-- <li class="sidebar-main-title">
                        <div>
                            <h6 class="lan-8">Applications</h6>
                        </div>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"> </i>
                        <a class="sidebar-link sidebar-title" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-project')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-project')}}"></use>
                            </svg>
                            <span>Project </span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li><a href="projects.html">Project List</a></li>
                            <li><a href="projectcreate.html">Create new</a></li>
                        </ul>
                    </li> --}}
                    {{-- <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="file-manager.html">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-file')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-file')}}"></use>
                            </svg>
                            <span>File manager</span>
                        </a>
                    </li> --}}
                    {{-- <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"> </i>
                        <a class="sidebar-link sidebar-title link-nav" href="kanban.html">
                            <svg class="stroke-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-board')}}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('backend/svg/icon-sprite.svg#fill-board')}}"></use>
                            </svg>
                            <span>kanban Board</span>
                        </a>
                    </li> --}}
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
