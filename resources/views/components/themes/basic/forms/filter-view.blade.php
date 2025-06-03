<div x-data="{query:{{$query}} }" class="flex flex-wrap gap-2 text-gray-800">
    
    <!--Filter-view-->
    <template x-for="data in query?.queries">
        <div class="flex">
            
            <!--Range-->
            <template x-if="query.isRange(data)">
                <div class="flex border gap-1 px-2 rounded-full">
                    <p class="font-semibold" x-text="__('filters.'+data.range)"></p>
                    <div class="flex gap-1">
                        <template x-for="(key,index) in _o.keys(data.value)">
                            <div class="flex gap-1">
                                <p x-text="data.value[key]"></p>
                                <span x-show="index < _o.keys(data.value).length - 1">- </span>
                            </div>
                        </template>
                    </div>
                    <button @click="query.remove(data.range),$dispatch('refresh')" class="hover:cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </template>
            
            <!--Default-->
            <template x-if="!query.isRange(data)">
                <div class="flex border gap-1 px-2 rounded-full">
                    <p class="font-semibold" x-text="__('filters.'+[data.key])"></p>
                    <div x-cloak x-show="!query.onlyKey.includes(data.key)">
                        <p x-text="data.value"></p>
                    </div>
                    <button @click="query.remove(data.key),$dispatch('refresh')" class="hover:cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </template>
        </div>
    </template>
    
</div>