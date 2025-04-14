@extends('frontend.layouts.app')
@section('content')
<section class="dashboard pt-0 detailspage ">
  <div class="container-fluid px-4">
    <div class="product-self">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">


        <section class="suspend-offer wool-seld-supplyer">
          <div class="container-fluid">
            <div class="row">

              <div class="offer-code whosale">
                <h2>Respond to request Wool Selvedge</h2>
              </div>
            </div>
          </div>
        </section>

        <section class="ofeer-cricle ">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-6">
                <div class="offer-main mb-2">
                  <h6>Main information</h6>
                  <ul>
                    <li><strong>Material type: </strong> {{$requestItems->material_type}}</li>
                    <li><strong>Requested Amount: </strong>{{ number_format($requestItems->weight) }}  kg</li>

                    <li><strong>Set Price: </strong> £{{$requestItems->price_recommendation}} /kg</li>
                    <li><strong>Delivery to:</strong> {{$requestItems->address->country}}, {{$requestItems->address->city}}</li>

                  </ul>
                </div>
                <div class="offer-main mb-2">
                  <h6>Additional information</h6>
                  <ul>
                    <li><strong>Colour: </strong> Assorted</li>
                  </ul>
                  <p><strong>Additional Requirements: </strong> <br>
                    {{$requestItems->additional_requirements}}
                   </p>
                  <div class="additional-images">
                    <div class="recyble-materials">
                        <img src="{{ $requestItems->image ? asset('storage/requests/'.$requestItems->image) : asset('img/frontend/parod-1.png') }}"
                        class="img-fluid" alt="product">
                    </div>
                    <div class="recyble-materials">
                     <!-- <img src="assets/img/product-4.png" class="img-fluid" alt="product">-->
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="offer-main mb-2">
                      <h6>Preferred Offer Locations</h6>
                      <ul>
                        <li><strong>Country: </strong>{{$requestItems->country}}</li>
                        <li><strong>Prefered region: </strong> {{$requestItems->region}}</li>


                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="offer-main mb-2 gtyh">
                      <h6>Material Origin</h6>
                      <ul>
                        <li><strong>{{$requestItems->material_origin}} </strong></li>

                      </ul>
                    </div>
                  </div>

                </div>
                <div>
                  <div class="userpersonal-detailfrom-supd mb-3">
                    <h2>Delivery address</h2>
                    <p>Indicate the country or region where the material or product originates. This information is important
                      for compliance with trade regulations and customs declarations. </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="produc-type">
                          <label for="exampleInputEmail1" class="form-label">Country of Origin</label>
                         <div class="appearnc-arrow">
                            <select class="form-select" id="edit-country" name="country" required>
                                <option value="">Choose Locations</option>
                                @foreach ($countryList as $item)
                                    <option value="{{ $item }}" {{ $requestItems->material_origin == $item ? 'selected' : '' }} >{{ $item }}</option>
                                @endforeach
                              </select>

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="offer-boxdry">
                  <div class="your-offer">
                    <span>
                      <h6>Your offer </h6>
                    </span>
                  </div>
                  <form id='offerForm'>
                    <input type="hidden" name="supplier_id" id='supplier_id' value="{{ auth()->id() }}" />
                    <input type="hidden" name="request_id" id='request_id' value="{{ $requestItems->id }}" />
                    <div class="col-xl-12">
                        <div class="produc-type">
                        <label for="offerMaterial" class="form-label">Select available materials</label>
                        <div class="appearnc-arrow">
                            <select class="form-select" aria-label="Default select example" id='offerMaterial' name="offerMaterial">
                                <option value=''>Select available materials</option>
                                @foreach(config('constant.MaterialType') as $key => $type)
                                    <option value="{{ $type }}"  {{ $requestItems->material_type == $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="produc-type">
                                <label for="offerAmount" class="form-label">Offer Amount</label>
                                <input type="text" class="form-control" id="offerAmount" name="offerAmount" placeholder="Write an requesting number">
                            </div>
                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="produc-type">
                                <label for="offerPrice" class="form-label">Set Price</label>
                                <input type="text" class="form-control" id="offerPrice" name="offerPrice" placeholder="e.g., £25">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                            <label for="deliveryFrom" class="form-label">Delivered from</label>
                            <select class="form-select" id="deliveryFrom" name="deliveryFrom" >
                                <option value="" >Select delivered from</option>
                                @foreach ($countryList as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                              </select>
                        </div>
                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                            <label for="deliveryFrom" class="form-label">Delivery cost</label>
                            <input type="text" class="form-control" id="deliveryCost" name= 'deliveryCost' placeholder="e.g., £25">
                        </div>
                        </div>
                    </div>



                    @if($requestItems->status == 'Approved' || optional($requestItems->requestOffers->first())->status == 'Rejected')

                    @else
                        <div class="me-lb">
                            <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone" data-dropzone-url="http://">
                                <div class="dz-default dz-message">
                                    <button type="submit" class="material">Make an offer</button>
                                </div>
                            </div>
                        </div>
                    @endif

                  </form>

                </div>
                <div class="not-offeryet">
                  <h6>Offer</h6>
                </div>




                <div class="offerapply-chat">
                    <h2>Offer Log</h2>
                    <div id=chatMessages>
                        @if ($chatMessage->isNotEmpty())
                            @foreach ( $chatMessage as $chat )
                                @if($chat->sender_id == auth()->id())
                                    <div class="offer-chat {{ $chat->sender_id == auth()->id() ? 'supplierOffer' : 'buyerOffer' }}">
                                        <div class="reply-chatoffer">
                                            <div class="reply-chatoffer-content">
                                            <h2>{{$chat->sender->first_name}} {{$chat->sender->last_name}}</h2>
                                            <!--<p>The ordering party</p>-->
                                            </div>
                                            <div class="reply-chatoffer-content">
                                                <img src="{{$chat->sender->profile_img ? asset('storage/profile/' . $chat->sender->profile_img) : asset('img/frontend/offer-accept.png') }}" class="img-fluid" alt="chat">
                                            </div>
                                        </div>
                                        <div class="offer-posting-timing">
                                            <div class="offer-posting of-tyr">
                                            <span>Offer proposition</span>
                                            <ul>
                                                <li><strong> Proposed Material: </strong> {{ $chat->message['available_material'] }} </li>
                                                <li><strong> Proposed Amount: </strong> {{ number_format($chat->message['offer_amount']) }} kg</li>
                                                <li><strong> Proposed price: </strong> £{{ number_format($chat->message['price']) }} /kg</li>
                                                <li><strong> Location: </strong>{{ $chat->message['delivery_from']}}</li>
                                                <li><strong> Delivery: </strong>£{{$chat->message['delivery_cost']}} </li>
                                            </ul>
                                            </div>
                                            <div class="head-ofc">
                                                <!--<span>2024-04-30 <br>12:36 pm</span>-->
                                                <span>{{ $chat->created_at->format('Y-m-d') }} <br> {{ $chat->created_at->format('h:i A') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                <div class="offer-chat buyerOffer">
                                    <div class="reply-chatoffer">
                                        <div class="reply-chatoffer-content">
                                        <h2>{{$chat->sender->first_name}} {{$chat->sender->last_name}}</h2>
                                        <!--<p>The ordering party</p>-->
                                        </div>
                                        <div class="reply-chatoffer-content">
                                            <img src="{{ $chat->sender->profile_img ? asset('storage/profile/' . $chat->sender->profile_img) : asset('img/frontend/offer-accept.png') }}" class="img-fluid" alt="chat">
                                        </div>
                                    </div>
                                    <div class="offer-posting-timing">
                                        <div class="offer-posting ">
                                        <span>Counter Offer</span>
                                        <ul>
                                            <li><strong> Proposed Material: </strong> {{ $chat->message['available_material'] }} </li>
                                            <li><strong> Proposed Amount: </strong> {{ number_format($chat->message['offer_amount']) }} kg</li>
                                            <li><strong> Proposed price: </strong> £{{ number_format($chat->message['price']) }} /kg</li>
                                            <li><strong> Location: </strong>{{ $chat->message['delivery_from']}}</li>
                                            <li><strong> Delivery: </strong>£{{$chat->message['delivery_cost']}} </li>
                                        </ul>
                                        </div>
                                        <div class="head-ofc">
                                            <!--<span>2024-04-30 <br>12:36 pm</span>-->
                                            <span>{{ $chat->created_at->format('Y-m-d') }} <br> {{ $chat->created_at->format('h:i A') }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @if ($chat->offer_id == $requestItems->id && $requestItems->status == 'Approved')
                                  <div style="
                                                background: #34D399;
                                                border-radius: 6px;
                                                padding: 10px 0px 10px 0px;
                                                color: #fff;
                                                text-transform: uppercase;
                                                font-size: 12px;
                                                font-weight: 450;
                                                line-height: 22px;
                                                text-align: center;
                                                margin-top: 15px;
                                    ">
                                    <p style="margin: 0">Approved</p>
                                  </div>
                                @endif

                            @endforeach
                        @endif
                  </div>
              </div>


            </div>
          </div>
        </section>
      </div>
    </div>
    <div class="loaded loderClass" style="display:none">
        <div id="loader-wrapper" style="visibility: visible;">
          <div id="loader"></div>
          <div class="loader-section section-left"></div>
          <div class="loader-section section-right"></div>
        </div>
      </div>
</section>
<script>
    $(document).ready(function(){
        $('#deliveryCost, #offerPrice, #offerAmount').on('input', function () {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });

        $("#offerForm").validate({
            rules: {
                offerMaterial: { required: true },
                offerAmount: {required: true},
                offerPrice: { required: true },
                deliveryFrom: { required: true},
                deliveryCost: { required: true },
            },
            messages: {
                offerMaterial: { required: 'Please select a material type.' },
                offerAmount: {required: 'Please provide offer amount.'},
                offerPrice: { required: 'Please provide price.' },
                deliveryFrom: { required: 'Please provide delivery from detail.'},
                deliveryCost: { required: 'Please provide delivery cost .' },
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            }
        });
        var authUserId = @json(Auth::id());
        // Handle form submission via AJAX
        $("#offerForm").on("submit", function (e) {
                e.preventDefault();
            if ($(this).valid()) {
                var produvtData = new FormData(this);

                $.ajax({
                    url: "{{ route('frontend.supplier.marketplaceRequestsDataStore') }}",
                    type: "POST",
                    data: produvtData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $(".loderClass").show();
                    },
                    complete: function() {
                        $(".loderClass").hide();
                    },
                    success: function(response) {
                        if (response.status === true || response.status === "true") {
                                toastr.success(response.message,'Success');
                                $('#offerForm').trigger('reset');
                               // var baseUrl = "{{ asset('storage/profile/') }}";
                               var baseUrl = "{{ asset('') }}";

                                if (response.chat && response.chat.length > 0) {
                                    let chatContainer = $("#chatMessages");
                                    chatContainer.html(""); // Clear existing messages

                                    response.chat.forEach(function(chat) {
                                        let isSender = chat.sender_id === authUserId; // Use your logged-in user ID here
                                        let chatClass = isSender ? 'supplierOffer' : 'buyerOffer';
                                        let offerType = isSender ? 'Offer proposition' : 'Counter Offer';

                                        let profileImage = chat.sender.profile_img
                                            ? `${baseUrl}storage/profile/${chat.sender.profile_img}`
                                            : `${baseUrl}img/frontend/offer-accept.png`;

                                        let chatHtml = `
                                            <div class="offer-chat ${chatClass}">
                                                <div class="reply-chatoffer">
                                                    <div class="reply-chatoffer-content">
                                                        <h2>${chat.sender.first_name} ${chat.sender.last_name}</h2>
                                                    </div>
                                                    <div class="reply-chatoffer-content">
                                                        <img src="${profileImage}" class="img-fluid" alt="chat">
                                                    </div>
                                                </div>
                                                <div class="offer-posting-timing">
                                                    <div class="offer-posting ${isSender ? 'of-tyr' : ''}">
                                                        <span>${offerType}</span>
                                                        <ul>
                                                            <li><strong> Proposed Material: </strong> ${chat.message.available_material ?? ''} </li>
                                                            <li><strong> Proposed Amount: </strong> ${numberFormat(chat.message.offer_amount)} kg</li>
                                                            <li><strong> Proposed price: </strong> £${numberFormat(chat.message.price)} /kg</li>
                                                            <li><strong> Location: </strong> ${chat.message.delivery_from ?? ''}</li>
                                                            <li><strong> Delivery: </strong> £${numberFormat(chat.message.delivery_cost)}</li>
                                                        </ul>
                                                    </div>
                                                    <div class="head-ofc">
                                                        <span>${formatDate(chat.created_at)} <br> ${formatTime(chat.created_at)}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        `;

                                        chatContainer.append(chatHtml);
                                    });
                                } else {
                                    $("#chatMessages").html("<p>No chat messages available.</p>");
                                }

                            // if (response.chat && response.chat.length > 0) {
                            //     let chatContainer = $("#chatMessages");
                            //     chatContainer.html(""); // Clear previous messages
                            //     let i =1;
                            //     response.chat.forEach(function (chat) {
                            //         let isSender = '';
                            //         let userImage = '';
                            //         let userName = '';
                            //         let userLastName = '';
                            //         let chatTime = ''; // Format timestamp
                            //         let degination='';
                            //         if(i ==1){
                            //             isSender = false;
                            //             userImage = chat.sender.profile_img;
                            //             userName = chat.sender.first_name;
                            //             userLastName = chat.sender.last_name;
                            //             degination =chat.sender.job_title + ' of ' + chat.sender.company_name;
                            //             chatTime = new Date(chat.created_at).toLocaleString(); // Format timestamp
                            //         }else{
                            //             isSender = chat.sender_id == loggedInUserId;
                            //             userImage = isSender ? chat.sender.profile_img : chat.receiver.profile_img;
                            //             userName = isSender ? chat.sender.first_name : chat.receiver.first_name;
                            //             userLastName = isSender ? chat.sender.last_name : chat.receiver.last_name;
                            //             degination =isSender ? chat.sender.job_title + ' of ' + chat.sender.company_name : chat.receiver.job_title + ' of ' + chat.receiver.company_name
                            //             chatTime = new Date(chat.created_at).toLocaleString(); // Format timestamp
                            //         }
                            //         let imagePath = `${baseUrl}/${userImage || 'default.png'}`;
                            //         let chatHtml = `<div class="chat-message ${isSender ? 'sender-message' : 'receiver-message'}">
                            //             <div class="offer-posting-timing">
                            //                 <div class="offer-posting ${isSender ? 'of-tyr' : ''} ">
                            //                     <span>${isSender ? 'Counter offer' : 'Offer proposition'}</span>
                            //                     <ul>
                            //                         <li><strong> Proposed Amount: </strong> ${chat.message.offer_amount} kg</li>
                            //                         <li><strong> Proposed price:  </strong> £${chat.message.price} /kg</li>
                            //                         <li><strong> Location:   </strong>${chat.message.delivery_from}</li>
                            //                     </ul>
                            //                 </div>
                            //                 <div class="head-ofc">
                            //                     <span>${chatTime}</span>
                            //                 </div>
                            //             </div>

                            //             <div class="reply-chatoffer">
                            //                 <div class="reply-chatoffer-content">
                            //                     <h2>${userName} ${userLastName}</h2>
                            //                     <p>${degination}</p>
                            //                 </div>
                            //                 <div class="reply-chatoffer-content">
                            //                      <img src="${imagePath}" class="img-fluid" alt="chat">
                            //                 </div>
                            //             </div>
                            //         </div>`;



                            //         chatContainer.append(chatHtml);
                            //         i++;
                            //     });

                            //     // Scroll to the latest message
                            //     chatContainer.scrollTop(chatContainer[0].scrollHeight);
                            // }
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 419) {
                            toastr.error('Session expired. Please log in again.');
                            location.reload();
                        } else {
                            toastr.error('An error occurred.');
                            console.error('An error occurred:', xhr);
                        }
                    }
                });
            }
        });
    })

    // Helper functions to format date, time, and numbers
    function formatDate(dateString) {
        let date = new Date(dateString);
        return date.toISOString().split('T')[0];
    }

    function formatTime(dateString) {
        let date = new Date(dateString);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: true });
    }

    function numberFormat(num) {
        return num ? num.toLocaleString() : '0';
    }

</script>



@endsection

