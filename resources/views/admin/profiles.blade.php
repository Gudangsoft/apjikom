<x-themes.basic.dashboard :menu="$menu">
    <div x-data="profilesUser">

        <!--Dialog-->
        <div>
            
            <template x-teleport="#dialog-content" >
                <div x-show="dialogs.content=='resetPassword'" class="relative bg-white rounded-lg w-80 relative">
                    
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
                            <div class="form-control">
                                <div class="sm:col-span-5">
                                    <label for="password" class="input-label">Password</label>
                                    <div class="mt-2">
                                        <input type="password" x-model="forms.field.password" id="password" class="input">
                                        <x-themes.basic.password-realtime-validation :field="'forms.field.password'"/>
                                    </div>
                                </div>
                                <div class="sm:col-span-5">
                                    <label for="password_confirmation" class="input-label" x-text="__('repeat')+' Password'"></label>
                                    <div class="mt-2">
                                        <input type="password" x-model="forms.field.password_confirmation" id="password_confirmation" class="input">
                                        <x-themes.basic.password-realtime-validation :field="'forms.field.password_confirmation'"/>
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
                            <button class="button-optional" @click.prevent="forms.reset();dialog.toggle()" x-text="__('cancel')"></button>
                            <button :disabled="!forms.filled" @click.prevent="resetPassword" type="submit"  class="button-primary">
                                <p  x-text="__('save')"></p>
                            </button>
                        </div>
                        
                    </form>
                    
                </div>
            </template>
            
        </div>

        <!--Content-dashboard-->
        <div class="content-dashboard">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">Profile </h1>
            </div>
            <div class="flex gap-x-2">
                <p>{{auth()->user()->fullName}}</p>
            </div>
            <button @click="wantResetPassword" class="button-secondary flex items-center gap-x-1">
                <span x-text="__('reset_password.reset')"></span>
            </button>
        </div>
    </div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('profilesUser',()=>({
            routes:{
                "admin.reset-password":"/api/admin/reset-password",
            },
            init(){
                this.$watch('forms.field',(data)=>this.forms.filled = this.forms.fullFilled(data))
            },
            dialogs:{
                content:'resetPassword',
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
                    
                this.forms.bindSchema(schema);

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