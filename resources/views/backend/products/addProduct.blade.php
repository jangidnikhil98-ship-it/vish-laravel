@extends('backend.layouts.app')

@section('content')

        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                        <h3>Add Product</h3>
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
                            <li class="breadcrumb-item active">Add</li>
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
                            <form action="{{ route('admin.products.store')}}" method="POST" class="row needs-validation" novalidate="" enctype="multipart/form-data">
                                @csrf
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label for="productName">Product Name:</label>
                                        <input class="form-control @error('productName') is-invalid @enderror" type="text" placeholder="Product Name"
                                            name="productName" id="productName" value="{{ old('productName') }}" required>
                                        @error('productName')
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
                                        <label>Weight:</label>
                                        <input class="form-control @error('weight') is-invalid @enderror" type="number" placeholder="Weight" name="weight"
                                            id="weight" value="{{ old('weight') }}" required>
                                        @error('weight')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>Price:</label>
                                        <input class="form-control @error('price') is-invalid @enderror" type="number" placeholder="Price" name="price"
                                            id="price" value="{{ old('price') }}" required>
                                        @error('price')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>Discount:</label>
                                        <input class="form-control @error('discount') is-invalid @enderror" type="number" placeholder="Discount" name="discount"
                                            id="discount" value="{{ old('discount') }}" required>
                                        @error('discount')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>Width:</label>
                                        <input class="form-control @error('width') is-invalid @enderror" type="number" placeholder="Width" name="width"
                                            id="width" value="{{ old('width') }}" required>
                                        @error('width')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>Height:</label>
                                        <input class="form-control @error('height') is-invalid @enderror" type="number" placeholder="Height" name="height"
                                            id="height" value="{{ old('height') }}" required>
                                        @error('height')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label>Stock Quantity:</label>
                                        <input class="form-control @error('stock_quantity') is-invalid @enderror" type="number" placeholder="Stock Quantity" name="stock_quantity"
                                            id="stock_quantity" value="{{ old('stock_quantity') }}" required>
                                        @error('stock_quantity')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <select name="product_type" class="form-control" required>
                                            <option value="">Select Product Type</option>
                                           @foreach(config('constant.product_type') as $key => $type)
                                                <option value="{{ $key }}">{{ $type }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Main Image -->
                                    <div class="mb-3">
                                        <label for="main_image" class="form-label">Main Image (Required)</label>
                                        <input class="form-control @error('main_image') is-invalid @enderror" id="main_image" type="file" name="main_image" required
                                            value="{{ old('main_image') }}" onchange="previewImage(event, 'mainImagePreview')">
                                        @error('main_image')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        <div class="mt-2">
                                            <img id="mainImagePreview" src="{{ old('main_image_preview', '') }}" alt="Main Image Preview"
                                                style="max-width: 200px; max-height: 200px; display: none;" />
                                        </div>
                                    </div>
                                    
                                    <!-- Additional Images -->
                                    <div class="mb-3">
                                        <label for="additional_images" class="form-label">Additional Images (Optional, up to 3)</label>
                                        <input class="form-control @error('additional_images') is-invalid @enderror" id="additional_images" type="file" name="additional_images[]" multiple
                                            value="{{ old('additional_images') }}" onchange="previewAdditionalImages(event)">
                                        @error('additional_images')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        @error('additional_images.*')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        <div class="mt-2" id="additionalImagesPreviewContainer">
                                            <!-- Additional image previews will appear here -->
                                        </div>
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

<script>
    function previewImage(event, previewId) {
        const input = event.target;
        const preview = document.getElementById(previewId);

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }
    
    function previewAdditionalImages(event) {
        const input = event.target;
        const previewContainer = document.getElementById('additionalImagesPreviewContainer');
        previewContainer.innerHTML = ''; // Clear previous previews
        
        if (input.files && input.files.length > 0) {
            // Limit to 3 additional images
            const files = Array.from(input.files).slice(0, 3);
            
            files.forEach((file, index) => {
                const reader = new FileReader();
                const previewDiv = document.createElement('div');
                previewDiv.className = 'd-inline-block me-2 mb-2';
                previewDiv.style.position = 'relative';
                
                const img = document.createElement('img');
                img.style.maxWidth = '200px';
                img.style.maxHeight = '200px';
                img.className = 'img-thumbnail';
                
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-danger btn-sm';
                removeBtn.style.position = 'absolute';
                removeBtn.style.top = '5px';
                removeBtn.style.right = '5px';
                removeBtn.innerHTML = '&times;';
                removeBtn.onclick = function() {
                    previewDiv.remove();
                    // Create a new DataTransfer object to update the files
                    const dataTransfer = new DataTransfer();
                    const remainingFiles = Array.from(input.files).filter((f, i) => i !== index);
                    remainingFiles.forEach(f => dataTransfer.items.add(f));
                    input.files = dataTransfer.files;
                };
                
                reader.onload = function(e) {
                    img.src = e.target.result;
                    previewDiv.appendChild(img);
                    previewDiv.appendChild(removeBtn);
                    previewContainer.appendChild(previewDiv);
                };
                
                reader.readAsDataURL(file);
            });
        }
    }
</script>
@endsection