@extends('frontend.layouts.app')
@section('content')
<style>
    .blog-single-hero {
        background: #feedf7;
        padding: 60px 0;
        text-align: center;
    }

    .blog-single-hero h1 {
        color: #160e4b;
        font-size: 40px;
        margin-bottom: 15px;
    }

    .blog-single-hero p {
        color: #757f95;
        font-size: 18px;
        max-width: 700px;
        margin: 0 auto;
    }

    .blog-single-container {
        max-width: 800px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .blog-single-content img {
        width: 100%;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .blog-meta-single {
        color: #757f95;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .blog-meta-single span {
        margin-right: 15px;
    }

    .blog-meta-single i {
        color: #f82ba9;
        margin-right: 5px;
    }

    .blog-single-content h2 {
        color: #160e4b;
        font-size: 28px;
        margin-top: 20px;
        margin-bottom: 15px;
    }

    .blog-single-content p {
        color: #757f95;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .blog-share {
        margin-top: 30px;
        text-align: center;
    }

    .blog-share a {
        color: #f82ba9;
        font-size: 18px;
        margin: 0 10px;
        transition: color 0.3s ease;
    }

    .blog-share a:hover {
        color: #160e4b;
    }
</style>

<!-- Blog Single Hero Section -->
<section class="blog-single-hero">
    <div class="container">
        <h1>The Ultimate Guide to Summer Fashion Trends</h1>
        <p>Discover the must-have styles and accessories that will dominate this summer season.</p>
    </div>
</section>

<!-- Blog Single Content -->
<div class="blog-single-container">
    <div class="blog-meta-single">
        <span><i class="far fa-calendar-alt"></i> June 15, 2023</span>
        <span><i class="far fa-comments"></i> 5 Comments</span>
    </div>
    <div class="blog-single-content">
        <img src="https://images.unsplash.com/photo-1492707892479-7bc8d5a4ee93?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=60" alt="Blog Image">
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus lacinia odio vitae vestibulum vestibulum. Cras venenatis euismod malesuada. Curabitur sit amet pulvinar purus, et semper elit. Nullam et vehicula nulla. Aenean dictum mollis felis, id dapibus felis aliquet ac.</p>
        <h2>Heading Section</h2>
        <p>Aliquam erat volutpat. Nulla facilisi. Pellentesque vitae lectus at ligula venenatis dapibus non euismod sapien. Sed aliquet nulla at libero venenatis, a faucibus erat facilisis. Proin at quam vitae purus gravida venenatis. Aenean consequat metus nec tortor gravida, at blandit nulla tempus.</p>
        <p>Morbi nec libero eu velit tincidunt pharetra. In vehicula lacus orci, ac aliquam purus dignissim sed. Ut consectetur purus eu purus luctus, nec pellentesque libero hendrerit. Nulla vel turpis sit amet urna sollicitudin pretium. Mauris ullamcorper felis vel libero accumsan, sed hendrerit mi bibendum.</p>
    </div>
</div>
@endsection
