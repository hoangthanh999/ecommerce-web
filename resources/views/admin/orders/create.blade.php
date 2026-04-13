@extends('layout.admin')

@section('content')
    <div class="container py-4" style="background: #f5f8fa;">

        <h1 class="mb-4">Thêm Đơn Hàng Mới</h1>

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.orders.store') }}" method="POST" id="order-form">
            @csrf

            <div class="row mb-3">
                {{-- Chọn hoặc tạo mới khách hàng --}}
                <div class="col-md-6">
                    <label for="customer_id" class="form-label">Khách hàng</label>
                    <div class="input-group">
                        <select name="customer_id" id="customer_id" class="form-select">
                            <option value="">-- Chọn khách hàng --</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c->customerid }}">{{ $c->fullname }} ({{ $c->email }})</option>
                            @endforeach
                            <option value="new">+ Tạo khách hàng mới</option>
                        </select>
                    </div>

                    {{-- Form inline cho khách hàng mới --}}
                    <div id="new-customer-inline" class="mt-3 p-3 border rounded" style="display: none; background: #fff;">
                        <h6>Tạo khách hàng mới</h6>
                        <div class="mb-2">
                            <input type="text" name="new_fullname" id="new_fullname" class="form-control"
                                placeholder="Họ tên">
                        </div>
                        <div class="mb-2">
                            <input type="email" name="new_email" id="new_email" class="form-control" placeholder="Email">
                        </div>
                        <div class="mb-2">
                            <input type="text" name="new_phone" id="new_phone" class="form-control"
                                placeholder="Số điện thoại">
                        </div>
                        <div class="mb-2">
                            <input type="text" name="new_address" id="new_address" class="form-control"
                                placeholder="Địa chỉ">
                        </div>
                    </div>
                </div>

                {{-- Ngày đơn hàng --}}
                <div class="col-md-6">
                    <label for="order_date" class="form-label">Ngày đặt</label>
                    <input type="date" name="order_date" id="order_date" class="form-control"
                        value="{{ date('Y-m-d') }}">
                </div>
            </div>

            <div class="row mb-3">
                {{-- Phương thức thanh toán --}}
                <div class="col-md-6">
                    <label for="payment_method" class="form-label">Phương thức thanh toán</label>
                    <select name="payment_method" id="payment_method" class="form-select">
                        <option value="cash">Tiền mặt</option>
                        <option value="bank">Chuyển khoản</option>
                        <option value="online">Online</option>
                    </select>
                </div>
                {{-- Địa chỉ giao hàng --}}
                <div class="col-md-6">
                    <label for="shipping_address" class="form-label">Địa chỉ giao hàng</label>
                    <input type="text" name="shipping_address" id="shipping_address" class="form-control"
                        placeholder="Nhập địa chỉ">
                </div>
            </div>

            {{-- Danh sách sản phẩm + số lượng --}}
            <div class="mb-3">
                <h5>Sản phẩm</h5>
                <table class="table table-bordered" id="items-table">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th style="width: 100px;">SL</th>
                            <th style="width: 120px;">Đơn giá</th>
                            <th style="width: 120px;">Thành tiền</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                            <td>
                                <input type="text" id="order-total" class="form-control-plaintext fw-bold" readonly
                                    value="0">
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                <button type="button" class="btn btn-sm btn-success" id="btn-add-row">
                    + Thêm dòng
                </button>
            </div>

            <button type="submit" class="btn btn-primary">Lưu đơn hàng</button>
        </form>
    </div>

    {{-- Modal tạo khách hàng nhanh --}}
    <div class="modal fade" id="modal-customer" tabindex="-1">
        <div class="modal-dialog">
            <form id="form-new-customer">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tạo khách hàng mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Họ tên</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Địa chỉ</label>
                            <input type="text" name="address" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button class="btn btn-primary" id="save-customer">Lưu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Chỗ này trong same DOMContentLoaded
        const customerSelect = document.getElementById('customer_id');
        const newForm = document.getElementById('new-customer-inline');

        customerSelect.addEventListener('change', () => {
            if (customerSelect.value === 'new') {
                newForm.style.display = 'block';
                // nếu bạn muốn tự động clear các trường cũ:
                newForm.querySelectorAll('input').forEach(i => i.value = '');
            } else {
                newForm.style.display = 'none';
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const products = @json($products);
            let rowIdx = 0;

            // Thêm dòng sản phẩm
            document.getElementById('btn-add-row').onclick = () => {
                const tbody = document.querySelector('#items-table tbody');
                const tr = document.createElement('tr');
                tr.innerHTML = `
        <td>
          <select name="products[${rowIdx}][id]" class="form-select product-select">
            <option value="">-- Chọn --</option>
            ${products.map(p => `<option value="${p.id}" data-price="${p.price}">${p.proname}</option>`).join('')}
          </select>
        </td>
        <td><input type="number" name="products[${rowIdx}][qty]" class="form-control qty-input" min="1" value="1"></td>
        <td><input type="text" class="form-control-plaintext price-display" readonly></td>
        <td><input type="text" class="form-control-plaintext total-display" readonly></td>
        <td><button type="button" class="btn btn-sm btn-danger btn-remove">&times;</button></td>
      `;
                tbody.appendChild(tr);
                attachRowEvents(tr);
                rowIdx++;
            };

            // Gắn sự kiện cho 1 dòng mới
            function attachRowEvents(tr) {
                const sel = tr.querySelector('.product-select');
                const qty = tr.querySelector('.qty-input');
                const priceD = tr.querySelector('.price-display');
                const totalD = tr.querySelector('.total-display');
                const removeBtn = tr.querySelector('.btn-remove');

                function recalc() {
                    const price = parseFloat(sel.selectedOptions[0]?.dataset.price || 0);
                    const q = parseInt(qty.value) || 0;
                    priceD.value = price.toLocaleString();
                    totalD.value = (price * q).toLocaleString();
                    updateOrderTotal();
                }
                sel.addEventListener('change', recalc);
                qty.addEventListener('input', recalc);
                removeBtn.addEventListener('click', () => {
                    tr.remove();
                    updateOrderTotal();
                });
            }

            // Cập nhật tổng đơn hàng
            function updateOrderTotal() {
                let sum = 0;
                document.querySelectorAll('.total-display').forEach(input => {
                    sum += parseFloat(input.value.replace(/,/g, '')) || 0;
                });
                document.getElementById('order-total').value = sum.toLocaleString();
            }

            // Tạo khách hàng mới via AJAX
            document.getElementById('btn-add-customer').addEventListener('click', () => {
                new bootstrap.Modal(document.getElementById('modal-customer')).show();
            });
            document.getElementById('save-customer').addEventListener('click', e => {
                e.preventDefault();
                const form = document.getElementById('form-new-customer');
                fetch("{{ route('admin.customers.store') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(Object.fromEntries(new FormData(form)))
                    })
                    .then(r => r.json())
                    .then(data => {
                        // Thêm option mới, chọn luôn
                        const sel = document.getElementById('customer_id');
                        const opt = new Option(data.fullname + ' (' + data.email + ')', data.customerid,
                            true, true);
                        sel.add(opt);
                        bootstrap.Modal.getInstance(document.getElementById('modal-customer')).hide();
                    })
                    .catch(console.error);
            });
        });
    </script>
@endpush
