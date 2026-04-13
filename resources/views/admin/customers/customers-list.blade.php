  <div class="card shadow-sm rounded-2">
      <div class="card-body">
          <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                  <thead class="table-dark">
                      <tr>
                          <th>ID</th>
                          <th>Họ tên</th>
                          <th>SĐT</th>
                          <th>Email</th>
                          <th>Địa chỉ</th>
                          <th style="width: 160px;">Hành động</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse ($customers as $customer)
                          <tr>
                              <td>{{ $customer->customerid }}</td>
                              <td>{{ $customer->fullname }}</td>
                              <td>{{ $customer->phone }}</td>
                              <td>{{ $customer->email }}</td>
                              <td>{{ $customer->address }}</td>
                              <td>
                                  <a href="{{ route('admin.customers.edit', $customer->customerid) }}"
                                      class="btn btn-sm btn-warning">
                                      Sửa
                                  </a>
                                  <form action="{{ route('admin.customers.destroy', $customer->customerid) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="btn btn-sm btn-danger">
                                          Xóa
                                      </button>
                                  </form>
                              </td>
                          </tr>
                      @empty
                          <tr>
                              <td colspan="6" class="text-center">Không có khách hàng nào.</td>
                          </tr>
                      @endforelse
                  </tbody>
              </table>
          </div>
          {{-- Pagination & per-page --}}
          <div class="d-flex justify-content-between align-items-center mt-3">
              <select class="form-control pag-perpage" style="width: 80px;">
                  @foreach ([5, 10, 15, 100] as $n)
                      <option value="{{ $n }}"
                          data-url="{{ route('admin.customers.index') }}?perpage={{ $n }}"
                          {{ $perpage == $n ? 'selected' : '' }}>
                          {{ $n }}
                      </option>
                  @endforeach
              </select>
              {{ $customers->appends(['perpage' => $perpage])->links('pagination::bootstrap-4') }}
          </div>
      </div>
  </div>
