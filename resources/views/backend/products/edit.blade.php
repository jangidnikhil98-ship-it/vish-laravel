@extends('backend.layouts.app')

@section('content')

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-xl-4 col-sm-7 box-col-3">
                <h3>Edit Product</h3>
            </div>
            <div class="col-xl-3 col-sm-5 box-col-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.products.index') }}">Products</a>
                    </li>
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

                    <form action="{{ route('admin.products.update', $products->id) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="row needs-validation"
                        novalidate>
                        @csrf

                        <div class="col-sm-12">

                            <!-- Product Name -->
                            <div class="mb-3">
                                <label>Product Name</label>
                                <input type="text" class="form-control"
                                    name="productName"
                                    value="{{ old('productName', $products->product_name) }}"
                                    required>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea class="form-control" name="description" rows="3" required>{{ old('description', strip_tags($products->description)) }}</textarea>

                            </div>

                            <!-- Weight -->
                            <div class="mb-3">
                                <label>Weight</label>
                                <input type="number" class="form-control"
                                    name="weight"
                                    value="{{ old('weight', $products->weight) }}" required>
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <label>Price</label>
                                <input type="number" class="form-control"
                                    name="price"
                                    value="{{ old('price', $products->price) }}" required>
                            </div>

                            <!-- Discount -->
                            <div class="mb-3">
                                <label>Discount</label>
                                <input type="number" class="form-control"
                                    name="discount"
                                    value="{{ old('discount', $products->discount) }}" required>
                            </div>

                            <!-- Width -->
                            <div class="mb-3">
                                <label>Width</label>
                                <input type="number" class="form-control"
                                    name="width"
                                    value="{{ old('width', $products->width) }}" required>
                            </div>

                            <!-- Height -->
                            <div class="mb-3">
                                <label>Height</label>
                                <input type="number" class="form-control"
                                    name="height"
                                    value="{{ old('height', $products->height) }}" required>
                            </div>

                            <!-- Stock -->
                            <div class="mb-3">
                                <label>Stock Quantity</label>
                                <input type="number" class="form-control"
                                    name="stock_quantity"
                                    value="{{ old('stock_quantity', $products->stock_quantity) }}" required>
                            </div>

                            <!-- Product Type -->
                            <div class="mb-3">
                                <select name="product_type" class="form-control" required>
                                    <option value="">Select Product Type</option>
                                    @foreach(config('constant.product_type') as $key => $type)
                                    <option value="{{ $key }}" {{ $products->product_type == $key ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- MAIN IMAGE -->
                            <div class="mb-3">
                                <label>Main Image</label>
                                <input type="file" class="form-control"
                                    name="main_image"
                                    onchange="previewImage(event, 'mainImagePreview')">

                                <div class="mt-2">
                                    @if($products->mainImage)
                                    <img id="mainImagePreview"
                                        src="{{ asset('storage/'.$products->mainImage->image_url) }}"
                                        style="max-width:200px;max-height:200px;">
                                    @else
                                    <img id="mainImagePreview" style="display:none;max-width:200px;">
                                    @endif
                                </div>
                            </div>


                            <!-- ADDITIONAL IMAGES -->
                            <div class="mb-3">
                                <label>Additional Images</label>
                                <input type="file" class="form-control"
                                    name="additional_images[]"
                                    multiple
                                    onchange="previewAdditionalImages(event)">

                                <div class="mt-2" id="additionalImagesPreviewContainer">
                                    @foreach($products->additionalImages as $img)
                                    <div class="d-inline-block me-2 mb-2 position-relative" id="image-{{ $img->id }}">

                                        <img src="{{ asset('storage/'.$img->image_url) }}"
                                            class="img-thumbnail"
                                            style="max-width:200px;max-height:200px;">

                                        <!-- DELETE BUTTON -->
                                        <button type="button"
                                            class="btn btn-danger btn-sm position-absolute"
                                            style="top:5px; right:5px;"
                                            onclick="deleteImage({{ $img->id }}, this)">
                                            &times;
                                        </button>


                                    </div>
                                    @endforeach
                                </div>

                            </div>


                            <!-- STATUS -->
                            <div class="mb-3">
                                <select class="form-select" name="is_active" required>
                                    <option value="">Choose Status</option>
                                    <option value="1" {{ $products->is_active == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $products->is_active == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <!-- SUBMIT -->
                            <div class="mb-3">
                                <button class="btn btn-primary">Update Product</button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS SAME AS CREATE -->
<script>
    function previewImage(event, previewId) {
        const input = event.target;
        const preview = document.getElementById(previewId);

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewAdditionalImages(event) {
        const input = event.target;
        const container = document.getElementById('additionalImagesPreviewContainer');

        const files = Array.from(input.files).slice(0, 3);

        files.forEach(file => {
            const reader = new FileReader();
            const div = document.createElement('div');
            div.className = 'd-inline-block me-2 mb-2 position-relative';

            const img = document.createElement('img');
            img.className = 'img-thumbnail';
            img.style.maxWidth = '200px';
            img.style.maxHeight = '200px';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-danger btn-sm position-absolute';
            btn.style.top = '5px';
            btn.style.right = '5px';
            btn.innerHTML = '&times;';
            btn.onclick = () => div.remove();

            reader.onload = e => {
                img.src = e.target.result;
                div.appendChild(img);
                div.appendChild(btn);
                container.appendChild(div);
            };

            reader.readAsDataURL(file);
        });
    }


    function deleteImage(imageId, btn) {
        if (!confirm('Are you sure you want to delete this image?')) return;

        fetch("{{ route('admin.products.deleteImage') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    image_id: imageId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // remove image div
                    btn.closest('.position-relative').remove();

                    // success message
                    alert('Image deleted successfully');
                } else {
                    alert(data.message || 'Failed to delete image');
                }
            })
            .catch(() => alert('Something went wrong'));
    }
</script>
@endsection