<x-themes.basic.dashboard :menu="$menu">
    <div x-data="administrator">

        <!--Modals-->
        <div>
            
            <!--Create-->
            <template x-teleport="#dialog-content">
                <div x-show="dialogContent=='createAdmin'" class="bg-white rounded-lg w-80">

                    <!--lock form-->
                    <div x-cloak x-show="sending" class="fixed inset-0 bg-gray-500/20 transition-opacity" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-description="Background backdrop, show/hide based on modal state." aria-hidden="true"></div>
                    <div>
                        
                        <form @submit.prevent="addUser" x-ref="userAdmin">
                            <div class="p-5">
                                <div>

                                    <!--Header-->
                                    <div class="flex gap-2 items-center py-2 border-b border-gray-200">
                                        <div class="p-2 rounded bg-gray-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-600">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                            </svg>
                                        </div>
                                          <div>
                                              <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('profile._')"></h2>
                                              <p class="text-sm/6 text-gray-400" x-text="__('profile.desc')"></p>
                                          </div>
                                    </div>
                                    
                                    <!--Form-control-->
                                    <div class="mt-6 grid  grid-cols-1  gap-6 sm:grid-cols-5">

                                        <div class="sm:col-span-5 ">
                                            <label for="username" class="input-label" x-text="__('username')"></label>
                                            <div class="mt-2">
                                            <input type="text" :class="forms.getError('username')" x-model="forms.field.username" id="username" class="input">
                                            </div>
                                        </div>
                                        <div class="sm:col-span-5 ">
                                            <label for="fullname" class="input-label" x-text="__('fullname')"></label>
                                            <div class="mt-2">
                                            <input type="text" :class="forms.getError('name')"  x-model="forms.field.name" id="fullname" class="input">
                                            </div>
                                        </div>
                                    </div>

                                    <!--Alert-->
                                    <div x-cloak x-show="forms.errorForm">
                                        <x-themes.basic.alert-form></x-themes.basic.alert-form>
                                    </div>
                                    
                                </div>
                            </div>
                            
                            <!--Navigation-->
                            <div class="flex items-center justify-end gap-x-6 px-5 py-4 border-t border-gray-200 bg-gray-100 rounded-b-lg">
                                <button type="button"  @click="cancelCreate" class="text-sm/6 hover:cursor-pointer hover:underline font-semibold text-gray-900" x-text="__('cancel')"></button>
                                <button type="submit" class="button-primary">
                                    <div x-cloak x-show="sending" class="loading loading-sm loading-bars"></div>
                                    <p  x-text="__('save')"></p>
                                </button>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </template>

        </div>
        <nav class="flex gap-3">
            <a href="#" class="button-primary" @click.prevent="createAdmin">
                
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-gray-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                  </svg>
                
                <p x-text="__('add')+' Admin'"></p>
            </a>
        </nav>
           
    </div>
</x-themes.basic.dashboard>

<script>

    document.addEventListener('alpine:init',()=>{
        Alpine.data('administrator',()=>({
            init(){   
                // dialog.toggle()    
            },
            dialogContent:'',
            forms:FormRequest(['username','name']),
            createAdmin(){
                dialog.toggle()
                this.dialogContent='createAdmin'
            },
            sending:false,
            addUser(el){
                const schema = Joi.object({
                    username:Joi.string().required().min(3).max(100).alphaDash().label(__('username')),
                    name:Joi.string().required().min(2).max(50).fullName().label(__('fullname')) 
                })                
                
                const {error,value} = schema.validate(this.forms.field,{abortEarly:false})

                if(error){ return this.forms.check(error.details)}

                let form = this.forms.done(value);

                this.sending =true

                api.useResponse(
                        Res.statusCode(201,()=>{
                            
                            this.cancelCreate()
                            
                            notification('',__('created_success',{name:'Admin'}))
                            
                        }),
                        Res.errorValidation((error)=>{         
                            
                            this.forms.checkResponse(error.errors)
                            
                            notification('',__('created_failed'),'warning')
                        })
                    )
                    .post('/api/super/admin',form)
                    .finally(()=>{
                        
                        this.sending = false
                    }
                )                  
            },
            cancelCreate(){
                this.forms.reset()
                this.$refs.userAdmin.reset()
                dialog.toggle()
            },
        }))
    })
</script>