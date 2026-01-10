@extends('backend.layouts.app')

@section('content')
<style>
.final-price-input {
    background-color: #e8f7ee;       /* light green */
    border: 2px solid #28a745;       /* success green */
    font-weight: 600;
    color: #155724;
}
</style>

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-xl-4 col-sm-7">
                <h3>Edit Product</h3>
            </div>
            <div class="col-xl-3 col-sm-5">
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
      class="needs-validation"
      novalidate>
@csrf

<!-- PRODUCT NAME -->
<div class="row">
    <div class="col-md-12 mb-3">
        <label>Product Name</label>
        <input type="text" class="form-control"
               name="productName"
               value="{{ old('productName', $products->product_name) }}" required>
    </div>
</div>

<!-- DESCRIPTION -->
<div class="row">
    <div class="col-md-12 mb-3">
        <label>Description</label>
        <textarea class="form-control"
                  name="description"
                  rows="3"
                  required>{{ old('description', strip_tags($products->description)) }}</textarea>
    </div>
</div>

<!-- WEIGHT & PRICE -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Weight</label>
        <input type="number" class="form-control"
               name="weight"
               value="{{ old('weight', $products->weight) }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Price</label>
        <input type="number" class="form-control"
               id="price"
               name="price"
               value="{{ old('price', $products->price) }}" required>
    </div>
</div>

<!-- DISCOUNT & FINAL PRICE -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Discount (%)</label>
        <input type="number" class="form-control"
               id="discount"
               name="discount"
               value="{{ old('discount', $products->discount) }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Final Price</label>
        <input type="text"
               class="form-control final-price-input"
               id="discounted_price"
               readonly
               value="{{ number_format(
                   $products->price - ($products->price * $products->discount / 100),
                   2
               ) }}">
    </div>
</div>

<!-- WIDTH & HEIGHT -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Width</label>
        <input type="number" class="form-control"
               name="width"
               value="{{ old('width', $products->width) }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Height</label>
        <input type="number" class="form-control"
               name="height"
               value="{{ old('height', $products->height) }}" required>
    </div>
</div>

<!-- STOCK & PRODUCT TYPE -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Stock Quantity</label>
        <input type="number" class="form-control"
               name="stock_quantity"
               value="{{ old('stock_quantity', $products->stock_quantity) }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Product Type</label>
        <select name="product_type" class="form-control" required>
            <option value="">Select Product Type</option>
            @foreach(config('constant.product_type') as $key => $type)
                <option value="{{ $key }}"
                    {{ $products->product_type == $key ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<!-- MAIN IMAGE -->
<div class="row">
    <div class="col-md-12 mb-3">
        <label>Main Image</label>
        <input type="file" class="form-control"
               name="main_image"
               onchange="previewImage(event, 'mainImagePreview')">

        <div class="mt-2">
            @if($products->mainImage)
                <img id="mainImagePreview"
                     src="{{ asset('storage/'.$products->mainImage->image_url) }}"
                     class="img-thumbnail"
                     style="max-width:200px;">
            @else
                <img id="mainImagePreview"
                     class="img-thumbnail"
                     style="display:none;max-width:200px;">
            @endif
        </div>
    </div>
</div>

<!-- ADDITIONAL IMAGES -->
<div class="row">
    <div class="col-md-12 mb-3">
        <label>Additional Images</label>
        <input type="file" class="form-control"
               name="additional_images[]"
               multiple
               onchange="previewAdditionalImages(event)">

        <div class="mt-2" id="additionalImagesPreviewContainer">
            @foreach($products->additionalImages as $img)
            <div class="d-inline-block me-2 mb-2 position-relative">
                <img src="{{ asset('storage/'.$img->image_url) }}"
                     class="img-thumbnail"
                     style="max-width:150px;">
                <button type="button"
                        class="btn btn-danger btn-sm position-absolute"
                        style="top:5px;right:5px;"
                        onclick="deleteImage({{ $img->id }}, this)">
                    &times;
                </button>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- STATUS & SUBMIT -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select class="form-select" name="is_active" required>
            <option value="1" {{ $products->is_active == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ $products->is_active == 0 ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <div class="col-md-6 mb-3 d-flex align-items-end">
        <button class="btn btn-primary w-100">
            Update Product
        </button>
    </div>
</div>

</form>

</div>
</div>
</div>
</div>
</div>

<!-- SCRIPTS -->
<script>
function previewImage(event, id) {
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById(id);
        img.src = e.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}

function previewAdditionalImages(event) {
    const container = document.getElementById('additionalImagesPreviewContainer');
    Array.from(event.target.files).slice(0,3).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-thumbnail me-2 mb-2';
            img.style.maxWidth = '150px';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}

function deleteImage(id, btn) {
    if(!confirm('Delete this image?')) return;

    fetch("{{ route('admin.products.deleteImage') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ image_id: id })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) btn.parentElement.remove();
    });
}

function calculateDiscountedPrice() {
    const price = parseFloat(document.getElementById('price').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    let final = price - (price * discount / 100);
    document.getElementById('discounted_price').value = final.toFixed(2);
}

document.getElementById('price').addEventListener('input', calculateDiscountedPrice);
document.getElementById('discount').addEventListener('input', calculateDiscountedPrice);
</script>

@endsection
