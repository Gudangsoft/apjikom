<div>
    <div class="flex grow flex-col gap-y-5 overflow-y-auto  bg-white px-2">
        <nav class="flex flex-1 flex-col">
            <ul role="list" class="flex flex-1 flex-col gap-y-7">
                <li>
                    <ul role="list" class="-mx-2 space-y-1">
                    @foreach($menu as $item)
                    @if(array_key_exists('type',$item) && $item['type'] == 'dropdown')
                    <x-themes.basic.menu-mobile-dropdown :title="$item['title']" :linkItems="$item['lists']"></x-themes.basic.menu-mobile-dropdown>
                    @else
                    <li>
                        <a href="{{$item['url']}}" target="{{$item['target']??'_self'}}"  class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-10 text-base/7  font-semibold text-gray-700" x-state:on="Current" x-state:off="Default" x-state-description="Current: &quot;bg-gray-50&quot;, Default: &quot;hover:bg-gray-50&quot;">{{$item['text']}}</a>
                    </li>
                    @endif
                    @endforeach
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</div>