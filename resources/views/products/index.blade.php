@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Danh sách sản phẩm</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Thêm sản phẩm mới</a>
    </div>

    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('products.index') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" 
                               placeholder="Tìm sản phẩm theo tên..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-primary">Tìm kiếm</button>
                    </form>
                </div>

                <div class="col-md-6 text-end">
                    <span class="me-2">Sắp xếp giá:</span>
                    <div class="btn-group" role="group">
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" 
                           class="btn btn-sm btn-outline-secondary {{ request('sort') == 'price_asc' ? 'active' : '' }}">
                            Thấp đến Cao
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" 
                           class="btn btn-sm btn-outline-secondary {{ request('sort') == 'price_desc' ? 'active' : '' }}">
                            Cao đến Thấp
                        </a>
                        @if(request('sort') || request('search'))
                            <a href="{{ route('products.index') }}" class="btn btn-sm btn-danger">Xóa lọc</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Tên</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Danh mục</th> 
                <th>Ảnh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td><strong>{{ $product->name }}</strong></td>
                <td class="text-danger fw-bold">{{ number_format($product->price) }} VNĐ</td>
                <td>{{ $product->quantity }}</td>
                <td><span class="badge bg-info text-dark">{{ $product->category->name }}</span></td> 
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" width="60" class="img-thumbnail">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Không tìm thấy sản phẩm nào!</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $products->appends(request()->query())->links() }}
    </div>
@endsection