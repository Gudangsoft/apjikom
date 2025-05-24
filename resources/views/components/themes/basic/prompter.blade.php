<!--Dialogs-->
<div x-data>            
    <!--Create-->
    <template x-teleport="#dialog-content">
        <div x-show="$store.prompter.show" class="bg-white w-full sm:max-w-sm relative rounded-lg shadow">

            <div x-cloak x-show="$store.prompter.lock">
                <x-themes.basic.loading-content/>
            </div>
            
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
                        <h3 class="text-base font-semibold text-gray-600" id="modal-title" x-text="$store.prompter.title"></h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500" x-text="$store.prompter.text"></p>
                        </div>
                    </div>
                </div>
                
                <!--Navigation-->
                <div class="bg-indigo-50 p-2 rounded-b-lg gap-2 grid grid-cols-4 px-8 py-4 sm:grid sm:grid-cols-4">
                    <button @click="$store.prompter.cancel()" class="button-secondary col-span-2 sm:col-span-1 sm:col-start-3" x-text="__('no')"></button>
                    <button @click="$store.prompter.agree()"  class="col-span-2 sm:col-span-1 sm:col-start-4"  :class="$store.prompter.iconDanger?'button-accent-red':'button-primary'" x-text="__('yes')"></button>
                    
                </div>
            </div>
        </div>
    </template>
    
</div>