@extends('frontend.layouts.app')
@section('content')
<!-- Blog Hero Section -->


<!-- Blog Content -->

<section class="inner-banner">
    <h2>Our Blog
    </h2>
    <p>Stay updated with our latest posts on fashion, lifestyle, and more.</p>
</section>
<div class="blog-container">
    <div class="blog-grid">
        <!-- Blog Post 1 -->
        @if(!empty($blogs) && $blogs->count() > 0)
        @foreach ($blogs as $blogData)
        <article class="blog-card">
            <div class="blog-image">
                <img src="{{ asset($blogData->image) }}" alt="Blog Post">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span>
                        <i class="far fa-calendar-alt"></i>
                        {{ \Carbon\Carbon::parse($blogData->published_date)->format('F j, Y') }}
                    </span>
                </div>
                <h3><a href="blog-single.html">{{$blogData->title}}</a></h3>
                <p>{{ strip_tags($blogData->description) }}</p>
                <a href="blog-single.html" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </article>
        @endforeach
        @endif
    </div>


    <!-- Pagination -->
    <div class="pagination">
       {{ $blogs->links('pagination::bootstrap-4') }}
    </div>
</div>


@endsection