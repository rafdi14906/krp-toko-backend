<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyPosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedMasterContact();
        $this->seedCoA();
        $this->seedMasterItem();
        $this->seedMasterPrice();
        // $this->seedMasterSupplier();
        $this->seedTaxPolicy();
    }

    private function seedMasterContact(): void
    {
        DB::table('contact_types')->insert([
            ['code'=>'customer','name'=>'Pelanggan','created_at'=>now(),'updated_at'=>now()],
            ['code'=>'employee','name'=>'Karyawan','created_at'=>now(),'updated_at'=>now()],
            ['code'=>'other','name'=>'Lainnya','created_at'=>now(),'updated_at'=>now()],
            ['code'=>'vendor','name'=>'Vendor','created_at'=>now(),'updated_at'=>now()],
        ]);

        // $supplierId = DB::table('contacts')->insertGetId([
        //     'name' => 'PT. Karya Rifqi Perkasa',
        //     'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now(),
        // ]);

        $krp = Contact::create([
            'saluation' => 'Tuan', 'name' => 'Hary', 'company' => 'PT. Karya Rifqi Perkasa',
            'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now(),
        ]);

        $this->seedMasterContactDetail($krp);

        $cuan = Contact::create([
            'saluation' => 'Tuan', 'name' => 'Anton', 'company' => 'PT. Cuan Tape',
            'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now(),
        ]);

        $this->seedMasterContactDetail($cuan);
    }

    private function seedMasterContactDetail(Contact $contact)
    {
        DB::table('contact_details')->insert([
            'contact_id' => $contact->id,
            'country_code' => 'ID',
            'province_code' => '11',
            'regency_code' => '11.02',
            'district_code' => '11.02.03',
            'address' => fake()->address(),
        ]);
        $contact->types()->attach(4, ['assigned_by' => 'DUMMY']);
    }

    private function seedCoA(): void
    {
        DB::table('chart_of_accounts')->insert([
            // ASET
            ['code' => '1101', 'name' => 'Kas', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => true],
            ['code' => '1102', 'name' => 'Bank', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => true],
            ['code' => '110201', 'name' => 'BCA', 'type' => 'asset', 'parent_id' => 2, 'is_purchase_payment_account' => true],
            ['code' => '110202', 'name' => 'Bank Mandiri', 'type' => 'asset', 'parent_id' => null, 'parent_id' => 2, 'is_purchase_payment_account' => true],
            ['code' => '1103', 'name' => 'Piutang Usaha', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1104', 'name' => 'Persediaan Barang Dagang', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1105', 'name' => 'Perlengkapan', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1106', 'name' => 'Uang Muka', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1107', 'name' => 'Piutang Karyawan', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1108', 'name' => 'Piutang Lain-lain', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1201', 'name' => 'Tanah', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1202', 'name' => 'Bangunan', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1203', 'name' => 'Kendaraan', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1204', 'name' => 'Peralatan', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1205', 'name' => 'Akumulasi Penyusutan Bangunan', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1206', 'name' => 'Akumulasi Penyusutan Kendaraan', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '1207', 'name' => 'Akumulasi Penyusutan Peralatan', 'type' => 'asset', 'parent_id' => null, 'is_purchase_payment_account' => false],

            // KEWAJIBAN
            ['code' => '2101', 'name' => 'Utang Usaha', 'type' => 'liability', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '2102', 'name' => 'Utang Gaji', 'type' => 'liability', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '2103', 'name' => 'Utang Pajak', 'type' => 'liability', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '2104', 'name' => 'Utang Lain-lain', 'type' => 'liability', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '2201', 'name' => 'Utang Bank', 'type' => 'liability', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '2202', 'name' => 'Utang Hipotik', 'type' => 'liability', 'parent_id' => null, 'is_purchase_payment_account' => false],

            // EKUITAS
            ['code' => '3101', 'name' => 'Modal Pemilik', 'type' => 'equity', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '3102', 'name' => 'Prive', 'type' => 'equity', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '3103', 'name' => 'Laba Ditahan', 'type' => 'equity', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '3104', 'name' => 'Laba/Rugi Tahun Berjalan', 'type' => 'equity', 'parent_id' => null, 'is_purchase_payment_account' => false],

            // PENDAPATAN
            ['code' => '4101', 'name' => 'Pendapatan Jasa / Penjualan', 'type' => 'revenue', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '4102', 'name' => 'Pendapatan Lain-lain', 'type' => 'revenue', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '4103', 'name' => 'Diskon Penjualan', 'type' => 'revenue', 'parent_id' => null, 'is_purchase_payment_account' => false],

            // BEBAN
            ['code' => '5101', 'name' => 'Beban Gaji', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '5102', 'name' => 'Beban Listrik dan Air', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '5103', 'name' => 'Beban Sewa', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '5104', 'name' => 'Beban Penyusutan', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '5105', 'name' => 'Beban Telepon & Internet', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '5106', 'name' => 'Beban Transportasi', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '5107', 'name' => 'Beban Perlengkapan', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '5108', 'name' => 'Beban Pajak', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
            ['code' => '5109', 'name' => 'Beban Lain-lain', 'type' => 'expense', 'parent_id' => null, 'is_purchase_payment_account' => false],
        ]);
    }

    private function seedMasterItem(): void
    {
        DB::table('items')->insert([
            ['sku' => 'pw60x7', 'name' => 'plastic wrap 60cm x 7mic', 'unit' => 'roll', 'type' => 'finished_good', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now()],
            ['sku' => 'pw60x12', 'name' => 'plastic wrap 60cm x 12mic', 'unit' => 'roll', 'type' => 'finished_good', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now()],
            ['sku' => 'lb60x7', 'name' => 'lakban bening 60cm x 7mic', 'unit' => 'pcs', 'type' => 'finished_good', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now()],
            ['sku' => 'lc60x7', 'name' => 'lakban coklat 60cm x 7mic', 'unit' => 'pcs', 'type' => 'finished_good', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now()],
            ['sku' => 'lfm60x7', 'name' => 'lakban fragile merah 60cm x 7mic', 'unit' => 'pcs', 'type' => 'finished_good', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now()],
            ['sku' => 'lfp60x7', 'name' => 'lakban fragile putih 60cm x 7mic', 'unit' => 'pcs', 'type' => 'finished_good', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now()],
            ['sku' => 'bwb100', 'name' => 'bubble wrap bening 100cm', 'unit' => 'roll', 'type' => 'finished_good', 'safety_stock' => 10, 'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now()],
        ]);
    }

    private function seedMasterPrice(): void
    {
        foreach (DB::table('items')->get() as $key => $value) {
            DB::table('prices')->insert([
                'item_id' => $value->id,
                'cost_price' => random_int(10000, 50000),
                'sell_price' => random_int(10000, 50000),
                'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now()
            ]);
        }
    }

    private function seedMasterSupplier(): void
    {
        $supplierId = DB::table('contacts')->insertGetId([
            'name' => 'PT. Karya Rifqi Perkasa',
            // 'address' => 'Jl. Raya Citereup No. 29',
            'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now(),
        ]);

        DB::table('suppliers')->insert([
            'contact_id' => $supplierId, 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now(),
        ]);

        $supplierId = DB::table('contacts')->insertGetId([
            'name' => 'CV. Cuan',
            // 'address' => 'Jl. Raya Cikole No. 29',
            'created_by' => 'DUMMY', 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now(),
        ]);

        DB::table('suppliers')->insert([
            'contact_id' => $supplierId, 'created_at' => now(), 'updated_by' => 'DUMMY', 'updated_at' => now(),
        ]);
    }

    private function seedTaxPolicy(): void
    {
        DB::table('tax_policies')->insert([
            [
                'name' => 'ppn',
                'value' => '11',
                'data_type' => 'int',
                'created_by' => 'SYS_SEEDER', 'created_at' => now(), 'updated_by' => 'SYS_SEEDER', 'updated_at' => now()
            ],
            [
                'name' => 'pph',
                'value' => '10',
                'data_type' => 'int',
                'created_by' => 'SYS_SEEDER', 'created_at' => now(), 'updated_by' => 'SYS_SEEDER', 'updated_at' => now()
            ],
        ]);
    }
}
