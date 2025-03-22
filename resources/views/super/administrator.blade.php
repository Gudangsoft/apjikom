<x-themes.basic.dashboard :menu="$menu">
    <div x-data="administrator">

        <!--Dialogs-->
        <div>            
        <!--Dialogs-->
        <div>            
            <!--Create-->
            <template x-teleport="#dialog-content">
                <div x-show="dialogs.content=='createAdmin' || dialogs.content=='updateAdmin'" class="relative bg-white rounded-lg w-80">
                <div x-show="dialogs.content=='createAdmin' || dialogs.content=='updateAdmin'" class="relative bg-white rounded-lg w-80">

                    <!--Lock-form-->
                    <div x-cloak x-show="load.modal" class="absolute inset-0 items-center justify-center flex z-11 bg-gray-400/20"></div>
                    
                    <!--Form-->
                    <form @submit.prevent="formAction" x-ref="userAdmin">

                        <div class="p-5">
                            <div>
                    <!--Lock-form-->
                    <div x-cloak x-show="load.modal" class="absolute inset-0 items-center justify-center flex z-11 bg-gray-400/20"></div>
                    
                    <!--Form-->
                    <form @submit.prevent="formAction" x-ref="userAdmin">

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
                                        <p class="text-sm/6 text-gray-400" x-text="__('profile.desc',{action:__(dialogs.inAction)})"></p>
                                    </div>
                                </div>
                                
                                <!--Form-control-->
                                <div class="mt-6 grid  grid-cols-1  gap-6 sm:grid-cols-5">
                                    
                                    <div class="sm:col-span-5">
                                        <label for="username" class="input-label" x-text="__('username')"></label>
                                        <div class="mt-2 flex flex-col">
                                            <div class="flex rounded w-full">
                                                <p class="rounded-l-md flex justify-center items-center text-gray-600 w-10 bg-gray-500/20 outline-1 outline-gray-300 -outline-offset-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                        <path fill-rule="evenodd" d="M5.404 14.596A6.5 6.5 0 1 1 16.5 10a1.25 1.25 0 0 1-2.5 0 4 4 0 1 0-.571 2.06A2.75 2.75 0 0 0 18 10a8 8 0 1 0-2.343 5.657.75.75 0 0 0-1.06-1.06 6.5 6.5 0 0 1-9.193 0ZM10 7.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Z" clip-rule="evenodd" />
                                                    </svg>
                                                </p>
                                                <input type="text" :disabled="dialogs.inAction=='update' && !userEdit.isEditUsername" :class="forms.getError('username')" x-model="forms.field.username" id="username" class="input rounded-l-none!">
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
                                        <label for="fullname" class="input-label" x-text="__('fullname')"></label>
                                        <div class="mt-2">
                                <!--Header-->
                                <div class="flex gap-2 items-center py-2 border-b border-gray-200">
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
                                <div class="mt-6 grid  grid-cols-1  gap-6 sm:grid-cols-5">
                                    
                                    <div class="sm:col-span-5">
                                        <label for="username" class="input-label" x-text="__('username')"></label>
                                        <div class="mt-2 flex flex-col">
                                            <div class="flex rounded w-full">
                                                <p class="rounded-l-md flex justify-center items-center text-gray-600 w-10 bg-gray-500/20 outline-1 outline-gray-300 -outline-offset-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                        <path fill-rule="evenodd" d="M5.404 14.596A6.5 6.5 0 1 1 16.5 10a1.25 1.25 0 0 1-2.5 0 4 4 0 1 0-.571 2.06A2.75 2.75 0 0 0 18 10a8 8 0 1 0-2.343 5.657.75.75 0 0 0-1.06-1.06 6.5 6.5 0 0 1-9.193 0ZM10 7.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Z" clip-rule="evenodd" />
                                                    </svg>
                                                </p>
                                                <input type="text" :disabled="dialogs.inAction=='update' && !userEdit.isEditUsername" :class="forms.getError('username')" x-model="forms.field.username" id="username" class="input rounded-l-none!">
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
                            <button type="button"  @click="cancelCreate" class="button-optional" x-text="__('cancel')"></button>
                            <button type="submit" class="button-primary">
                                <div x-cloak x-show="load.modal" class="loading loading-sm loading-bars"></div>
                                <p  x-text="__(dialogs.inAction)"></p>
                            </button>
                        </div>
                    </form>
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
                            <button type="button"  @click="cancelCreate" class="button-optional" x-text="__('cancel')"></button>
                            <button type="submit" class="button-primary">
                                <div x-cloak x-show="load.modal" class="loading loading-sm loading-bars"></div>
                                <p  x-text="__(dialogs.inAction)"></p>
                            </button>
                        </div>
                    </form>
                </div>
            </template>

        </div>

        <!--Main Navigation-->
        <!--Main Navigation-->
        <nav class="flex gap-3">
            <a href="#" class="button-primary" @click.prevent="actionUser('save')">
                
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-gray-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                  </svg>
                
                <p x-text="__('add')+' Admin'"></p>
            </a>
        </nav>

        <!--Lists-->
        <div :class="!load.init&&'outline-1'" class="my-4 outline-gray-300 rounded-lg">
        <!--Lists-->
        <div :class="!load.init&&'outline-1'" class="my-4 outline-gray-300 rounded-lg">

            <!--Loading-init-->
            <div x-cloak x-show="load.init">
            <!--Loading-init-->
            <div x-cloak x-show="load.init">
                <x-themes.basic.loading-page></x-themes.basic.loading-page>
            </div>

            <div x-cloak x-show="!load.init" class="relative">

                <!--Loading-get-->

                <div x-cloak x-show="load.get">
                    <x-themes.basic.loading-content></x-themes.basic.loading-content>
                </div>
            <div x-cloak x-show="!load.init" class="relative">

                <!--Loading-get-->

                <div x-cloak x-show="load.get">
                    <x-themes.basic.loading-content></x-themes.basic.loading-content>
                </div>

                <!--Header-->
                <div x-cloak x-show="users?.data.length || userQuery.search" class="bg-gray-100/20 rounded-t-lg p-2">
                    <div class="flex gap-3">
                        <input type="text" x-model="userQuery.search" class="input max-w-64">
                        <button x-show="userQuery.search" @click="clear" class="button-optional" x-text="__('clear')"></button>
                        <button @click.prevent="search" class="button-primary gap-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-gray-600">
                                <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                              </svg>
                            <p  x-text="__('search')"></p>
                        </button>
                    </div>
                </div>

                <!--User-->
                <div x-cloak x-show="users?.data.length" class="bg-white p-6">
                <div x-cloak x-show="users?.data.length" class="bg-white p-6">
                    <template x-for="(user,index) in users?.data" :key="index">
                        <button @click="actionUser('update',user)" class="flex flex-col my-2 w-full hover:cursor-pointer hover:shadow-sm rounded border-b px-2  border-gray-200 ">
                            <div class="flex justify-between items-center">
                                <div class="flex py-4 gap-2 ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-700">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    
                                    <div class="flex flex-col items-start">
                                        <p class="font-bold text-gray-800" x-text="user.name"></p>
                                        <p class="text-gray-600 text-sm" x-text="'@'+user.username"></p>
                                    </div>
                                </div>
                                <div class="text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>     
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="flex py-4 gap-2 ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-700">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    
                                    <div class="flex flex-col items-start">
                                        <p class="font-bold text-gray-800" x-text="user.name"></p>
                                        <p class="text-gray-600 text-sm" x-text="'@'+user.username"></p>
                                    </div>
                                </div>
                                <div class="text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>     
                                </div>
                            </div>
                        </button>
                    </template>
                </div>

                <!--Empty-state-->
                <!--Empty-state-->
                <div x-cloak x-show="!load.get && !users?.data.length" class="w-full bg-white p-[10%] py-[40%] md:p-[20%] flex justify-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m6 4.125 2.25 2.25m0 0 2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    </svg>
                    <h1 class="text-gray-700 font-normal text-sm md:font-semibold" x-text="__('empty')"></h1>
                </div>

                <!--Footer-->
                <!--Footer-->
                <div x-cloak x-show="users?.data.length">

                    <!--Pagination-->

                    <!--Pagination-->
                    <div class="bg-gray-100">
                        <div class="mx-auto max-w-none">
                            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                                
                                <nav class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6" aria-label="Pagination">
                                    <div class="hidden sm:block">
                                        <p class="text-sm text-gray-700" x-text="__('nav_show',{from:users?.from,to:users?.to,total:users?.total})"></p>
                                    </div>
                                    <div class="flex flex-1 justify-between sm:justify-end">
                                        <a href="#" x-show="users?.current_page!==1" @click.prevent="prev" class="relative inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-offset-0" x-text="__('previous')"></a>
                                        <a href="#" x-show="users?.current_page<users?.last_page" @click.prevent="next" class="relative ml-3 inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-offset-0" x-text="__('next')"></a>
                                    </div>
                                </nav>
                                                            
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </div>
           
    </div>
