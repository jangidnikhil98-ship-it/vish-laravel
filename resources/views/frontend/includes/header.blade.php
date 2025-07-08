<script>
  document.addEventListener("DOMContentLoaded", function () {
  const header = document.querySelector(".main-header");

  window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  });
});

</script>
    
    <header class="main-header">
  <div class="logo">
    <img src="{{ asset('img/frontend/logo.png')}}" class="logo-img" alt="Logo" />
  </div>

  <div class="menu-toggle" id="menu-toggle">&#9776;</div>

  <nav class="main-nav" id="nav">
    <ul class="nav-list">
       <li class="nav-item"><span><a href="{{route('frontend.index')}}">Home</a></span></li>
      <li class="nav-item dropdown">
        <span>Shop <span class="arrow">&#9662;</span></span>
        <ul class="dropdown-menu">
          <li>Trainings</li>
          <li>Glocal Friend Partner</li>
          <li>Baby Showers</li>
          <li>Glocal Gardens</li>
          <li>Glocal English</li>
          <li>Community Events</li>
          <li>Advocacy</li>
          <li>Donations (non-monetary)</li>
        </ul>
      </li>
      <li class="nav-item"><span>Wedding & Anniversay</span></li>
      <li class="nav-item"><span><a href="{{route('frontend.page.blogsPage')}}">News & Blog</a></span></li>
      <li class="nav-item"><a href="#"><i class="fa-solid fa-magnifying-glass"></i></a></li>
      <li class="nav-item"><a href="#"><i class="fa-solid fa-cart-shopping"></i></a></li>
      <li class="nav-item"><a href="{{route('frontend.page.dashboard')}}"><i class="fa-solid fa-user"></i></a></li>
    </li>

    </ul>

      <button class="donate-btn">Contact Us</button>

  </nav>

</header>