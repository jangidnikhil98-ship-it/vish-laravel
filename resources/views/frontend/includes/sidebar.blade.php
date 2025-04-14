@php
$user = Auth::user();
$hasStripeCustomerId = !is_null($user->stripe_customer_id);
$hasAddress = \App\Models\Address::where('user_id', $user->id)->exists();
$highlightCompanyProfile = $hasStripeCustomerId && $hasAddress;
// If highlightCompanyProfile is true, remove class; else add it.
$companyProfileClass = $highlightCompanyProfile ? '' : 'highlighted';


$route = \Request::route()->getName();
if($route == 'frontend.supplier.dashboard' || $route =='frontend.buyer.dashboard'){
$dashboardActive = 'active';
}else{
$dashboardActive = '';
}

if($route == 'frontend.supplier.circularMarketPlace'|| $route =='frontend.buyer.circularMarketPlace'){
$circularMarketPlaceActive = 'active';
}else{
$circularMarketPlaceActive = '';
}
if($route == 'frontend.user.favourites'){
$favouritesActive = 'active';
}else{
$favouritesActive = '';
}

if($route == 'frontend.supplier.orderManagement'|| $route =='frontend.buyer.orderManagement'){
$orderManagementActive = 'active';
}else{
$orderManagementActive = '';
}

if($route == 'frontend.supplier.home'|| $route =='frontend.buyer.home'){
$homeActive = 'active';
}else{
$homeActive = '';
}
if($route == 'frontend.supplier.manageStocklist'){
$manageStocklistActive = 'active';
}else{
$manageStocklistActive = '';
}

if($route == 'frontend.supplier.orderManagement' || $route == 'frontend.supplier.ConfirmOrder' || $route ==
'frontend.supplier.shippingCost'){
$orderManagementActive = 'active';
}else{
$orderManagementActive = '';
}


if($route == 'frontend.buyer.orderManagement' || $route == 'frontend.buyer.orderDetails'){
$orderManagementBuyerActive = 'active';
}else{
$orderManagementBuyerActive = '';
}

if($route == 'frontend.buyer.requestManagement' || $route == 'frontend.buyer.createRequest' || $route ==
'frontend.buyer.marketplaceRequestDetail' || $route == 'frontend.buyer.marketplaceRequestDetailOffer'){
$requestManagementActive = 'active';
}else{
$requestManagementActive = '';
}


if($route == 'frontend.basket.basketDetail'){
$basketBuyerActive = 'active';
}else{
$basketBuyerActive = '';
}

if($route == 'frontend.supplier.profile' || $route == 'frontend.buyer.profile'){
$profileActive = 'active';
}else{
$profileActive = '';
}
if($route == 'frontend.buyer.invoices' || $route == 'frontend.buyer.invoices'){
$financialAccountActive = 'active';
}else{
$financialAccountActive = '';
}
if($route == 'frontend.supplier.invoices' || $route == 'frontend.supplier.invoices'){
$supplierInvoiceActive = 'active';
}else{
$supplierInvoiceActive = '';
}

if($route == 'frontend.supplier.marketplaceRequests' || $route == 'frontend.supplier.marketplaceRequestDetail'){
$supplierRequestActive = 'active';
}else{
$supplierRequestActive = '';
}


