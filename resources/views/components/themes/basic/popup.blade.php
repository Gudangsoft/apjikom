<!--Dialogs-->
<div x-data>            
    <!--Create-->
    <template x-teleport="#dialog-content">
        <div x-show="$store.popup.show" class="bg-white w-full sm:max-w-sm relative rounded-lg shadow">
            
            <!--Content placeholder-->
            <div>
                
                <!--Header-->
                <div class="p-4 flex flex-col sm:flex-row sm:p-8 sm:mb-7">
                    <div :class="$store.prompter.iconDanger?'bg-red-100':'bg-green-100'" class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full sm:mx-0 sm:size-10">
                        <svg x-cloak x-show="$store.prompter.iconDanger" class="size-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"></path>
                        </svg>
                        <svg x-cloak x-show="!$store.prompter.iconDanger" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-green-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                          </svg>
                          

                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-base font-semibold text-gray-600" id="modal-title" x-text="$store.popup.title"></h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500" x-text="$store.popup.text"></p>
                        </div>
                    </div>
                </div>
                

            </div>
        </div>
    </template>
    
</div>