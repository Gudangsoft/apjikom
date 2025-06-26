<x-themes.basic.dashboard :menu="$menu">
    <div x-data="administrator" class="main-area">

        <!--Dialogs-->
        <div>            

            <!--Create-->
            <template x-teleport="#dialog-content">
                <div x-show="dialogs.content=='createAdmin' || dialogs.content=='updateAdmin'" x-trap.noscroll="dialogs.content=='createAdmin' || dialogs.content=='updateAdmin'" class="relative bg-white rounded-lg w-80">

                    <!--Lock-form-->
                    <div x-cloak x-show="load.modal"><x-themes.basic.loading-content/></div>
                    
                    <!--Form-->
                    <form @submit.prevent="formAction" x-ref="userAdmin">
                        
                        <!--Form-content-->
                        <div>
                            
                            <!--Header-->
                            <div class="form-header p-4! flex gap-2 items-center">
                                <div class="p-2 rounded bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('profile._')"></h2>
                                    <p class="text-sm/6 text-gray-400" x-text="__('profile.desc',{action:__(dialogs.inAction)})"></p>
                                </div>
                            </div>
                            
                            <!--Form-control-->
                            <div class="form-control my-2">
                                
                                <div class="sm:col-span-5">
                                    <label for="username" class="input-label" x-text="__('form.field.username')+' *'"></label>
                                    <div class="mt-2 flex flex-col">
                                        <div class="flex rounded w-full">
                                            <p class="rounded-l-md flex justify-center items-center text-gray-600 w-10 bg-gray-500/20 outline-1 outline-gray-300 -outline-offset-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                    <path fill-rule="evenodd" d="M5.404 14.596A6.5 6.5 0 1 1 16.5 10a1.25 1.25 0 0 1-2.5 0 4 4 0 1 0-.571 2.06A2.75 2.75 0 0 0 18 10a8 8 0 1 0-2.343 5.657.75.75 0 0 0-1.06-1.06 6.5 6.5 0 0 1-9.193 0ZM10 7.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Z" clip-rule="evenodd" />
                                                </svg>
                                            </p>
                                            <input type="text" :disabled="dialogs.inAction=='update' && !userEdit.isEditUsername" x-model="forms.field.username" id="username" class="input rounded-l-none!">
                                        </div>
                                        <div x-show="dialogs.inAction=='update'  && !userEdit.isEditUsername" class="flex justify-end">
                                            <button @click.prevent="userEdit.isEditUsername=!userEdit.isEditUsername" class="button-optional mt-1 p-1 text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                    <path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.262a1.75 1.75 0 0 0 0-2.474Z" />
                                                    <path d="M4.75 3.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h6.5c.69 0 1.25-.56 1.25-1.25V9A.75.75 0 0 1 14 9v2.25A2.75 2.75 0 0 1 11.25 14h-6.5A2.75 2.75 0 0 1 2 11.25v-6.5A2.75 2.75 0 0 1 4.75 2H7a.75.75 0 0 1 0 1.5H4.75Z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="sm:col-span-5">
                                    <label for="name" class="input-label" x-text="__('form.field.name')+' *'"></label>
                                    <div class="mt-2">
                                        <input type="text" x-model="forms.field.name" id="name" class="input">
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
                            <button type="button"  @click="cancelCreate" class="button-optional" x-text="__('cancel')"></button>
                            <button type="submit" :disabled="dialogs.inAction=='update' && getChanged || !forms.filled" class="button-primary">
                                <p  x-text="__(dialogs.inAction)"></p>
                            </button>
                        </div>
                    </form>
                </div>
            </template>

            <!--Reset-password-->
            <template x-teleport="#dialog-content">
                <div x-show="dialogs.content=='resetPassword'" class="relative bg-white rounded-lg w-80">

                    <!--Loading-resetPassword-->
                    <div x-cloak x-show="load.resetPassword"><x-themes.basic.loading-content/></div>

                    <!--Form-->
                    <form x-ref="resetPasswordForm">

                        <!--Form-content-->
                        <div>
                            <!--Header-->
                            <div class="form-header p-4! flex gap-2 items-center">
                                <div class="p-2 rounded bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('reset_password.reset')"></h2>
                                    <p class="text-gray-400" x-text="Str.capitalize(userReset.name)"></p>
                                </div>
                            </div>

                            <!--Form-control-->
                            <div class="form-control my-2">
                                <div class="sm:col-span-5">
                                    <label for="password" class="input-label" x-text="__('form.field.password')+' *'"></label>
                                    <div class="mt-2">
                                        <input type="text" x-model="resetForms.field.password" id="password" class="input">
                                    </div>
                                </div>
                            </div>

                            <!--Alert-->
                            <div x-cloak x-show="resetForms.errorForm">
                                <x-themes.basic.alert-form :form="'resetForms.errorForm'"/>
                            </div>

                        </div>

                        <!--Navigation-->
                        <div class="form-navigation flex items-center justify-end gap-x-6">
                            <button type="button"  @click="dialog.toggle()" class="button-optional" x-text="__('cancel')"></button>
                            <button type="submit" @click.prevent="updatePassword" :disabled="!resetForms.filled" class="button-primary">
                                <div x-cloak x-show="load.resetPassword" class="loading loading-sm loading-bars"></div>
                                <p  x-text="__('update')"></p>
                            </button>
                        </div>
                    </form>
                </div>
            </template>

        </div>

        <!--Main Navigation-->
        <nav class="flex gap-3">
            <a href="#" class="button-primary" @click.prevent="actionUser('save')">
                
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-gray-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                  </svg>
                
                <p x-text="__('add')+' Admin'"></p>
            </a>
        </nav>

        <!--Content-dashboard-->
        <div :class="!load.init && 'content-dashboard'">

            <!--Loading-init-->
            <div x-cloak x-show="load.init"><x-themes.basic.loading-page/></div>

            <!--Content-->
            <div x-cloak x-show="!load.init" class="relative">

                <!--Loading-get-->
                <div x-cloak x-show="load.get"><x-themes.basic.loading-content/></div>

                <!--Header-->
                <div x-cloak x-show="users?.data.length || query.get('search')" class="bg-gray-50 rounded-t-lg p-2">
                    <div class="max-w-96" @search="search($event.detail)">
                        <x-themes.basic.forms.searchbar/>
                    </div>
                </div>

                <!--User-->
                <div x-cloak x-show="users?.data.length" class="sm:px-6">
                    <template x-for="(user,index) in users?.data" :key="index">
                        <div class="flex flex-col my-2 w-full rounded border-b px-2  border-gray-200 ">
                            <div class="flex items-center">
                                <div class="flex flex-col w-full items-start py-4 gap-2">
                                    <div class="flex flex-col w-full gap-2">
                                        <div>
                                            <x-themes.basic.pages.avatar-default :image="'user.avatar'" :default="'app.defaultUser'" :title="'user.name'">
                                                @slot('content')
                                                <div class="flex flex-col items-start ">
                                                    <p  class="text-gray-600 text-start leading-none" x-text="Str.capitalize(user.name)"></p>
                                                    <div class="flex flex-col gap-2 ">
                                                        <p class="font-semibold text-sm text-gray-500" x-text="'@'+user.username"></p>
                                                        <button class="flex gap-1 button-primary"  @click="actionUser('update',user)">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                                <path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.262a1.75 1.75 0 0 0 0-2.474Z" />
                                                                <path d="M4.75 3.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h6.5c.69 0 1.25-.56 1.25-1.25V9A.75.75 0 0 1 14 9v2.25A2.75 2.75 0 0 1 11.25 14h-6.5A2.75 2.75 0 0 1 2 11.25v-6.5A2.75 2.75 0 0 1 4.75 2H7a.75.75 0 0 1 0 1.5H4.75Z" />
                                                            </svg>

                                                            <p x-text="__('edit')"></p>
                                                        </button>
                                                    </div>
                                                </div>
                                                @endslot
                                            </x-themes.basic.pages.avatar-default>
                                        </div>
                                        <div x-cloak x-show="user?.asosiasi.length"  class="w-full border border-gray-300 rounded-lg">
                                            <div class="flex flex-col gap-1 items-start">
                                                <div class="flex gap-1 items-center bg-gray-100 rounded-t-lg w-full text-gray-500 p-2 mb-2">
                                                    <div class="flex h-fit p-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                                                        </svg>
                                                    </div>
                                                    <h2 class="font-semibold">Asosiasi</h2>
                                                </div>
                                                <div class="flex flex-col gap-1 lg:grid lg:grid-cols-4 items-start p-4">
                                                    <template x-for="asosiasi in user?.asosiasi">
                                                        <div class="lg:col-span-2">
                                                            <x-themes.basic.pages.avatar-default :image="'asosiasi.logo'" :default="'app.organisationImage'" :title="'asosiasi.nama'"/>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="my-4">
                                        <a class="button-secondary" href="#" @click.prevent.stop="actionReset(user)" x-text="__('reset_password.reset')"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!--Empty-state-->
                <div x-cloak x-show="!load.get && !users?.data.length">
                    <x-themes.basic.empty-state/>
                </div>

                <!--Footer-->
                <div x-cloak x-show="users?.data.length">

                    <!--Pagination-->
                    <x-themes.basic.pagination :data="'users'" :nav="'userNav'"/>

                </div>
            </div>

        </div>
    </div>
