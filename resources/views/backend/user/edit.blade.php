@extends('backend.layouts.app')

@section('content')

        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                        <h3>Edit Buyer Profile</h3>
                    </div>
                    <div class="col-5 d-none d-xl-block">
                    </div>
                    <div class="col-xl-3 col-sm-5 box-col-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-home')}}"></use>
                                    </svg></a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{route('admin.buyers-list')}}">Buyer</a></li>
                            <li class="breadcrumb-item active">Edit Profile</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="edit-profile">
                <div class="row">
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <div class="col-xl-12">
                        <form class="card" method="POST" action="{{ route('admin.user.updateDetails',$user->id) }}">
                            @csrf
                            <div class="card-header pb-0">
                                <h4 class="card-title mb-0">Edit Profile</h4>
                                <div class="card-options">
                                    <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                                            class="fe fe-chevron-up"></i></a>
                                    <a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">First Name</label>
                                            <input class="form-control @error('first_name') is-invalid @enderror" type="text" name="first_name"
                                                value="{{ old('first_name', $user->first_name) }}" placeholder="First Name">
                                            @error('first_name')
                                            <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Last Name</label>
                                            <input class="form-control @error('last_name') is-invalid @enderror" type="text" name="last_name"
                                                value="{{ old('last_name', $user->last_name) }}" placeholder="Last Name">
                                            @error('last_name')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Phone</label>
                                            <input  id="phone" class="form-control @error('phone') is-invalid @enderror" type="text" name="phone"
                                                value="{{ old('phone', $user->phone) }}" placeholder="Phone Number"  maxlength="15">
                                            @error('phone')
                                            <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                            <input type="hidden" id="countryCode" name="countryCode"
                                                value="{{ old('countryCode',$user->country_code) ?: '44' }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group pos-rel">
                                            <label for="">City test</label>
                                            {{
                                                html()->select(
                                                    'city',
                                                    $errors->has('city')
                                                        ? [old('city') => $cityList[old('city')] ?? __('Select City')]
                                                        : ['' => __('Select City')] + $cityList,
                                                    old('city', $cityID ?? null)
                                                )
                                                ->id('city')
                                                ->class('form-select')
                                                ->attribute('maxlength', 191)
                                            }}
                                            @error('city')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>



                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button class="btn btn-primary" type="submit">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .iti{
                display:block;
            }

           .iti__flag{
            display: none;
           }
        </style>

<script src="{{asset('js/frontend/intlTelInput.min.js') }}"></script>
<script>
    $(document).ready(function () {

        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        var telPhone = document.querySelector("#phone");
        var countryCode = '{{$user->country_code}}';
        var iti=  window.intlTelInput(telPhone,({
            initialCountry: 'gb', // Set default country
            separateDialCode: true,
            containerClass:"phoneClass",
            loadUtilsOnInit: true,
        }));

        $('.iti__country').each(function () {
                var dialCode = $(this).attr("data-dial-code");
                var countryCodeName = $(this).attr("data-country-code");
                if (dialCode == countryCode) {
                    iti.setCountry(countryCodeName);
                }
        });

        $('#phone').on('countrychange', function() {
            let countryCode = iti.getSelectedCountryData().dialCode;
            $('#countryCode').val(countryCode);
        });

    });
</script>

@endsection
