<!--Content-->
<div class="flex flex-col sm:flex-row sm:items-center gap-2">
    
    <!--Notification-icon-->
    <div class="flex items-center gap-3">
        <div class="bg-indigo-100 shadow p-2 rounded-full w-fit relative">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-indigo-900">
                <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z" clip-rule="evenodd" />
                <path d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
            </svg>
            
            <p class="absolute -top-3 -right-3 bg-red-500 text-white text-sm font-semibold w-7 h-7 flex items-center justify-center rounded-full leading-none" x-text="memberNotification?.total>99?'99+':memberNotification?.total"></p>                
        </div>
        <h2 class="font-semibold text-gray-600 sm:hidden" x-text="__('member_notification')"></h2>
    </div>
    
    <!--Notification-detail-->
    <div x-cloak x-show="memberNotification?.total>=1" class="px-4 sm:flex sm:divide-x sm:divide-gray-300">
        <div class="sm:px-2" x-cloak x-show="memberNotification?.['want.join']">
            <span class="font-semibold text-gray-800" x-text="memberNotification?.['want.join']"></span>
            <span class="text-gray-600 text-sm" x-text="___(['account','activity.want.join'])"></span>
        </div>
        <div class="sm:px-2" x-cloak x-show="memberNotification?.['want.revalidate']">
            <span class="font-semibold text-gray-800" x-text="memberNotification?.['want.revalidate']"></span>
            <span class="text-gray-600 text-sm" x-text="___(['account','activity.want.revalidated'])"></span>
        </div>
    </div>
    
    <!--Empty-->
    <div x-cloak x-show="memberNotification?.total==0">
        <span class="px-4 text-gray-400 text-xs" x-text="__('empty_notification')"></span>
    </div>
</div>