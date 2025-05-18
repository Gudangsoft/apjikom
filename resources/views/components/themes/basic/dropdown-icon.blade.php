@use(App\Facades\Menu)
<ul role="list" class="-mx-2 space-y-1">
    @foreach($menu as $item)

    @if(Menu::type($item,'dropdown_menu'))
        <x-themes.basic.dropdown-icon-list :listItems="$item"></x-themes.basic.dropdown-icon-list>
    @else

    <li>
        <a href="{{$item['url']}}" class="hover:bg-gray-50 group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-gray-700" x-state:on="Current" x-state:off="Default" x-state-description="Current: &quot;bg-gray-50&quot;, Default: &quot;hover:bg-gray-50&quot;">
            <img src="{{$item['icon']}}" alt="icon-menu" class="size-6 shrink-0" >
           <p class="text-gray-600">
               {{$item['text']}}
           </p>
        </a>
    </li>

    @endif

    @endforeach
</ul>