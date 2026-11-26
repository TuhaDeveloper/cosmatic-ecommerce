@extends('erp.master')

@section('title', 'Update Product | ' . $product->name)

@push('css')
<style>
    .prod-entry-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    .prod-entry-card .card-head {
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbfc;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .prod-entry-card .card-head h6 {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #475569;
        margin: 0;
    }
    .prod-entry-card .card-body-pad {
        padding: 1.25rem;
    }
    .prod-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #475569;
        margin-bottom: 0.35rem;
    }
    .dropzone-box {
        border: 1.5px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .dropzone-box:hover {
        border-color: var(--primary-color, #0d6efd);
        background: #f1f5f9;
    }
    .content-tabs .nav-link {
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569 !important;
        background: transparent !important;
        border: none !important;
        border-bottom: 2px solid transparent !important;
        padding: 0.65rem 1rem !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }
    .content-tabs .nav-link:hover {
        color: var(--primary-color, #198754) !important;
    }
    .content-tabs .nav-link.active {
        color: var(--primary-color, #198754) !important;
        border-bottom-color: var(--primary-color, #198754) !important;
        background: #f0fdf4 !important;
    }
    .sticky-action-bar {
        position: sticky;
        bottom: 12px;
        z-index: 30;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(8px);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.1);
    }
    .preview-thumb-wrap {
        position: relative;
        width: 68px;
        height: 68px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #fff;
    }
    .preview-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>
@endpush

@section('body')
@include('erp.components.sidebar')

<div class="main-content" id="mainContent">
    @include('erp.components.header')

    <!-- Top Header with Quick Update -->
    <div class="glass-header">
        <div class="row align-items-center g-2">
            <div class="col-md-7">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1" style="font-size: 0.82rem;">
                        <li class="breadcrumb-item"><a href="{{ route('erp.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('product.list') }}" class="text-decoration-none text-muted">Products</a></li>
                        <li class="breadcrumb-item active text-primary fw-600">Edit</li>
                    </ol>
                </nav>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h4 class="fw-bold mb-0 text-dark">{{ $product->name }}</h4>
                    <span class="badge bg-light text-secondary border small">{{ $product->sku }}</span>
                </div>
            </div>
            <div class="col-md-5 text-md-end d-flex justify-content-md-end gap-2 mt-2 mt-md-0">
                <a href="{{ route('product.list') }}" class="btn btn-light border px-3" style="border-radius: 10px; font-weight: 600;">
                    <i class="fas fa-arrow-left me-1"></i>Catalog
                </a>
                <button type="submit" form="editProductForm" class="btn btn-create-premium px-4" style="border-radius: 10px;">
                    <i class="fas fa-sync-alt me-1"></i>Update Product
                </button>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 py-3">
        <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="editProductForm">
            @csrf
            @method('PATCH')

            @if ($errors->any())
                <div class="alert alert-danger mb-3 border-0 bg-danger bg-opacity-10 text-danger rounded-3">
                    <ul class="mb-0 small fw-bold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success mb-3 border-0 bg-success bg-opacity-10 text-success fw-bold rounded-3">{{ session('success') }}</div>
            @endif

            <div class="row g-3">
                <!-- Left Column: Core Data, Tabbed Content, Specs -->
                <div class="col-lg-8">
                    <!-- Core Details -->
                    <div class="prod-entry-card mb-3">
                        <div class="card-head">
                            <h6><i class="fas fa-edit me-2 text-primary"></i>Core Details</h6>
                            <span class="badge bg-light text-secondary border fw-normal">Required *</span>
                        </div>
                        <div class="card-body-pad">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label for="name" class="prod-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" required value="{{ old('name', $product->name) }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="sku" class="prod-label">SKU / Style No. <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="sku" name="sku" required value="{{ old('sku', $product->sku) }}">
                                    <input type="hidden" name="style_number" id="style_number_hidden" value="{{ old('style_number', $product->style_number) }}">
                                </div>
                                <div class="col-md-12">
                                    <label for="slug" class="prod-label">URL Slug</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-muted">/product/</span>
                                        <input type="text" class="form-control" id="slug" name="slug" required value="{{ old('slug', $product->slug) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabbed Content & Descriptions -->
                    <div class="prod-entry-card mb-3">
                        <div class="card-head pb-0 border-bottom-0">
                            <h6><i class="fas fa-align-left me-2 text-primary"></i>Descriptions & Highlights</h6>
                        </div>
                        <ul class="nav nav-tabs content-tabs px-3 border-bottom" id="contentTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-short-btn" data-bs-toggle="tab" data-bs-target="#tab-short" type="button" role="tab">Short Highlight</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-full-btn" data-bs-toggle="tab" data-bs-target="#tab-full" type="button" role="tab">Full Details</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-features-btn" data-bs-toggle="tab" data-bs-target="#tab-features" type="button" role="tab">Key Features</button>
                            </li>
                        </ul>
                        <div class="card-body-pad tab-content">
                            <div class="tab-pane fade show active" id="tab-short" role="tabpanel">
                                <textarea name="short_desc" id="short_desc" class="form-control" rows="3">{{ old('short_desc', $product->short_desc) }}</textarea>
                            </div>
                            <div class="tab-pane fade" id="tab-full" role="tabpanel">
                                <input type="hidden" name="description" id="description_input" value="{{ old('description', $product->description) }}">
                                <div id="quill_description_edit" style="height: 220px; background: #fff;"></div>
                            </div>
                            <div class="tab-pane fade" id="tab-features" role="tabpanel">
                                <input type="hidden" name="features" id="features_input" value="{{ old('features', $product->features) }}">
                                <div id="quill_features_edit" style="height: 220px; background: #fff;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Technical Specs -->
                    <div class="prod-entry-card mb-3">
                        <div class="card-head">
                            <h6><i class="fas fa-sliders-h me-2 text-primary"></i>Specifications (Optional)</h6>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="add-attribute">
                                    <i class="fas fa-plus me-1"></i>Add Row
                                </button>
                                <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="collapse" data-bs-target="#specsCollapse">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>
                        <div id="specsCollapse" class="collapse show">
                            <div class="card-body-pad">
                                <div id="attributes-container">
                                    @php
                                        $existingAttributes = $product->productAttributes;
                                    @endphp
                                    @foreach($existingAttributes as $index => $attr)
                                        <div class="attribute-row row g-2 mb-2 align-items-end">
                                            <div class="col-md-5">
                                                <label class="small text-muted mb-1">Specification Name</label>
                                                <select class="form-select attribute-select" name="attributes[{{ $index }}][attribute_id]">
                                                    <option value="">Choose...</option>
                                                    @foreach($attributes as $globalAttr)
                                                        <option value="{{ $globalAttr->id }}" {{ $globalAttr->id == $attr->id ? 'selected' : '' }}>{{ $globalAttr->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="small text-muted mb-1">Value</label>
                                                <input type="text" class="form-control" name="attributes[{{ $index }}][value]" value="{{ $attr->pivot->value }}">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-outline-danger w-100 remove-attribute">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Status, Pricing, Organization, Media -->
                <div class="col-lg-4">
                    <!-- Publish & Stock -->
                    <div class="prod-entry-card mb-3">
                        <div class="card-body-pad">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <label for="status" class="prod-label mb-0">Publish Status</label>
                                <select class="form-select form-select-sm w-auto border bg-light fw-bold text-primary" id="status" name="status">
                                    <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Draft</option>
                                </select>
                            </div>
                            <div class="form-check form-switch p-2.5 px-3 bg-light rounded-3 d-flex align-items-center justify-content-between mb-3">
                                <label class="form-check-label prod-label mb-0 cursor-pointer" for="show_in_ecommerce">
                                    Show Online (Storefront)
                                </label>
                                <input type="hidden" name="show_in_ecommerce" value="0">
                                <input class="form-check-input ms-0" type="checkbox" id="show_in_ecommerce" name="show_in_ecommerce" value="1" {{ old('show_in_ecommerce', $product->show_in_ecommerce) ? 'checked' : '' }} style="width: 2.4rem; height: 1.2rem; cursor: pointer;">
                            </div>
                            <div class="d-flex gap-3 flex-wrap">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="manage_stock" name="manage_stock" value="1" {{ old('manage_stock', $product->manage_stock) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold text-muted cursor-pointer" for="manage_stock">Track Stock</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="has_variations" name="has_variations" value="1" {{ old('has_variations', $product->has_variations) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold text-muted cursor-pointer" for="has_variations">Has Variations</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Strategy -->
                    <div class="prod-entry-card mb-3">
                        <div class="card-head">
                            <h6><i class="fas fa-tag me-2 text-primary"></i>Pricing Strategy</h6>
                            <span id="marginBadge" class="badge bg-success bg-opacity-10 text-success fw-semibold" style="display:none;"></span>
                        </div>
                        <div class="card-body-pad">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label for="price" class="prod-label">Selling MRP <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-muted">৳</span>
                                        <input type="number" step="0.01" class="form-control" id="price" name="price" required value="{{ old('price', $product->price) }}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label for="cost" class="prod-label">Cost Price <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-muted">৳</span>
                                        <input type="number" step="0.01" class="form-control" id="cost" name="cost" required value="{{ old('cost', $product->cost) }}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label for="discount" class="prod-label">Offer Price</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-muted">৳</span>
                                        <input type="number" step="0.01" class="form-control" id="discount" name="discount" value="{{ old('discount', $product->discount) }}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label for="wholesale_price" class="prod-label">Wholesale</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-muted">৳</span>
                                        <input type="number" step="0.01" class="form-control" id="wholesale_price" name="wholesale_price" value="{{ old('wholesale_price', $product->wholesale_price) }}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div id="pricingLiveSummary" class="small text-muted bg-light rounded-2 px-2.5 py-1.5 mt-1" style="display:none;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Organization -->
                    <div class="prod-entry-card mb-3">
                        <div class="card-head">
                            <h6><i class="fas fa-sitemap me-2 text-primary"></i>Organization</h6>
                        </div>
                        <div class="card-body-pad">
                            <div class="mb-2">
                                <label class="prod-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select select2-init" id="category_id" name="category_id" required style="width: 100%">
                                    @if($product->category)
                                        <option value="{{ $product->category->id }}" selected>{{ $product->category->full_path_name }}</option>
                                    @endif
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="prod-label">Brand</label>
                                <select class="form-select select2-simple" id="brand_id" name="brand_id">
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="prod-label">Season</label>
                                    <select class="form-select form-select-sm" id="season_id" name="season_id">
                                        <option value="">All</option>
                                        @foreach($seasons as $season)
                                            <option value="{{ $season->id }}" {{ $product->season_id == $season->id ? 'selected' : '' }}>{{ $season->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="prod-label">Gender</label>
                                    <select class="form-select form-select-sm" id="gender_id" name="gender_id">
                                        <option value="">All</option>
                                        @foreach($genders as $gender)
                                            <option value="{{ $gender->id }}" {{ $product->gender_id == $gender->id ? 'selected' : '' }}>{{ $gender->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Media Assets -->
                    <div class="prod-entry-card mb-3">
                        <div class="card-head">
                            <h6><i class="fas fa-images me-2 text-primary"></i>Media Assets</h6>
                            <span class="badge bg-info bg-opacity-10 text-info fw-semibold">Max 2MB • WebP</span>
                        </div>
                        <div class="card-body-pad">
                            <!-- Main Cover -->
                            <div class="mb-3">
                                <label class="prod-label">Main Cover Image</label>
                                <label for="image" class="dropzone-box d-block mb-0">
                                    <div id="main_image_preview_wrap" class="mb-2" style="{{ $product->image ? '' : 'display: none;' }}">
                                        <img id="main_image_preview" src="{{ $product->image ? asset($product->image) : '' }}" alt="Cover" class="rounded border" style="max-height: 120px; object-fit: contain;">
                                    </div>
                                    <div id="main_image_placeholder" style="{{ $product->image ? 'display: none;' : '' }}">
                                        <i class="fas fa-cloud-upload-alt text-primary fs-4 mb-1"></i>
                                        <div class="small fw-semibold text-dark">Click to choose cover image</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">JPG, PNG, WebP (up to 2MB)</div>
                                    </div>
                                    @if($product->image)
                                        <div class="small text-primary fw-semibold mt-1">Click to replace cover</div>
                                    @endif
                                </label>
                                <input class="d-none" type="file" id="image" name="image" accept="image/*">
                            </div>

                            <!-- Gallery -->
                            <div class="mb-3">
                                <label class="prod-label d-block">Gallery Images</label>
                                @if($product->galleries->count() > 0)
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        @foreach($product->galleries as $gallery)
                                            <div class="position-relative" style="display: inline-block;">
                                                <img src="{{ asset($gallery->image) }}" class="rounded border" style="width: 60px; height: 60px; object-fit: cover;">
                                                <button type="button" class="btn btn-sm btn-danger p-0 rounded-circle position-absolute top-0 start-100 translate-middle gallery-delete-btn"
                                                        data-action="{{ route('product.gallery.delete', $gallery->id) }}" style="width: 20px; height: 20px; line-height: 1;">&times;</button>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <label for="gallery" class="dropzone-box d-block py-2 mb-2">
                                    <i class="fas fa-images text-secondary me-1"></i>
                                    <span class="small fw-semibold text-dark">Add more gallery photos</span>
                                </label>
                                <input class="d-none" type="file" id="gallery" name="gallery[]" accept="image/*" multiple>
                                <div id="gallery_preview_grid" class="d-flex flex-wrap gap-2"></div>
                            </div>

                            <!-- Size Chart -->
                            <div class="mb-0">
                                <label class="prod-label">Size Chart (Optional)</label>
                                @if($product->size_chart)
                                    <div class="mb-2 position-relative d-inline-block">
                                        <img src="{{ asset($product->size_chart) }}" id="size_chart_existing_preview" style="max-width: 90px; border-radius: 6px; border: 1px solid #eee;">
                                        <button type="button" class="btn btn-sm btn-circle btn-danger position-absolute top-0 start-100 translate-middle" id="size_chart_delete_existing_btn">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <input type="hidden" name="delete_size_chart" id="delete_size_chart" value="0">
                                @endif
                                <input class="form-control form-control-sm" type="file" id="size_chart" name="size_chart" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sticky Footer Action -->
                <div class="col-12">
                    <div class="sticky-action-bar p-3 d-flex justify-content-between align-items-center">
                        <input type="hidden" name="form_mode" value="edit">
                        <a href="{{ route('product.list') }}" class="btn btn-light border fw-semibold text-muted">Discard Changes</a>
                        <button type="submit" class="btn btn-create-premium px-5 py-2">
                            <i class="fas fa-sync-alt me-2"></i>Update Product
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Hidden Form for Gallery Deletion -->
        <form id="galleryDeleteForm" method="POST" style="display:none;">
            @csrf @method('DELETE')
        </form>
    </div>
</div>

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>

<script>
function slugify(text) {
    return text.toString().toLowerCase().trim().replace(/[\s\W-]+/g, '-').replace(/^-+|-+$/g, '');
}

$(document).ready(function() {
    $('.select2-simple, .attribute-select').select2({ width: '100%' });

    $(document).on('select2:open', () => {
        const searchField = document.querySelector('.select2-search__field');
        if (searchField) searchField.focus();
    });

    $('#category_id').select2({
        placeholder: 'Search Categories...',
        ajax: {
            url: '/erp/categories/search',
            dataType: 'json',
            delay: 250,
            data: function(params) { return { q: params.term }; },
            processResults: function(data) {
                return {
                    results: data.map(function(cat) {
                        return { id: cat.id, text: cat.display_name || cat.name };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 0
    });

    $('#name, #sku').on('input', function() {
        let name = $('#name').val();
        let style = $('#sku').val();
        let combined = style ? style + ' ' + name : name;
        $('#slug').val(slugify(combined));
        $('#style_number_hidden').val(style);
    });

    // Live Pricing & Margin Helper
    function updatePricingSummary() {
        const mrp = parseFloat($('#price').val()) || 0;
        const cost = parseFloat($('#cost').val()) || 0;
        const offer = parseFloat($('#discount').val()) || 0;
        const effective = (offer > 0 && offer < mrp) ? offer : mrp;

        if (mrp > 0 && cost > 0) {
            const profit = effective - cost;
            const margin = effective > 0 ? ((profit / effective) * 100).toFixed(1) : 0;
            $('#marginBadge').text(`Profit: ৳${profit.toFixed(0)} (${margin}%)`).show();
        } else {
            $('#marginBadge').hide();
        }

        if (offer > 0 && offer < mrp) {
            const pct = Math.round(((mrp - offer) / mrp) * 100);
            $('#pricingLiveSummary').html(`Customer pays <strong>৳${offer.toFixed(0)}</strong> (${pct}% off MRP)`).show();
        } else if (offer >= mrp && mrp > 0) {
            $('#pricingLiveSummary').html(`<span class="text-warning">Offer price should be lower than MRP (৳${mrp})</span>`).show();
        } else {
            $('#pricingLiveSummary').hide();
        }
    }
    updatePricingSummary();
    $('#price, #cost, #discount').on('input', updatePricingSummary);

    // Editors
    ClassicEditor.create(document.querySelector('#short_desc'), {
        toolbar: { items: ['heading', '|', 'bold', 'italic', 'bulletedList', 'numberedList', '|', 'undo', 'redo'] }
    }).then(editor => { window.shortDescEditor = editor; }).catch(err => console.error(err));

    var quill = new Quill('#quill_description_edit', {
        theme: 'snow',
        modules: { toolbar: [[{ header: [1,2,3,false] }], ['bold','italic','underline'], [{ list:'ordered' }, { list:'bullet' }], ['clean']] }
    });
    var initial = document.getElementById('description_input').value || '';
    if (initial) { quill.root.innerHTML = initial; }

    var quillFeatures = new Quill('#quill_features_edit', {
        theme: 'snow',
        modules: { toolbar: [[{ header: [1,2,3,false] }], ['bold','italic'], [{ list:'ordered' }, { list:'bullet' }], ['clean']] }
    });
    var initialFeatures = document.getElementById('features_input').value || '';
    if (initialFeatures) { quillFeatures.root.innerHTML = initialFeatures; }

    $('#editProductForm').on('submit', function() {
        if (window.shortDescEditor) { document.getElementById('short_desc').value = window.shortDescEditor.getData(); }
        document.getElementById('description_input').value = quill.root.innerHTML;
        document.getElementById('features_input').value = quillFeatures.root.innerHTML;
    });

    // Gallery Delete
    $(document).on('click', '.gallery-delete-btn', function() {
        if (confirm('Delete this image permanently?')) {
            var action = $(this).data('action');
            var form = document.getElementById('galleryDeleteForm');
            form.setAttribute('action', action);
            form.submit();
        }
    });

    // Size Chart Delete Logic
    $('#size_chart_delete_existing_btn').on('click', function() {
        if (confirm('Remove current size chart?')) {
            $('#size_chart_existing_preview').closest('div').hide();
            $('#delete_size_chart').val('1');
            $('#size_chart').val('');
        }
    });

    // Specs Attributes Logic
    let attributeCount = {{ count($product->productAttributes) > 0 ? count($product->productAttributes) : 1 }};
    $('#add-attribute').on('click', function() {
        const row = `
            <div class="attribute-row row g-2 mb-2 align-items-end">
                <div class="col-md-5">
                    <select class="form-select attribute-select" name="attributes[${attributeCount}][attribute_id]">
                        <option value="">Choose...</option>
                        @foreach($attributes as $globalAttr)
                            <option value="{{ $globalAttr->id }}">{{ $globalAttr->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control" name="attributes[${attributeCount}][value]" placeholder="Value">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger w-100 remove-attribute">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>`;
        $('#attributes-container').append(row);
        $('#attributes-container .attribute-row:last-child .attribute-select').select2({ width: '100%' });
        attributeCount++;
        $('.remove-attribute').show();
    });

    $(document).on('click', '.remove-attribute', function() {
        $(this).closest('.attribute-row').remove();
    });

    // File Size Validation + Live Previews
    const MAX_FILE_SIZE = 2 * 1024 * 1024;
    function validateFileSize(input) {
        const files = input.files;
        for (let i = 0; i < files.length; i++) {
            if (files[i].size > MAX_FILE_SIZE) {
                const fileName = files[i].name;
                const fileSizeMB = (files[i].size / (1024 * 1024)).toFixed(2);
                Swal.fire({
                    icon: 'error',
                    title: 'File Too Large',
                    text: `The file "${fileName}" is ${fileSizeMB}MB, which exceeds the 2MB limit. Please upload a smaller file.`,
                    confirmButtonColor: 'var(--primary-color)',
                    customClass: { popup: 'rounded-4' }
                });
                input.value = '';
                return false;
            }
        }
        return true;
    }

    $('#image').on('change', function(e) {
        if (!validateFileSize(this)) return;
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                $('#main_image_preview').attr('src', ev.target.result);
                $('#main_image_preview_wrap').show();
                $('#main_image_placeholder').hide();
            };
            reader.readAsDataURL(file);
        }
    });

    $('#gallery').on('change', function(e) {
        if (!validateFileSize(this)) return;
        const grid = $('#gallery_preview_grid').empty();
        Array.from(e.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(ev) {
                grid.append(`<div class="preview-thumb-wrap"><img src="${ev.target.result}" alt="Preview"></div>`);
            };
            reader.readAsDataURL(file);
        });
    });

    $('#size_chart').on('change', function(e) {
        if (!validateFileSize(this)) return;
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                $('#size_chart_preview').attr('src', ev.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush
@endsection
