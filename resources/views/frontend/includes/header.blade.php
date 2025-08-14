@php
$basketData = \App\Models\Basket::with('productsItems.productImage')
->where(function ($query) {
if (Auth::check()) {
$query->where('user_id', Auth::id());
} else {
$query->where('guest_id', Cookie::get('guest_id'));
}
})
->get();

$basketCount = \App\Models\Basket::where('product_mode', 'basket')
->where(function ($query) {
if (Auth::check()) {
$query->where('user_id', Auth::id());
} else {
$query->where('guest_id', Cookie::get('guest_id'));
}
})
->count();
@endphp
{{-- <header class="main-header bg-light shadow-sm">
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">
      <!-- Logo -->
      <a class="navbar-brand logo d-flex align-items-center" href="{{ route('frontend.index') }}">
        <img src="{{ asset('img/frontend/logo.png')}}" class="logo-img me-2" alt="Logo" />
      </a>

      <!-- Toggler Button for Mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
        aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar Menu -->
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 main-nav">
          <li class="nav-item"><a class="nav-link" href="{{route('frontend.index')}}">Home</a></li>

          <!-- Dropdown Example -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Shop
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Trainings</a></li>
              <li><a class="dropdown-item" href="#">Glocal Friend Partner</a></li>
              <li><a class="dropdown-item" href="#">Baby Showers</a></li>
              <li><a class="dropdown-item" href="#">Glocal Gardens</a></li>
              <li><a class="dropdown-item" href="#">Glocal English</a></li>
              <li><a class="dropdown-item" href="#">Community Events</a></li>
              <li><a class="dropdown-item" href="#">Advocacy</a></li>
              <li><a class="dropdown-item" href="#">Donations (non-monetary)</a></li>
            </ul>
          </li>

          <!-- More Links -->
          <li class="nav-item"><a class="nav-link" href="#">Wedding & Anniversay</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('frontend.page.blogsPage') }}">News & Blog</a></li>

          <!-- Search Icon -->
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
          </li>

          <!-- Cart Icon with Counter -->
          <li class="nav-item proudcu-counter">
            <a class="nav-link position-relative" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
              aria-controls="offcanvasExample">
              <i class="fa-solid fa-cart-shopping"></i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $basketCount ?? 0 }}
              </span>
            </a>
          </li>

          <!-- User Icon -->
          <li class="nav-item">
            <a class="nav-link" href="{{route('frontend.page.dashboard')}}"><i class="fa-solid fa-user"></i></a>
          </li>

          <!-- Contact Us Button -->
          <li class="nav-item d-flex align-items-center">
            <a href="{{route('frontend.page.contactUs')}}" class="btn btn-primary ms-lg-2 donate-btn">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header> --}}

<header class="header">
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
 
     <a class="navbar-brand logo d-flex align-items-center" href="{{ route('frontend.index') }}">
        <img src="{{ asset('img/frontend/logo.png')}}" class="logo-img me-2" alt="Logo" />
      </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
             <li><a class="dropdown-item" href="#">Trainings</a></li>
              <li><a class="dropdown-item" href="#">Glocal Friend Partner</a></li>
              <li><a class="dropdown-item" href="#">Baby Showers</a></li>
              <li><a class="dropdown-item" href="#">Glocal Gardens</a></li>
              <li><a class="dropdown-item" href="#">Glocal English</a></li>
              <li><a class="dropdown-item" href="#">Community Events</a></li>
              <li><a class="dropdown-item" href="#">Advocacy</a></li>
              <li><a class="dropdown-item" href="#">Donations (non-monetary)</a></li>
          </ul>
        </li>
         <li class="nav-item"><a class="nav-link" href="#">Wedding & Anniversay</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('frontend.page.blogsPage') }}">News & Blog</a></li>

          <!-- Cart Icon with Counter -->
           
         
      </ul>

       
  
    </div>

    <div class="srch-g">
          <li class="nav-item proudcu-counter">
            <a class="nav-link position-relative" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
              aria-controls="offcanvasExample">
              <i class="fa-solid fa-cart-shopping"></i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $basketCount ?? 0 }}
              </span>
            </a>
          </li>

          <!-- User Icon -->
        
          <li class="nav-item">
            <a class="nav-link" href="{{route('frontend.page.dashboard')}}"><i class="fa-solid fa-user"></i></a>
          </li>

          <!-- Search Icon -->
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
          </li>

         

          </div>

          <div class="condtcjd">
             <li class="nav-item d-flex align-items-center">
            <a href="{{route('frontend.page.contactUs')}}" class="btn btn-primary ms-lg-2 donate-btn">Contact Us</a>
          </li>
          </div>

  </div>
</nav>

</header>



