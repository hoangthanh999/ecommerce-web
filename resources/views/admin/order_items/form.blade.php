<div class="mb-3">
    <label for="order_id">Đơn hàng</label>
    <select name="order_id" id="order_id" class="form-control">
        @foreach ($orders as $order)
            <option value="{{ $order->id }}"
                {{ old('order_id', $order_item->order_id ?? '') == $order->id ? 'selected' : '' }}>
                Đơn hàng #{{ $order->id }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="product_id">Sản phẩm</label>
    <select name="product_id" id="product_id" class="form-control">
        @foreach ($products as $product)
            <option value="{{ $product->id }}"
                {{ old('product_id', $order_item->product_id ?? '') == $product->id ? 'selected' : '' }}>
                {{ $product->proname }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="quantity">Số lượng</label>
    <input type="number" id="quantity" name="quantity" class="form-control"
        value="{{ old('quantity', $order_item->quantity ?? 1) }}">
</div>

<div class="mb-3">
    <label for="price">Giá</label>
    <input type="number" id="price" name="price" class="form-control"
        value="{{ old('price', $order_item->price ?? 0) }}">
</div>

<button type="submit" class="btn btn-success">Lưu</button>
