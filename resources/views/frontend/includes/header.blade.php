@php
use App\Models\Basket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

$basketData = Basket::with([
'product.productImage',
'size'
])
->where('product_mode', 'basket')
->where(function ($query) {
if (Auth::check()) {
$query->where('user_id', Auth::id());
} else {
$query->where('guest_id', Cookie::get('guest_id'));
}
})
->get();

$basketCount = $basketData->count();

$totalAmount = $basketData->sum(function ($item) {
return ($item->price ?? 0) * ($item->quantity ?? 1);
});
@endphp

<style>
  /* ================= FULLSCREEN SEARCH ================= */

.fullscreen-search{
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100vh;
    background:#fff;
    z-index:99999;
    display:none;
    flex-direction:column;
}

.fullscreen-search.visible{
    display:flex;
}

.search-top{
    display:flex;
    padding:15px;
    gap:10px;
    border-bottom:1px solid #eee;
}

#search-input{
    flex:1;
    padding:14px;
    font-size:16px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
}

.search-close{
    background:none;
    border:none;
    font-size:30px;
    cursor:pointer;
}

#search-results{
    flex:1;
    overflow-y:auto;
    padding:10px;
}

/* Results */
.search-result-item{
    padding:12px;
    border-bottom:1px solid #f1f1f1;
    cursor:pointer;
    font-size:15px;
}

.search-result-item:hover,
.search-result-item.selected{
    background:#f5f5f5;
}

/* Highlight text */
.highlight{
    color:#8B5A2B;
    font-weight:600;
}

/* Loader */
.loader{
    width:30px;
    height:30px;
    border:3px solid #ddd;
    border-top:3px solid #000;
    border-radius:50%;
    animation:spin 1s linear infinite;
    margin:30px auto;
}

@keyframes spin{
    0%{transform:rotate(0deg)}
    100%{transform:rotate(360deg)}
}

.no-results{
    text-align:center;
    padding:20px;
    color:#999;
}

</style>
<section class="main-header-new">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-4">
        <div class="social-media">
          <a href=""> <i class="fa-brands fa-facebook"></i> </a>
          <a href=""> <i class="fa-brands fa-instagram"></i> </a>
          <a href=""> <i class="fa-brands fa-youtube"></i> </a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="save-usecode">
          <p>Save upto 5% : Orders Above Rs. 500! : Use Code: VISHWA05</p>
        </div>

      </div>
      <div class="col-md-4">
        <div class="call-data">
          <a href=""> <i class="fa-solid fa-phone"></i> +91 8824942813 </a>
        </div>
      </div>

    </div>

  </div>

</section>

<header class="main-header">
  <div class="logo">
    <a href="{{ route('frontend.index') }}">
      <img src="{{ asset('img/frontend/logo.svg') }}" class="logo-img me-2" alt="Logo">
    </a>
  </div>
  <div class="menu-toggle" id="menu-toggle">&#9776;</div>

  <nav class="main-nav" id="nav">
    <ul class="nav-list">
      <li class="nav-item"><a href="{{ route('frontend.index') }}">Home</a></li>
      <li class="nav-item dropdown">
        <span>Shop<span class="arrow">&#9662;</span></span>
        <ul class="dropdown-menu">
          <li><a href="{{ route('frontend.page.products', ['type' => 'bestseller']) }}">Bestseller</a></li>
          <li><a href="{{ route('frontend.page.products', ['type' => 'birthday']) }}">Birthday</a></li>
          <li><a href="{{ route('frontend.page.products', ['type' => 'wedding-anniversay']) }}">Wedding & Anniversay</a></li>
          <li><a href="{{ route('frontend.page.products', ['type' => 'mothers-day']) }}">Mothers Day</a></li>
          <li><a href="{{ route('frontend.page.products', ['type' => 'fathers-day']) }}">Fathers Day</a></li>
          <li><a href="{{ route('frontend.page.products', ['type' => 'teachers-day']) }}">Teachers Day</a></li>
          <li><a href="{{ route('frontend.page.products', ['type' => 'natural-wooden-slice']) }}">Natural Wooden Slice</a></li>
          <li><a href="{{ route('frontend.page.products', ['type' => 'rectangle-wooden-frame']) }}">Rectangle Wooden Frame</a></li>
        </ul>
      </li>
      <li class="nav-item"><a href="{{ route('frontend.page.blogsPage') }}">News & Blogs</a></li>
      <li class="nav-item"><span>Wedding & Anniversary</span></li>
      <li class="nav-item"><a href="{{route('frontend.page.contactUs')}}">Contact us</a></li>
    </ul>
  </nav>

  <div class="search-user">
    <a href="" class="home_icon"> <i class="fa-regular fa-house"></i> </a>
    
    <a href="javascript:void(0)" class="search-toggle"> <i class="fa-solid fa-magnifying-glass"></i> </a>
    <a href="{{ route('frontend.page.products', ['type' => 'bestseller']) }}" class="plus_icon"> <i class="fa-solid fa-plus"></i> </a>
    <a href="{{ route('frontend.page.dashboard') }}"> <i class="fa-regular fa-user"></i> </a>
    <a class="shopping-bag nav-link position-relative"
      data-bs-toggle="offcanvas"
      href="#offcanvasExample">
      <i class="fa-solid fa-cart-shopping"></i>
      <span class="badge rounded-pill bg-danger position-absolute">
        {{ $basketCount }}
      </span>
    </a>
  </div>
</header>

