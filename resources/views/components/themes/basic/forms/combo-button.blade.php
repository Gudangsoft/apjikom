<div x-data="{el:$store.comboButton,open:false,sync:{{$comboData}}}" :class="open?'rounded':'rounded-full'" @click.outside="open=false,el.reset()" class="flex border bg-gray-100 hover:cursor-pointer hover:shadow border-gray-300 p-1 relative items-center">
    <div x-cloak x-show="!open" class="flex" @click="open=!open">
        <p class="text-sm text-gray-700 font-semibold px-1">{{$title}}</p>
        <div class="text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z" clip-rule="evenodd" />
            </svg>
        </div>
    </div>
    <div class="relative">
        <div class="relative">
            <input x-trap="open" @input.debounce100ms="el.selectData({{$url}})" x-cloak x-show="open" x-model="el.search" class=" shrink-0 h-6 input" type="text">
            <div x-cloak x-show="open && el.load['fetching']" class="loading mx-1 my-auto loading-sm absolute top-0 right-0 loading-spinner"></div>
        </div>
        <div x-cloak x-show="open" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"  class="border z-20 border-gray-300 my-2 absolute bg-white rounded w-full">
            <ul class="flex flex-col gap-1  overflow-scroll">
                <template x-for="s in el.combo">
                    <li class="text-gray-700 text-sm whitespace-nowrap ">
                        <button @click="sync.data=s,sync.id={{$id}},el.reset(),open=!open" class="hover:cursor-pointer p-1 text-start w-full hover:bg-gray-200" x-text="s[sync.key]"></button>
                    </li>
                </template>
            </ul>
        </div>
    </div>

</div>
