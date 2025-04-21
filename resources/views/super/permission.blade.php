<x-themes.basic.dashboard :menu="$menu">

<div x-data="permission">
    <!--Main navigation-->
    <div class="flex items-center justify-center">
        <div class="bg-white rounded-lg outline-1 outline-gray-200 px-3 py-1 flex gap-4">
            <!--Role-->
            <div x-data="{open:false}" @click.outside="open=false" class="relative">
                <button @click="open=!open" :class="config.action=='role' && 'bg-gray-100'" class="font-semibold text-gray-600 rounded-lg hover:bg-gray-100 hover:cursor-pointer p-1 px-2">Roles</button>
                <ul x-cloak x-show="open" class="absolute -left-3 z-9 shadow bg-white w-32 my-2 p-2 flex flex-col gap-2 rounded-lg outline-1 outline-gray-200">
                    <template x-for="roleUser in roles" :key="roleUser.id">
                        <li @click="makeBy('role',roleUser.name,roleUser.id),open=false" class="hover:bg-gray-100 rounded p-2 text-sm hover:cursor-pointer" x-text="humanize(roleUser.name)"></li>
                    </template>
                </ul>
            </div>
            
            <!--User-->
            <div x-data="{open:false}" @click.outside="open=false" class="relative">
                <button  :class="config.action=='user' && 'bg-gray-100'" @click="open=!open" class="font-semibold text-gray-600 rounded-lg hover:bg-gray-100 hover:cursor-pointer p-1 px-2">Users</button>
                <ul x-cloak x-show="open" class="absolute -left-3 z-9 shadow bg-white w-32 my-2 p-2 flex flex-col gap-2 rounded-lg outline-1 outline-gray-200">
                    <template x-for="roleUser in roles" :key="roleUser.id">
                        <li @click="makeBy('user',roleUser.name),open=false" class="hover:bg-gray-100 rounded p-2 text-sm hover:cursor-pointer" x-text="humanize(roleUser.name)"></li>
                    </template>
                </ul>
            </div>
            
            <!--Ban-->
            <div x-data="{open:false}" @click.outside="open=false" class="relative">
                <button :class="config.action=='restrict' && 'bg-red-50'" @click="open=!open" class="font-semibold text-red-400 rounded-lg hover:bg-red-50 hover:cursor-pointer p-1 px-2">Restrict</button>
                <ul x-cloak x-show="open" class="absolute -left-3 z-9 shadow bg-white w-32 my-2 p-2 flex flex-col gap-2 rounded-lg outline-1 outline-gray-200">
                    <template x-for="roleUser in roles" :key="roleUser.id">
                        <li @click="makeBy('restrict',roleUser.name),open=false" class="hover:bg-gray-100 rounded p-2 text-sm hover:cursor-pointer" x-text="humanize(roleUser.name)"></li>
                    </template>
                </ul>
            </div>
        </div>
    </div>
    
    <!--List Permission-->
    <div x-cloak x-show="showLists">
        
        <!--Loading-savedPermission-init-->
        
        <div x-cloak x-show="load.savedPermission && initial">
            <x-themes.basic.loading-page></x-themes.basic.loading-page>
        </div>
        
        <!--Content-->
        <div x-cloak x-show="!initial" class="p-4 my-6 rounded bg-white outline-1 outline-gray-300 relative">
            
            <!--Loading-savedPermission-->
            
            <div x-cloak x-show="load.savedPermission && !initial">
                <x-themes.basic.loading-content></x-themes.basic.loading-content>
            </div>
            
            <!--Filter navigation-->
            <div class="flex items-end justify-end">
                <select @change="fetchSavedPermission" x-model="actionFilter" class="text-gray-600 hover:cursor-pointer text-sm border-gray-200 rounded mb-3">
                    <option value="all" x-text="__('all')"></option>
                    <option value="roles">Roles</option>
                    <option value="users">Users</option>
                    <option value="restrict">Restrict</option>
                </select>
            </div>
            
            <!--List-->
            <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-6 gap-2 my-4">
                <template x-for="permission in readablePermission">
                    <div :class="permission['action']=='restrict' && 'outline-red-300'" class="outline-1 outline-gray-300 rounded">
                        <button @click="shortcutTo(permission)" class="hover:cursor-pointer p-2 w-full">
                            <div class="flex gap-2">
                                <p :class="permission['action']=='restrict' && 'text-red-400'" class="font-semibold text-gray-600" x-text="humanize(permission['action'])"></p>
                                <span x-cloak x-show="permission['type']!='role'">
                                    <p class="text-sm bg-indigo-100 text-indigo-900 rounded-full px-2" x-text="permission['name']"></p>
                                </span>
                            </div>
                            <p class="text-gray-800 py-2 text-start" x-text="Str.limit(permission['nameUser'],15)"></p>
                        </button>
                    </div>
                </template>
            </div>
            
            <!--Empty-state-->
            <div x-cloak x-show="!load.savedPermission && !savedPermission?.data.length" class="w-full rounded-lg bg-white p-[10%] py-[40%] md:p-[20%] flex justify-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m6 4.125 2.25 2.25m0 0 2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
                <h1 class="text-gray-700 font-normal text-sm md:font-semibold" x-text="__('form.empty')"></h1>
            </div>
            
            <!--Footer-->
            <div x-cloak x-show="savedPermission?.data.length">
                
                <!--Pagination-list-->
                <div class="bg-gray-100">
                    <div class="mx-auto max-w-none">
                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                            
                            <nav class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6" aria-label="Pagination">
                                <div class="hidden sm:block">
                                    <p class="text-sm text-gray-700" x-text="__('pagination.nav_show',{from:savedPermission?.from,to:savedPermission?.to,total:savedPermission?.total})"></p>
                                </div>
                                <div class="flex flex-1 justify-between sm:justify-end">
                                    <a href="#" x-show="savedPermission?.current_page!==1" @click.prevent="prev('savedPermission')" class="relative inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-offset-0" x-text="__('pagination.previous')"></a>
                                    <a href="#" x-show="savedPermission?.current_page<savedPermission?.last_page" @click.prevent="next('savedPermission')" class="relative ml-3 inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-offset-0" x-text="__('pagination.next')"></a>
                                </div>
                            </nav>
                            
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
        
    </div>
    
    <!--list users-->
    <div >
        
        <div x-cloak x-show="picking && (config.type=='user' || config.type=='restrict')" :class="users==null && 'outline-none!'"  class="my-4 outline-1 outline-gray-300 rounded-lg">
            
            <div class="relative">
                
                <!--Loading-get-->
                
                <div x-cloak x-show="load.get">
                    <x-themes.basic.loading-content></x-themes.basic.loading-content>
                </div>
                
                <!--Header-->
                <div x-cloak x-show="users?.data.length || userQuery.search"  class="bg-gray-100/20 rounded-t-lg p-2 flex flex-col gap-3 sm:flex-row sm:justify-between">
                    <div class="flex gap-3 order-2 md:order-1">
                        <input type="text" x-model="userQuery.search" class="input max-w-64">
                        <button x-show="userQuery.search" @click="clear" class="button-optional" x-text="__('form.clear')"></button>
                        <button @click.prevent="search" class="button-primary gap-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-gray-600">
                                <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                            </svg>
                            <p  x-text="__('form.search')"></p>
                        </button>
                    </div>
                    <div class="order-1 sm:order-2">
                        <button @click="cancelPick" class="button-accent-red w-full">Cancel</button>
                    </div>
                </div>
                
                <!--User-->
                <div x-cloak x-show="users?.data.length" class="bg-white p-6">
                    
                    <!--View mode-->
                    <div class="flex items-center bg-white justify-between outline-1 outline-gray-300 rounded my-3 py-2 px-1">
                        <h2 class="px-3 text-gray-600 font-semibold" x-text="humanize(config.name)"></h2>
                        <div class="flex items-center justify-end gap-x-1">
                            <p class="text-gray-500 text-sm">View</p>
                            <div class="flex gap-x-2">
                                <button @click="switchMode('list')" :class="dataView.mode=='list' && 'text-gray-500  bg-gray-200'" class="text-gray-400 rounded p-1 hover:cursor-pointer hover:bg-gray-200 hover:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                                    </svg>
                                    
                                </button>
                                <div class="w-px h-6 bg-gray-300"></div>
                                <button @click="switchMode('grid')" :class="dataView.mode=='grid' && 'text-gray-500  bg-gray-200'" class="text-gray-400 rounded p-1 hover:cursor-pointer hover:bg-gray-200 hover:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                    
                                </button>
                            </div>
                            <div class="mx-3 text-gray-600">
                                <span x-text="userQuery.perPage"></span>
                            </div>
                        </div>
                    </div>
                    <!--List-->
                    <div  x-show="dataView.mode=='list'" >
                        <template x-for="(user,index) in users?.data" :key="index">
                            <button @click="pickThis(user)" class="flex flex-col my-2 w-full hover:cursor-pointer hover:shadow-sm rounded border-b px-2  border-gray-200 ">
                                <div class="flex justify-between w-full items-center">
                                    <div class="flex py-4 gap-2  w-[90%] md:flex-1">
                                        <svg class="size-6 text-gray-700 min-w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        
                                        <div class="flex flex-col items-start">
                                            <p class="font-bold text-gray-800 h-6 text-start" x-text="Str.limit(user.name,15)"></p>
                                            <p class="text-gray-600 text-sm" x-text="Str.truncate(getIdentifier(user),25)"></p>
                                        </div>
                                    </div>
                                    <div class="w-[10%] flex-grow md:flex-1 md:flex md:justify-end">
                                        <div class="circle"></div>
                                    </div>
                                </div>
                            </button>
                        </template>
                    </div>
                    
                    <!--Grid-->
                    <div x-show="dataView.mode=='grid'"  class="grid grid-cols-1 md:grid-cols-4 md:gap-2">
                        <template x-for="(user,index) in users?.data" :key="index">
                            <button @click="pickThis(user)" class="flex flex-col my-2 py-2 w-full hover:cursor-pointer hover:shadow-sm rounded border border-gray-200 ">
                                <div class="flex justify-between w-full items-center">
                                    <div class="flex items-center w-[90%] ">
                                        <svg class="size-6 text-gray-700 min-w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        
                                        <div class="flex flex-col flex-wrap items-start w-full">
                                            <p class="font-bold  text-gray-800 h-6 text-start line-clamp-1" x-text="Str.limit(user.name,15)"></p>
                                            <p class="text-gray-600  text-sm " x-text="Str.truncate(getIdentifier(user),25)"></p>
                                        </div>
                                    </div>
                                    <div class="w-[10%] flex-grow ">
                                        <div class="circle"></div>
                                    </div>
                                </div>
                            </button>
                        </template>
                    </div>
                    
                </div>
                
                <!--Empty-state-->
                <div x-cloak x-show="!load.get && !users?.data.length" class="w-full rounded-lg bg-white p-[10%] py-[40%] md:p-[20%] flex justify-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m6 4.125 2.25 2.25m0 0 2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    <h1 class="text-gray-700 font-normal text-sm md:font-semibold" x-text="__('form.empty')"></h1>
                </div>
                
                <!--Footer-->
                <div x-cloak x-show="users?.data.length">
                    
                    <!--Pagination-user-->
                    <div class="bg-gray-100">
                        <div class="mx-auto max-w-none">
                            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                                
                                <nav class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6" aria-label="Pagination">
                                    <div class="hidden sm:block">
                                        <p class="text-sm text-gray-700" x-text="__('pagination.nav_show',{from:users?.from,to:users?.to,total:users?.total})"></p>
                                    </div>
                                    <div class="flex flex-1 justify-between sm:justify-end">
                                        <a href="#" x-show="users?.current_page!==1" @click.prevent="prev('user')" class="relative inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-offset-0" x-text="__('pagination.previous')"></a>
                                        <a href="#" x-show="users?.current_page<users?.last_page" @click.prevent="next('user')" class="relative ml-3 inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus-visible:outline-offset-0" x-text="__('pagination.next')"></a>
                                    </div>
                                </nav>
                                
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            
        </div>
        
    </div>
    
    <!--Configuration-->
    <div x-cloak x-show="config.groupId && config.typeId" :class="dangerZone() && 'outline-red-600'" class="bg-white rounded-lg outline-gray-300 outline-1 relative">
        
        <!--Loading-configuration-->
        
        <div x-cloak x-show="load.configuration">
            <x-themes.basic.loading-content></x-themes.basic.loading-content>
        </div>
        
        <!--Header-->
        <div class="flex flex-col md:flex-row justify-between p-4 mt-5">
            <p class="font-semibold text-gray-800">
                <span :class="dangerZone() && 'text-red-600'" x-text="dangerZone() ?__('restriction'):__('configuration')"></span> 
                <span :class="dangerZone() && 'bg-red-50 text-red-700'"  class="bg-indigo-100 mx-2 text-indigo-900 text-sm rounded px-2 py-1" x-text="`${humanize(config.name)} - ${humanize(config.nameUser)}`"></span>
            </p>  
            <div x-cloak x-show="resetId" class="my-2 flex justify-end">
                <button @click="resetPermission" class="button-accent-red">Reset</button>
            </div>
        </div>
        
        <!--List Permission-->
        <div class="grid p-4 mt-0 my-5 gap-3 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 my-4">
            <template x-for="(actions, group) in permissions" :key="group">
                <div class="outline-1 outline-gray-200 rounded">
                    <div class="flex items-center justify-between bg-gray-100 p-2">
                        <h2 class="" x-text="humanize(group.charAt(0).toUpperCase() + group.slice(1))"></h2>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM6.75 9.25a.75.75 0 0 0 0 1.5h4.59l-2.1 1.95a.75.75 0 0 0 1.02 1.1l3.5-3.25a.75.75 0 0 0 0-1.1l-3.5-3.25a.75.75 0 1 0-1.02 1.1l2.1 1.95H6.75Z" clip-rule="evenodd" />
                        </svg>
                        
                    </div>
                    <ul class="m-4 flex flex-col gap-2">
                        <!-- Loop through actions -->
                        <template x-for="action in actions" :key="_o.values(action)[0]">
                            <li class="flex gap-3 items-center ">
                                <input :id="_o.values(action)[0]" type="checkbox" x-model="config.selected" :value="_o.values(action)[0]">
                                <label class="hover:cursor-pointer" :for="_o.values(action)[0]">
                                    <span class="text-sm text-gray-700" x-text="humanize(_o.keys(action)[0])"></span>
                                </label>
                            </li>
                        </template>
                    </ul>
                </div>
            </template>
        </div>
        
        <!--Action-->
        <div class="flex gap-5 p-4 my-4 border-t border-gray-200 justify-end bg-gray-100 p-0">
            <button @click="cancel" class="button-optional">Cancel</button>
            <button @click="apply" class="button-primary">Apply</button>
        </div>
        
    </div>
    
