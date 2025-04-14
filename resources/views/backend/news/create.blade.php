@extends('backend.layouts.app')

@section('content')

        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                        <h3>Create News</h3>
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
                            <li class="breadcrumb-item active">Create</li>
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
                            <form action="{{ route('admin.news.store')}}" method="POST" class="row needs-validation" novalidate="" enctype="multipart/form-data">
                                @csrf
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label for="title">Title:</label>
                                        <input class="form-control @error('title') is-invalid @enderror" type="text" placeholder="Title"
                                            name="title" id="title" value="{{ old('title') }}" required>
                                        @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <div class="email-wrapper">
                                        <div class="theme-form">
                                            <div class="mb-3">
                                                <label for="description">Description:</label>
                                                <textarea id="text-box" name="description" class="form-control @error('description') is-invalid @enderror"
                                                    cols="10" rows="2" required>{{ old('description') }}</textarea>
                                                @error('description')
                                                <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label>Author:</label>
                                        <input class="form-control @error('author') is-invalid @enderror" type="text" placeholder="Author" name="author"
                                            id="author" value="{{ old('author') }}" required>
                                        @error('author')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                   <div class="mb-3">
                                        <label for="formFile" class="form-label">Image</label>
                                    
                                        {{-- File Input --}}
                                        <input class="form-control @error('image') is-invalid @enderror" id="formFile" type="file" name="image" required
                                            value="{{ old('image') }}" onchange="previewImage(event)">
                                    
                                        {{-- Display Validation Error --}}
                                        @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    
                                        {{-- Image Preview --}}
                                        <div class="mt-2">
                                            <img id="imagePreview" src="{{ old('image_preview', '') }}" alt="Selected Image"
                                                style="max-width: 200px; max-height: 200px; display: none;" />
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="date">Date</label>
                                        <input class="form-control @error('published_at') is-invalid @enderror" type="date" id="date" name="published_at"
                                            value="{{ old('published_at', date('Y-m-d')) }}" required>
                                        @error('published_at')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <div class="mb-3">
                                        <label class="form-label" for="status">Status:</label>
                                        <select class="form-select @error('is_active') is-invalid @enderror" name="is_active" id="is_active" required>
                                            <option selected disabled value="">Choose...</option>
                                            <option value="1" {{ old('is_active')=='1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active')=='0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('is_active')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <div class="mb-3">
                                        <button class="btn btn-primary" type="submit">Submit</button>
                                    </div>
                                </div>
                            </form>                      
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
<script src="{{asset('js/frontend/intlTelInput.min.js') }}"></script>
<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block'; // Show the preview
            };

            reader.readAsDataURL(input.files[0]); // Read the file as a data URL
        } else {
            preview.style.display = 'none'; // Hide the preview if no file is selected
        }
    }
</script>
@endsection
