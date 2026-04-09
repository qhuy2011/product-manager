@extends('layout.master')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Danh sách sản phẩm</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Thêm</a>
</div>

<!-- Search + Sort -->
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="keyword" class="form-control" placeholder="Tìm sản phẩm...">
    </div>

    <div class="col-md-3">
        <select name="sort" class="form-select">
            <option value="">Sắp xếp</option>
            <option value="asc">Giá tăng</option>
            <option value="desc">Giá giảm</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-success w-100">Tìm</button>
    </div>
</form>

<!-- Table -->
<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Ảnh</th>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Hành động</th>
                </tr>
            </thead>

            <tbody>
            @foreach($products as $p)
                <tr>
                    <td>
                        <img src="{{ asset('storage/'.$p->image) }}" width="80" class="rounded">
                    </td>
                    <td>{{ $p->name }}</td>
                    <td class="text-danger fw-bold">{{ number_format($p->price) }} đ</td>
                    <td>{{ $p->category->name }}</td>

                    <td>
                        <a href="{{ route('products.edit',$p->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                        <form action="{{ route('products.destroy',$p->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Xóa không?')" class="btn btn-danger btn-sm">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $products->links() }}
        </div>

    </div>
</div>

@endsection
