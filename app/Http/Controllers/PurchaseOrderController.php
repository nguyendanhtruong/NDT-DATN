<?php
use App\Models\StockHistory;
use App\Models\Product;

$product = Product::find($request->product_id);

$before = $product->stock;
$product->stock += $request->quantity;
$product->save();

StockHistory::create([
    'product_id'      => $product->id,
    'reference_type'  => 'import',
    'reference_id'    => $purchaseOrder->id,
    'quantity_change' => $request->quantity,
    'quantity_after'  => $product->stock,
    'batch_number'    => $request->batch_number,
    'expiry_date'     => $request->expiry_date,
    'note'            => 'Nhập kho - PN ' . $purchaseOrder->purchase_code,
]);
