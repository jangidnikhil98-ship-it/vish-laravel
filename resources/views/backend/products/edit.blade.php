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
                <h3>Edit Product</h3>
            </div>
            <div class="col-xl-3 col-sm-5">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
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
                <div class="card-body">

                    <form action="{{ route('admin.products.update', $products->id) }}"
                        method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        {{-- PRODUCT NAME --}}
                        <div class="mb-3">
                            <label>Product Name</label>
                            <input type="text" name="productName"
                                class="form-control"
                                value="{{ old('productName', $products->product_name) }}" required>
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3" required>
                            {{ old('description', $products->description) }}
                            </textarea>
                        </div>

                        {{-- WEIGHT + STOCK --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Weight (kg)</label>
                                <input type="number" step="0.01" name="weight"
                                    class="form-control"
                                    value="{{ $products->weight }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Stock Quantity</label>
                                <input type="number" name="stock_quantity"
                                    class="form-control"
                                    value="{{ $products->stock_quantity }}" required>
                            </div>
                        </div>

                        {{-- PRODUCT TYPE + STATUS --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Product Type</label>
                                <select name="product_type" class="form-control" required>
                                    @foreach(config('constant.product_type') as $key => $type)
                                    <option value="{{ $key }}"
                                        {{ $products->product_type == $key ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="is_active" class="form-select">
                                    <option value="1" {{ $products->is_active ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ !$products->is_active ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <hr>

                        {{-- SIZE BASED PRICING --}}
                        <h5 class="mb-3">Product Sizes & Pricing</h5>

                        <div id="sizePriceWrapper">
                            @foreach($products->sizes as $index => $size)
                            <div class="row mb-3 size-row">
                                <input type="hidden" name="sizes[{{ $index }}][id]" value="{{ $size->id }}">

                                <div class="col-md-3">
                                    <input type="text"
                                        name="sizes[{{ $index }}][label]"
                                        class="form-control"
                                        value="{{ $size->label }}" required>
                                </div>

                                <div class="col-md-2">
                                    <input type="text"
                                        name="sizes[{{ $index }}][value]"
                                        class="form-control"
                                        value="{{ $size->value }}" required>
                                </div>

                                <div class="col-md-2">
                                    <input type="number"
                                        name="sizes[{{ $index }}][price]"
                                        class="form-control price-input"
                                        value="{{ $size->price }}" required>
                                </div>

                                <div class="col-md-2">
                                    <input type="number"
                                        name="sizes[{{ $index }}][discount]"
                                        class="form-control discount-input"
                                        value="{{ $size->discount }}">
                                </div>

                                <div class="col-md-2">
                                    <input type="text"
                                        class="form-control final-price-input"
                                        value="{{ $size->final_price }}"
                                        readonly>
                                </div>

                                <div class="col-md-1 d-flex align-items-center">
                                    <input type="radio"
                                        name="default_size"
                                        value="{{ $index }}"
                                        {{ $size->is_default ? 'checked' : '' }}>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <button type="button"
                            class="btn btn-sm btn-secondary mb-4"
                            onclick="addSizeRow()">+ Add Size</button>

                        <hr>

                        {{-- MAIN IMAGE --}}
                        <div class="mb-3">
                            <label>Main Image</label>
                            <input type="file" name="main_image"
                                class="form-control"
                                onchange="previewImage(event)">
                            <img id="mainImagePreview"
                                src="{{ asset('storage/'.$products->mainImage->image_url) }}"
                                class="img-thumbnail mt-2"
                                style="max-width:200px;">
                        </div>

                        {{-- ADDITIONAL IMAGES --}}
                        <div class="mb-3">
                            <label>Additional Images</label>
                            <input type="file" name="additional_images[]" multiple
                                class="form-control"
                                onchange="previewAdditionalImages(event)">
                            <div id="additionalImagesPreviewContainer" class="mt-2"></div>
                        </div>

                        <button class="btn btn-primary w-100">Update Product</button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let sizeIndex = {{ $products->sizes->count() }};


    function addSizeRow() {
        const wrapper = document.getElementById('sizePriceWrapper');
        wrapper.insertAdjacentHTML('beforeend', `
    <div class="row mb-3 size-row">
        <div class="col-md-3">
            <input type="text" name="sizes[${sizeIndex}][label]"
                   class="form-control" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="sizes[${sizeIndex}][value]"
                   class="form-control" required>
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
                   class="form-control final-price-input"
                   readonly>
        </div>
        <div class="col-md-1">
            <input type="radio" name="default_size" value="${sizeIndex}">
        </div>
    </div>
    `);
        sizeIndex++;
    }

    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('price-input') ||
            e.target.classList.contains('discount-input')) {

            const row = e.target.closest('.size-row');
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const discount = parseFloat(row.querySelector('.discount-input').value) || 0;
            let final = price - (price * discount / 100);
            row.querySelector('.final-price-input').value = final.toFixed(2);
        }
    });

    function previewImage(e) {
        document.getElementById('mainImagePreview').src =
            URL.createObjectURL(e.target.files[0]);
    }

        function previewAdditionalImages(event) {
        const container = document.getElementById('additionalImagesPreviewContainer');
        container.innerHTML = ''; // clear old previews

        Array.from(event.target.files).slice(0, 3).forEach(file => {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'img-thumbnail me-2 mb-2';
            img.style.maxWidth = '120px';

            container.appendChild(img);
        });
    }
</script>

@endsection