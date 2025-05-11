<!--Dialogs-->
<div x-data>            
    <!--Create-->
    <template x-teleport="#dialog-content">
        <div x-show="$store.prompter.show" class="bg-white w-full sm:max-w-md rounded-lg shadow">
            
            <!--Content placeholder-->
            <div>
                
                <!--Header-->
                <div class="p-4 flex flex-col sm:flex-row sm:p-8 sm:mb-7">
                    <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:size-10">
                        <svg class="size-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"></path>
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-base font-semibold text-gray-900" id="modal-title">Deleted data</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">Are you sure you want to remove data?</p>
                        </div>
                    </div>
                </div>
                
                <!--Navigation-->
                <div class="bg-indigo-50 p-2 rounded-b-lg gap-2 flex flex-col sm:grid sm:grid-cols-4">
                    <button @click="$store.prompter.cancel()" class="button-primary sm:col-span-1 sm:col-start-3">Cancel</button>
                    <button @click="$store.prompter.agree()" class="button-accent-red sm:col-span-1 sm:col-start-4">Yes</button>
                    
                </div>
            </div>
        </div>
    </template>
    
</div>