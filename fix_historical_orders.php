<?php

use App\Models\Order;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$orders = Order::where('discount_amount', '>', 0)->get();

echo "Correcting Historical Order Data...\n";
DB::beginTransaction();

try {
    foreach ($orders as $order) {
        $oldDisc = (float) $order->discount_amount;
        
        // Target Final Price was 7777 (stored in discount_amount)
        // Original Amount was 20900
        // Correct Discount Value = 20900 - 7777 = 13123
        $newDisc = (float) $order->amount - $oldDisc;
        
        if ($newDisc > 0) {
            $order->discount_amount = $newDisc;
            $order->save();
            echo "Fixed Order ID: {$order->id} | New Discount: {$newDisc} | New Final: " . $order->getFinalAmount() . "\n";
        }
    }
    DB::commit();
    echo "SUCCESS: All orders corrected.\n";
} catch (\Exception $e) {
    DB::rollBack();
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
