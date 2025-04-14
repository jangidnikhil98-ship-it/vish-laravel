@extends('backend.layouts.app')

@section('content')

        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                        <h3>Edit News</h3>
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
                            <li class="breadcrumb-item"><a href="{{route('admin.news.index')}}">News</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body add-post">
                            <form action="{{ route('admin.news.update', ['id' => $news->id]) }}" method="POST" class="row needs-validation"
                                enctype="multipart/form-data" novalidate="">
                                @csrf
                                <!-- Use PUT for updates -->
                                <div class="col-sm-12">
                                    <!-- Title -->
                                    <div class="mb-3">
                                        <label for="title">Title:</label>
                                        <input class="form-control @error('title') is-invalid @enderror" type="text" placeholder="Title"
                                            name="title" id="title" value="{{ old('title', $news->title) }}" >
                                        @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <!-- Description -->
                                    <div class="mb-3">
                                        <label for="description">Description:</label>
                                        <textarea id="text-box" name="description"
                                            class="form-control @error('description') is-invalid @enderror" cols="10" rows="4"
                                            required>{{ old('description', $news->description) }}</textarea>
                                        @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <!-- Author -->
                                    <div class="mb-3">
                                        <label for="author">Author:</label>
                                        <input class="form-control @error('author') is-invalid @enderror" type="text" placeholder="Author"
                                            name="author" id="author" value="{{ old('author', $news->author) }}" >
                                        @error('author')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <!-- Published Date -->
                                    <div class="mb-3">
                                        <label for="published_at">Published Date:</label>
                                        <input class="form-control @error('published_at') is-invalid @enderror" type="date" name="published_at"
                                            id="published_at"
                                            value="{{ old('published_at', \Carbon\Carbon::parse($news->published_at)->format('Y-m-d')) }}">
                                        @error('published_at')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <!-- Status -->
                                    <div class="mb-3">
                                        <label for="status">Status:</label>
                                        <select class="form-select @error('is_active') is-invalid @enderror" name="is_active" id="is_active"
                                            >
                                            <option selected disabled value="">Choose...</option>
                                            <option value="1" {{ old('is_active', $news->is_active)=='1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active', $news->is_active)=='0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('is_active')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <!-- Image Upload -->
                                    <div class="mb-3">
                                        <label for="image">Image:</label>
                                        <input class="form-control @error('image') is-invalid @enderror" type="file" name="image" id="image">
                                        @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        @if($news->image)
                                        <div class="mt-2">
                                            <img src="{{ asset($news->image) }}" alt="Current Image" width="150">
                                        </div>
                                        @endif
                                    </div>
                            
                                    <!-- Submit Button -->
                                    <div class="mb-3">
                                        <button class="btn btn-primary" type="submit">Update</button>
                                    </div>
                                </div>
                            </form>                  
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
<script src="{{asset('js/frontend/intlTelInput.min.js') }}"></script>
@endsection
