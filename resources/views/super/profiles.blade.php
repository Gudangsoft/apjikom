<x-themes.basic.dashboard :menu="$menu">
    <div x-data="profilesUser">

        <!--Dialog-->
        <div>  
            <template x-teleport="#dialog-content">
                <div x-show="dialogs.content=='resetPassword'" x-trap.noscroll="dialogs.content=='resetPassword'" class="relative bg-white rounded-lg w-80 relative">
                    
                    <!--Loading-resetPassword--> 
                    <div x-cloak x-show="load.resetPassword"><x-themes.basic.loading-content/></div>
                    
                    <form x-ref="resetPasswordForm">
                        
                        <!--Form-content-->
                        <div>
                            
                            <!--Header-->
                            <div class="form-header flex gap-2 items-center">
                                <div class="p-2 rounded bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('reset_password.title')"></h2>
                                    <p class="leading-4 text-sm/4  text-gray-500" x-text="__('reset_password.subtitle')"></p>
                                </div>
                            </div>
                            
                            <!--Form-control-->
                            <div class="form-control my-2">
                                <div class="sm:col-span-5">
                                    <label for="password" class="input-label">Password</label>
                                    <div class="mt-2">
                                        <input type="password" x-model="forms.field.password" id="password" class="input">
                                    </div>
                                </div>
                                <div class="sm:col-span-5">
                                    <label for="password_confirmation" class="input-label" x-text="__('repeat')+' Password'"></label>
                                    <div class="mt-2">
                                        <input type="password" x-model="forms.field.password_confirmation" id="password_confirmation" class="input">
                                    </div>
                                </div>
                            </div>
                            
                            
                            <!--Alert-->
                            <div x-cloak x-show="forms.errorForm">
                                <x-themes.basic.alert-form/>
                            </div>
                            
                        </div>
                        
                        <!--Navigation-->
                        <div class="form-navigation flex items-center justify-end gap-x-6">
                            <button class="button-optional" @click.prevent="cancelPassword" x-text="__('cancel')"></button>
                            <button :disabled="!forms.filled" @click.prevent="resetPassword" type="submit"  class="button-primary">
                                <p  x-text="__('save')"></p>
                            </button>
                        </div>
                        
                    </form>
                    
                </div>
            </template>
            
        </div>

        <!--Content-dashboard-->
        <div class="content-dashboard m-0! mb-6!">
            <!--Title-->
            <div class="flex items-center gap-1 mx-2">
                <div class="text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                    </svg>                        
                </div>
                <div>
                    <h2 class="text-xl font-semibold my-2 text-gray-600" x-text="__('your_profile')"></h2>
                </div>
            </div>

            <!--Detail-->
            <div class="px-8">
                <div class="my-2 flex gap-2">
                    <p class="border px-2 font-semibold bg-gray-600 text-white rounded border-gray-700 shadow" x-text="__('users')"></p>
                    <h2 class="text-xl text-gray-500" x-text="Str.capitalize(users().data.name)"></h2>
                </div>
            </div>

            <!--Reset-password-->
            <div class="p-6">
                <button @click="wantResetPassword" class="button-secondary flex items-center gap-x-1">
                    <span x-text="__('reset_password.reset')"></span>
                </button>
            </div>
        </div>
    </div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('profilesUser',()=>({
            routes:{
                "admin.reset-password":"/api/super/reset-password",
            },
            init(){
                this.$watch('forms.field',e=>this.forms.filled=this.forms.fullFilled(e))
            },
            dialogs:{
                content:'resetPassword',
            },
            cancelPassword()
            {
                this.forms.reset()
                dialog.toggle()
                this.dialogs.content=''
            },
            wantResetPassword(){
                this.dialogs.content='resetPassword'
                dialog.toggle();
            },
            load:Loader(['resetPassword']),
            forms:FormRequest(['password','password_confirmation']),
            resetPassword()
            {
                this.forms.bind(this.$refs.resetPasswordForm);
                
                const schema = z.object({
                    password:savedSchema.passwordSchema,
                    password_confirmation:z.string()
                })
                .strict()
                .superRefine(savedSchema.passwordConfirmationSchema); 

                this.forms.bindSchema(schema)

                this.forms.execute()
                .then(data=>{
                    
                    this.load.toggle('resetPassword')
                    
                    api.post(this.routes['admin.reset-password'],data)
                    .then(Res.statusCode(204,()=>{
                        
                        notification('',__('account_updated'))
                        
                        window.location.reload()
                        
                    }))
                    .catch(Res.errorValidation((error)=>this.forms.checkResponse(error.errors)))
                    .finally(()=>this.load.toggle('resetPassword'))

                })
                        
            }
            
        }))
    })
</script>