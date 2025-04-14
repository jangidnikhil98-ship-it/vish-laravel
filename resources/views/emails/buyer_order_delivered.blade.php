@component('mail::layout')
    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            <!-- header here -->
            <div>
                <img src="{{ config('app.url') }}img/frontend/image_logo.svg" alt="" class="img-fluid footer-logo"
                style="width:200px;height: auto;">
            </div>
        @endcomponent
    @endslot

    {{-- Body --}}


    {!! $content !!}

    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            © {{ date('Y') }} {{ config('app.name') }}
        @endcomponent
    @endslot
@endcomponent