<section class="add-productbasket">
  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
      <div class="basket-heading">
        <div class="basket-model">
          <img src="{{ asset('img/frontend/ico-basket.svg') }}" class="img-fluid" alt="basket">
          <h5 class="offcanvas-title" id="offcanvasExampleLabel">Basket</h5>
        </div>
        <div class="basket-close">
          <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"><i
              class="fa-solid fa-xmark"></i></button>
        </div>
      </div>
    </div>
    <div class="offcanvas-body">
      <div class="lr-paymentbox">
        <div class="pd-list">
          @if ($basketData->count()> 0)
          @php
          $totalAmount = $basketData->sum(function ($item) {
          return ($item->productsItems->price ?? 0) * ($item->quantity ?? 1);
          });
          @endphp
          @foreach ($basketData as $item)

          <div class="addproduct-list ">
            <div class="product-image-cart">
              <img src="{{ asset('img/frontend/gift-image.jpg')}}" class="img-fluid" alt="product">
            </div>
            <div class="pr-price">
              <h2>{{$item->productsItems->product_name}}</h2>
              <p>Size: {{$item->product_size}} Inches,
                Variation Option:@if($item->variation_option === 'both_sides') Both Sides Photos & Message*
                @elseif($item->variation_option === 'one_side') One Side Photos & Message* @endif,
                Gift Wrap?: @if($item->gift_wrap === 'yes') Yes @else No @endif</p>
              <h6><strong> Rs. {{$item->productsItems->price}} </strong></h6>
              <div class="prty-count">
                <div class="practice-plus-minus">
                  <button type="button" class="minus" data-id="{{ $item->id }}">-</button>
                  <input type="number" value="{{ $item->quantity ?? 1 }}" min="1" class="valid quantity-input"
                    data-id="{{ $item->id }}">
                  <button type="button" class="plus" data-id="{{ $item->id }}">+</button>
                </div>
                <div class="delete-product">
                  <button><i class="fa-solid fa-trash"></i></button>
                </div>
              </div>
            </div>

            <div class="pr-price-yut">
              <h2>Rs {{$item->price}}</h2>
            </div>
          </div>


          @endforeach
          @endif
        </div>

        <div class="basket-box">
          <div class="qun-total">
            <div class="total-price">
              <h2>Estimated Total:</h2>
              <h2>Rs {{ isset($totalAmount) ? number_format($totalAmount, 2) : '0.00' }}</h2>
            </div>
          </div>
          <div class="go-basket">
            <a href="{{route('frontend.page.productCheckout')}}">Go to Basket</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
    const $header = $(".main-header");
    const $searchToggle = $(".search-toggle");
    const $searchContainer = $("#search-container");
    const $searchInput = $("#search-input");
    const $searchLoading = $(".search-loading");
    const $searchResults = $("#search-results");
    
    let searchTimeout;
    const DEBOUNCE_DELAY = 300; // milliseconds
    let currentResults = [];
    let selectedResultIndex = -1;

    // Toggle Search Bar
    $searchToggle.on("click", function(e) {
        e.preventDefault();
        e.stopPropagation();
        $searchContainer.toggleClass("visible");
        
        // Focus on input when visible
        if ($searchContainer.hasClass("visible")) {
            $searchInput.focus();
        } else {
            $searchResults.hide();
        }
    });

    // Close Search When Clicking Outside
    $(document).on("click", function(e) {
        if (!$searchContainer.is(e.target) && $searchContainer.has(e.target).length === 0 && 
            !$searchToggle.is(e.target) && $searchToggle.has(e.target).length === 0) {
            $searchContainer.removeClass("visible");
            $searchResults.hide();
        }
    });

    // Handle key events in search input
    $searchInput.on("keyup", function(e) {
        // Arrow up (38), arrow down (40), enter (13), escape (27)
        if ([38, 40, 13, 27].includes(e.which)) {
            handleNavigationKeys(e);
            return;
        }
        
        // Ignore other non-character keys
        if ([16, 17, 18, 20, 37, 39].includes(e.which)) return;
        
        handleLiveSearch();
    });

    function handleNavigationKeys(e) {
        switch(e.which) {
            case 27: // ESC
                $searchContainer.removeClass("visible");
                $searchResults.hide();
                break;
            case 13: // ENTER
                e.preventDefault();
                if (selectedResultIndex >= 0 && currentResults[selectedResultIndex]) {
                    window.location.href = currentResults[selectedResultIndex].url;
                } else {
                    // Perform regular search if no result selected
                    const searchTerm = $searchInput.val().trim();
                    if (searchTerm) performSearch(searchTerm);
                }
                break;
            case 38: // UP
                e.preventDefault();
                if (selectedResultIndex > 0) {
                    selectedResultIndex--;
                    highlightSelectedResult();
                }
                break;
            case 40: // DOWN
                e.preventDefault();
                if (selectedResultIndex < currentResults.length - 1) {
                    selectedResultIndex++;
                    highlightSelectedResult();
                }
                break;
        }
    }

    function highlightSelectedResult() {
        $(".search-result-item").removeClass("selected");
        if (selectedResultIndex >= 0) {
            $(".search-result-item").eq(selectedResultIndex).addClass("selected");
            // Scroll to selected item if needed
            const selectedItem = $(".search-result-item").eq(selectedResultIndex)[0];
            if (selectedItem) {
                selectedItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }
    }

    function handleLiveSearch() {
        clearTimeout(searchTimeout);
        
        const searchTerm = $searchInput.val().trim();
        
        if (searchTerm.length > 2) { // Only search if at least 3 characters
            searchTimeout = setTimeout(() => {
                performSearch(searchTerm);
            }, DEBOUNCE_DELAY);
        } else {
            $searchResults.hide().empty();
            currentResults = [];
        }
    }

    // jQuery AJAX Search Function
    function performSearch(searchTerm) {
        // Show loading indicator
        $searchLoading.show();
        $searchResults.hide().empty();
        currentResults = [];
        selectedResultIndex = -1;
        
        $.ajax({
            url: "{{ route('frontend.search') }}",
            method: "POST",
            dataType: "json",
            data: {
                search: searchTerm,
                _token: "{{ csrf_token() }}"
            },
            success: function(data) {
                if (data.success && data.results && data.results.length) {
                    currentResults = data.results;
                    
                    // Display results
                    data.results.forEach((result, index) => {
                        $searchResults.append(
                            `<div class="search-result-item" data-index="${index}" data-url="${result.url}">
                                ${highlightMatches(result.title, searchTerm)}
                            </div>`
                        );
                    });
                } else {
                    $searchResults.append(
                        '<div class="no-results">No results found</div>'
                    );
                }
                $searchResults.show();
            },
            error: function(xhr, status, error) {
                console.error("Search error:", error);
                $searchResults.append(
                    '<div class="no-results">Error loading results</div>'
                ).show();
            },
            complete: function() {
                $searchLoading.hide();
            }
        });
    }

    function highlightMatches(text, searchTerm) {
        if (!searchTerm) return text;
        const regex = new RegExp(`(${searchTerm})`, 'gi');
        return text.replace(regex, '<span class="highlight">$1</span>');
    }

    // Handle click on search results
    $searchResults.on("click", ".search-result-item", function() {
        window.location.href = $(this).data("url");
    });

    // Scroll Effect (Optional)
    $(window).on("scroll", function() {
        if ($(window).scrollTop() > 50) {
            $header.addClass("scrolled");
        } else {
            $header.removeClass("scrolled");
        }
    });
});


