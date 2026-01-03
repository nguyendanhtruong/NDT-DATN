<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(10);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|max:150',
            'code'  => 'nullable|max:20|unique:suppliers,code',
            'phone' => 'nullable|max:20',
            'email' => 'nullable|email',
        ]);

        Supplier::create($request->all());

        return redirect()->route('admin.suppliers.index')
            ->with('success','Thêm nhà cung cấp thành công');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'  => 'required|max:150',
            'code'  => 'nullable|max:20|unique:suppliers,code,'.$supplier->id,
        ]);

        $supplier->update($request->all());

        return back()->with('success','Cập nhật thành công');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success','Đã xóa nhà cung cấp');
    }
}