</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('administrator',()=>({
            init(){   
                this.indexUser(true)
                this.indexUser(true)
            },
            userQuery:{
                search:'',
                currentPage:1
            },
            users:null,
            userEdit:{
                id:null,
                isEditUsername:false
            },
            dialogs:{
                content:'',
                inAction:'',
            },
            load:Loader(['get','modal','init']),
            userEdit:{
                id:null,
                isEditUsername:false
            },
            dialogs:{
                content:'',
                inAction:'',
            },
            load:Loader(['get','modal','init']),
            forms:FormRequest(['username','name']),
            prev(){
                this.userQuery.currentPage--
                this.indexUser()
            },
            next(){
                this.userQuery.currentPage++
                this.indexUser()
            },
            search(){
                this.userQuery.currentPage=1
                this.indexUser()
            },
            clear()
            {
                this.userQuery.search = ''
                this.indexUser()
            },
            indexUser(fromInit=false){

                (fromInit) ? this.load.toggle('init') : this.load.toggle('get')

                let params = new URLSearchParams()

                params.append('page',this.userQuery.currentPage)

                if(this.userQuery.search!=='')
                {
                    params.append('search',this.userQuery.search)
                }
                
                api.useResponse(Res.statusCode(200,(res)=>this.users = res.data))
                .get(`/api/super/admin?${params}`)
                .finally(()=>(fromInit) ? this.load.toggle('init') : this.load.toggle('get'))
            },
            indexUser(fromInit=false){

                (fromInit) ? this.load.toggle('init') : this.load.toggle('get')

                let params = new URLSearchParams()

                params.append('page',this.userQuery.currentPage)

                if(this.userQuery.search!=='')
                {
                    params.append('search',this.userQuery.search)
                }
                
                api.useResponse(Res.statusCode(200,(res)=>this.users = res.data))
                .get(`/api/super/admin?${params}`)
                .finally(()=>(fromInit) ? this.load.toggle('init') : this.load.toggle('get'))
            },
            addUser(){

                const schema = Joi.object({
                    username:Joi.string().required().min(3).max(100).alphaDash().label(__('username')),
                    name:Joi.string().required().min(2).max(50).fullName().label(__('fullname')) 
                })           
                
                const {error,value} = schema.validate(this.forms.field,{abortEarly:false})

               if(error) return this.forms.check(error.details)

                let form = this.forms.done(value);

                this.load.toggle('modal')
                this.load.toggle('modal')
                
                api.post('/api/super/admin',form)
                .then(Res.statusCode(201,()=>{

                    this.cancelCreate()
                    
                    notification('',__('created_success',{name:'Admin'}))

                    this.indexUser()
                }))
                .catch(Res.errorValidation((error)=>{
                    this.forms.checkResponse(error.errors)
                    
                    notification('',__('action_failed'),'warning')        
                }))
                .finally(()=>{
                        
                    this.load.toggle('modal')
                    this.load.toggle('modal')

                })
            },
            updateUser(){
                const schema = Joi.object({
                    username:Joi.string().optional().min(3).max(100).alphaDash().label(__('username')),
                    name:Joi.string().required().min(2).max(50).fullName().label(__('fullname')) 
                })  
                
                let form = {
                    'username':this.forms.field.username,
                    'name':this.forms.field.name
                }
                
                if(!this.userEdit.isEditUsername)
                if(!this.userEdit.isEditUsername)
                {
                    delete form.username
                }
                
                const {error,value} = schema.validate(form,{abortEarly:false})

                if(error) return this.forms.check(error.details)

                let formClean = this.forms.done(value);

                this.load.toggle('modal')
                this.load.toggle('modal')

                api.patch(`/api/super/admin/${this.userEdit.id}`,form)
                api.patch(`/api/super/admin/${this.userEdit.id}`,form)
                .then( Res.statusCode(204,()=>{
                    
                    this.cancelCreate() 
                    this.cancelCreate() 
                    
                    notification('',__('created_success',{name:'Admin'}))
                    
                    this.indexUser()
                    
                }))
                .catch( Res.errorValidation((error)=>{         
                    
                    this.forms.checkResponse(error.errors)
                    
                    notification('',__('action_failed'),'warning')
                }))
                .finally(()=>this.load.toggle('modal'))
                .finally(()=>this.load.toggle('modal'))
            },
            cancelCreate(){
                this.userEdit.isEditUsername = false
                this.userEdit.id= null
                this.userEdit.isEditUsername = false
                this.userEdit.id= null
                this.forms.reset()
                this.$refs.userAdmin.reset()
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
                        if(data!='')
                        {
                            this.userEdit.id = data.id
                            this.forms.field.name = data.name 
                            this.forms.field.username = data.username 
                        }
                        
                        dialog.toggle()
                        this.dialogs.inAction = mode
                        this.dialogs.content=available[mode]
                    }   
                },
                {
                    let available = {
                        'save':'createAdmin',
                        'update':'updateAdmin'
                    }                
                    
                    if(available.hasOwnProperty(mode))
                    {
                        if(data!='')
                        {
                            this.userEdit.id = data.id
                            this.forms.field.name = data.name 
                            this.forms.field.username = data.username 
                        }
                        
                        dialog.toggle()
                        this.dialogs.inAction = mode
                        this.dialogs.content=available[mode]
                    }   
                },
            formAction(){
                let available = {
                    'save':'addUser',
                    'update':'updateUser'
                }
                available.hasOwnProperty(this.dialogs.inAction) && this[available[this.dialogs.inAction]]()
                available.hasOwnProperty(this.dialogs.inAction) && this[available[this.dialogs.inAction]]()
            }
        }))
    })
</script>