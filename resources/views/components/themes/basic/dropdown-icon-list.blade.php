@php
    $currentUrl = url()->current();
    $shouldOpen = collect($listItems['lists'])->pluck('url')->contains($currentUrl);
@endphp
<li>
    <div x-data="{ open: {{ $shouldOpen ? 'true' : 'false' }}  }">
        <button type="button" class="hover:bg-gray-50 hover:cursor-pointer flex items-center w-full text-left rounded-md p-2 gap-x-3 text-sm/6 font-semibold text-gray-700" aria-controls="sub-menu-1" @click="open = !open" aria-expanded="false" x-bind:aria-expanded="open.toString()">
            <img src="{{$listItems['icon']}}" class="size-6 shrink-0 " alt="dropdown-icon">
            {{$listItems['title']}}
            <svg class="text-gray-400 ml-auto size-5 shrink-0" x-state:on="Expanded" x-state:off="Collapsed" :class="{ 'rotate-90 text-gray-500': open, 'text-gray-400': !(open) }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"></path>
            </svg>
        </button>
        <ul x-description="Expandable link section, show/hide based on state." class="mt-1 px-2" id="sub-menu-1" x-show="open">
            @foreach($listItems['lists'] as $item)
            <li>
                <!-- 44px -->
                <a href="{{$item['url']}}" :class="'{{parse_url($item['url'],PHP_URL_PATH)}}' ==window.location.pathname && 'bg-gray-100' " class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-9 text-sm/6 text-gray-700">{{$item['text']}}</a>
            </li>
            @endforeach
        </ul>
    </div>
</li>
