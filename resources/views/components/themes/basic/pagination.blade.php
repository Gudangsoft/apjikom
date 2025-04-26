<!--Pagination-->
<div class="bg-gray-100">
    <div class="mx-auto max-w-none">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            
            <nav class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6" aria-label="Pagination">
                <div class="hidden sm:block">
                    <p class="text-sm text-gray-700" x-text="__('pagination.nav_show',{from:{{$data}}?.from,to:{{$data}}?.to,total:{{$data}}?.total})"></p>
                </div>
                <div class="flex flex-1 justify-between sm:justify-end">
                    <a href="#" x-show="{{$data}}?.current_page!==1" @click.prevent="{{$nav}}.prev" class="relative inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-offset-0" x-text="__('pagination.previous')"></a>
                    <a href="#" x-show="{{$data}}?.current_page<{{$data}}?.last_page" @click.prevent="{{$nav}}.next" class="relative ml-3 inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-offset-0" x-text="__('pagination.next')"></a>
                </div>
            </nav>
            
        </div>
    </div>
</div>

