<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AccessSeeder extends Seeder
{
    public function run(): void
    {
        // Reset data
        // DB::table('permission_menu')->delete();
        // Permission::truncate();
        // Role::truncate();
        // Menu::truncate();

        // Permissions (CRUD untuk sub menu)
        $actions = ['view', 'create', 'update', 'delete'];
        $permissions = [];

        $userRoot = User::create([
            'name' => 'root',
            'email' => 'root@krp-toko.com',
            'email_verified_at' => now(),
            'password' => Hash::make('root'),
            'remember_token' => Str::random(10),
        ]);
        $userAdmin = User::create([
            'name' => 'admin',
            'email' => 'admin@krp-toko.com',
            'email_verified_at' => now(),
            'password' => Hash::make('admin'),
            'remember_token' => Str::random(10),
        ]);

        // Roles
        $root = Role::create(['name' => 'root', 'guard_name' => 'api']);
        $admin = Role::create(['name' => 'admin', 'guard_name' => 'api']);

        $menuDashboard = Menu::create([
            'name' => 'Dashboard',
            'icon' => 'fa-chart-simple',
            'route' => 'dashboard',
            'url' => '/dashboard',
            'order_number' => 1,
        ]);

        $menuInventory = Menu::create([
            'name' => 'Inventory',
            'icon' => 'fa-warehouse',
            'route' => 'inventory',
            'url' => '/inventory',
            'order_number' => 2,
        ]);

        $menuSales = Menu::create([
            'name' => 'Penjualan',
            'icon' => 'fa-cash-register',
            'route' => 'sales',
            'url' => '/sales',
            'order_number' => 3,
        ]);

        $subMenuSalesLeads = Menu::create([
            'parent_id' => $menuSales->id,
            'name' => 'Penawaran',
            'route' => 'sales.leads',
            'url' => '/sales/leads',
            'order_number' => 1,
        ]);

        $subMenuSalesOrder = Menu::create([
            'parent_id' => $menuSales->id,
            'name' => 'Order',
            'route' => 'sales.order',
            'url' => '/sales/order',
            'order_number' => 2,
        ]);

        $menuPurchase = Menu::create([
            'name' => 'Pembelian',
            'icon' => 'fa-shopping-cart',
            'route' => 'purchase',
            'url' => '/purchase',
            'order_number' => 4,
        ]);

        $subMenuPurchaseLeads = Menu::create([
            'parent_id' => $menuPurchase->id,
            'name' => 'Penawaran',
            'route' => 'purchase.leads',
            'url' => '/purchase/leads',
            'order_number' => 1,
        ]);

        $subMenuPurchaseOrder = Menu::create([
            'parent_id' => $menuPurchase->id,
            'name' => 'Order',
            'route' => 'purchase.order',
            'url' => '/purchase/order',
            'order_number' => 2,
        ]);

        $subMenuPurchaseReceive = Menu::create([
            'parent_id' => $menuPurchase->id,
            'name' => 'Terima',
            'route' => 'purchase.receive',
            'url' => '/purchase/receive',
            'order_number' => 3,
        ]);

        $subMenuPurchaseInvoice = Menu::create([
            'parent_id' => $menuPurchase->id,
            'name' => 'Faktur',
            'route' => 'purchase.invoice',
            'url' => '/purchase/invoice',
            'order_number' => 4,
        ]);

        $menuCost = Menu::create([
            'name' => 'Biaya',
            'icon' => 'fa-money-check',
            'route' => 'cost',
            'url' => '/cost',
            'order_number' => 5,
        ]);

        $menuCash = Menu::create([
            'name' => 'Kas & Bank',
            'icon' => 'fa-dollar-sign',
            'route' => 'cash',
            'url' => '/cash',
            'order_number' => 6,
        ]);

        $menuReport = Menu::create([
            'name' => 'Laporan',
            'icon' => 'fa-file-alt',
            'route' => 'report',
            'url' => '/report',
            'order_number' => 7,
        ]);

        $subMenuReportCashFlow = Menu::create([
            'parent_id' => $menuReport->id,
            'name' => 'Arus Kas',
            'route' => 'report.cash-flow',
            'url' => '/report/cash-flow',
            'order_number' => 1,
        ]);

        $menuMaster = Menu::create([
            'name' => 'Master',
            'icon' => 'fa-database',
            'route' => 'master',
            'url' => '/master',
            'order_number' => 8,
        ]);

        $subMenuMasterItem = Menu::create([
            'parent_id' => $menuMaster->id,
            'name' => 'Item',
            'route' => 'master.item',
            'url' => '/master/item',
            'order_number' => 1,
        ]);

        $subMenuMasterUser = Menu::create([
            'parent_id' => $menuMaster->id,
            'name' => 'User',
            'route' => 'master.user',
            'url' => '/master/user',
            'order_number' => 2,
        ]);

        $subMenuMasterContact = Menu::create([
            'parent_id' => $menuMaster->id,
            'name' => 'Kontak',
            'route' => 'master.contact',
            'url' => '/master/contact',
            'order_number' => 3,
        ]);

        $subMenuMasterAccount = Menu::create([
            'parent_id' => $menuMaster->id,
            'name' => 'Akun',
            'route' => 'master.chart-of-account',
            'url' => '/master/chart-of-account',
            'order_number' => 4,
        ]);

        $permissions = [];
        $adminPermissions = [];
        foreach (Menu::lazy() as $menu) {
            if ($menu->childs->isNotEmpty()) {
                continue;
            }
            foreach ($actions as $action) {
                $permission = Permission::create(['name' => "{$menu->route}.{$action}"]);
                $permissions[] = $permission;
                if (
                    str_contains($menu->route, 'sales') ||
                    str_contains($menu->route, 'purchase') ||
                    str_contains($menu->route, 'cost') ||
                    str_contains($menu->route, 'cash')
                ) {
                    $adminPermissions[] = $permission;
                }

                DB::table('permission_menu')->insert([
                    'permission_id' => $permission->id,
                    'menu_id' => $menu->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $root->syncPermissions($permissions);
        $admin->givePermissionTo($adminPermissions);

        $userRoot->assignRole('root');
        $userAdmin->assignRole('admin');
    }
}
