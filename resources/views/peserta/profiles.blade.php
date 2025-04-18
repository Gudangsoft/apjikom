<x-themes.basic.dashboard :menu="$menu">
    <div x-data="profiles">

        <!--Dialog-->
        <div>
            
            <template x-teleport="#dialog-content">
                <div x-show="dialogs.content=='updateName'" class="relative bg-white rounded-lg w-80 relative">
                    
                    <!--Loading-get-->
                    
                    <div x-cloak x-show="load.updateName">
                        <x-themes.basic.loading-content></x-themes.basic.loading-content>
                    </div>
                    
                    <form x-ref="updateNameForm">
                        
                        <div class="p-5">
                            <div>
                                             
                                <!--Header-->
                                <div class="flex gap-2 items-center py-2 border-b border-gray-200">
                                    <div>
                                        <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('form.field.name')"></h2>
                                    </div>
                                </div>
                                
                                <input type="text" x-model="forms.field.name" id="name" class="input">
                                
                            </div>
                            
                            <!--Alert-->
                            <div x-cloak x-show="forms.errorForm">
                                <x-themes.basic.alert-form></x-themes.basic.alert-form>
                            </div>
                            
                        </div>
                        
                        <!--Navigation-->
                        <div class="flex items-center justify-end gap-x-6 px-5 py-4 border-t border-gray-200 bg-gray-100 rounded-b-lg">
                            <button class="button-optional" @click.prevent="dialog.toggle()" x-text="__('cancel')"></button>
                            <button @click.prevent="updateName" type="submit"  class="button-primary">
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
                <button class="underline button" @click="wantUpdateName">e</button>
            </div>
            <p>{{auth()->user()->email}}</p>
            <button :disabled="load.resetPassword" @click="resetPassword" class="button-secondary flex items-center gap-x-1">
                <span x-text="__('reset_password.reset')"></span>
                <div x-cloak x-show="load.resetPassword" class="loading loading-sm loading-bars"></div>
            </button>
        </div>
    </div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('profiles',()=>({
            routes:{
                "peserta.reset-password":"/api/v1/user/reset-password",
                "peserta.update-name":"/api/v1/user/update-name"
            },
            init(){
                this.forms.field.name = "{{auth()->user()->name}}"
            },
            dialogs:{
                content:'',
            },
            wantUpdateName(){
                this.dialogs.content='updateName'
                dialog.toggle();
            },
            load:Loader(['resetPassword','updateName']),
            forms:FormRequest(['name']),
            updateName()
            {
                this.forms.bind(this.$refs.updateNameForm)
                
                const schema = z.object({
                    name:z.string().min(3).max(100).refine(..._o.values(cz.fullName))
                }).strict();
                
                const result = schema.safeParse(this.forms.field)
                
                if(!result.success)
                {                                       
                    return this.forms.check(result.error.flatten().fieldErrors)
                }              
                
                let form = this.forms.done(result.data) 
                
                this.load.toggle('updateName')
                
                api.post(this.routes['peserta.update-name'],form)
                .then(Res.statusCode(201,()=>{
                    
                    notification('',__('account_updated'))
                    
                    window.location.reload()
                    
                }))
                .catch(Res.errorValidation((error)=>this.forms.checkResponse(error.errors)))
                .finally(()=>this.load.toggle('updateName'))
                
            },
            resetPassword(){
                let form =new FormData;

                form.append('email','{{auth()->user()->email}}')

                this.load.toggle('resetPassword')

                api.post(this.routes['peserta.reset-password'],form)
                .then(Res.statusCode(200,(e)=>{
                    notification('',e.data.message)
                }))
                .finally(()=>this.load.toggle('resetPassword'))
            }
            
        }))
    })
</script>