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
            <div class="col-xl-4 col-sm-7 box-col-3">
                <h3>Add Product</h3>
            </div>
            <div class="col-xl-3 col-sm-5 box-col-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.products.index') }}">Products</a>
                    </li>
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

<form action="{{ route('admin.products.store') }}"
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
               value="{{ old('productName') }}" required>
    </div>
</div>

<!-- DESCRIPTION -->
<div class="row">
    <div class="col-md-12 mb-3">
        <label>Description</label>
        <textarea class="form-control"
                  name="description"
                  rows="3"
                  required>{{ old('description') }}</textarea>
    </div>
</div>

<!-- WEIGHT & PRICE -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Weight</label>
        <input type="number" class="form-control"
               name="weight"
               value="{{ old('weight') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Price</label>
        <input type="number" class="form-control"
               name="price"
               id="price"
               value="{{ old('price') }}" required>
    </div>
</div>

<!-- DISCOUNT & FINAL PRICE -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Discount (%)</label>
        <input type="number" class="form-control"
               name="discount"
               id="discount"
               value="{{ old('discount') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Final Price</label>
        <input type="text"
               class="form-control final-price-input"
               id="discounted_price"
               readonly
               placeholder="Auto calculated">
    </div>
</div>

<!-- WIDTH & HEIGHT -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Width</label>
        <input type="number" class="form-control"
               name="width"
               value="{{ old('width') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Height</label>
        <input type="number" class="form-control"
               name="height"
               value="{{ old('height') }}" required>
    </div>
</div>

<!-- STOCK & PRODUCT TYPE -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Stock Quantity</label>
        <input type="number" class="form-control"
               name="stock_quantity"
               value="{{ old('stock_quantity') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Product Type</label>
        <select name="product_type" class="form-control" required>
            <option value="">Select Product Type</option>
            @foreach(config('constant.product_type') as $key => $type)
                <option value="{{ $key }}">{{ $type }}</option>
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
               required
               onchange="previewImage(event, 'mainImagePreview')">

        <div class="mt-2">
            <img id="mainImagePreview"
                 style="max-width:200px;display:none;"
                 class="img-thumbnail">
        </div>
    </div>
</div>

<!-- ADDITIONAL IMAGES -->
<div class="row">
    <div class="col-md-12 mb-3">
        <label>Additional Images (Max 3)</label>
        <input type="file" class="form-control"
               name="additional_images[]"
               multiple
               onchange="previewAdditionalImages(event)">

        <div class="mt-2" id="additionalImagesPreviewContainer"></div>
    </div>
</div>

<!-- STATUS & SUBMIT -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select class="form-select" name="is_active" required>
            <option value="">Choose...</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>

    <div class="col-md-6 mb-3 d-flex align-items-end">
        <button class="btn btn-primary w-100" type="submit">
            Submit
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
function previewImage(event, previewId) {
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById(previewId);
        img.src = e.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}

function previewAdditionalImages(event) {
    const container = document.getElementById('additionalImagesPreviewContainer');
    container.innerHTML = '';
    Array.from(event.target.files).slice(0, 3).forEach(file => {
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

function calculateDiscountedPrice() {
    const price = parseFloat(document.getElementById('price').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    let finalPrice = price - (price * discount / 100);
    finalPrice = finalPrice < 0 ? 0 : finalPrice;
    document.getElementById('discounted_price').value = finalPrice.toFixed(2);
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('price').addEventListener('input', calculateDiscountedPrice);
    document.getElementById('discount').addEventListener('input', calculateDiscountedPrice);
});
</script>

@endsection
