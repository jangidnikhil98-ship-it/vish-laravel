@extends('frontend.layouts.app')
@section('content')
<!-- Blog Single Hero Section -->
<section class="inner-banner">
    <h2>{{$innerblog->title}}</h2>
</section>

<!-- Blog Single Content -->
<div class="container">
    <div class="blog-single-container">
        @if(!empty($innerblog) && $innerblog->count() > 0)
        <div class="blog-meta-single">
            <span>
                <i class="far fa-calendar-alt"></i>
                {{ \Carbon\Carbon::parse($innerblog->published_date)->format('F j, Y') }}
            </span>
        </div>
        <div class="blog-single-content">
            <div class="blog-image-single">
                <img src="{{ asset($innerblog->image) }}" alt="Blog Image">
            </div>
            <div class="blog-text-single">
                <h1>{{$innerblog->title}}</h1>
                <p>{{ strip_tags($innerblog->description) }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection