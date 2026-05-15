@extends('layouts.main')

@section('title', 'POS / Sales')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Point of Sale</h1>
        <p class="page-subtitle">Process sales and manage transactions</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge badge-primary px-3 py-2">
            <i class="fas fa-user me-1"></i> {{ auth()->user()->name }}
        </span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4 animate-fade-in" style="border-radius: 20px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0);">
                <span><i class="fas fa-filter" style="color: var(--primary);"></i> Filter Products</span>
            </div>
            <div class="card-body" style="padding: 20px 24px;">
                <div class="row g-3">
                    <div class="col-md-4">
                        <select id="categorySelect" class="form-select" style="border-radius: 12px; padding: 14px 16px;">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 12px 0 0 12px; background: var(--gray-100);"><i class="fas fa-search" style="color: var(--primary);"></i></span>
                            <input type="text" id="searchProduct" class="form-control" placeholder="Search products by name or code..." style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card animate-fade-in" style="animation-delay: 0.1s; border-radius: 20px; overflow: hidden;">
            <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f8fafc, #e2e8f0);">
                <span><i class="fas fa-th" style="color: var(--primary);"></i> Product Grid</span>
                <span class="badge badge-primary px-3 py-2">{{ $categories->flatMap->products->count() }} Products</span>
            </div>
            <div class="card-body p-0">
                <div class="row g-3 p-3" id="productGrid">
                    @foreach($categories->flatMap->products as $product)
                        <div class="col-4 col-md-3 col-lg-2">
                            <div class="product-card" onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, {{ $product->stock_quantity }})">
                                @if($product->image)
                                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                                @else
                                    <div class="product-placeholder">
                                        <i class="fas fa-box"></i>
                                    </div>
                                @endif
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-price">${{ number_format($product->price, 2) }}</div>
                                <div class="product-stock {{ $product->stock_quantity < 5 ? 'low' : '' }}">
                                    <i class="fas fa-cubes me-1"></i>Stock: {{ $product->stock_quantity }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cart-panel animate-fade-in" style="animation-delay: 0.2s;">
            <div class="cart-header">
                <i class="fas fa-shopping-basket text-primary fa-lg"></i>
                <span class="fw-bold fs-5">Shopping Cart</span>
                <span class="cart-count" id="cartCount">0</span>
            </div>
            <div class="p-3" style="max-height: 280px; overflow-y: auto;">
                <table class="table table-sm mb-0" id="cartTable">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cartBody">
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-shopping-cart fa-2x mb-2 opacity-25"></i>
                                <p class="mb-0">Cart is empty</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">
                <div class="mb-3">
                    <label class="form-label">Customer (Optional)</label>
                    <select id="customerSelect" class="form-select form-select-sm">
                        <option value="">Walk-in Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Discount ($)</label>
                    <input type="number" id="discount" class="form-control form-control-sm" value="0" min="0" step="0.01">
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal:</span>
                    <span id="subtotal" class="fw-semibold">$0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Discount:</span>
                    <span id="discountAmount" class="text-danger">-$0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-3 fs-5">
                    <strong>Total:</strong>
                    <strong class="text-primary" id="total">$0.00</strong>
                </div>
                <hr>
                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select id="paymentMethod" class="form-select form-select-sm">
                        <option value="cash"><i class="fas fa-money-bill me-1"></i> Cash</option>
                        <option value="card"><i class="fas fa-credit-card me-1"></i> Card</option>
                        <option value="transfer"><i class="fas fa-university me-1"></i> Transfer</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Paid Amount ($)</label>
                    <input type="number" id="paidAmount" class="form-control form-control-sm" value="0" min="0" step="0.01">
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="fw-semibold">Change:</span>
                    <span class="fw-bold text-success" id="changeAmount">$0.00</span>
                </div>
                <button type="button" id="completeSaleBtn" class="btn btn-complete-sale w-100" disabled>
                    <i class="fas fa-check-circle me-2"></i>Complete Sale
                </button>
            </div>
        </div>
    </div>
</div>

<style>
#productGrid {
    max-height: 70vh;
    overflow-y: auto;
    padding-right: 8px;
}

.product-card {
    background: linear-gradient(145deg, #ffffff, #f8fafc);
    border-radius: 16px;
    padding: 16px 14px;
    text-align: center;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
    min-height: 160px;
}

.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--info));
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
    border-color: rgba(99, 102, 241, 0.3);
}

