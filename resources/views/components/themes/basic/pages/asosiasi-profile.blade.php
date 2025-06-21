<div x-data="asosiasiProfile">
    <div class="flex flex-col gap-2">

        <!--Profile-->
        <div>

            <!--Title-->
            <div class="flex justify-between rounded p-2 bg-gray-50 gap-1 max-w-md">
                <div class="flex gap-2 items-start">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>                  
                    <h2 class="font-semibold text-gray-600" x-text="__('profiles')"></h2>
                </div>
                <div>
                    <button class="button-accent-red text-xs!" x-text="__('reset')"></button>
                </div>
            </div>

            <!--Content-->
            <div >

                <form x-ref="profileRef" class="flex flex-col gap-y-2 my-2">
                    
                    <!--Status-->
                    <div class="flex flex-col gap-2">
                        <div class="max-w-md">
                            <p class="font-semibold text-sm text-gray-600" x-text="__('form.field.address')"></p>
                        </div>
                        
                        <div class="flex max-w-md">
                            <textarea class="input h-16" x-model="formProfile.field.address" id="address"></textarea>
                        </div>
                        
                    </div>

                    <!--maps-->
                    <div class="flex flex-col gap-2">
                        <div class="max-w-md">
                            <p class="font-semibold text-sm text-gray-600" x-text="__('form.field.maps')"></p>
                        </div>
                        
                        <div class="flex  max-w-md">
                            <input type="text" class="input" x-model="formProfile.field.maps" id="maps">
                        </div>
                        
                    </div>

                    <!--email_asosiasi-->
                    <div class="flex flex-col gap-2">
                        <div class="max-w-md">
                            <p class="font-semibold text-sm text-gray-600" x-text="__('form.field.email_asosiasi')"></p>
                        </div>
                        
                        <div class="flex  max-w-md">
                            <input type="text" class="input" x-model="formProfile.field.email_asosiasi" id="email_asosiasi">
                        </div>
                        
                    </div>
                    
                    <!--work_hour-->
                    <div class="flex flex-col gap-2">
                        <div class="max-w-md">
                            <p class="font-semibold text-sm text-gray-600" x-text="__('form.field.work_hour')"></p>
                        </div>
                        
                        <div class="flex max-w-md">
                            <textarea class="input h-16" x-model="formProfile.field.work_hour" id="work_hour"></textarea>
                        </div>
                        
                    </div>
                    
                </form>

                <div>
                    <button class="button-primary-indigo" x-text="__('save')"></button>
                </div>

            </div>
        </div>

        <!--Socmed-->
        <div>

            <!--Title-->
            <div class="flex justify-between rounded p-2 bg-gray-50 gap-1 max-w-md">
                <div class="flex gap-2 items-start">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Zm0 0c0 1.657 1.007 3 2.25 3S21 13.657 21 12a9 9 0 1 0-2.636 6.364M16.5 12V8.25" />
                      </svg>                                      
                    <h2 class="font-semibold text-gray-600" x-text="__('socmed')"></h2>
                </div>
                <div>
                    <button class="button-accent-red text-xs!" x-text="__('reset')"></button>
                </div>
            </div>

            <!--Content-->
            <div>

                <form x-ref="formSocmedRef">
                    
                    <template x-for="socmed in _o.keys(formSocmed.field)">
                        <div class="flex flex-col gap-2 my-2">
                            
                            <div class="max-w-md">
                                <p class="font-semibold text-sm text-gray-600" x-text="Str.capitalize(socmed)"></p>
                            </div>
                            
                            <div class="flex  max-w-md">
                                <input type="text" class="input" x-model="formProfile.field.facebook" id="facebook">
                            </div>
                            
                        </div>
                    </template>
                    
                </form>

                <div>
                    <button class="button-primary-indigo" x-text="__('save')"></button>
                </div>

            </div>

        </div>

    </div>
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('asosiasiProfile',()=>({
            routes:{

            },
            formProfile:FormRequest(['address','email_asosiasi','maps','work_hour']),
            formSocmed:FormRequest(['facebook','instagram','twitter','linkedin','youtube'])
        }))
    })
</script>