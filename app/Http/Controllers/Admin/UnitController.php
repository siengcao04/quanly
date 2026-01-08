<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UnitController extends Controller
{
    /**
     * Hiển thị danh sách đơn vị tính
     */
    public function index()
    {
        $units = Unit::withCount('products')->paginate(10);
        return view('admin.units.index', compact('units'));
    }

    /**
     * Hiển thị form tạo đơn vị tính
     */
    public function create()
    {
        return view('admin.units.create');
    }

    /**
     * Lưu đơn vị tính mới
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:units,name',
            'symbol' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Vui lòng nhập tên đơn vị tính.',
            'name.unique' => 'Tên đơn vị tính đã tồn tại.',
            'name.max' => 'Tên đơn vị tính không được vượt quá 255 ký tự.',
            'symbol.max' => 'Ký hiệu không được vượt quá 50 ký tự.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Unit::create($request->only(['name', 'symbol']));

        return redirect()->route('admin.units.index')
            ->with('success', 'Thêm đơn vị tính thành công!');
    }

    /**
     * Hiển thị form sửa đơn vị tính
     */
    public function edit(Unit $unit)
    {
        return view('admin.units.edit', compact('unit'));
    }

    /**
     * Cập nhật đơn vị tính
     */
    public function update(Request $request, Unit $unit)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:units,name,' . $unit->id,
            'symbol' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Vui lòng nhập tên đơn vị tính.',
            'name.unique' => 'Tên đơn vị tính đã tồn tại.',
            'name.max' => 'Tên đơn vị tính không được vượt quá 255 ký tự.',
            'symbol.max' => 'Ký hiệu không được vượt quá 50 ký tự.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $unit->update($request->only(['name', 'symbol']));

        return redirect()->route('admin.units.index')
            ->with('success', 'Cập nhật đơn vị tính thành công!');
    }

    /**
     * Xóa đơn vị tính
     */
    public function destroy(Unit $unit)
    {
        // Kiểm tra xem đơn vị tính có sản phẩm không
        if ($unit->products()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Không thể xóa đơn vị tính vì còn sản phẩm sử dụng đơn vị này!');
        }

        $unit->delete();

        return redirect()->route('admin.units.index')
            ->with('success', 'Xóa đơn vị tính thành công!');
    }
}
