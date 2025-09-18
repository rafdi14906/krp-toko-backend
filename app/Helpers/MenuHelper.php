<?php

namespace App\Helpers;

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class MenuHelper
{
    public static function getAccessibleMenus()
    {
        // Auth::attempt(['email' => 'operator@krp.com', 'password' => 'operator']);
        $user = Auth::user();
        // dd($user);
        $menus = Menu::with('childs')->get();
        // dd($menus->toArray());
        $menuTest = $menus->toArray();
        $menuInventory = $menuTest[1];
        // dd($menuInventory, !empty($menuInventory->childs), $user->can("inventory.view"));

        $accessibleMenus = [];

        foreach ($menus as $menu) {
            $subMenus = [];
            // dd($menu);
            // info ('menu', [
            //     'data' => $menu,
            //     'child' => $menu->childs,
            // ]);
            // dd($menu->childs->isEmpty());
            info ('menu', [
                'menu' => $menu->toArray()
            ]);
            info ('child menu', [
                'child' => $menu->childs->toArray()
            ]);
            if ($menu->childs->isNotEmpty()) {
                foreach ($menu->childs as $sub) {
                    // dummy
                    // $permKey = "menu." . self::slug($menu->name) . "." . self::slug($sub->name) . ".view";
                    $permKey = "{$sub->route}.view";
                    // dd($menu, $sub, $permKey, $user);
                    // info('foreach child', [
                    //     'sub' => $sub,
                    //     'permKey' => $permKey,
                    // ]);

                    if ($user->can($permKey)) {
                        $subMenus[] = [
                            'id' => $sub->id,
                            'name' => $sub->name,
                            'url' => $sub->url,
                            'route' => $sub->route,
                        ];
                    }
                }

                if (!empty($subMenus)) {
                    $accessibleMenus[] = [
                        'id' => $menu->id,
                        'name' => $menu->name,
                        'icon' => $menu->icon,
                        'url' => $menu->url,
                        'route' => $menu->route,
                        'sub_menus' => $subMenus,
                    ];
                }
            } elseif ($menu->childs->isEmpty() && $menu->parent_id === null) {
                $permKey = "{$menu->route}.view";
                // dd($permKey);
                if ($user->can($permKey)) {
                    $accessibleMenus[] = [
                        'name' => $menu->name,
                        'icon' => $menu->icon,
                        'url' => $menu->url,
                        'route' => $menu->route,
                    ];
                }
            }
            info ('accessibleMenus', $accessibleMenus);
        }

        return $accessibleMenus;
    }

    protected static function slug($string)
    {
        return strtolower(str_replace(' ', '_', $string));
    }
}
