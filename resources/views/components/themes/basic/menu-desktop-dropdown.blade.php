<div>
    <div x-cloak class="relative" x-data="menu_components_popover" @keydown.escape="onEscape" @close-popover-group.window="onClosePopoverGroup">
        <button type="button" class="inline-flex items-center gap-x-1 font-semibold text-gray-900 hover:cursor-pointer hover:text-indigo-600" @click="toggle" @mousedown="if (open) $event.preventDefault()" aria-expanded="false" :aria-expanded="open.toString()">
            <span>{{$title}}</span>
            <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"></path>
            </svg>
        </button>
        
        
        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1" x-description="Flyout menu, show/hide based on flyout menu state." class="absolute left-1/2 z-10 mt-5 flex w-screen max-w-min -translate-x-1/2 px-4" x-ref="panel" @click.away="open = false">
            <div class="min-w-40 rounded-xl bg-white font-semibold text-gray-900 ring-1 shadow-lg ring-gray-900/5">
                @foreach($linkItems as $item)
                <a href="{{$item['url']}}" target="{{$item['target']??'_self'}}" class="inline-block my-1 p-4 w-full whitespace-nowrap p-2 leading-none hover:text-indigo-600 hover:bg-gray-100 hover:rounded-md">{{$item['text']}}</a>
                @endforeach
                
            </div>
        </div>
        
    </div>
</div>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('menu_components_popover',()=>({
            open:false,
            focus:false,
            toggle(){
                this.open = !this.open
            }
        }))
    })
</script>