$(document).ready(function () {
    function updateQuantity(basketId, quantityInput, type) {
        const newQuantity = parseInt(quantityInput.val());
        if (newQuantity < 1) return;

        $.ajax({
            url: "{{ route('frontend.basket.updateQuantity') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                basket_id: basketId,
                quantity: newQuantity,
            },
            success: function (response) {
                if (response.success) {
                    quantityInput.val(response.quantity);

                    // Update item price
                    quantityInput.closest('.addproduct-list').find('.pr-price-yut h2').text('Rs ' + response.item_total);

                    // Update total amount
                    $('.total-price h2:last-child').text('Rs ' + response.total_amount);
                }
            },
            error: function () {
                alert('Something went wrong.');
            }
        });
    }

    // Plus button
    $('.plus').click(function () {
        const basketId = $(this).data('id');
        const input = $(this).siblings('.quantity-input');
        input.val(parseInt(input.val()) + 1);
        updateQuantity(basketId, input, 'plus');
    });

    // Minus button
    $('.minus').click(function () {
        const basketId = $(this).data('id');
        const input = $(this).siblings('.quantity-input');
        if (parseInt(input.val()) > 1) {
            input.val(parseInt(input.val()) - 1);
            updateQuantity(basketId, input, 'minus');
        }
    });
});

$(document).ready(function() {
    // Delete product from basket
    $('.delete-product button').click(function() {
        const basketItem = $(this).closest('.addproduct-list');
        const basketId = basketItem.find('.quantity-input').data('id');
        
            $.ajax({
                url: "{{ route('frontend.basket.delete') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    basket_id: basketId
                },
                success: function(response) {
                    if (response.success) {
                        // Remove the item from DOM
                        basketItem.remove();
                        
                        // Update total amount
                        $('.total-price h2:last-child').text('Rs ' + response.total_amount);
                        
                        // Update basket count in header
                        $('.proudcu-counter span').text(response.basket_count);
                        
                        // If no items left, show empty basket message
                        if ($('.addproduct-list').length === 0) {
                            $('.pd-list').html('<div class="empty-basket">Your basket is empty</div>');
                        }
                    }
                },
                error: function() {
                    alert('Something went wrong while removing the item.');
                }
            });
        
    });
});
</script>