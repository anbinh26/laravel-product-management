<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // 1. Hiển thị danh sách & TÌM KIẾM (Yêu cầu 2.1b, 3.1, 3.4)
    public function index(Request $request)
{
    // Lấy tham số từ URL
    $keyword = $request->input('search');
    $sort = $request->input('sort');

    // Khởi tạo query với with('category') để tối ưu (Yêu cầu 3.4)
    $query = Product::with('category');

    // Xử lý Tìm kiếm (Yêu cầu 3.1)
    if ($keyword) {
        $query->where('name', 'LIKE', "%{$keyword}%");
    }

    // Xử lý Sắp xếp theo giá (Yêu cầu 3.2)
    if ($sort == 'price_asc') {
        $query->orderBy('price', 'asc'); // Giá thấp đến cao
    } elseif ($sort == 'price_desc') {
        $query->orderBy('price', 'desc'); // Giá cao đến thấp
    } else {
        $query->latest(); // Mặc định hiện sản phẩm mới nhất
    }

    // Phân trang và giữ lại các tham số tìm kiếm/sắp xếp trên thanh địa chỉ
    $products = $query->paginate(5)->withQueryString();

    return view('products.index', compact('products'));
}

    // 2. Hiển thị form thêm mới
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // 3. Lưu dữ liệu thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ], [
            'name.required' => 'Vui lòng nhập tên sản phẩm',
            'price.numeric' => 'Giá phải là con số',
            'image.image' => 'File tải lên phải là hình ảnh',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }
    
    // 4. Hiển thị form sửa
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // 5. Xử lý cập nhật dữ liệu
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // 6. Xử lý xóa sản phẩm
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Xóa sản phẩm thành công!');
    }
}