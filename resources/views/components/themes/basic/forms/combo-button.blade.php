<div x-data="{config:{open:false,search:'',combo:null},loading:false}"  :class="config.open?'rounded':'rounded-full'" @click.outside="config=$store.comboButton.reset()" class="flex border bg-gray-100 hover:cursor-pointer hover:shadow border-gray-300 p-1 relative items-center">
    <div x-cloak x-show="!config.open" class="flex" @click="config.open=!config.open">
        <p class="text-sm text-gray-700 font-semibold px-1">{{$title}}</p>
        <div class="text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z" clip-rule="evenodd" />
            </svg>
        </div>
    </div>

    <!--Option-->
    <div class="relative">
        <div class="relative">
            <input x-trap="config.open" @input.debounce100ms="loading=true,$store.comboButton.select({{$url}},config.search).then(e=>config.combo=e?.data).catch(()=>config.combo=[]).finally(()=>loading=false)" x-cloak x-show="config.open" x-model="config.search" class=" shrink-0 h-6 input" type="text">
            <!--loading-->
            <div x-cloak x-show="config.open && loading" class="loading mx-1 my-auto loading-sm absolute top-0 right-0 loading-spinner"></div>

        </div>
        <div x-cloak x-show="config.combo !=null && config.combo.length" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"  class="border z-20 border-gray-300 my-2 absolute bg-white rounded w-full">
            <ul class="flex flex-col gap-1  overflow-scroll">
                <template x-for="s in config?.combo">
                    <li class="text-gray-700 text-sm whitespace-nowrap ">
                        <button @click="$dispatch('select-data',s.id),config=$store.comboButton.reset()" class="hover:cursor-pointer p-1 text-start w-full hover:bg-gray-200" x-text="s[{{$key}}]"></button>
                    </li>
                </template>
            </ul>
        </div>
    </div>
</div>