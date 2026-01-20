@extends('frontend.layouts.app')
@section('content')
<!-- Blog Hero Section -->


<!-- Blog Content -->

<section class="inner-banner">
    <h2>News & Blogs</h2>
    <p>Stay updated with our latest posts.</p>
</section>
<div class="container pt-4">
    <div>
        <!-- Blog Post 1 -->
        @if(!empty($blogs) && $blogs->count() > 0)
        <div class="row">
            @foreach ($blogs as $blogData)

            <div class="col-md-3 pb-4 mb-4">
                <article class="blog-card">
                    <div class="blog-image">
                        <a href="{{ route('frontend.page.innerBlog',$blogData->slug)}}"><img src="{{ asset($blogData->image) }}" alt="Blog Post"></a>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span>
                                <i class="far fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($blogData->published_date)->format('F j, Y') }}
                            </span>
                        </div>
                        <h3><a href="{{ route('frontend.page.innerBlog',$blogData->slug)}}">{{$blogData->title}}</a></h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($blogData->description), 120) }}</p>
                        <a href="{{ route('frontend.page.innerBlog',$blogData->slug)}}" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>

            @endforeach
        </div>
        @endif
    </div>
    <!-- Pagination -->
    <div class="pagination">
        {{ $blogs->links('pagination::bootstrap-4') }}
    </div>
</div>


@endsection