.product-card:hover::before {
    transform: scaleX(1);
}

.product-card:active {
    transform: translateY(-4px) scale(1.01);
}

.product-image {
    width: 100%;
    aspect-ratio: 1/1;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 10px;
    background: var(--gray-100);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-placeholder {
    width: 100%;
    aspect-ratio: 1/1;
    background: linear-gradient(135deg, var(--gray-100), #e0e7ff);
    border-radius: 12px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: var(--primary);
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}

.product-card:hover .product-placeholder {
    background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
    transform: scale(1.05);
}

.product-name {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 4px;
    line-height: 1.3;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.product-price {
    font-size: 16px;
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary), var(--purple));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 4px;
}

.product-stock {
    font-size: 10px;
    color: var(--text-secondary);
    padding: 3px 8px;
    background: var(--gray-100);
    border-radius: 20px;
    display: inline-block;
}

.product-stock.low {
    color: var(--danger);
    background: rgba(239, 68, 68, 0.1);
}

#productGrid::-webkit-scrollbar {
    width: 6px;
}

#productGrid::-webkit-scrollbar-track {
    background: transparent;
}

#productGrid::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 10px;
}

.cart-panel {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    border-radius: 24px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    border: 1px solid var(--border-color);
    overflow: hidden;
}

.cart-header {
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 18px;
}

.cart-count {
    background: rgba(255,255,255,0.25);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 700;
    margin-left: auto;
}

.animate-bounce-in {
    animation: bounceIn 0.4s ease-out;
}

@keyframes bounceIn {
    0% { transform: scale(0.9); opacity: 0; }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); opacity: 1; }
}

.added-to-cart {
    animation: pulse 0.3s ease;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(0.95); }
    100% { transform: scale(1); }
}

.btn-complete-sale {
    background: linear-gradient(135deg, var(--success), #059669);
    border: none;
    border-radius: 16px;
    padding: 16px 24px;
    font-size: 16px;
    font-weight: 700;
    color: white;
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
    transition: all 0.3s ease;
}

.btn-complete-sale:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(16, 185, 129, 0.5);
}

.btn-complete-sale:disabled {
    background: var(--gray-300);
    box-shadow: none;
}
</style>
@endsection

@section('scripts')
<script>
let cart = [];
let products = @json($categories->flatMap->products->keyBy('id'));

function updateCartDisplay() {
    const tbody = document.getElementById('cartBody');
    const count = document.getElementById('cartCount');
    
    count.textContent = cart.length;
    
    if (cart.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="fas fa-shopping-cart fa-2x mb-2 opacity-25"></i>
                    <p class="mb-0">Cart is empty</p>
                </td>
            </tr>`;
    } else {
        tbody.innerHTML = cart.map((item, index) => `
            <tr>
                <td class="fw-medium">${item.name}</td>
                <td>
                    <input type="number" class="form-control form-control-sm" style="width: 55px" 
                        value="${item.quantity}" min="1" max="${item.maxStock}"
                        onchange="updateQuantity(${index}, this.value)">
                </td>
                <td>$${parseFloat(item.price).toFixed(2)}</td>
                <td class="fw-bold">$${item.subtotal.toFixed(2)}</td>
                <td>
                    <button class="btn btn-sm btn-danger btn-icon" onclick="removeFromCart(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }
    calculateTotals();
}

function calculateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + item.subtotal, 0);
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const total = Math.max(0, subtotal - discount);
    const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
    const change = Math.max(0, paid - total);

    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('discountAmount').textContent = '-$' + discount.toFixed(2);
    document.getElementById('total').textContent = '$' + total.toFixed(2);
    document.getElementById('changeAmount').textContent = '$' + change.toFixed(2);

    const completeBtn = document.getElementById('completeSaleBtn');
    completeBtn.disabled = cart.length === 0 || paid < total;
}

function addToCart(id, name, price, stock) {
    const existing = cart.find(item => item.productId === id);
    if (existing) {
        if (existing.quantity < stock) {
            existing.quantity++;
            existing.subtotal = existing.quantity * existing.price;
        } else {
            alert('Maximum stock reached!');
        }
    } else {
        cart.push({
            productId: id,
            name: name,
            price: price,
            quantity: 1,
            subtotal: price,
            maxStock: stock
        });
    }
    updateCartDisplay();
}

