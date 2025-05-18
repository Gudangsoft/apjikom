@use(App\Facades\Menu)
<ul role="list" class="flex flex-1 flex-col gap-y-7">
    <li>
        <ul role="list" class="-mx-2 space-y-1">
            @foreach($menu as $item)
            @if(Menu::type($item,'dropdown_menu'))
                <x-themes.basic.dropdown-icon-list-mobile :listItems="$item"></x-themes.basic.dropdown-icon-list-mobile>
            @else

            <li>
                <a href="{{$item['url']}}" class="hover:bg-gray-50 group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold" x-state:on="Current" x-state:off="Default" x-state-description="Current: &quot;bg-gray-50 text-indigo-600&quot;, Default: &quot;text-gray-700 hover:text-indigo-600 hover:bg-gray-50&quot;">
                    <img src="{{$item['icon']}}" class="size-6 shrink-0 " alt="icon">
                    <p class="text-gray-600">
                        {{$item['text']}}
                    </p>
                </a>
            </li>
            @endif

            @endforeach
        </ul>
    </li>
</ul>