@endphp
@if($currentSegment = request()->segment(1) == 'supplier')
<div class="cate-sidebar">
  <div class="dashboard-menu">
    <ul>
      <li> <a href="{{ route('frontend.supplier.home') }}" class="{{$homeActive}}"> <img
            src="{{ asset('img/frontend/home.svg')}}" class="img-fluid" alt="dashboard-icon"><span> Home
          </span></a>
      </li>
      <!-- <li> <a href="javascript:void(0)"> <img src="{{ asset('img/frontend/inspration.svg')}}" class="img-fluid" alt="dashboard-icon"><span> Inspiration </span></a></li>
            <li> <a href="javascript:void(0)"> <img src="{{ asset('img/frontend/esg.svg')}}" class="img-fluid" alt="dashboard-icon"><span> ESG reporting </span></a></li> -->
    </ul>
    <hr class="menu-brdr">
    <ul>
      <li> <a href="{{ route('frontend.supplier.dashboard') }}" class="{{$dashboardActive}}"> <img
            src="{{ asset('img/frontend/dash.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Dashboard
          </span></a>
      </li>


      @if(auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))

      <li> <a href="javascript:void(0)" class="{{$dashboardActive}}"> <img
            src="{{ asset('img/frontend/esg-reporting.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            ESG reporting
          </span></a>
      </li>

      @else
      <li> <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_transformation']) }}"
          style="position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                     margin-left: -3px;
                     position: absolute;
                     top: 7px;
                     left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;">
            ESG reporting </span></a>
      </li>
      @endif


      <li> <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_transformation']) }}"
          style="color: #A8A29E;"> <img src="{{ asset('img/frontend/commericeal.svg')}}" class="img-fluid"
            alt="dashboard-icon"><span>
            Commercial analysis (coming soon)</span></a>
      </li>
    </ul>
    <hr class="menu-brdr">
    <ul>

      @if(auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.starter')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))
      <li class="active-tab">
        <a href="{{ route('frontend.supplier.manageStocklist') }}" class="{{$manageStocklistActive}}">
          <img src="{{ asset('img/frontend/manage-stocklist.svg') }}" class="img-fluid" alt="dashboard-icon">
          <span>Manage Stocklist</span>
        </a>
      </li>
      @else
      <li> <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_accelerator']) }}"
          style="position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                                     margin-left: -3px;
                                     position: absolute;
                                     top: 7px;
                                     left: 10px;" alt="dashboard-icon"
            style="max-width: inherit; margin-left: -3px;"><span style="padding-left: 9px;">
            Manage Stocklist </span></a>
      </li>
      @endif

      @if(auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.starter')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))
      <li class="active-tab ">
        <a href="{{ route('frontend.supplier.circularMarketPlace') }}" class="{{$circularMarketPlaceActive}}">
          <img src="{{ asset('img/frontend/cricular-market.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Circular Marketplace </span>
        </a>
      </li>
      @else
      <li> <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_accelerator']) }}"
          style="position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                                     margin-left: -3px;
                                     position: absolute;
                                     top: 7px;
                                     left: 10px;" alt="dashboard-icon"
            style="max-width: inherit; margin-left: -3px;"><span style="padding-left: 9px;">
            Circular Marketplace </span></a>
      </li>
      @endif

      {{-- unlocked by second package --}}

      @if(auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))
      <li> <a href="javascript:void(0)">
          <img src="{{ asset('img/frontend/esg-reporting.svg') }}" class="img-fluid" alt="dashboard-icon">
          <span>LCA Statistics</span>
        </a>
      </li>
      @else
      <li> <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_accelerator']) }}"
          style="position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                                       margin-left: -3px;
                                       position: absolute;
                                       top: 7px;
                                       left: 10px;" alt="dashboard-icon"
            style="max-width: inherit; margin-left: -3px;"><span style="padding-left: 9px;">
            LCA Statistics </span></a>
      </li>
      @endif


      @if(auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))
      <li>
        <a href="{{ route('frontend.supplier.marketplaceRequests') }}" class="{{$supplierRequestActive}}"> <img
            src="{{ asset('img/frontend/marketplace-req.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Marketplace requests </span>
        </a>
      </li>
      @else
      <li> <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_accelerator']) }}"
          style="    position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                     margin-left: -3px;
                     position: absolute;
                     top: 7px;
                     left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;">
            Marketplace requests </span></a>
      </li>
      @endif

      <li>
        <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_transformation']) }}"
          style="color: #A8A29E;"> <img src="{{ asset('img/frontend/zero-waste.svg')}}" class="img-fluid"
            alt="dashboard-icon"><span>
            Zero-Waste mapping (coming soon)</span>
        </a>
      </li>
    </ul>
    <hr class="menu-brdr">
    <ul>


      {{-- @if(auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.starter')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))
      <li> <a href="{{ route('frontend.supplier.orderManagement') }}" class="{{$orderManagementActive}}"> <img
            src="{{ asset('img/frontend/order-manage.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Order management </span>
        </a>
      </li>
      @else
      <li class="active-tab">
        <a href="{{ route('frontend.supplier.paymentPage') }}"
          style="position: relative; text-indent: 19px; color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg') }}" class="img-fluid"
            style="max-width: inherit; margin-left: -3px; position: absolute; top: 7px; left: 10px;"
            alt="dashboard-icon">
          <span style="padding-left: 9px;">Order management</span>
        </a>
      </li>
      @endif --}}

      @if(auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.starter')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))
      <li> <a href="{{ route('frontend.supplier.orderManagement') }}" class="{{$orderManagementActive}}"> <img
            src="{{ asset('img/frontend/order-manage.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Order management </span>
        </a>
      </li>
      @else
      <li> <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_accelerator']) }}"
          style="    position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                   margin-left: -3px;
                   position: absolute;
                   top: 7px;
                   left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;">
            Order management</span></a>
      </li>
      @endif

      @if(auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.starter')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))
      <li>
        <a href="{{ route('frontend.supplier.invoices') }}" class="{{$supplierInvoiceActive}}"> <img
            src="{{ asset('img/frontend/finacne.svg')}}" class="img-fluid" alt="dashboard-icon"><span> Financial
            accounts </span>
        </a>
      </li>
      @else
      <li> <a href="{{ route('frontend.supplier.paymentPage', ['plan_name' => 'supplier_accelerator']) }}"
          style="    position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                 margin-left: -3px;
                 position: absolute;
                 top: 7px;
                 left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;">Financial accounts</span></a>
      </li>
      @endif

      <li>
        <a href="{{ route('frontend.supplier.profile') }}" class="{{ $profileActive }} {{ $companyProfileClass }}">
          <img src="{{ asset('img/frontend/setting.svg') }}" class="img-fluid" alt="dashboard-icon">
          <span> Company Profile </span>
        </a>
      </li>

      <li>
        <a href="{{ route('frontend.auth.logout') }}"> <img src="{{ asset('img/frontend/logout-icon.svg')}}"
            class="img-fluid" style="margin-left:5px; height:12px" alt="dashboard-icon"><span> Logout
          </span>
        </a>
      </li>
    </ul>
    <hr class="menu-brdr">
    <div class="user-profiledata">
      <div class="ghhjj">
        <div class="user-img">
          <img
            src="{{ Auth::user()->profile_img ? asset('storage/profile/' . Auth::user()->profile_img) : asset('img/frontend/profile.svg') }}"
            alt="{{ Auth::user()->profile_img ? Auth::user()->profile_img : 'Default Profile' }}" class="img-fluid">
        </div>
        <div class="jenny-profile">
          <p>{{Auth::user()->email}}</p>
        </div>
      </div>
      @if(Auth::user()->role == 'both')
      <div class="supplier">
        <div class="form-check form-switch">
          <label class="form-check-label" for="flexSwitchCheckDefault">Buyer</label>
          <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
          <label class="form-check-label" for="flexSwitchCheckDefault">Supplier</label>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>















@elseif($currentSegment = request()->segment(1) == 'buyer')
<div class="cate-sidebar">
  <div class="dashboard-menu">
    <ul>
      <li> <a href="{{ route('frontend.buyer.home') }}" class="{{$homeActive}}"> <img
            src="{{ asset('img/frontend/home.svg')}}" class="img-fluid" alt="dashboard-icon"><span> Home
          </span></a>
      </li>
      <!-- <li> <a href="javascript:void(0)"> <img src="{{ asset('img/frontend/inspration.svg')}}" class="img-fluid" alt="dashboard-icon"><span> Inspiration </span></a></li>
            <li> <a href="javascript:void(0)"> <img src="{{ asset('img/frontend/esg.svg')}}" class="img-fluid" alt="dashboard-icon"><span> ESG reporting </span></a></li> -->
    </ul>
    <hr class="menu-brdr">
    <ul>
      <li> <a href="{{ route('frontend.buyer.dashboard') }}" class="{{$dashboardActive}}"> <img
            src="{{ asset('img/frontend/dash.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Dashboard
          </span></a>
      </li>
      {{-- unlocked by third package --}}
      <li> <a href="{{ route('frontend.buyer.paymentPage', ['plan_name' => 'buyer_transformation']) }}"
          style="position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
               margin-left: -3px;
               position: absolute;
               top: 7px;
               left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;">
            ESG reporting </span></a>
      </li>


      @if(auth()->user()->hasActiveSubscription(config('constant.BuyerPlan.free')) ||
      auth()->user()->hasActiveSubscription(config('constant.BuyerPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')))
      <li> <a href="javascript:void(0)"> <img src="{{ asset('img/frontend/inspration.svg')}}" class="img-fluid"
            alt="dashboard-icon"><span>
            Inspiration </span></a>
      </li>
      @else
      <li> <a href="{{ route('frontend.buyer.paymentPage') }}"
          style="position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                     margin-left: -3px;
                     position: absolute;
                     top: 7px;
                     left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;">
            Inspiration </span></a>
      </li>
      @endif

    </ul>
    <hr class="menu-brdr">
    <ul>
      <li class="active-tab "> <a href="{{ route('frontend.buyer.circularMarketPlace') }}"
          class="{{$circularMarketPlaceActive}}"> <img src="{{ asset('img/frontend/cricular-market.svg')}}"
            class="img-fluid" alt="dashboard-icon"><span>
            Circular marketplace </span></a>
      </li>



      @if(auth()->user()->hasActiveSubscription(config('constant.BuyerPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')))
      <li> <a class="{{$requestManagementActive}}" href="{{ route('frontend.buyer.requestManagement') }}"> <img
            src="{{ asset('img/frontend/request-market-new.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Requests to marketplace </span></a>
      </li>

      @else
      <li> <a href="{{ route('frontend.buyer.paymentPage', ['plan_name' => 'buyer_accelerator']) }}"
          style="position: relative; text-indent: 19px; color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                   margin-left: -3px;
                   position: absolute;
                   top: 7px;
                   left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;"> Requests to marketplace </span></a>
      </li>
      @endif


      @if(auth()->user()->hasActiveSubscription(config('constant.BuyerPlan.accelerator')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')))
      <li class="active-tab "> <a href="javascript:void(0)"> <img src="{{ asset('img/frontend/esg-reporting.svg')}}"
            class="img-fluid" alt="dashboard-icon"><span>
            LCA Statistics </span></a>
      </li>

      @else
      <li> <a href="{{ route('frontend.buyer.paymentPage', ['plan_name' => 'buyer_accelerator']) }}"
          style="position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                                margin-left: -3px;
                                position: absolute;
                                top: 7px;
                                left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;">
            LCA Statistics </span></a>
      </li>
      @endif

      {{-- unlocked by third package --}}

      @if(auth()->user()->hasActiveSubscription(config('constant.BuyerPlan.transformation')) ||
      auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.transformation')))
      <li> <a href="javascript:void(0)"> <img src="{{ asset('img/frontend/data-manage.svg')}}" class="img-fluid"
            alt="dashboard-icon"><span>
            Measure my impact</span></a>
      </li>
      @else
      <li> <a href="{{ route('frontend.buyer.paymentPage', ['plan_name' => 'buyer_transformation']) }}"
          style="position: relative; text-indent: 19px;  color: #A8A29E;">
          <img src="{{ asset('img/frontend/lock-menu-icon.svg')}}" class="img-fluid" style="max-width: inherit;
                     margin-left: -3px;
                     position: absolute;
                     top: 7px;
                     left: 10px;" alt="dashboard-icon" style="max-width: inherit; margin-left: -3px;"><span
            style="padding-left: 9px;"> Measure my impact</span></a>
      </li>
      @endif


      <li> <a href="{{ route('frontend.user.favourites') }}" class="{{$favouritesActive}}"> <img
            src="{{ asset('img/frontend/favrate.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Favourites </span></a>
      </li>
    </ul>
    <hr class="menu-brdr">
    <ul>
      <li> <a href="{{ route('frontend.basket.basketDetail') }}" class="{{$basketBuyerActive}}"> <img
            src="{{ asset('img/frontend/basket.svg')}}" class="img-fluid" alt="dashboard-icon"><span> Basket
          </span></a>
      </li>

      <li> <a href="{{ route('frontend.buyer.orderManagement') }}" class="{{$orderManagementBuyerActive}}"> <img
            src="{{ asset('img/frontend/order-manage.svg')}}" class="img-fluid" alt="dashboard-icon"><span>
            Order management </span></a>
      </li>

      <li> <a href="{{ route('frontend.buyer.invoices') }}" class="{{$financialAccountActive}}"> <img
            src="{{ asset('img/frontend/finacne.svg')}}" class="img-fluid" alt="dashboard-icon"><span> Financial
            accounts </span></a>
      </li>

      <li>
        <a href="{{ route('frontend.buyer.profile') }}" class="{{ $profileActive }} {{ $companyProfileClass }}">
          <img src="{{ asset('img/frontend/setting.svg') }}" class="img-fluid" alt="dashboard-icon">
          <span> Company Profile </span>
        </a>
      </li>

      <li> <a href="{{ route('frontend.auth.logout') }}"> <img src="{{ asset('img/frontend/logout-icon.svg')}}"
            class="img-fluid" style="margin-left:5px; height:12px" alt="dashboard-icon"><span> Logout
          </span></a>
      </li>
    </ul>
    <hr class="menu-brdr">
    <div class="user-profiledata">
      <div class="ghhjj">
        <div class="user-img">

          <img
            src="{{ Auth::user()->profile_img ? asset('storage/profile/' . Auth::user()->profile_img) : asset('img/frontend/profile.svg') }}"
            alt="{{ Auth::user()->profile_img ? Auth::user()->profile_img : 'Default Profile' }}" class="img-fluid">
        </div>
        <div class="jenny-profile">
          <p>{{Auth::user()->email}}</p>
        </div>
      </div>
      @if(Auth::user()->role == 'both')
      <div class="supplier">
        <div class="form-check form-switch">
          <label class="form-check-label" for="flexSwitchCheckDefault">Buyer</label>
          <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault"
            @if(request()->segment(1) == 'buyer') checked @endif>
          <label class="form-check-label" for="flexSwitchCheckDefault">Supplier</label>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
@endif
<script>
  const switchElement = document.getElementById('flexSwitchCheckDefault');
   if (switchElement) {
   switchElement.addEventListener('change', function() {
       const isChecked = this.checked;
       const currentSegment = "{{ request()->segment(1) }}";
       if (isChecked && currentSegment === 'supplier') {
           window.location.href = "{{ route('frontend.buyer.dashboard') }}";
       }
       else if (!isChecked && currentSegment === 'buyer') {
           window.location.href = "{{ route('frontend.supplier.dashboard') }}";
       }
   });
   }

   $('#left-menu-toggle').on('click', function () {
     $('body').toggleClass('open-left-menu');
   });


   $(document).ready(function() {
   $('.showSearchPage').click(function() {
   var searchKeyword = $('#searchInputBox').val(); // Get the search keyword from the input box

   $.ajax({
     url: '{{ route("frontend.user.searchData") }}',
     method: 'POST',
     data: {
       _token: '{{ csrf_token() }}',
       keyword: searchKeyword
     },
     beforeSend: function() {
       $(".loderClass").show();
     },
     complete: function() {
       $(".loderClass").hide();
     },
     success: function(response) {
       if (response.success) {
         var newKeywordHtml = `
           <div class="m-icon">
             <h6><img src="{{ asset('img/frontend/magn-glass.svg ')}}" class="img-fluid" alt="mag">
               <span>${searchKeyword}</span>
             </h6>
           </div>`;
         $('#searchInputBox').val('');
         $('.clear-search').show();
         $('#searchHistoryContainer').show().prepend(newKeywordHtml);

         if (response.searchData.length > 0) {
           $('#searchHistoryContainer').empty();
           response.searchData.forEach(function(item) {
             var keywordHtml = `
               <div class="m-icon">
                 <h6><img src="{{ asset('img/frontend/magn-glass.svg ')}}" class="img-fluid" alt="mag">
                   <span>${item.query}</span>
                 </h6>
               </div>`;
             $('#searchHistoryContainer').prepend(keywordHtml);
           });
         } else {
           // Show message when no search data is found
           $('#searchHistoryContainer').html('<p style="color:#8AAA91;">No recent search data found.</p>');
         }

         // Show popular searches
         if (response.popularSearches && response.popularSearches.length > 0) {
           $('#popularSearchesContainer').empty();
           response.popularSearches.forEach(function(item) {
             var popularKeywordHtml = `
               <div class="m-icon">
                 <h6><img src="{{ asset('img/frontend/magn-glass.svg ')}}" class="img-fluid" alt="mag">
                   <span>${item.query}</span> (${item.count} searches)
                 </h6>
               </div>`;
             $('#popularSearchesContainer').prepend(popularKeywordHtml); // Add each popular search to the container
           });
         } else {
           // Show message when no popular searches are found
           $('#popularSearchesContainer').html('<p style="color:#8AAA91;">No popular searches found.</p>');
         }

       } else {
         alert('Failed to save the search keyword.');
       }
     },
     error: function() {
       alert('An error occurred while saving the search keyword.');
     }
   });
   });
   });



</script>