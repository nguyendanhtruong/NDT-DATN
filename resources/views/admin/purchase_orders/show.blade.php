@extends('admin.layouts.admin')
@section('title','Chi tiết phiếu nhập')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow">

    <h1 class="text-2xl font-bold mb-6">
        📦 Phiếu nhập kho
        <span class="text-pink-600">{{ $purchaseOrder->purchase_code }}</span>
    </h1>

    {{-- ================= THÔNG TIN CHUNG ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 text-sm">
        <p>
            <b>Nhà cung cấp:</b><br>
            {{ $purchaseOrder->supplier?->name ?? '—' }}
        </p>

        <p>
            <b>Ngày nhập:</b><br>
            {{ \Carbon\Carbon::parse($purchaseOrder->import_date)->format('d/m/Y') }}
        </p>

        <p>
            <b>Người tạo:</b><br>
            {{ $purchaseOrder->creator?->name ?? '—' }}
        </p>

        <p>
            <b>Trạng thái:</b><br>
            <span class="px-3 py-1 rounded-full text-xs font-bold
                @if($purchaseOrder->status === 'draft')
                    bg-gray-200 text-gray-700
                @elseif($purchaseOrder->status === 'imported')
                    bg-green-100 text-green-700
                @else
                    bg-red-100 text-red-700
                @endif
            ">
                {{ strtoupper($purchaseOrder->status) }}
            </span>
        </p>
    </div>

    {{-- ================= BẢNG SẢN PHẨM ================= --}}
    <div class="overflow-x-auto">
        <table class="w-full border rounded-xl overflow-hidden text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Sản phẩm</th>
                    <th class="p-3 text-center">Số lượng</th>
                    <th class="p-3 text-right">Giá nhập</th>
                    <th class="p-3 text-right">Thành tiền</th>
                    <th class="p-3 text-center">Số lô</th>
                    <th class="p-3 text-center">Hạn sử dụng</th>
                </tr>
            </thead>

            <tbody>
            @foreach($purchaseOrder->details as $d)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 font-semibold">
                        {{ $d->product?->name ?? '—' }}
                    </td>

                    <td class="p-3 text-center">
                        {{ $d->quantity }}
                    </td>

                    <td class="p-3 text-right">
                        {{ number_format($d->unit_price) }} ₫
                    </td>

                    <td class="p-3 text-right font-semibold text-blue-600">
                        {{ number_format($d->subtotal) }} ₫
                    </td>

                    <td class="p-3 text-center">
                        {{ $d->batch_number ?? '—' }}
                    </td>

                    <td class="p-3 text-center">
                        @if($d->expiry_date)
                            <span class="
                                @if($d->is_expired)
                                    text-red-600 font-bold
                                @elseif($d->days_to_expire <= 30)
                                    text-yellow-600 font-semibold
                                @else
                                    text-green-600
                                @endif
                            ">
                                {{ $d->expiry_date->format('d/m/Y') }}
                                <br>
                                <small class="italic">
                                    ({{ $d->expiry_label }})
                                </small>
                            </span>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>

            {{-- ================= TỔNG TIỀN ================= --}}
            <tfoot class="bg-gray-100 font-bold">
                <tr>
                    <td colspan="3" class="p-3 text-right">
                        TỔNG TIỀN
                    </td>
                    <td class="p-3 text-right text-pink-600">
                        {{ number_format($purchaseOrder->total_amount) }} ₫
                    </td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- ================= ACTION ================= --}}
    <div class="mt-6 flex gap-3">
        @if($purchaseOrder->status === 'draft')
            <a href="{{ route('admin.purchase-orders.edit',$purchaseOrder) }}"
               class="bg-yellow-500 hover:bg-yellow-600
                      text-white px-5 py-2 rounded-lg font-semibold">
                ✏️ Sửa phiếu
            </a>
        @endif

        <a href="{{ route('admin.purchase-orders.index') }}"
           class="px-5 py-2 rounded-lg border hover:bg-gray-100">
            ⬅ Quay lại
        </a>
    </div>

</div>

@endsection
