<style>
  /* General Styles */
.main-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 20px;
  background-color: #feedf7;
}

.logo-img {
  height: 50px;
}

.menu-toggle {
  display: none;
  font-size: 24px;
  cursor: pointer;
}

.main-nav {
  display: flex;
  align-items: center;
}

.nav-list {
  list-style: none;
  display: flex;
  align-items: center;
  gap: 20px;
}

.nav-item {
  position: relative;
}

.nav-item a,
.nav-item span {
  text-decoration: none;
  font-size: 16px;
  color: #160e4b;
  cursor: pointer;
}

.nav-item a:hover,
.nav-item span:hover {
  color: #f82ba9;
}

/* Dropdown Menu */
.dropdown-menu {
  display: none;
  position: absolute;
  top: 100%;
  left: 0;
  background: #fff;
  border-radius: 5px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  list-style: none;
  padding: 10px 0;
  z-index: 100;
}

.dropdown-menu li {
  padding: 5px 15px;
}

.dropdown-menu li a {
  color: #160e4b;
}

.dropdown-menu li a:hover {
  color: #f82ba9;
}

/* Show Dropdown on Hover */
.nav-item.dropdown:hover .dropdown-menu {
  display: block;
}

/* Icons */
.icon {
  font-size: 18px;
  color: #160e4b;
}

.icon:hover {
  color: #f82ba9;
}

/* Responsive Styles */
@media (max-width: 768px) {
  .menu-toggle {
    display: block;
  }

  .main-nav {
    display: none;
    flex-direction: column;
    gap: 10px;
    width: 100%;
    background: #feedf7;
    padding: 20px;
  }

  .main-nav.active {
    display: flex;
  }

  .nav-list {
    flex-direction: column;
  }
}

</style>

<header class="main-header">
  <div class="logo">
    <img src="assets/img/logo-sq-copy_png.png" class="logo-img" alt="Logo" />
  </div>

  <div class="menu-toggle" id="menu-toggle">&#9776;</div>

  <nav class="main-nav" id="nav">
    <ul class="nav-list">
      <!-- Home -->
      <li class="nav-item"><a href="#">Home</a></li>
      
      <!-- Shop Dropdown -->
      <li class="nav-item dropdown">
        <span>Shop <span class="arrow">&#9662;</span></span>
        <ul class="dropdown-menu">
          <li><a href="#">Category 1</a></li>
          <li><a href="#">Category 2</a></li>
          <li><a href="#">Category 3</a></li>
        </ul>
      </li>

      <!-- Wedding & Anniversary -->
      <li class="nav-item"><a href="#">Wedding & Anniversary</a></li>

      <!-- Contact Us -->
      <li class="nav-item"><a href="#">Contact Us</a></li>

      <!-- Search -->
      <li class="nav-item">
        <a href="#" class="icon"><i class="fas fa-search"></i></a>
      </li>

      <!-- Profile -->
      <li class="nav-item">
        <a href="#" class="icon"><i class="fas fa-user"></i></a>
      </li>

      <!-- Cart -->
      <li class="nav-item">
        <a href="#" class="icon"><i class="fas fa-shopping-cart"></i></a>
      </li>
    </ul>
  </nav>
</header>

<script>
  document.getElementById('menu-toggle').addEventListener('click', function () {
  const nav = document.getElementById('nav');
  nav.classList.toggle('active');
});

</script>