@php
    use App\Helpers\MenuHelper;
    $menus = MenuHelper::getAccessibleMenus();
    // dd($menus);
@endphp

<ul class="menu">
    @foreach($menus as $menu)
        <li>
            <span class="menu-title">
                <i class="icon {{ $menu['icon'] }}"></i> {{ $menu['name'] }}
            </span>
            @if(!empty($menu['sub_menus']))
                <ul class="submenu">
                    @foreach($menu['sub_menus'] as $sub)
                        <li>
                            <a href="{{ url($sub['route']) }}">{{ $sub['name'] }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
