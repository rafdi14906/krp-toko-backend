<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Laravel\Octane\Facades\Octane;

class DummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedMasterItem();
        $this->seedItemMaterials();
        $this->seedMasterItemOverhead();
        $this->seedMasterSupplier();
        $this->seedPurchaseOrder();
        $this->seedWorkOrderSemiFG();
        $this->seedWorkOrderFG();
    }

    private function seedMasterItem(): void
    {
        // DB::table('items')->truncate();
        DB::table('items')->insert([
            ['sku' => 'pc1000cp', 'name' => 'paper core 1000mm cahaya purba', 'alias' => 'paper core 1000mm', 'unit' => 'roll', 'type' => 'raw_material', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY'],
            ['sku' => 'pc200cp', 'name' => 'paper core 200mm cahaya purba', 'alias' => 'paper core 200mm', 'unit' => 'roll', 'type' => 'semi_finished', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY'],
            ['sku' => 'pc1000sj', 'name' => 'paper core 1000mm sumber jaya', 'alias' => 'paper core 1000mm', 'unit' => 'roll', 'type' => 'raw_material', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY'],
            ['sku' => 'pc200sj', 'name' => 'paper core 200mm sumber jaya', 'alias' => 'paper core 200mm', 'unit' => 'roll', 'type' => 'semi_finished', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY'],
            ['sku' => 'ksj', 'name' => 'kardus sumber jaya', 'alias' => 'kardus', 'unit' => 'pcs', 'type' => 'raw_material', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY'],
            ['sku' => 'j3x7sj', 'name' => 'jumbo 3m x 7mic sumber jaya', 'alias' => 'jumbo 3m x 7mic', 'unit' => 'roll', 'type' => 'raw_material', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY'],
            ['sku' => 'j3x12sj', 'name' => 'jumbo 3m x 12mic sumber jaya', 'alias' => 'jumbo 3m x 12mic', 'unit' => 'roll', 'type' => 'raw_material', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY'],
            ['sku' => 'pw60x7', 'name' => 'plastic wrap 60cm x 7mic', 'alias' => 'plastic wrap 60cm x 7mic', 'unit' => 'roll', 'type' => 'finished_good', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY'],
        ]);
    }

    private function seedItemMaterials(): void
    {
        // semi fg (paper core potong)
        // paper core panjang
        DB::table('item_materials')->insert([
            'item_id' => 2,
            'material_id' => 1,
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);

        // fg (plastic wrap)
        // paper core potong
        DB::table('item_materials')->insert([
            'item_id' => 8,
            'material_id' => 2,
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);
        // jumbo
        DB::table('item_materials')->insert([
            'item_id' => 8,
            'material_id' => 6,
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);
        // kardus
        DB::table('item_materials')->insert([
            'item_id' => 8,
            'material_id' => 5,
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);
    }

    private function seedMasterItemOverhead(): void
    {
        $items = DB::table('items')->whereIn('type', ['semi_finished', 'finished_good'])->get();
        foreach ($items as $item) {
            DB::table('item_overheads')->insert([
                'item_id' => $item->id,
                'cost' => random_int(1000, 20000),
                'created_by' => 'DUMMY',
                'updated_by' => 'DUMMY',
            ]);
        }
    }

    private function seedMasterSupplier(): void
    {
        // DB::table('contacts')->truncate();
        DB::table('contacts')->insert([
            ['name' => fake('id_ID')->name, 'type' => 'supplier', 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY',],
            ['name' => fake('id_ID')->name, 'type' => 'supplier', 'created_by' => 'DUMMY', 'updated_by' => 'DUMMY',],
        ]);
    }

    private function seedPurchaseOrder(): void
    {
        // DB::table('purchase_order_items')->truncate();
        // DB::table('purchase_orders')->truncate();
        $date1 = Carbon::parse('2025-06-01');
        $date2 = Carbon::parse('2025-06-02');
        $date3 = Carbon::parse('2025-06-03');
        $poItems1 = collect([
            ['item_id' => 1, 'quantity' => 80, 'price' => 10000, 'cost_per_unit' => 10000, 'total' => 10000 * 80],
            ['item_id' => 5, 'quantity' => 80, 'price' => 2000, 'cost_per_unit' => 2000, 'total' => 2000 * 80],
        ]);
        $po1ID = DB::table('purchase_orders')->insertGetId([
            'order_number' => "PO/{$date1->year}/{$date1->month}/0001",
            'order_date' => $date1->format('Y-m-d'),
            'supplier_id' => 1,
            'status' => 'received',
            'total' => $poItems1->sum('total'),
            'grand_total' => $poItems1->sum('total'),
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);
        $poItems1->each(function ($item) use ($po1ID) {
            $item['purchase_order_id'] = $po1ID;
            DB::table('purchase_order_items')->insert($item);
        });

        $ro1ID = DB::table('receive_orders')->insertGetId([
            'purchase_order_id' => $po1ID,
            'order_number' => "RO/{$date2->year}/{$date2->month}/0001",
            'order_date' => $date2->format('Y-m-d'),
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);
        $poItems1 = DB::table('purchase_order_items')->where('purchase_order_id', $po1ID)->get();
        $number = 1;
        foreach ($poItems1 as $poItem) {
            $roItemId = DB::table('receive_order_items')->insertGetId([
                'receive_order_id' => $ro1ID,
                'purchase_order_item_id' => $poItem->id,
                'quantity' => $poItem->quantity,
            ]);

            // quantity seharusnya dari receive_order_items
            $itemBatchId = DB::table('item_batches')->insertGetId([
                'item_id' => $poItem->item_id,
                'batch_number' => "00-{$date2->year}{$date2->month}{$date2->day}-000{$number}",
                'batch_date' => $date2->format('Y-m-d'),
                'quantity' => $poItem->quantity,
                'cost_per_unit' => $poItem->cost_per_unit,
                'source_type' => 'receive_order_items',
                'source_id' => $roItemId,
            ]);

            // quantity seharusnya dari receive_order_items
            DB::table('inventory_transactions')->insert([
                'item_batch_id' => $itemBatchId,
                'transaction_date' => $date2->format('Y-m-d'),
                'type' => 'IN',
                'quantity' => $poItem->quantity,
                'ref_type' => 'receive_order_items',
                'ref_id' => $roItemId,
            ]);

            // quantity seharusnya dari receive_order_items
            $item = DB::table('items')->where('id', $poItem->item_id)->first();
            DB::table('items')->where('id', $poItem->item_id)->update(['current_stock' => $item->current_stock + $poItem->quantity]);
            $number++;
        }

        $poItems2 = collect([
            ['item_id' => 1, 'quantity' => 80, 'price' => 10000, 'cost_per_unit' => 10000, 'total' => 10000 * 80],
            ['item_id' => 5, 'quantity' => 80, 'price' => 2000, 'cost_per_unit' => 2000, 'total' => 2000 * 80],
            ['item_id' => 6, 'quantity' => 80, 'price' => 15000, 'cost_per_unit' => 15000, 'total' => 15000 * 80],
        ]);
        $po2ID = DB::table('purchase_orders')->insertGetId([
            'order_number' => "PO/{$date2->year}/{$date2->month}/0002",
            'order_date' => $date2->format('Y-m-d'),
            'supplier_id' => 1,
            'status' => 'received',
            'total' => $poItems2->sum('total'),
            'grand_total' => $poItems2->sum('total'),
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);
        $poItems2->each(function ($item) use ($po2ID) {
            $item['purchase_order_id'] = $po2ID;
            DB::table('purchase_order_items')->insert($item);
        });

        $ro2ID = DB::table('receive_orders')->insertGetId([
            'purchase_order_id' => $po2ID,
            'order_number' => "RO/{$date3->year}/{$date3->month}/0002",
            'order_date' => $date3->format('Y-m-d'),
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);
        $poItems2 = DB::table('purchase_order_items')->where('purchase_order_id', $po2ID)->get();
        $number = 3;
        foreach ($poItems2 as $poItem) {
            DB::table('receive_order_items')->insert([
                'receive_order_id' => $ro2ID,
                'purchase_order_item_id' => $poItem->id,
                'quantity' => $poItem->quantity,
            ]);

            // quantity seharusnya dari receive_order_items
            $itemBatchId = DB::table('item_batches')->insertGetId([
                'item_id' => $poItem->item_id,
                'batch_number' => "00-{$date3->year}{$date3->month}{$date3->day}-000{$number}",
                'batch_date' => $date3->format('Y-m-d'),
                'quantity' => $poItem->quantity,
                'cost_per_unit' => $poItem->cost_per_unit,
                'source_type' => 'receive_order_items',
                'source_id' => $roItemId,
            ]);

            // quantity seharusnya dari receive_order_items
            DB::table('inventory_transactions')->insert([
                'item_batch_id' => $itemBatchId,
                'transaction_date' => $date3->format('Y-m-d'),
                'type' => 'IN',
                'quantity' => $poItem->quantity,
                'ref_type' => 'receive_order_items',
                'ref_id' => $roItemId,
            ]);

            // quantity seharusnya dari receive_order_items
            $item = DB::table('items')->where('id', $poItem->item_id)->first();
            DB::table('items')->where('id', $poItem->item_id)->update(['current_stock' => $item->current_stock + $poItem->quantity]);
            $number++;
        }
    }

    private function seedWorkOrderSemiFG(): void
    {
        $date4 = Carbon::parse('2025-06-04');
        $wo1ID = DB::table('work_orders')->insertGetId([
            'order_number' => "WO/{$date4->year}/{$date4->month}/0001",
            'order_date' => $date4->format('Y-m-d'),
            'supervisor_id' => 3,
            'operator_id' => 4,
            'priority' => 'medium',
            'status' => 'completed',
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);

        $wo1ItemId = DB::table('work_order_items')->insertGetId([
            'work_order_id' => $wo1ID,
            'item_id' => 2,
            'target' => 4,
        ]);

        // start paper core panjang
        $materialUsagesId = DB::table('material_usages')->insertGetId([
            'work_order_item_id' => $wo1ItemId,
            'item_batch_id' => 1,
            'quantity' => 80,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => 1,
            'transaction_date' => $date4->format('Y-m-d'),
            'type' => 'OUT',
            'quantity' => 80,
            'ref_type' => 'material_usages',
            'ref_id' => $materialUsagesId,
        ]);

        $item = DB::table('items')->where('id', 1)->first();
        DB::table('items')->where('id', 1)->update(['current_stock' => $item->current_stock - 80]);
        // end paper core panjang

        $itemBatchId = DB::table('item_batches')->insertGetId([
            'item_id' => 2,
            'batch_number' => "01-{$date4->year}{$date4->month}{$date4->day}-0006",
            'batch_date' => $date4->format('Y-m-d'),
            'quantity' => 4,
            'cost_per_unit' => 10000,
            'source_type' => 'work_order_items',
            'source_id' => $wo1ItemId,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => $itemBatchId,
            'transaction_date' => $date4->format('Y-m-d'),
            'type' => 'IN',
            'quantity' => 4,
            'ref_type' => 'work_order_items',
            'ref_id' => $wo1ItemId,
        ]);

        $item = DB::table('items')->where('id', 2)->first();
        DB::table('items')->where('id', 2)->update(['current_stock' => $item->current_stock + 4]);
    }

    private function seedWorkOrderFG(): void
    {
        $date5 = Carbon::parse('2025-06-05');
        $wo1ID = DB::table('work_orders')->insertGetId([
            'order_number' => "WO/{$date5->year}/{$date5->month}/0002",
            'order_date' => $date5->format('Y-m-d'),
            'supervisor_id' => 3,
            'operator_id' => 4,
            'priority' => 'medium',
            'status' => 'pending',
            'created_by' => 'DUMMY',
            'updated_by' => 'DUMMY',
        ]);

        $wo1ItemId = DB::table('work_order_items')->insertGetId([
            'work_order_id' => $wo1ID,
            'item_id' => 8,
            'target' => 1,
        ]);

        // start paper core
        $materialUsagesId = DB::table('material_usages')->insertGetId([
            'work_order_item_id' => $wo1ItemId,
            'item_batch_id' => 6,
            'quantity' => 1,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => 6,
            'transaction_date' => $date5->format('Y-m-d'),
            'type' => 'OUT',
            'quantity' => 1,
            'ref_type' => 'material_usages',
            'ref_id' => $materialUsagesId,
        ]);

        $item = DB::table('items')->where('id', 2)->first();
        DB::table('items')->where('id', 2)->update(['current_stock' => $item->current_stock - 1]);
        // end paper core

        // start jumbo
        $materialUsagesId = DB::table('material_usages')->insertGetId([
            'work_order_item_id' => $wo1ItemId,
            'item_batch_id' => 5,
            'quantity' => 0.5,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => 5,
            'transaction_date' => $date5->format('Y-m-d'),
            'type' => 'OUT',
            'quantity' => 0.5,
            'ref_type' => 'material_usages',
            'ref_id' => $materialUsagesId,
        ]);

        $item = DB::table('items')->where('id', 6)->first();
        DB::table('items')->where('id', 6)->update(['current_stock' => $item->current_stock - 0.5]);
        // end jumbo

        // start kardus
        $materialUsagesId = DB::table('material_usages')->insertGetId([
            'work_order_item_id' => $wo1ItemId,
            'item_batch_id' => 2,
            'quantity' => 1,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => 2,
            'transaction_date' => $date5->format('Y-m-d'),
            'type' => 'OUT',
            'quantity' => 1,
            'ref_type' => 'material_usages',
            'ref_id' => $materialUsagesId,
        ]);

        $item = DB::table('items')->where('id', 5)->first();
        DB::table('items')->where('id', 5)->update(['current_stock' => $item->current_stock - 1]);
        // end kardus

        $itemBatchId = DB::table('item_batches')->insertGetId([
            'item_id' => 8,
            'batch_number' => "02-{$date5->year}{$date5->month}{$date5->day}-0007",
            'batch_date' => $date5->format('Y-m-d'),
            'quantity' => 1,
            'cost_per_unit' => 10000,
            'source_type' => 'work_order_items',
            'source_id' => $wo1ItemId,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => $itemBatchId,
            'transaction_date' => $date5->format('Y-m-d'),
            'type' => 'IN',
            'quantity' => 1,
            'ref_type' => 'work_order_items',
            'ref_id' => $wo1ItemId,
        ]);

        $item = DB::table('items')->where('id', 8)->first();
        DB::table('items')->where('id', 8)->update(['current_stock' => $item->current_stock + 1]);

        $wo1ItemId2 = DB::table('work_order_items')->insertGetId([
            'work_order_id' => $wo1ID,
            'item_id' => 8,
            'target' => 1,
        ]);

        // start paper core
        $materialUsagesId = DB::table('material_usages')->insertGetId([
            'work_order_item_id' => $wo1ItemId2,
            'item_batch_id' => 6,
            'quantity' => 1,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => 6,
            'transaction_date' => $date5->format('Y-m-d'),
            'type' => 'OUT',
            'quantity' => 1,
            'ref_type' => 'material_usages',
            'ref_id' => $materialUsagesId,
        ]);

        $item = DB::table('items')->where('id', 2)->first();
        DB::table('items')->where('id', 2)->update(['current_stock' => $item->current_stock - 1]);
        // end paper core

        // start jumbo
        $materialUsagesId = DB::table('material_usages')->insertGetId([
            'work_order_item_id' => $wo1ItemId2,
            'item_batch_id' => 5,
            'quantity' => 0.5,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => 5,
            'transaction_date' => $date5->format('Y-m-d'),
            'type' => 'OUT',
            'quantity' => 0.5,
            'ref_type' => 'material_usages',
            'ref_id' => $materialUsagesId,
        ]);

        $item = DB::table('items')->where('id', 6)->first();
        DB::table('items')->where('id', 6)->update(['current_stock' => $item->current_stock - 0.5]);
        // end jumbo

        // start kardus
        $materialUsagesId = DB::table('material_usages')->insertGetId([
            'work_order_item_id' => $wo1ItemId2,
            'item_batch_id' => 2,
            'quantity' => 1,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => 2,
            'transaction_date' => $date5->format('Y-m-d'),
            'type' => 'OUT',
            'quantity' => 1,
            'ref_type' => 'material_usages',
            'ref_id' => $materialUsagesId,
        ]);

        $item = DB::table('items')->where('id', 5)->first();
        DB::table('items')->where('id', 5)->update(['current_stock' => $item->current_stock - 1]);
        // end kardus

        $itemBatchId = DB::table('item_batches')->insertGetId([
            'item_id' => 8,
            'batch_number' => "02-{$date5->year}{$date5->month}{$date5->day}-0008",
            'batch_date' => $date5->format('Y-m-d'),
            'quantity' => 1,
            'cost_per_unit' => 10000,
            'source_type' => 'work_order_items',
            'source_id' => $wo1ItemId,
        ]);

        DB::table('inventory_transactions')->insert([
            'item_batch_id' => $itemBatchId,
            'transaction_date' => $date5->format('Y-m-d'),
            'type' => 'IN',
            'quantity' => 1,
            'ref_type' => 'work_order_items',
            'ref_id' => $wo1ItemId2,
        ]);

        $item = DB::table('items')->where('id', 8)->first();
        DB::table('items')->where('id', 8)->update(['current_stock' => $item->current_stock + 1]);
    }
}
