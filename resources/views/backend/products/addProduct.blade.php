@extends('backend.layouts.app')

@section('content')
<style>
.final-price-input {
    background-color: #e8f7ee;
    border: 2px solid #28a745;
    font-weight: 600;
    color: #155724;
}
.size-row {
    border-bottom: 1px dashed #ddd;
    padding-bottom: 10px;
}
</style>

<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-xl-4 col-sm-7">
                <h3>Add Product</h3>
            </div>
            <div class="col-xl-3 col-sm-5">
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
<div class="card-body">

<form action="{{ route('admin.products.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="needs-validation"
      novalidate>
@csrf
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- PRODUCT NAME -->
<div class="row">
    <div class="col-md-12 mb-3">
        <label>Product Name</label>
        <input type="text"
               class="form-control"
               name="productName"
               value="{{ old('productName') }}"
               required>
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

<!-- WEIGHT -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Weight (kg)</label>
        <input type="number"
               class="form-control"
               name="weight"
               step="0.01"
               value="{{ old('weight') }}"
               required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Stock Quantity</label>
        <input type="number"
               class="form-control"
               name="stock_quantity"
               value="{{ old('stock_quantity') }}"
               required>
    </div>
</div>

<!-- PRODUCT TYPE -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Product Type</label>
        <select name="product_type" class="form-control" required>
            <option value="">Select Type</option>
            @foreach(config('constant.product_type') as $key => $type)
                <option value="{{ $key }}">{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select class="form-select" name="is_active" required>
            <option value="">Choose...</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>
</div>

<!-- PRODUCT SHAPE -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Product Shape</label>
        <select name="product_for" class="form-control" required>
            <option value="">Select Shape</option>
            <option value="round" {{ old('product_for') == 'round' ? 'selected' : '' }}>Round Frame</option>
            <option value="square" {{ old('product_for') == 'square' ? 'selected' : '' }}>Square Frame</option>
        </select>
    </div>
</div>


<hr>

<!-- SIZE BASED PRICING -->
<h5 class="mb-3">Product Sizes & Pricing</h5>

<div id="sizePriceWrapper">

    <div class="row mb-3 size-row">
        <div class="col-md-3">
            <label>Size Label</label>
            <input type="text"
                   name="sizes[0][label]"
                   class="form-control"
                   placeholder="4 to 5 inches"
                   required>
        </div>

        <div class="col-md-2">
            <label>Size Value</label>
            <input type="text"
                   name="sizes[0][value]"
                   class="form-control"
                   placeholder="4-5"
                   required>
        </div>

        <div class="col-md-2">
            <label>Price</label>
            <input type="number"
                   name="sizes[0][price]"
                   class="form-control price-input"
                   required>
        </div>

        <div class="col-md-2">
            <label>Discount %</label>
            <input type="number"
                   name="sizes[0][discount]"
                   class="form-control discount-input">
        </div>

        <div class="col-md-2">
            <label>Final Price</label>
            <input type="text"
                   class="form-control final-price-input"
                   readonly>
        </div>

        <div class="col-md-1 d-flex align-items-end">
            <div>
                <input type="radio"
                       name="default_size"
                       value="0"
                       checked>
                <small>Default</small>
            </div>
        </div>
    </div>

</div>

<button type="button"
        class="btn btn-sm btn-secondary mb-4"
        onclick="addSizeRow()">
    + Add Size
</button>

<hr>

<!-- IMAGES -->
<div class="row">
    <div class="col-md-12 mb-3">
        <label>Main Image</label>
        <input type="file"
               class="form-control"
               name="main_image"
               required
               onchange="previewImage(event)">
        <img id="mainImagePreview"
             class="img-thumbnail mt-2"
             style="max-width:200px;display:none;">
    </div>
</div>

<div class="row">
    <div class="col-md-12 mb-3">
        <label>Additional Images (Max 3)</label>
        <input type="file"
               class="form-control"
               name="additional_images[]"
               multiple
               onchange="previewAdditionalImages(event)">
        <div id="additionalImagesPreviewContainer" class="mt-2"></div>
    </div>
</div>

<!-- SUBMIT -->
<div class="row">
    <div class="col-md-6 offset-md-6">
        <button class="btn btn-primary w-100" type="submit">
            Save Product
        </button>
    </div>
</div>

</form>

</div>
</div>
</div>
</div>
</div>

<script>
let sizeIndex = 1;

function addSizeRow() {
    const wrapper = document.getElementById('sizePriceWrapper');
    wrapper.insertAdjacentHTML('beforeend', `
    <div class="row mb-3 size-row">
        <div class="col-md-3">
            <input type="text" name="sizes[${sizeIndex}][label]"
                   class="form-control" placeholder="6 to 7 inches" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="sizes[${sizeIndex}][value]"
                   class="form-control" placeholder="6-7" required>
        </div>
        <div class="col-md-2">
            <input type="number"
                   name="sizes[${sizeIndex}][price]"
                   class="form-control price-input" required>
        </div>
        <div class="col-md-2">
            <input type="number"
                   name="sizes[${sizeIndex}][discount]"
                   class="form-control discount-input">
        </div>
        <div class="col-md-2">
            <input type="text"
                   class="form-control final-price-input" readonly>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <input type="radio" name="default_size" value="${sizeIndex}">
        </div>
    </div>
    `);
    sizeIndex++;
}

document.addEventListener('input', function (e) {
    if (e.target.classList.contains('price-input') ||
        e.target.classList.contains('discount-input')) {

        const row = e.target.closest('.size-row');
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const discount = parseFloat(row.querySelector('.discount-input').value) || 0;

        let finalPrice = price - (price * discount / 100);
        finalPrice = finalPrice < 0 ? 0 : finalPrice;

        row.querySelector('.final-price-input').value = finalPrice.toFixed(2);
    }
});

function previewImage(event) {
    const img = document.getElementById('mainImagePreview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}

function previewAdditionalImages(event) {
    const container = document.getElementById('additionalImagesPreviewContainer');
    container.innerHTML = '';
    Array.from(event.target.files).slice(0,3).forEach(file => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'img-thumbnail me-2';
        img.style.maxWidth = '120px';
        container.appendChild(img);
    });
}
</script>

@endsection
