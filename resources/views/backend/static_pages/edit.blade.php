@extends('backend.layouts.app')

@section('content')

        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                        <h3>Edit Page</h3>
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
                            <li class="breadcrumb-item"><a href="{{route('admin.static-pages.index')}}">Static Page</a></li>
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
                            <form action="{{ route('admin.static-pages.update', ['id' => $page->id]) }}" method="POST" class="row needs-validation"
                                enctype="multipart/form-data" novalidate="">
                                @csrf
                                <!-- Use PUT for updates -->
                                <div class="col-sm-12">
                                    <!-- Title -->
                                    <div class="mb-3">
                                        <label for="title">Title:</label>
                                        <input class="form-control @error('title') is-invalid @enderror" type="text" placeholder="Title"
                                            name="title" id="title" value="{{ old('title', $page->title) }}" >
                                        @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <!-- Content -->
                                    <div class="mb-3">
                                        <label for="content">Content:</label>
                                        <textarea id="text-box" name="content"
                                            class="form-control @error('content') is-invalid @enderror" cols="10" rows="4"
                                            required>{{ old('content', $page->content) }}</textarea>
                                        @error('content')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                                        
                                    <!-- Status -->
                                    <div class="mb-3">
                                        <label for="status">Status:</label>
                                        <select class="form-select @error('is_active') is-invalid @enderror" name="is_active" id="is_active"
                                            >
                                            <option selected disabled value="">Choose...</option>
                                            <option value="1" {{ old('is_active', $page->is_active)=='1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active', $page->is_active)=='0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('is_active')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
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
