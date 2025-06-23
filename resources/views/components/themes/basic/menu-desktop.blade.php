<div class="hidden pl-2 ml-2 border-l border-gray-300  lg:flex lg:gap-x-14">
    @foreach($menu as $item)
        @if(array_key_exists('type',$item) && $item['type'] == 'dropdown')
        <x-themes.basic.menu-desktop-dropdown :title="$item['title']" :linkItems="$item['lists']"></x-themes.basic.menu-desktop-dropdown>
        @else
        <a href="{{$item['url']}}" target="{{$item['target']??'_self'}}"  class="font-semibold text-gray-900 hover:text-indigo-600">{{$item['text']}}</a>
        @endif
    @endforeach

</div>