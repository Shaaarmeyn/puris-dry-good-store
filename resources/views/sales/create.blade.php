
@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.portal')

@section('title', 'New Sale')
@section('page-heading', 'New Sale')

@section('content')

<div style="background:white; padding:25px; border-radius:10px;">

    <h2 style="color:#172554; margin-top:0;">Create Sales Transaction</h2>
    <p style="color:red;">
    Products loaded: {{ $products->count() }}
</p>
    <p style="color:#64748b;">Select products and enter the quantity to record a sale.</p>

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:7px; margin-bottom:15px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST">
        @csrf

        <div id="sale-items">

            <div class="sale-item" style="display:grid; grid-template-columns:2fr 1fr auto; gap:12px; margin-bottom:15px; align-items:end;">

                <div>
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Product</label>

                    <select name="items[0][product_id]" class="product-select"
                        required style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:6px;">

                        <option value="">Select Product</option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                data-price="{{ $product->price }}"
                                data-stock="{{ $product->quantity }}">
                                {{ $product->product_name }}
                                — ₱{{ number_format($product->price, 2) }}
                                (Stock: {{ $product->quantity }})
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label style="display:block; margin-bottom:7px; font-weight:bold;">Quantity</label>

                    <input type="number" name="items[0][quantity]"
    class="quantity-input" min="1" value="1" required
    style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:6px;">

                <button type="button" class="remove-item"
                    style="background:#dc2626; color:white; border:0; padding:11px 15px; border-radius:6px; cursor:pointer;">
                    Remove
                </button>

            </div>

        </div>

        <button type="button" id="add-item"
            style="background:#e2e8f0; color:#172554; border:0; padding:11px 16px; border-radius:6px; cursor:pointer; margin-bottom:20px;">
            + Add Another Product
        </button>

        <div style="background:#f8fafc; padding:18px; border-radius:8px; margin-bottom:20px;">
            <h3 style="color:#172554; margin:0;">
                Estimated Total: ₱<span id="total">0.00</span>
            </h3>
            <p style="font-size:12px; color:#64748b; margin-bottom:0;">
                Final total will be calculated using the current product prices.
            </p>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit"
                style="background:#172554; color:white; padding:12px 20px; border:0; border-radius:6px; cursor:pointer;">
                Complete Sale
            </button>

            <a href="{{ route('sales.index') }}"
                style="background:#e2e8f0; color:#172554; padding:12px 20px; border-radius:6px; text-decoration:none;">
                Cancel
            </a>
        </div>

    </form>

</div>

<script>
let itemIndex = 1;

const saleItems = document.getElementById('sale-items');

function calculateTotal() {
    let total = 0;

    document.querySelectorAll('.sale-item').forEach(item => {
        const select = item.querySelector('.product-select');
        const quantity = item.querySelector('.quantity-input');

        const selectedOption = select.selectedOptions[0];

        if (!selectedOption || !select.value) {
            quantity.removeAttribute('max');
            quantity.setCustomValidity('');
            return;
        }

        const price = parseFloat(selectedOption.dataset.price || 0);
        const stock = parseInt(selectedOption.dataset.stock || 0);
        const qty = parseInt(quantity.value || 0);

        quantity.max = stock;

        if (qty > stock) {
            quantity.setCustomValidity(
                `Only ${stock} items available in stock.`
            );
        } else {
            quantity.setCustomValidity('');
        }

        if (qty > 0) {
            total += price * qty;
        }
    });

    document.getElementById('total').textContent = total.toFixed(2);
}
    document.getElementById('total').textContent = total.toFixed(2);
}
    document.getElementById('total').textContent = total.toFixed(2);
}

document.getElementById('add-item').addEventListener('click', function () {
    const newItem = document.createElement('div');

    newItem.className = 'sale-item';
    newItem.style.cssText = 'display:grid; grid-template-columns:2fr 1fr auto; gap:12px; margin-bottom:15px; align-items:end;';

    newItem.innerHTML = `
        <div>
            <label style="display:block; margin-bottom:7px; font-weight:bold;">Product</label>
            <select name="items[${itemIndex}][product_id]" class="product-select"
                required style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:6px;">
                <option value="">Select Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        data-price="{{ $product->price }}"
                        data-stock="{{ $product->quantity }}">
                        {{ $product->product_name }} — ₱{{ number_format($product->price, 2) }}
                        (Stock: {{ $product->quantity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label style="display:block; margin-bottom:7px; font-weight:bold;">Quantity</label>
            <input type="number" name="items[${itemIndex}][quantity]"
                class="quantity-input" min="1" value="1" required
                style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>

        <button type="button" class="remove-item"
            style="background:#dc2626; color:white; border:0; padding:11px 15px; border-radius:6px; cursor:pointer;">
            Remove
        </button>
    `;

    saleItems.appendChild(newItem);
    itemIndex++;
});

saleItems.addEventListener('input', calculateTotal);
saleItems.addEventListener('change', calculateTotal);

saleItems.addEventListener('click', function (event) {
    if (event.target.classList.contains('remove-item')) {
        if (document.querySelectorAll('.sale-item').length > 1) {
            event.target.closest('.sale-item').remove();
            calculateTotal();
        }
    }
});
</script>

@endsection
