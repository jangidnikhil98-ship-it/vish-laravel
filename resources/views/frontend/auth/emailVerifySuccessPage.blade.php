@extends('frontend.layouts.outer')
@section('content')
<section class="login pt-0 verifyPage">
    <div class="login-inner">
        <div class="container">
            <div class="row py-5 justify-content-center">
                <div class="col-lg-6 loginpl-100 col-md-10 mb-5 mb-lg-0 log-text">
                    <div class="sign-content">
                        <div class="sign-in">
                            <h2>Sign Up</h2>
                            <p>I have an account, I want to <a href="{{route('frontend.auth.loginForm')}}"> Sign in </a></p>
                        </div>
                        <div class="welcome">
                            <h1>Begin Your Journey</h1>
                        </div>
                        <div class="log-access">
                            <p>Start your journey on the premium circular economy platform, dedicated to advancing
                                sustainability in the apparel
                                sector. For more information, a personalised demo or to chat with our sustainability
                                experts, please <a href="{{route('frontend.page.contactUs')}}"> contact us</a>.
                            </p>
                            <p class="need">If you’d like to chat with our team directly, <br>
                                please contact us on <span>+44 (0) 20 8064 0327</span></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-10 mb-3 mb-lg-0 d-flex justify-content-center">
                    <div class="sign-content-from signupform">
                        <div class="inner-login-from">
                            <div>
                                <h3 class="mb-3">
                                    <span>I’m a </span>
                                    <a href="javascript:void(0)" class="active">buyer</a>
                                    <a href="javascript:void(0)">Supplier</a>
                                    <a href="javascript:void(0)">BOTH</a>
                                </h3>
                            </div>
                            <form id="formValidation">
                                <div class="verficationtext">
                                    <h3>Your email has been verified successfully. You can now log in and access the
                                        web app.</h3>

                                    <div class="login-btn">
                                        <div class="login-detailbtn">
                                            <button type="submit" id="loginbutton"> <a
                                                    href="{{ route('frontend.auth.loginForm') }}">Return to sign
                                                    in</a></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="verifysuccesspage">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection