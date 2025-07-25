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


<style>
  /* Main Header Styling */
  .main-header {
    position: relative;
  }

  /* Search Container (Hidden by Default) */
  .search-container {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    width: 100%;
    background: white;
    padding: 10px;
    border: 1px solid #ccc;
    z-index: 999;
    box-sizing: border-box;
  }

  /* Show Search When Active */
  .search-container.visible {
    display: block;
  }

  /* Search Input Styling */
  .search-input {
    padding: 10px;
    width: 100%;
    border: 1px solid #ddd;
    box-sizing: border-box;
  }

  /* Loading spinner */
  .search-loading {
    display: none;
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
  }

  .search-results {
    position: absolute;
    width: 100%;
    background: white;
    border: 1px solid #ddd;
    border-top: none;
    max-height: 300px;
    overflow-y: auto;
    display: none;
    z-index: 1000;
  }

  .search-result-item {
    padding: 10px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
  }

  .search-result-item:hover {
    background-color: #f5f5f5;
  }

  .no-results {
    padding: 10px;
    color: #999;
  }
</style>

<header class="main-header">
  <div class="logo">
    <a href="{{route('frontend.index')}}"><img src="{{ asset('img/frontend/logo.png')}}" class="logo-img"
        alt="Logo" /></a>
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
      <li class="nav-item"><a href="#" class="search-toggle"><i class="fa-solid fa-magnifying-glass"></i></a></li>
      <li class="nav-item proudcu-counter"><a data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
          aria-controls="offcanvasExample"><i class="fa-solid fa-cart-shopping"></i>
          <span>{{$basketCount ?? 0}}</span>
        </a></li>
      <li class="nav-item"><a href="{{route('frontend.page.dashboard')}}"><i class="fa-solid fa-user"></i></a></li>
    </ul>
    <a href="{{route('frontend.page.contactUs')}}" class="donate-btn">Contact Us</a>
    <div class="search-container" id="search-container">
      <input type="text" placeholder="Search..." class="search-input" id="search-input" />
      <div class="search-loading">
        <i class="fa-solid fa-spinner fa-spin"></i>
      </div>
      <div class="search-results" id="search-results"></div>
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
</script>