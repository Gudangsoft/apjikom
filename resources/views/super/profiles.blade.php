<x-themes.basic.dashboard :menu="$menu">
    <div x-data="profilesUser">

        <!--Dialog-->
        <div>
            
            <template x-teleport="#dialog-content">
                <div x-show="dialogs.content=='resetPassword'" class="relative bg-white rounded-lg w-80 relative">
                    
                    <!--Loading-get-->
                    
                    <div x-cloak x-show="load.resetPassword">
                        <x-themes.basic.loading-content></x-themes.basic.loading-content>
                    </div>
                    
                    <form x-ref="resetPasswordForm">
                        
                        <div class="p-5">
                            <div>
                                             
                                <!--Header-->
                                <div class="flex gap-2 items-center py-2 border-b border-gray-200">
                                    <div>
                                        <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('reset_password.title')"></h2>
                                        <p class="leading-4 text-sm/6  text-gray-500" x-text="__('reset_password.subtitle')"></p>
                                    </div>
                                </div>
                                
                                <!--Form-control-->
                                <div class="my-3 flex flex-col gap-2">
                                    <div>
                                        <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
                                        <div class="mt-2">
                                            <input type="password" x-model="forms.field.password" id="password" class="input">
                                        </div>
                                    </div>
                                    <div>
                                        <label for="password_confirmation" class="block text-sm/6 font-medium text-gray-900" x-text="__('repeat')+' Password'"></label>
                                        <div class="mt-2">
                                            <input type="password" x-model="forms.field.password_confirmation" id="password_confirmation"  class="input">
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            
                            <!--Alert-->
                            <div x-cloak x-show="forms.errorForm">
                                <x-themes.basic.alert-form></x-themes.basic.alert-form>
                            </div>
                            
                        </div>
                        
                        <!--Navigation-->
                        <div class="flex items-center justify-end gap-x-6 px-5 py-4 border-t border-gray-200 bg-gray-100 rounded-b-lg">
                            <button class="button-optional" @click.prevent="forms.reset();dialog.toggle()" x-text="__('cancel')"></button>
                            <button :disabled="!forms.filled" @click.prevent="resetPassword" type="submit"  class="button-primary">
                                <p  x-text="__('save')"></p>
                            </button>
                        </div>
                        
                    </form>
                    
                </div>
            </template>
            
        </div>

        <div>
            <h1 class="text-xl font-semibold text-gray-800">Profile </h1>
        </div>
        <div class="main-content outline-1 bg-white p-4">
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
                "admin.reset-password":"/api/super/reset-password",
            },
            init(){
                this.$watch('forms.field',e=>this.forms.filled=this.forms.fullFilled(e))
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