</div>

</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('permission',()=>({
            routes:{
                "super.admins":"/api/super/admins",
                "super.roles":"/api/super/roles",
                "super.groups":"/api/super/groups",
                "super.accounts":"/api/super/accounts",
                "super.permissions":"/api/super/permissions",
                "super.permission-actions":"/api/super/permission-actions",
                "super.permission.show":"/api/super/permission-show",
                "super.permission.destroy":"/api/super/permission-reset",
                "super.permission-role":"/api/super/permission-role",
                "super.permission-user":"/api/super/permission-user",
                "super.permission-account":"/api/super/permission-account",
                "super.permission-restrict-user":"/api/super/permission-restrict-user",
                "super.permission-restrict-account":"/api/super/permission-restrict-account"
            },
            async init()
            {
                this.initial=true
                this.initVar()
                await this.fetchSavedPermission()
                this.fetchGroup()
                this.fetchRole()
                this.fetchPermission()                
                
                this.$watch('configured',value=>{
                    if(value.length){
                        this.config.selected = value
                    }
                })

                this.$watch('dataView.limit',value=>{
                    this.userQuery.perPage = value
                    this.userQuery.currentPage=1
                    this.pickUser()
                })
            },
            initVar(key)
            {

                const actions = {
                    config:()=>{
                        this.config={
                            action:'',//role | user | restrict
                            type:'', //role | user 
                            name:'',//administrator or account
                            groupId:'',
                            typeId:'',
                            selected:[],
                            nameUser:'',
                    }
                    },
                    configuredEmpty:()=>this.configured=[],
                    resetId:()=>this.resetId=null,
                    emptyQuery:()=>{
                        this.userQuery={
                            search:'',
                            currentPage:1,
                            perPage:10
                        }
                    },
                    emptyUser:()=>this.users=null,
                    picking:()=>this.picking=false,
                    emptyLists:()=>{
                        this.savedPermission = null
                        this.readablePermission= []
                    },
                    emptyQueryLists:()=>{
                        this.savedPermissionQuery = {
                            currentPage:1,
                            perPage:20
                        }
                    },
                    showListing:()=>this.showLists=true
                }

                Actionable(actions,key)

            },
            setConfig(action,type,name,groupId,typeId,nameUser)
            {
                let config = {}

                config['action']=action
                config['type']=type
                config['name']=name
                config['groupId']=groupId
                config['typeId']=typeId
                config['nameUser']=nameUser

                return config
            },
            util:{
                action(permission){
                    if (!permission.grant) return 'restrict';
                    if (permission.permission_role) return 'role';
                    return 'user'
                },
                type(permission){
                    return permission.permission_role ? 'role' : 'user';
                },
                name(permission){
                    if(permission.permission_role) return 'role';
                    if(permission.permission_user) return 'administrator';
                    if(permission.permission_account) return 'account';
                },
                nameUser(permission)
                {
                    let available = ['permission_role','permission_user','permission_account']

                    for(let x of available)
                    {
                        if(permission[x]){return permission[x]['name']}                 
                    }
                }
            },
            makeReadablePermision(permission)
            {
                let result =[]

                if(permission.length)
                {
                    for(data of permission)
                    {
                       result.push(this.setConfig(
                        this.util.action(data),
                        this.util.type(data),
                        this.util.name(data),
                        data.group_permission_id,
                        data.permission_type,
                        this.humanize(this.util.nameUser(data))
                       ))
                    }    
                }

                this.readablePermission = result
            },  
            initial:true,
            permissions:[],
            roles:[],
            groups:[],
            configured:[],
            users:null,
            userQuery:{},
            config:{},
            savedPermission:null,
            readablePermission:[],
            actionFilter:'all',
            dataView:{
                limit:10,
                mode:'list'
            },
            load:Loader(['get','savedPermission','configuration']),
            makeBy(type,name,typeId)
            {
                let available = ['role','user','restrict']

                if(!available.includes(type) || !this.groups.length || !this.roles.length)return
                
                this.cancel()

                this.showLists = false

                /** set action */

                this.config.action = type

                /** Set type */

                this.config.type = type == 'role' ? 'role' : 'user';

                /**set groupId */
                
                this.config.groupId = this.groups.filter(e=>_o.values(e)?.includes(this.config.type))?.[0]?.id ?? ''

                if(type=='role')
                {
                    this.fetchConfig(this.config.groupId,typeId);
                    this.config.typeId = typeId
                    this.config.name = 'role'
                    this.config.nameUser = name
                }

                if(type=='user' || type=='restrict')
                {
                    this.config.name = name
                    this.pickUser()
                }         
            },
            async pickUser()
            {
                if(this.config.name == '') return;
                
                this.config.name=='administrator' && await this.fetchAdmin()

                this.config.name=='account' && await this.fetchAccount()

                this.picking = true
                
            },
            pickThis(user)
            {
                this.initVar(['emptyUser','emptyQuery','picking'])

                this.config.typeId = user.id

                this.config.nameUser = user.name

                this.fetchConfig(this.config.groupId,user.id);

            },
            shortcutTo(permission)
            {
                
                this.cancel()

                this.showLists = false                

                /** set action */

                this.config.action = permission.action

                /** Set type */

                this.config.type = permission.type

                /**set groupId */
                
                this.config.groupId = permission.groupId

                /**set typeId */
                
                this.config.typeId = permission.typeId

                /** Set name */

                this.config.name = permission.name

                /** Set nameUser */

                this.config.nameUser = permission.nameUser                

                this.fetchConfig(permission.groupId,permission.typeId)
                
            },
            cancelPick()
            {
                this.cancel()
            },
            cancel()
            {
                this.initVar(['config','configuredEmpty','resetId','emptyQuery','emptyUser','picking','showListing'])
            },
            apply()
            { 
                /** Assembly endpoint */

                let endpoint = ''

                let route = {
                    'role':`${this.routes['super.permission-role']}/${this.config.groupId}/${this.config.typeId}`,
                    'user':{
                        'administrator':`${this.routes['super.permission-user']}/${this.config.groupId}/${this.config.typeId}`,
                        'account':`${this.routes['super.permission-account']}/${this.config.groupId}/${this.config.typeId}`
                    },
                    'restrict':{
                        'administrator':`${this.routes['super.permission-restrict-user']}/${this.config.groupId}/${this.config.typeId}`,
                        'account':`${this.routes['super.permission-restrict-account']}/${this.config.groupId}/${this.config.typeId}`
                    }
                };

                endpoint += route[this.config.action]?.[this.config.name] ?? route[this.config.action] ?? '';

                if(!this.config.selected.length)return                

                let form = new FormData;

                form.append('value',JSON.stringify(this.config.selected));                

                api.post(endpoint,form)
                .then(Res.statusCode(201,()=>{
                    notification('',__('created_success',{name:__('permission')}))
                    this.fetchSavedPermission()
                }))
                .finally(()=>this.initVar())
                
            }, 
            formatedForm(data)
            {
                return data.reduce((acc, perm) => {
                        const [group, action] = perm.split("@");
                        
                        if (!acc[group]) {
                            acc[group] = [];
                        }
                        
                        acc[group].push({ [action]: perm });
                        
                        return acc;
                    }, {});
            },
            dangerZone()
            {
                return this.config.action == 'restrict'
            },
            humanize(key)
            {
                return key
                .replace(/([a-z])([A-Z])/g, "$1 $2")
                .replace(/^./, str => str.toUpperCase()); 
            },
            prev(target)
            {
                if(target == 'savedPermission')
                {
                    this.savedPermissionQuery.currentPage--
                    this.fetchSavedPermission(false)
                }

                if(target=='user')
                {
                    this.userQuery.currentPage--
                    this.pickUser()
                }
            },
            next(target)
            {
                if(target == 'savedPermission')
                {
                    this.savedPermissionQuery.currentPage++
                    this.fetchSavedPermission(false)
                }


                if(target=='user')
                {

                    this.userQuery.currentPage++
                    this.pickUser()
                }
            },
            search()
            {
                this.userQuery.currentPage=1
                this.pickUser()
            },
            clear()
            {
                this.userQuery.search = ''
                this.initVar(['emptyUser'])
                this.pickUser()
            },
            getIdentifier(user)
            {                
                return this.config.name == 'administrator' ? '@'+user.username : user.email
            },
            switchMode(mode)
            {
                let available = {
                    'list':{limit:10,mode:'list'},
                    'grid':{limit:20,mode:'grid'}
                }

                this.dataView = _o.keys(available).includes(mode) && available[mode] 

            },
            fetchAdmin()
            {
                let params = new URLSearchParams()

                params.append('page',this.userQuery.currentPage)

                params.append('per_page',this.userQuery.perPage)

                if(this.userQuery.search!=='')
                {
                    params.append('search',this.userQuery.search)
                }

                this.load.toggle('get')
                
                api.get(`${this.routes['super.admins']}?${params}`)
                .then(Res.statusCode(200,(res)=>this.users=res.data))
                .finally(()=>this.load.toggle('get'))
            },  
            fetchAccount()
            {
                let params = new URLSearchParams()

                params.append('page',this.userQuery.currentPage)

                this.load.toggle('get')

                if(this.userQuery.search!=='')
                {
                    params.append('search',this.userQuery.search)
                }
                
                api.get(`${this.routes['super.accounts']}?${params}`)
                .then(Res.statusCode(200,(res)=>this.users=res.data))
                .finally(()=>this.load.toggle('get'))
            }, 
            fetchRole()
            {
                api.get(this.routes['super.roles']).then(Res.statusCode(200,res=>this.roles=res.data.data))
            },
            fetchConfig(groupId,typeId)
            {
                let endpoint = `${this.routes['super.permission.show']}/${groupId}/${typeId}`

                if(this.config.action == 'restrict')
                {
                    endpoint+='?deny'
                }   
                
                this.load.toggle('configuration')

                api.get(endpoint).then(Res.statusCode(200,res=>{
                    this.configured=JSON.parse(res.data.data.value)
                    this.resetId = res.data.data.id
                }))
                .finally(()=>this.load.toggle('configuration'))
            },
            fetchGroup()
            {
                api.get(this.routes['super.groups']).then(Res.statusCode(200,res=>this.groups=res.data.data))
            },
            fetchPermission()
            {
                api.get(this.routes['super.permission-actions'])
                .then(Res.statusCode(200,res=>this.permissions = this.formatedForm(res.data.data)))
            },
            fetchSavedPermission(init=true)
            {
                if(init){
                    this.savedPermissionQuery.currentPage=1
                }

                let url = this.routes['super.permissions']

                let action  = new URLSearchParams()

                action.append('page',this.savedPermissionQuery.currentPage)

                action.append('per_page',this.savedPermissionQuery.perPage)

                if(this.actionFilter!=='all')
                {
                   action.append('action',this.actionFilter.toLocaleLowerCase()) 
                }

                let queryString = action.toString();

                let finalUrl = queryString ? `${url}?${queryString}` : url;

                this.load.toggle('savedPermission')

                api.get(finalUrl)
                .then(Res.statusCode(200,res=>{
                    this.savedPermission = res.data.data
                    this.makeReadablePermision(res.data.data.data)
                    
                }))
                .finally(()=>{
                    this.load.toggle('savedPermission')
                    this.initial = false;
                })
            },
            resetPermission()
            {
                let id = this.resetId
                api.delete(`${this.routes['super.permission.destroy']}/${id}`)
                .then(Res.statusCode(204,()=>{
                   notification('',__('deleted_success'))
                   this.initVar()
                   this.fetchSavedPermission()
                }))
            }
        }))
    })
</script>