function updateQuantity(index, value) {
    const qty = parseInt(value);
    if (qty < 1) {
        removeFromCart(index);
        return;
    }
    if (qty > cart[index].maxStock) {
        alert('Insufficient stock!');
        document.querySelectorAll('#cartBody input')[index].value = cart[index].quantity;
        return;
    }
    cart[index].quantity = qty;
    cart[index].subtotal = qty * cart[index].price;
    updateCartDisplay();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

document.getElementById('discount').addEventListener('input', calculateTotals);
document.getElementById('paidAmount').addEventListener('input', calculateTotals);

document.getElementById('categorySelect').addEventListener('change', function() {
    const categoryId = this.value;
    const grid = document.getElementById('productGrid');
    grid.innerHTML = '';
    
    let filteredProducts = Object.values(products);
    if (categoryId) {
        filteredProducts = filteredProducts.filter(p => p.category_id == categoryId);
    }
    
    filteredProducts.forEach(product => {
        const col = document.createElement('div');
        col.className = 'col-6 col-md-4';
        const stockClass = product.stock_quantity < 5 ? 'low' : '';
        const imageHtml = product.image 
            ? `<img src="/images/products/${product.image}" alt="${product.name}" class="product-image">`
            : `<div class="product-placeholder"><i class="fas fa-box"></i></div>`;
        
        col.innerHTML = `
            <div class="product-card" onclick="addToCart(${product.id}, '${product.name}', ${product.price}, ${product.stock_quantity})">
                ${imageHtml}
                <div class="product-name">${product.name}</div>
                <div class="product-price">$${parseFloat(product.price).toFixed(2)}</div>
                <div class="product-stock ${stockClass}"><i class="fas fa-cubes me-1"></i>Stock: ${product.stock_quantity}</div>
            </div>
        `;
        grid.appendChild(col);
    });
});

document.getElementById('searchProduct').addEventListener('input', function() {
    const search = this.value.toLowerCase();
    const grid = document.getElementById('productGrid');
    grid.innerHTML = '';
    
    let filteredProducts = Object.values(products).filter(p => 
        p.name.toLowerCase().includes(search) || p.product_code.toLowerCase().includes(search)
    );
    
    filteredProducts.forEach(product => {
        const col = document.createElement('div');
        col.className = 'col-6 col-md-4';
        const stockClass = product.stock_quantity < 5 ? 'low' : '';
        const imageHtml = product.image 
            ? `<img src="/images/products/${product.image}" alt="${product.name}" class="product-image">`
            : `<div class="product-placeholder"><i class="fas fa-box"></i></div>`;
        
        col.innerHTML = `
            <div class="product-card" onclick="addToCart(${product.id}, '${product.name}', ${product.price}, ${product.stock_quantity})">
                ${imageHtml}
                <div class="product-name">${product.name}</div>
                <div class="product-price">$${parseFloat(product.price).toFixed(2)}</div>
                <div class="product-stock ${stockClass}"><i class="fas fa-cubes me-1"></i>Stock: ${product.stock_quantity}</div>
            </div>
        `;
        grid.appendChild(col);
    });
});

document.getElementById('completeSaleBtn').addEventListener('click', function() {
    if (cart.length === 0) return;
    
    const subtotal = cart.reduce((sum, item) => sum + item.subtotal, 0);
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const total = subtotal - discount;
    const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
    
    if (paidAmount < total) {
        alert('Insufficient payment amount!');
        return;
    }

    const data = {
        customer_id: document.getElementById('customerSelect').value || null,
        items: cart.map(item => ({
            product_id: item.productId,
            quantity: item.quantity,
            unit_price: item.price,
            subtotal: item.subtotal
        })),
        subtotal: subtotal,
        discount: discount,
        total: total,
        paid_amount: paidAmount,
        change_amount: paidAmount - total,
        payment_method: document.getElementById('paymentMethod').value,
        _token: '{{ csrf_token() }}'
    };

    fetch('{{ route("pos.process") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Sale completed successfully!');
            cart = [];
            document.getElementById('discount').value = 0;
            document.getElementById('paidAmount').value = 0;
            document.getElementById('customerSelect').value = '';
            updateCartDisplay();
            location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error processing sale!');
    });
});
</script>
@endsection