</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('administrator',()=>({
            routes:{
                "super.admins":"/api/super/admins",
                "super.reset-password-user":"/api/super/reset-password-user"
            },
            init(){   
                this.initVar()
                this.indexUser(true)
                this.$watch('resetForms.field',e=>this.resetForms.filled=this.resetForms.fullFilled(e))
                this.$watch('forms.field',e=>this.forms.filled = this.forms.fullFilled(e))
            },
            initVar(key){

                const actions = {
                    emptyUserEdit:()=>{
                        this.userEdit = {
                            id:null,
                            original:null,
                            isEditUsername:false
                        }
                    },
                    emptyUserReset:()=>{
                        this.userReset={}
                    },
                    emptyDialog:()=>{
                        this.dialogs={
                            content:'',
                            inAction:''
                        }
                    }
                }

                Actionable(actions,key)
            },
            userNav:{
                prev(){
                    this.page.dec('users')
                    this.indexUser()
                },
                next(){
                    this.page.inc('users')
                    this.indexUser()                    
                }
            },
            users:null,
            userEdit:{},
            userReset:{},
            dialogs:{},
            load:Loader(['get','modal','init','resetPassword']),
            forms:FormRequest(['username','name']),
            resetForms:FormRequest(['password']),
            page:Page(['users']),
            query:Query(['search']),
            search(query)
            {
                this.query.set('search',query)
                this.page.init('users')
                this.indexUser()                
            },
            indexUser(fromInit=false){

                (fromInit) ? this.load.toggle('init') : this.load.toggle('get')

                let params = new URLSearchParams()

                params.append('page',this.page.value('users'))

                this.query.valued().forEach(e=>{
                   params.append(e.key,e.value) 
                })
                
                api.get(`${this.routes['super.admins']}?${params}`)
                .then(Res.statusCode(200,(res)=>this.users=res.data))
                .finally(()=>(fromInit) ? this.load.toggle('init') : this.load.toggle('get'))
            },
            addUser(){

                this.forms.bind(this.$refs.userAdmin)
                                
                const schema = z.object({
                    username:savedSchema.usernameSchema,
                    name:savedSchema.nameSchema
                }).strict();

                this.forms.bindSchema(schema)

                this.forms.execute()
                .then(data=>{
                    
                    this.load.toggle('modal')
                    
                    api.post(this.routes['super.admins'],data)
                    .then(Res.statusCode(201,()=>{
                        
                        this.cancelCreate()
                        
                        notification('',__('created_success',{name:'Admin'}))
                        
                        this.indexUser()
                    }))
                    .catch(Res.errorValidation((error)=>this.forms.checkResponse(error.errors)))
                    .finally(()=>this.load.toggle('modal'))

                })
            },
            getChanged()
            {
                let form = this.forms.field

                let old = _o.pick(this.userEdit.original,_o.keys(form))

                return JSON.stringify(old)==JSON.stringify(form)
            },
            updateUser(){

                this.forms.bind(this.$refs.userAdmin)

                const schema = z.object({
                    username:z.string().min(2).max(50).refine(..._o.values(cz.alphaDash)).optional(),
                    name:savedSchema.nameSchema
                }).strict();
                
                let form = {
                    'username':this.forms.field.username,
                    'name':this.forms.field.name
                }
                
                if(!this.userEdit.isEditUsername)
                {
                    delete form.username
                }

                const result = schema.safeParse(form)                

                if(!result.success)
                {                                       
                    return this.forms.check(result.error.flatten().fieldErrors)
                }

                let formClean = this.forms.done(result.data);
                
                this.load.toggle('modal')

                api.patch(`${this.routes['super.admins']}/${this.userEdit.id}`,formClean)
                .then( Res.statusCode(204,()=>{
                    
                    this.cancelCreate() 
                    
                    notification('',__('created_success',{name:'Admin'}))
                    
                    this.indexUser()
                    
                }))
                .catch(Res.errorValidation((error)=>this.forms.checkResponse(error.errors)))
                .finally(()=>this.load.toggle('modal'))
            },
            cancelCreate(){
                this.initVar(['emptyUserEdit','emptyDialog'])
                this.forms.reset()
                dialog.toggle()
            },
            actionUser(mode,data='')
                {
                    let available = {
                        'save':'createAdmin',
                        'update':'updateAdmin'
                    }                
                    
                    if(available.hasOwnProperty(mode))
                    {
                        if(mode=='update' && data!='')
                        {
                            this.userEdit.id = data.id
                            this.userEdit.original = _o.pick(data,['username','name'])
                            this.forms.field = _o.pick(data,['username','name'])
                        }
                        
                        dialog.toggle()
                        this.dialogs.inAction = mode
                        this.dialogs.content=available[mode]
                    }   
                },
            actionReset(user)
            {
                this.dialogs.content='resetPassword'
                this.userReset = user
                dialog.toggle()
            },
            updatePassword()
            {
                this.resetForms.bind(this.$refs.resetPasswordForm)

                const schema = z.object({
                    password:z.string().min(5)
                }).strict();

                this.resetForms.bindSchema(schema);

                this.resetForms.execute({formatted:false})
                .then(data=>{

                    let form = new FormData;

                    form.append('user',this.userReset.id)
                    form.append('password',data.password)

                    this.load.toggle('resetPassword')
                   
                    api.post(this.routes['super.reset-password-user'],form)
                    .then(Res.statusCode(204,()=>{
                        notification('',__('account_updated'))
                        this.resetForms.reset()
                        this.userReset= {}
                        dialog.toggle()
                    }))
                    .catch(Res.errorValidation((error)=>this.resetForms.checkResponse(error.errors)))
                    .finally(()=>this.load.toggle('resetPassword'))
                    
                })
            },
            formAction(){
                let available = {
                    'save':'addUser',
                    'update':'updateUser'
                }
                available.hasOwnProperty(this.dialogs.inAction) && this[available[this.dialogs.inAction]]()
            }
        }))
    })
</script>