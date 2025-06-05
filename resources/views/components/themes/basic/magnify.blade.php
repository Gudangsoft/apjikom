    <!--Dialog-->
    <div x-data>            
        <!--Magnify-->
        <template x-teleport="#dialog-content">
            <div x-show="$store.magnify.show" class="relative rounded-lg w-full flex items-center justify-center">
                
                <!--Content placeholder-->
                <div class="w-full h-full">
                    <div class="flex flex-col items-center">
                        <div>
                            <button @click="$store.magnify.close()" class="hover:cursor-pointer text-white rounded-full mx-4 bg-red-600 top-0 right-0 p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <img class="object-contain " :src="$store.magnify.url" alt="">
                    </div>
                </div>
            </div>
        </template>
        
    </div>