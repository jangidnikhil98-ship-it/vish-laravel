@extends('frontend.layouts.app')
@section('content')

<section class="dashboard">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <section class="suspend-offer">
          <div class="container-fluid">
            <div class="row">
              <div class="wool-seldvege">
                <div class="offer-code">
                  <h2>{{$requestDetail->material_type}}</h2>
                  <span>Offer code: 4859664541</span>
                </div>
                <div class="suspend-offer-btn">
                  <div class="me-lb">
                    <a href="javascript:void(0)">Suspend offer <img src="{{ asset('img/frontend/circle-plus.svg')}}" alt="plus"
                        class="img-fluid"></a>
                  </div>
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
                  <h6>Main information</h6>
                  <ul>
                    <li><strong>Material type: </strong> {{$requestDetail->material_type}}</li>
                    <li><strong>Requested Amount: </strong> {{number_format($requestDetail->weight)}} kg</li>

                    <li><strong>Set Price: </strong> £{{$requestDetail->price_recommendation}} /kg</li>
                    <li><strong>Delivery to:</strong> {{$requestDetail->address->country}}, {{$requestDetail->address->city}}</li>

                  </ul>
                </div>
                <div class="offer-main mb-2">
                  <h6>Additional information</h6>
                  <ul>
                    <li><strong>Colour: </strong> Assorted</li>
                  </ul>
                  <p><strong>Additional Requirements: </strong> <br>
                    {{$requestDetail->additional_requirements}}</p>
                  <div class="additional-images">
                    <div class="recyble-materials">
                      <img src="{{ $requestDetail->image != '' ? asset('storage/requests/'.$requestDetail->image) : asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="offer-main mb-2">
                      <h6>Preferred Offer Locations</h6>
                      <ul>
                        <li><strong>Country: </strong>{{$requestDetail->country}}</li>
                        <li><strong>Prefered region: </strong> {{$requestDetail->region}}</li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="offer-main mb-2 gtyh">
                      <h6>Material Origin</h6>
                      <ul>
                        <li><strong>{{$requestDetail->material_origin }}</strong></li>
                      </ul>
                    </div>
                  </div>

                </div>
              </div>

              <div class="col-md-6">
                <div class="ofr-content">
                  <span>Offers</span>
                </div>
                @if ($offerItems->isNotEmpty())
                    <div class="offer-approveddecil">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">
                                    All {{$offerItems->count()}}
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">
                                    Approved {{$countsOfferItems['Approved']}}
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">
                                    Declined {{$countsOfferItems['Rejected']}}
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            @foreach ($offerItems as $item)
                                <div class="produc-deliverycountry-ads" data-req-id={{$item->id}} style="cursor: pointer;">
                                    <div class="supl-offer">
                                        <div class="ty-offer">
                                            <h6><img src="{{ asset('img/frontend/req-map.svg') }}" class="img-fluid" alt="map">{{ $item->delivery_from }}</h6>
                                            <h2>{{ $item->available_material }}</h2>
                                        </div>
                                        @if($item->status == 'Approved')
                                            <div class="offer-approved-d">
                                                <a href="javascript:void(0)">Approved</a>
                                            </div>
                                        @elseif ($item->status == 'Rejected')
                                        <div class="offer-approved-d" >
                                            <a href="javascript:void(0)" style="background: #ef1a36">Declined</a>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="supl-offert">
                                        <div class="amnt-erkg">
                                            <h6>Amount</h6>
                                            <h2>{{ number_format($item->offer_amount) }} kg</h2>
                                        </div>
                                        <div class="amnt-erkg">
                                            <h6>PRICE</h6>
                                            <h2>£{{ $item->price }} /kg</h2>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            @foreach ($offerItems as $item)
                                @if($item->status == 'Approved')
                                    <div class="produc-deliverycountry-ads" data-req-id={{$item->id}}>
                                        <div class="supl-offer">
                                            <div class="ty-offer">
                                                <h6><img src="{{ asset('img/frontend/req-map.svg') }}" class="img-fluid" alt="map">{{ $item->delivery_from }}</h6>
                                                <h2>{{ $item->available_material }}</h2>
                                            </div>
                                            <div class="offer-approved-d">
                                                <a href="javascript:void(0)">Approved</a>
                                            </div>
                                        </div>
                                        <div class="supl-offert">
                                            <div class="amnt-erkg">
                                                <h6>Amount</h6>
                                                <h2>{{ number_format($item->offer_amount) }} kg</h2>
                                            </div>
                                            <div class="amnt-erkg">
                                                <h6>PRICE</h6>
                                                <h2>£{{ $item->price }} /kg</h2>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            @foreach ($offerItems as $item)
                                @if($item->status == 'Rejected')
                                    <div class="produc-deliverycountry-ads" data-req-id={{$item->id}}>
                                        <div class="supl-offer">
                                            <div class="ty-offer">
                                                <h6><img src="{{ asset('img/frontend/req-map.svg') }}" class="img-fluid" alt="map">{{ $item->delivery_from }}</h6>
                                                <h2>{{ $item->available_material }}</h2>
                                            </div>
                                        </div>
                                        <div class="supl-offert">
                                            <div class="amnt-erkg">
                                                <h6>Amount</h6>
                                                <h2>{{ number_format($item->offer_amount) }} kg</h2>
                                            </div>
                                            <div class="amnt-erkg">
                                                <h6>PRICE</h6>
                                                <h2>£{{ $item->price }} /kg</h2>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="waiting-latestoffer">
                    <div class="dftg-offer">
                        <h6>Awaiting offers</h6>
                        <p>Let's change that! Click below to create your first material request and start tailoring your procurement
                        to your needs.</p>
                    </div>
                    </div>
                @endif
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</section>

<script>
    $(document).ready(function(){
        $('.produc-deliverycountry-ads').click(function(){
            let reqID =$(this).attr('data-req-id');

            window.location.href ='/buyer/marketplace-request-detail-offer/?id='+reqID;
        })
    })
</script>
@endsection
