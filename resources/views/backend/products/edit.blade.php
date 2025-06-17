@extends('backend.layouts.app')

@section('content')

        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                        <h3>Edit Product</h3>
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
                            <li class="breadcrumb-item"><a href="{{route('admin.products.index')}}">Products</a></li>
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
                            <form action="{{ route('admin.products.update', ['id' => $products->id]) }}" method="POST" class="row needs-validation" novalidate="" enctype="multipart/form-data">
                                @csrf
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label for="title">Product Name:</label>
                                        <input class="form-control @error('title') is-invalid @enderror" type="text" placeholder="Title"
                                            name="productName" id="productName" value="{{ old('productName', $products->product_name) }}" required>
                                        @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <div class="email-wrapper">
                                        <div class="theme-form">
                                            <div class="mb-3">
                                                <label for="description">Description:</label>
                                                <textarea id="text-box" name="description" class="form-control @error('description') is-invalid @enderror"
                                                    cols="10" rows="2" required>{{ old('description', $products->description) }}</textarea>
                                                @error('description')
                                                <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label>weight:</label>
                                        <input class="form-control @error('weight') is-invalid @enderror" type="number" placeholder="weight" name="weight"
                                            id="weight" value="{{ old('weight', $products->weight) }}" required>
                                        @error('weight')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>price:</label>
                                        <input class="form-control @error('price') is-invalid @enderror" type="number" placeholder="price" name="price"
                                            id="price" value="{{ old('price', $products->price) }}" required>
                                        @error('price')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>discount:</label>
                                        <input class="form-control @error('discount') is-invalid @enderror" type="number" placeholder="discount" name="discount"
                                            id="discount" value="{{ old('discount', $products->discount) }}" required>
                                        @error('discount')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>width:</label>
                                        <input class="form-control @error('width') is-invalid @enderror" type="number" placeholder="width" name="width"
                                            id="width" value="{{ old('width', $products->width) }}" required>
                                        @error('width')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>height:</label>
                                        <input class="form-control @error('height') is-invalid @enderror" type="number" placeholder="height" name="height"
                                            id="height" value="{{ old('height', $products->height) }}" required>
                                        @error('height')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>Stock Quantity:</label>
                                        <input class="form-control @error('stock_quantity') is-invalid @enderror" type="number" placeholder="stock_quantity" name="stock_quantity"
                                            id="stock_quantity" value="{{ old('stock_quantity', $products->stock_quantity) }}" required>
                                        @error('stock_quantity')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- {{dd($products->product_type);}} --}}
                                    <div class="mb-3">
                                        <select name="product_type" class="form-control" required>
                                        <option value="">Select Product Type</option>
                                        @foreach(config('constant.product_type') as $key => $type)
                                            <option value="{{ $key }}" {{ (old('product_type', $products->product_type ?? '') == $key) ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>

                                    </div>

                                   <div class="mb-3">
                                        <label for="formFile" class="form-label">Image</label>
                                    
                                        {{-- File Input --}}
                                        <input class="form-control @error('image') is-invalid @enderror" id="formFile" type="file" name="image"
                                            value="{{ old('image') }}" onchange="previewImage(event)">
                                    
                                        {{-- Display Validation Error --}}
                                        @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    
                                        {{-- Image Preview --}}
                                        <div class="mt-2">
                                            @if($products->image)
                                                <img id="imagePreview" src="{{ asset($products->image) }}" alt="Current Image" style="max-width: 200px; max-height: 200px;" />
                                            @else
                                                <img id="imagePreview" src="" alt="Selected Image" style="max-width: 200px; max-height: 200px; display: none;" />
                                            @endif
                                        </div>
                                    </div>
                            
                                   <div class="mb-3">
                                        <label class="form-label" for="status">Status:</label>
                                        <select class="form-select @error('status') is-invalid @enderror" name="is_active" id="is_active" required>
                                            <option selected disabled value="">Choose...</option>
                                            <option value="active" {{ old('status', $products->status) == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $products->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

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
            // Don't hide if there's an existing image
            if (!preview.src || preview.src === '') {
                preview.style.display = 'none';
            }
        }
    }
</script>
@endsection