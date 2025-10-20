@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Danh sách sản phẩm</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Tên sản phẩm</th>
                        <th scope="col">Giá</th>
                        <th scope="col">Danh mục</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ number_format($p->price, 0, ',', '.') }} đ</td>
                            <td>{{ $p->category->name ?? 'Không có' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Chưa có sản phẩm nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Hiển thị phân trang --}}
            <div>
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
