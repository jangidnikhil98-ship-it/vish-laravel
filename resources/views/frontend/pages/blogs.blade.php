@extends('frontend.layouts.app')
@section('content')
<!-- Blog Hero Section -->
<section class="blog-hero">
    <div class="container">
        <h1>Our Blog</h1>
        <p>Discover the latest trends, tips, and inspiration from our team of experts in fashion and lifestyle.</p>
    </div>
</section>

<!-- Blog Content -->
<div class="blog-container">
    <div class="blog-grid">
        <!-- Blog Post 1 -->
        <article class="blog-card">
            <div class="blog-image">
                <img src="https://images.unsplash.com/photo-1492707892479-7bc8d5a4ee93?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Blog Post">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="far fa-calendar-alt"></i> June 15, 2023</span>
                    <span><i class="far fa-comments"></i> 5 Comments</span>
                </div>
                <h3><a href="blog-single.html">The Ultimate Guide to Summer Fashion Trends</a></h3>
                <p>Discover the must-have styles and accessories that will dominate this summer season and how to incorporate them into your wardrobe.</p>
                <a href="blog-single.html" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </article>

        <!-- Blog Post 2 -->
        <article class="blog-card">
            <div class="blog-image">
                <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Blog Post">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="far fa-calendar-alt"></i> June 10, 2023</span>
                    <span><i class="far fa-comments"></i> 12 Comments</span>
                </div>
                <h3><a href="blog-single.html">How to Style Denim for Every Occasion</a></h3>
                <p>From casual Fridays to night out, learn how to transform your denim pieces to suit any event or mood.</p>
                <a href="blog-single.html" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </article>

        <!-- Blog Post 3 -->
        <article class="blog-card">
            <div class="blog-image">
                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Blog Post">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="far fa-calendar-alt"></i> June 5, 2023</span>
                    <span><i class="far fa-comments"></i> 8 Comments</span>
                </div>
                <h3><a href="blog-single.html">Sustainable Fashion: Our Commitment to the Environment</a></h3>
                <p>Learn about our new eco-friendly collection and how we're reducing our environmental impact through sustainable practices.</p>
                <a href="blog-single.html" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </article>

        <!-- Blog Post 4 -->
        <article class="blog-card">
            <div class="blog-image">
                <img src="https://images.unsplash.com/photo-1551232864-3f0890e580d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Blog Post">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="far fa-calendar-alt"></i> May 28, 2023</span>
                    <span><i class="far fa-comments"></i> 3 Comments</span>
                </div>
                <h3><a href="blog-single.html">Accessorizing 101: Elevate Your Outfit</a></h3>
                <p>Simple tips and tricks to take your outfit from basic to stunning with the right accessories.</p>
                <a href="blog-single.html" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </article>

        <!-- Blog Post 5 -->
        <article class="blog-card">
            <div class="blog-image">
                <img src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Blog Post">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="far fa-calendar-alt"></i> May 20, 2023</span>
                    <span><i class="far fa-comments"></i> 7 Comments</span>
                </div>
                <h3><a href="blog-single.html">The Perfect Capsule Wardrobe for Busy Professionals</a></h3>
                <p>Create a minimalist wardrobe that saves you time and always looks polished with these essential pieces.</p>
                <a href="blog-single.html" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </article>

        <!-- Blog Post 6 -->
        <article class="blog-card">
            <div class="blog-image">
                <img src="https://images.unsplash.com/photo-1554412933-514a83d2f3c8?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Blog Post">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="far fa-calendar-alt"></i> May 15, 2023</span>
                    <span><i class="far fa-comments"></i> 10 Comments</span>
                </div>
                <h3><a href="blog-single.html">Seasonal Color Analysis: Find Your Perfect Palette</a></h3>
                <p>Discover which colors complement your natural features and how to incorporate them into your wardrobe.</p>
                <a href="blog-single.html" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </article>
    </div>

    <!-- Pagination -->
    <div class="pagination">
        <a href="#"><i class="fas fa-chevron-left"></i></a>
        <a href="#" class="active">1</a>
        <a href="#">2</a>
        <a href="#">3</a>
        <a href="#"><i class="fas fa-chevron-right"></i></a>
    </div>
</div>
@endsection