{{-- ===================== BASKET OFFCANVAS ===================== --}}
<section class="add-productbasket">
  <div class="offcanvas offcanvas-end" id="offcanvasExample">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Basket</h5>
      <button class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

      {{-- BASKET ITEMS --}}
      <div class="pd-list">

        @forelse ($basketData as $item)

        <div class="addproduct-list">

          {{-- IMAGE --}}
          <div class="product-image-cart">
            <img src="{{ 
                            optional($item->product->productImage->first())->image_url
                                ? asset('storage/'.$item->product->productImage->first()->image_url)
                                : asset('img/no-image.png')
                        }}" class="img-fluid">
          </div>

          {{-- DETAILS --}}
          <div class="pr-price">
            <h2>{{ $item->product->product_name }}</h2>

            <p>
              Size:
              <strong>{{ $item->size->label ?? 'N/A' }}</strong>
            </p>

            <h6>
              Rs. {{ number_format($item->price, 2) }}
            </h6>

            <div class="prty-count">
              <div class="practice-plus-minus">
                <button class="minus" data-id="{{ $item->id }}">-</button>

                <input type="number"
                  class="quantity-input"
                  data-id="{{ $item->id }}"
                  value="{{ $item->quantity }}"
                  min="1">

                <button class="plus" data-id="{{ $item->id }}">+</button>
              </div>

              <div class="delete-product">
                <button><i class="fa-solid fa-trash"></i></button>
              </div>
            </div>
          </div>

          {{-- ITEM TOTAL --}}
          <div class="pr-price-yut">
            <h2>
              Rs {{ number_format($item->price * $item->quantity, 2) }}
            </h2>
          </div>

        </div>

        @empty
        <p class="text-center">Your basket is empty</p>
        @endforelse

      </div>

      {{-- TOTAL --}}
      <div class="basket-box">
        <div class="total-price d-flex justify-content-between">
          <h2>Estimated Total:</h2>
          <h2>Rs {{ number_format($totalAmount, 2) }}</h2>
        </div>

        <div class="go-basket mt-3">
          <a href="{{ route('frontend.page.productCheckout') }}" class="btn btn-primary w-100">
            Go to Basket
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ================= FULL SCREEN SEARCH OVERLAY ================= -->
<div id="search-container" class="fullscreen-search">

    <div class="search-top">
        <input type="text" id="search-input" placeholder="Search products..." autocomplete="off">
        <button class="search-close">&times;</button>
    </div>

    <div class="search-loading" style="display:none;">
        <div class="loader"></div>
    </div>

    <div id="search-results"></div>

</div>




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
      switch (e.which) {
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
          selectedItem.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
          });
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


  $(document).ready(function() {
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
        success: function(response) {
          if (response.success) {
            quantityInput.val(response.quantity);

            // Update item price
            quantityInput.closest('.addproduct-list').find('.pr-price-yut h2').text('Rs ' + response.item_total);

            // Update total amount
            $('.total-price h2:last-child').text('Rs ' + response.total_amount);
          }
        },
        error: function() {
          alert('Something went wrong.');
        }
      });
    }

    // Plus button
    $('.plus').click(function() {
      const basketId = $(this).data('id');
      const input = $(this).siblings('.quantity-input');
      input.val(parseInt(input.val()) + 1);
      updateQuantity(basketId, input, 'plus');
    });

    // Minus button
    $('.minus').click(function() {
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


<script>
$(document).ready(function(){

    const $searchToggle = $(".search-toggle");
    const $searchContainer = $("#search-container");
    const $searchInput = $("#search-input");
    const $searchResults = $("#search-results");
    const $searchLoading = $(".search-loading");
    const $searchClose = $(".search-close");

    let searchTimeout;
    const DEBOUNCE_DELAY = 300;

    /* DEFAULT STATE */
    $searchContainer.removeClass("visible");

    /* OPEN */
    $searchToggle.on("click", function(){
        $searchContainer.addClass("visible");
        $searchInput.val('');
        $searchResults.html('');
        $searchInput.focus();
    });

    /* CLOSE */
    $searchClose.on("click", function(){
        $searchContainer.removeClass("visible");
    });

    /* ESC CLOSE */
    $(document).on("keydown", function(e){
        if(e.key === "Escape"){
            $searchContainer.removeClass("visible");
        }
    });

    /* INPUT */
    $searchInput.on("keyup", function(){

        clearTimeout(searchTimeout);
        const text = $(this).val().trim();

        if(text.length < 2){
            $searchResults.html('');
            return;
        }

        searchTimeout = setTimeout(()=>{
            performSearch(text);
        }, DEBOUNCE_DELAY);

    });

    function performSearch(searchTerm){

        $searchLoading.show();
        $searchResults.html('');

        $.ajax({
            url:"{{ route('frontend.search') }}",
            method:"POST",
            data:{
                _token:"{{ csrf_token() }}",
                search:searchTerm
            },
            success:function(data){

                if(data.success && data.results.length){

                    data.results.forEach((item)=>{
                        $searchResults.append(`
                            



                            <div class="row text-center justify-content-center g-4">
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
                <div class="category-item-annivesary">
                    <a href="${item.url}">
                        <div class="birthday-item">
                            <img src="${item.image}" alt="${item.title}">
                        </div>
                    </a>
                    <div class="artificial-engvraed">
                        <a href="${item.url}">
                            <p>${item.title}</p>
                            <div class="product-price">
                                <h2>₹${item.price || item.price || ''}</h2>
                                <h6>₹${item.price_withoutdiscount ? item.price_withoutdiscount : ''}</h6>

                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>



                        `);
                    });

                }else{
                    $searchResults.html('<div class="no-results">No products found</div>');
                }
            },
            complete:function(){
                $searchLoading.hide();
            }
        });
    }

    function highlightText(text, term){
        const reg = new RegExp(`(${term})`, 'gi');
        return text.replace(reg, '<span class="highlight">$1</span>');
    }

    /* CLICK RESULT */
    $searchResults.on("click",".search-card",function(){
        window.location.href = $(this).data("url");
    });

});
</script>

