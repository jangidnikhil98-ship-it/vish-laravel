@extends('frontend.layouts.app')
@section('content')

<section class="dashboard">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <section>
            <div class="container-fluid">
                <div class="back-skulist mb-4 ofr-back">
                    <div class="backlist-icon">
                        <img src="{{asset('/img/frontend/arrow-left.svg')}}" class="img-fluid" alt="arrow">
                    </div>
                    <div class="backlist-content">
                        <h6>Back to sku list</h6>
                        <h2>Add new material</h2>
                        <div class="offer-idsuspend">
                            <h6>{{$offerItems->available_material}}</h6>
                            <h6><img src="{{asset('/img/frontend/req-map.svg')}}" class="img-fluid" alt="map"> {{$offerItems->delivery_from}}</h6>
                            <h6>Offer ID # 4859664541</h6>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="ofeer-cricle">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <div class="offer-main mb-2">
                            <h6 style="text-transform: uppercase;">Recieved offer</h6>
                            <input  type='hidden' id='offerID' value={{$offerItems->id}}>
                            <div class="offerStatusMessage" style="display: {{$offerItems->status =='Approved' ? 'block' : 'none'}}; background:#B7F7B3">
                                <p style="color: #024802"><strong>Approved</strong></p>
                            </div>
                            <div class="rcd-material">
                                <p>Material</p>
                                <p><strong>{{$offerItems->available_material}}</strong></p>
                            </div>
                            <div class="rcd-material">

                            </div>
                            <div class="counter-offer">
                                <div class="rcd-material">
                                    <p>Amount needed</p>
                                    <p><strong>{{ number_format($offerItems->offer_amount) }} kg</strong></p>
                                </div>
                                <div class="rcd-material">
                                    <p>Price</p>
                                    <p><strong>£{{ number_format($offerItems->price) }}/kg</strong></p>
                                </div>
                            </div>
                            <div class="counter-offer">
                                <div class="rcd-material">
                                    <p>Delivery From</p>
                                    <p><strong>{{$offerItems->delivery_from}}</strong></p>
                                </div>
                                <div class="rcd-material">
                                    <p>Delivery Cost</p>
                                    <p><strong>{{$offerItems->delivery_cost}}</strong></p>
                                </div>
                            </div>
                            <div class="accept-offer">
                                <a href="javascript:void(0)" id='offerAccept' style="{{ in_array($offerItems->status, ['Approved', 'Rejected']) ? 'pointer-events: none; opacity: 0.5;' : '' }}" class="{{ in_array($offerItems->status, ['Approved', 'Rejected']) ? 'disabled' : '' }}" >ACCEPT OFFER <i class="fa-solid fa-check"></i></a>
                            </div>
                            <div class="sample-offer" style="{{ in_array($offerItems->status, ['Approved', 'Rejected']) ? 'pointer-events: none; opacity: 0.5;' : '' }}">
                                <h2 data-bs-toggle="modal" data-bs-target="#couterChatModal" style="cursor: pointer;">Counteroffer</h2>
                                <h2 style="cursor: pointer;">Accept sample</h2>
                                <h2 id='statusReject' style="cursor: pointer;">Decline</h2>
                            </div>
                        </div>
                        <!--<div class="offer-main mb-2">
                            <h6>Additional information</h6>
                            <ul>
                                <li><strong>Colour: </strong> Assorted</li>
                            </ul>
                            <p><strong>Additional Requirements: </strong> <br>
                            All spools should be made from recycled materials and come in biodegradable packaging. Attaching example of the quality that am expecting.</p>
                            <div class="additional-images">
                                <div class="recyble-materials">
                                    <img src="assets/img/product-4.png" class="img-fluid" alt="product">
                                </div>
                                <div class="recyble-materials">
                                    <img src="assets/img/product-4.png" class="img-fluid" alt="product">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="offer-main mb-2">
                                    <h6>Preferred Offer Locations</h6>
                                    <ul>
                                        <li><strong>Country: </strong>All EU countries</li>
                                        <li><strong>Prefered region:  </strong> Western Europe</li>


                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="offer-main mb-2">
                                    <h6>Material Origin</h6>
                                    <ul>
                                        <li><strong>Italy, Spain, Portugal </strong></li>

                                    </ul>
                                </div>
                            </div>

                        </div>-->
                    </div>
                    <div class="col-md-6">
                     <div class="offerapply-chat">
                        <h2>Offer Log</h2>
                        <div id="chatMessages">
                            @if(!empty($chatMessage))
                                @foreach ($chatMessage as $chatData)
                                    @php
                                        // Ensure $chatData is an object
                                        $chat = (object) $chatData;

                                        $i = $loop->iteration; // Get current loop index

                                        if ($i == 1) {
                                            $isSender = false;
                                            $userImage = $chat->sender['profile_img'] ?? 'default.png';
                                            $userName = $chat->sender['first_name'] ?? 'Unknown';
                                            $userLastName = $chat->sender['last_name'] ?? '';
                                            $designation = ($chat->sender['job_title'] ?? '') . ' of ' . ($chat->sender['company_name'] ?? '');
                                        } else {
                                            $isSender = $chat->sender_id == auth()->id();
                                            $userImage = $isSender ? ($chat->sender['profile_img'] ?? 'default.png') : ($chat->sender['profile_img'] ?? 'default.png');
                                            $userName = $isSender ? ($chat->sender['first_name'] ?? 'Unknown') : ($chat->sender['first_name'] ?? 'Unknown');
                                            $userLastName = $isSender ? ($chat->sender['last_name'] ?? '') : ($chat->sender['last_name'] ?? '');
                                            $designation = $isSender
                                                ? ($chat->sender['job_title'] ?? '') . ' of ' . ($chat->sender['company_name'] ?? '')
                                                : ($chat->sender['job_title'] ?? '') . ' of ' . ($chat->sender['company_name'] ?? '');
                                        }

                                        $chatTime = \Carbon\Carbon::parse($chat->created_at)->format('d M Y, h:i A'); // Format timestamp
                                        $imagePath = asset('storage/profile/' . $userImage);
                                    @endphp

                                    <div class="chat-message {{ $isSender ? 'sender-message' : 'receiver-message' }} {{$chat->receiver['last_name']}}">
                                        <div class="offer-posting-timing">
                                            <div class="offer-posting {{ $isSender ? 'of-tyr' : '' }}">
                                                <span>{{ $isSender ? 'Counter offer' : 'Offer proposition' }}</span>
                                                <ul>
                                                    <li><strong> Proposed Amount: </strong> {{ $chat->message['offer_amount'] ?? 'N/A' }} kg</li>
                                                    <li><strong> Proposed price:  </strong> £{{ $chat->message['price'] ?? '0' }} /kg</li>
                                                    <li><strong> Location: </strong> {{ $chat->message['delivery_from'] ?? 'Unknown' }}</li>
                                                </ul>
                                            </div>
                                            <div class="head-ofc">
                                                <span>{{ $chatTime }}</span>
                                            </div>
                                        </div>

                                        <div class="reply-chatoffer">
                                            <div class="reply-chatoffer-content">
                                                <h2>{{ $userName }} {{ $userLastName }}</h2>
                                                <p>{{ $designation }}</p>
                                            </div>
                                            <div class="reply-chatoffer-content">
                                                <img src="{{ $imagePath }}" class="img-fluid" alt="chat">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>


                     </div>



                    </div>
                </div>
            </div>
        </section>
      </div>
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


   <!-- Modal -->
   <section class="addshiping-popup dashboardpage">
    <div class="modal fade" id="couterChatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="product-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="refund-heading">
                            <img src="{{ asset('img/frontend/delivery-icon.svg') }}" class="img-fluid" alt="delivery">
                            <h2>Counter Message</h2>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id='offerForm'>
                            <input type="hidden" name="supplier_id" id='supplier_id' value="" />
                            <input type="hidden" name="request_id" id='request_id' value="{{$offerItems->request_id}}" />
                            <input type='hidden' name='offer_id' id='couterOffer_id' value="{{$offerItems->id}}" />

                            <div class="mb-3">
                                <label for="offerMaterial" class="form-label">Select available materials</label>
                                <select class="form-select" id='offerMaterial' name="offerMaterial">
                                    <option>Select available materials</option>
                                    @foreach(config('constant.MaterialType') as $key => $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="offerAmount" class="form-label">Offer Amount</label>
                                    <input type="text" class="form-control" id="offerAmount" name="offerAmount" placeholder="Write an requesting number">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="offerPrice" class="form-label">Set Price</label>
                                    <input type="text" class="form-control" id="offerPrice" name="offerPrice" placeholder="e.g., £25">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="deliveryFrom" class="form-label">Delivered from</label>

                                    <select class="form-select" id="deliveryFrom" name="deliveryFrom" >
                                        <option value="" >Select delivered from</option>
                                        @foreach ($countryList as $item)
                                            <option value="{{ $item }}">{{ $item }}</option>
                                        @endforeach
                                      </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="deliveryCost" class="form-label">Delivery cost</label>
                                    <input type="text" class="form-control" id="deliveryCost" name="deliveryCost" placeholder="e.g., £25">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <button type="submit" class="btn stck-ftr">Make an Offer</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


<script>
    $(document).ready(function(){
        var loggedInUserId = @json(Auth::id());
        $('#offerAccept').click(function(){
            let OfferAcceptID =$('#offerID').val();
            OfferStatusUpdate(OfferAcceptID, 'Approved');
        });

        $('#statusReject').click(function(){
            let OfferAcceptID =$('#offerID').val();
            OfferStatusUpdate(OfferAcceptID, 'Rejected');
        });

        $('#deliveryCost, #offerPrice, #offerAmount').on('input', function () {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });

        $(".backlist-icon").click(function() {
             window.history.back();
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


        $("#offerForm").on("submit", function (e) {
            e.preventDefault();

            if ($(this).valid()) {
                var produvtData = new FormData(this);

                $.ajax({
                    url: "{{ route('frontend.buyer.marketplaceRequestDetailCounterOffer') }}",
                    type: "POST",
                    data: produvtData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        $(".loderClass").show();
                    },
                    complete: function () {
                        $(".loderClass").hide();
                    },
                    success: function (response) {
                        if (response.status === true || response.status === "true") {
                            toastr.success(response.message, 'Success');
                            $('#offerForm').trigger('reset');
                            $('#couterChatModal').modal('hide');
                            var baseUrl = "{{ asset('storage/profile/') }}";

                                if (response.chat && response.chat.length > 0) {
                                    let chatContainer = $("#chatMessages");
                                    chatContainer.html(""); // Clear previous messages
                                    let i = 1;
                                    response.chat.forEach(function (chat) {
                                        let isSender = chat.sender_id == loggedInUserId;
                                        let userImage = chat.sender.profile_img || 'default.png';
                                        let userName = chat.sender.first_name;
                                        let userLastName = chat.sender.last_name;
                                        let chatTime = new Date(chat.created_at).toLocaleString(); // Format timestamp
                                        let designation = chat.sender.job_title + ' of ' + (isSender ? chat.sender.company_name : chat.receiver.company_name);

                                        // Construct image path with proper handling of default image
                                        let imagePath = `${baseUrl}storage/profile/${userImage}`;

                                        // Chat message HTML
                                        let chatHtml = `
                                            <div class="chat-message ${isSender ? 'sender-message' : 'receiver-message'}">
                                                <div class="offer-posting-timing">
                                                    <div class="offer-posting ${isSender ? 'of-tyr' : ''}">
                                                        <span>${isSender ? 'Counter offer' : 'Offer proposition'}</span>
                                                        <ul>
                                                            <li><strong> Proposed Amount: </strong> ${chat.message.offer_amount} kg</li>
                                                            <li><strong> Proposed price: </strong> £${chat.message.price} /kg</li>
                                                            <li><strong> Location: </strong>${chat.message.delivery_from}</li>
                                                        </ul>
                                                    </div>
                                                    <div class="head-ofc">
                                                        <span>${chatTime}</span>
                                                    </div>
                                                </div>

                                                <div class="reply-chatoffer">
                                                    <div class="reply-chatoffer-content">
                                                        <h2>${userName} ${userLastName}</h2>
                                                        <p>${designation}</p>
                                                    </div>
                                                    <div class="reply-chatoffer-content">
                                                        <img src="${imagePath}" class="img-fluid" alt="chat">
                                                    </div>
                                                </div>
                                            </div>
                                        `;
                                        chatContainer.append(chatHtml);
                                        i++;
                                    });

                                        // Scroll to the latest message
                                        chatContainer.scrollTop(chatContainer[0].scrollHeight);
                                }

                        } else {
                                toastr.error(response.message);
                            }
                        },

                    error: function (xhr) {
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

        function OfferStatusUpdate(offerID, offerStatus) {
            $.ajax({
                url: "{{ route('frontend.buyer.marketplaceRequestDetailOfferUpdate') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    offerID: offerID,
                    offerStatus: offerStatus
                },
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function () {
                    $(".loderClass").hide();
                },
                success: function (response) {
                    if (response.success) {
                        if (response.data.status === 'Approved') {
                            toastr.success("Offer Request Approved Successfully.");
                            $('.offerStatusMessage').show();
                        } else {
                            toastr.success("Offer Request Declined Successfully.");
                        }
                        $(".sample-offer").css({
                                "pointer-events": "none",
                                "opacity": "0.5"
                        });

                        $("#offerAccept").css({
                            "pointer-events": "none",
                            "opacity": "0.5",
                            "color": "#ccc"
                        }).addClass("disabled");
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function (xhr) {
                    console.error("Error:", xhr.responseText);
                    toastr.error("Failed to update offer status.");
                }
            });
        }

    });
</script>
@endsection
