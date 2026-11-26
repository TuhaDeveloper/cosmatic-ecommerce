@extends('erp.master')

@section('title', 'Product Details | ' . ($product->name ?? 'Product'))

@push('css')
    <style>
        .min-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        .min-card-head {
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .min-card-title {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #475569;
            margin: 0;
        }

        .min-price-cell {
            background: #f8fafc;
            border: 1px solid #eef2f6;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            height: 100%;
        }

        .min-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .min-val {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .min-kpi-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1rem 1.15rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .min-kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }
    </style>
@endpush

@section('body')
    @include('erp.components.sidebar')

    @php
        $mrp = (float) ($product->price ?? 0);
        $cost = (float) ($product->cost ?? 0);
        $offerPrice = (float) ($product->discount ?? 0);
        $hasOffer = $offerPrice > 0 && $offerPrice < $mrp;
        $effectivePrice = $hasOffer ? $offerPrice : $mrp;
        $savings = $hasOffer ? ($mrp - $offerPrice) : 0;
        $discountPct = ($hasOffer && $mrp > 0) ? round(($savings / $mrp) * 100) : 0;
        $profit = $effectivePrice - $cost;
        $marginPct = $effectivePrice > 0 ? round(($profit / $effectivePrice) * 100, 1) : 0;
        $coverImg = $product->image ? asset($product->image) : asset('static/default-product.jpg');
        $isLowStock = $product->manage_stock && $product->alert_quantity && $totalStock <= $product->alert_quantity;
    @endphp

    <div class="main-content bg-light min-vh-100" id="mainContent">
        @include('erp.components.header')

        <!-- Minimal Top Header -->
        <div class="bg-white border-bottom px-4 py-3">
            <div class="row align-items-center g-2">
                <div class="col-lg-8">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="font-size: 0.78rem;">
                            <li class="breadcrumb-item"><a href="{{ route('erp.dashboard') }}"
                                    class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('product.list') }}"
                                    class="text-decoration-none text-muted">Products</a></li>
                            <li class="breadcrumb-item active text-dark fw-semibold">Details</li>
                        </ol>
                    </nav>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h4 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.01em;">{{ $product->name ?? 'N/A' }}
                        </h4>
                        <span
                            class="badge rounded-pill {{ $product->status == 'active' ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-secondary bg-opacity-10 text-secondary border' }}"
                            style="font-size: 0.72rem;">
                            {{ $product->status == 'active' ? 'Active' : 'Draft' }}
                        </span>
                        @if($product->show_in_ecommerce)
                            <span class="badge rounded-pill bg-light text-dark border" style="font-size: 0.72rem;">Online</span>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 text-muted" style="font-size: 0.8rem;">
                        @if($product->brand)
                            <span>Brand: <strong class="text-dark">{{ $product->brand->name }}</strong></span>
                            <span class="text-secondary opacity-50">•</span>
                        @endif
                        <span>SKU: <strong class="text-dark">{{ $product->sku ?? 'N/A' }}</strong></span>
                        <span class="text-secondary opacity-50">•</span>
                        <span>Category: <strong class="text-dark">{{ $product->category->name ?? 'N/A' }}</strong></span>
                        @if($product->unit)
                            <span class="text-secondary opacity-50">•</span>
                            <span>Unit: <strong class="text-dark">{{ $product->unit->name }}</strong></span>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2 mt-2 mt-lg-0">
                    <a href="{{ route('product.list') }}" class="btn btn-sm btn-light border px-3 py-2"
                        style="border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-arrow-left me-1"></i>Catalog
                    </a>
                    @if($product->status === 'active' && $product->show_in_ecommerce && $product->slug)
                        <a href="{{ route('product.details', $product->slug) }}" target="_blank"
                            class="btn btn-sm btn-light border px-3 py-2" style="border-radius: 8px; font-weight: 600;">
                            <i class="fas fa-external-link-alt me-1"></i>View Live
                        </a>
                    @endif
                    @can('edit products')
                        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-create-premium px-3 py-2"
                            style="border-radius: 8px;">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                    @endcan
                    @can('delete products')
                        <form action="{{ route('product.delete', $product->id) }}" method="POST"
                            onsubmit="return confirm('Delete this product permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border text-danger px-2.5 py-2"
                                style="border-radius: 8px;" title="Delete product">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>

        <div class="container-fluid px-4 py-4">
            <div class="row g-3">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Overview & Pricing -->
                    <div class="min-card mb-3">
                        <div class="min-card-head">
                            <h6 class="min-card-title">Overview & Pricing</h6>
                            @if($hasOffer)
                                <span class="badge bg-danger bg-opacity-10 text-danger fw-semibold" style="font-size: 0.72rem;">
                                    Save {{ number_format($savings, 0) }}৳ ({{ $discountPct }}% OFF)
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="row g-4 align-items-start">
                                <!-- Cover Image -->
                                <div class="col-md-4">
                                    <div class="position-relative bg-light rounded-3 border overflow-hidden d-flex align-items-center justify-content-center"
                                        style="aspect-ratio: 1 / 1;">
                                        <img src="{{ $coverImg }}" alt="{{ $product->name }}"
                                            class="w-100 h-100 object-fit-cover"
                                            onerror="this.onerror=null; this.src='/static/default-product.jpg';">
                                        @if($product->image)
                                            <button type="button"
                                                class="btn btn-white btn-sm rounded-circle position-absolute top-0 end-0 m-2 shadow-sm border"
                                                data-bs-toggle="modal" data-bs-target="#coverPreviewModal" title="Zoom image"
                                                style="width: 30px; height: 30px; padding: 0;">
                                                <i class="fas fa-expand text-dark" style="font-size: 0.75rem;"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <!-- Clean Pricing Grid -->
                                <div class="col-md-8">
                                    <div class="row g-2.5 mb-3">
                                        <div class="col-6">
                                            <div class="min-price-cell">
                                                <div class="min-label">Selling Price (MRP)</div>
                                                <div class="min-val">{{ number_format($mrp, 2) }}৳</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="min-price-cell">
                                                <div class="min-label">Offer Price</div>
                                                @if($hasOffer)
                                                    <div class="min-val text-dark">{{ number_format($offerPrice, 2) }}৳</div>
                                                @else
                                                    <div class="text-muted fw-semibold"
                                                        style="font-size: 0.9rem; margin-top: 0.2rem;">No active offer</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="min-price-cell">
                                                <div class="min-label">Cost Price</div>
                                                <div class="min-val text-secondary">{{ number_format($cost, 2) }}৳</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="min-price-cell">
                                                <div class="min-label">Net Profit Margin</div>
                                                <div class="min-val text-success">
                                                    {{ number_format($profit, 2) }}৳
                                                    <span class="text-muted fw-medium"
                                                        style="font-size: 0.8rem;">({{ $marginPct }}%)</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-2 pt-3 border-top" style="font-size: 0.82rem;">
                                        <div class="col-6 col-sm-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">Wholesale</span>
                                            <strong
                                                class="text-dark">{{ $product->wholesale_price ? number_format($product->wholesale_price, 2) . '৳' : '—' }}</strong>
                                        </div>
                                        <div class="col-6 col-sm-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">Alert Qty</span>
                                            <strong class="text-dark">{{ $product->alert_quantity ?? 0 }} units</strong>
                                        </div>
                                        <div class="col-6 col-sm-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">Season</span>
                                            <strong class="text-dark">{{ $product->season->name ?? 'All' }}</strong>
                                        </div>
                                        <div class="col-6 col-sm-3">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">Gender</span>
                                            <strong class="text-dark">{{ $product->gender->name ?? 'All' }}</strong>
                                        </div>
                                    </div>

                                    @if($product->short_desc)
                                        <div class="mt-3 pt-3 border-top">
                                            <div class="min-label">Short Highlight</div>
                                            <div class="text-muted small mb-0">{!! $product->short_desc !!}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description & Features -->
                    <div class="min-card mb-3">
                        <div class="min-card-head">
                            <h6 class="min-card-title">Description & Features</h6>
                        </div>
                        <div class="p-4">
                            <div class="text-secondary small mb-0" style="line-height: 1.6;">
                                {!! $product->description ?: 'No detailed description added yet.' !!}
                            </div>
                            @if($product->features)
                                <hr class="my-3 border-light">
                                <div class="min-label mb-2">Key Features</div>
                                <div class="text-secondary small mb-0" style="line-height: 1.6;">{!! $product->features !!}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Product Gallery -->
                    <div class="min-card">
                        <div class="min-card-head">
                            <h6 class="min-card-title">Gallery ({{ $product->galleries->count() }})</h6>
                            <button class="btn btn-sm btn-light border fw-semibold" id="addGalleryBtn"
                                style="border-radius: 8px; font-size: 0.78rem;">
                                <i class="fas fa-plus me-1"></i>Add Image
                            </button>
                        </div>
                        <div class="p-3">
                            @if($product->galleries->count() > 0)
                                <div class="row g-2.5">
                                    @foreach($product->galleries as $gallery)
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <div class="position-relative border rounded-3 overflow-hidden bg-light"
                                                style="height: 130px;">
                                                <img src="{{ asset($gallery->image) }}" alt="Gallery Image"
                                                    class="w-100 h-100 object-fit-cover">
                                                <form action="{{ route('product.gallery.delete', $gallery->id) }}" method="POST"
                                                    class="position-absolute top-0 end-0 m-1.5"
                                                    onsubmit="return confirm('Delete this gallery image?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm rounded-circle p-0 shadow-sm"
                                                        style="width: 22px; height: 22px;">
                                                        <i class="fas fa-times" style="font-size: 0.65rem;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center text-muted py-3 small">
                                    No gallery images uploaded yet.
                                </div>
                            @endif
                            <input type="file" id="galleryImageInput" class="d-none" accept="image/*">
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Minimal KPI Tiles -->
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="min-kpi-card">
                                <div
                                    class="min-kpi-icon {{ $isLowStock ? 'bg-warning bg-opacity-10 text-warning' : 'bg-success bg-opacity-10 text-success' }}">
                                    <i class="fas fa-boxes"></i>
                                </div>
                                <div>
                                    <div class="min-label mb-0">Stock {{ $isLowStock ? '(Low)' : '' }}</div>
                                    <div class="fs-5 fw-bold text-dark">{{ number_format($totalStock, 0) }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="min-kpi-card">
                                <div class="min-kpi-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div>
                                    <div class="min-label mb-0">Units Sold</div>
                                    <div class="fs-5 fw-bold text-dark">{{ number_format($unitsSold, 0) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Distribution -->
                    <div class="min-card mb-3">
                        <div class="min-card-head">
                            <h6 class="min-card-title">Stock Distribution</h6>
                        </div>
                        <div class="p-3">
                            @forelse($branchStocks as $stock)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1.5">
                                        <span class="fw-semibold small text-dark">{{ $stock['branch_name'] }}</span>
                                        <span
                                            class="badge bg-light text-dark border fw-semibold">{{ number_format($stock['quantity'], 0) }}
                                            units</span>
                                    </div>
                                    <div class="progress bg-light" style="height: 5px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $totalStock > 0 ? ($stock['quantity'] / $totalStock) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">
                                        Updated
                                        {{ $stock['updated_at'] ? \Carbon\Carbon::parse($stock['updated_at'])->format('Y-m-d') : 'N/A' }}
                                    </small>
                                </div>
                            @empty
                            @endforelse

                            @forelse($warehouseStocks as $stock)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1.5">
                                        <span class="fw-semibold small text-dark">{{ $stock['warehouse_name'] }}</span>
                                        <span
                                            class="badge bg-light text-dark border fw-semibold">{{ number_format($stock['quantity'], 0) }}
                                            units</span>
                                    </div>
                                    <div class="progress bg-light" style="height: 5px;">
                                        <div class="progress-bar bg-secondary"
                                            style="width: {{ $totalStock > 0 ? ($stock['quantity'] / $totalStock) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">
                                        Updated
                                        {{ $stock['updated_at'] ? \Carbon\Carbon::parse($stock['updated_at'])->format('Y-m-d') : 'N/A' }}
                                    </small>
                                </div>
                            @empty
                            @endforelse

                            @if($branchStocks->isEmpty() && $warehouseStocks->isEmpty())
                                <div class="text-center text-muted py-3 small">
                                    No stock records found.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Sales Activity -->
                    <div class="min-card">
                        <div class="min-card-head">
                            <h6 class="min-card-title">Recent Sales</h6>
                        </div>
                        <div class="p-3">
                            @forelse($recentActivity as $activity)
                                <div class="d-flex align-items-start mb-2.5">
                                    <div class="bg-light border rounded-circle d-flex align-items-center justify-content-center me-2.5 flex-shrink-0"
                                        style="width: 30px; height: 30px;">
                                        <i class="fas fa-shopping-bag text-muted" style="font-size: 0.72rem;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="small fw-semibold text-dark">{{ $activity['description'] }}</div>
                                        <small class="text-muted">{{ $activity['details'] }} • {{ $activity['time'] }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-3 small">
                                    No recent sales activity.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($product->image)
        <div class="modal fade" id="coverPreviewModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 overflow-hidden">
                    <div class="modal-header border-bottom">
                        <h6 class="modal-title fw-bold">{{ $product->name }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center bg-light p-4">
                        <img src="{{ $coverImg }}" alt="{{ $product->name }}" class="img-fluid rounded"
                            style="max-height: 70vh;">
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const galleryInput = document.getElementById('galleryImageInput');
            const addGalleryBtn = document.getElementById('addGalleryBtn');
            const productId = {{ $product->id ?? 'null' }};
            const MAX_FILE_SIZE = 2 * 1024 * 1024;

            if (addGalleryBtn && galleryInput) {
                addGalleryBtn.addEventListener('click', () => galleryInput.click());

                galleryInput.addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    if (!file) return;

                    if (file.size > MAX_FILE_SIZE) {
                        Swal.fire({
                            icon: 'error',
                            title: 'File Too Large',
                            text: 'File exceeds the 2MB limit.',
                            confirmButtonColor: 'var(--primary-color)'
                        });
                        galleryInput.value = '';
                        return;
                    }

                    const formData = new FormData();
                    formData.append('product_id', productId);
                    formData.append('image', file);
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                    fetch('{{ route("product.gallery.add") }}', {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert(data.message || 'Failed to upload image');
                            }
                        })
                        .catch(() => alert('An error occurred while uploading the image'));
                });
            }
        });
    </script>
@endsection