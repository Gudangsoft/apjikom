@once
@push('scripts')
<script src="{{ asset('assets/js/Sortable.min.js') }}"></script>
@endpush
@endonce
<x-themes.basic.dashboard :menu="$menu">
<div x-data="websiteController" class="main-area">

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>
    
    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard content-nonav">

        <!--List-asosiasi-->
        <div  x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <div @refresh="fetchAsosiasi()">
                <x-themes.basic.pages.asosiasi-list x-bind="dataAsosiasi">
                    <x-slot:content>

                        <div class="card-navigation">
                            <div class="flex gap-1 overflow-scroll scroll-container overflow-y-hidden">
                                <button class="button-primary" @click="actionNavigation('menu.show',data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                      </svg>                                      
                                    
                                    <span class="whitespace-nowrap">Menu</span>
                                </button>
                                <button class="button-primary" @click="actionNavigation('menu.show',data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                                    </svg>
                                    
                                    <span class="whitespace-nowrap">Page</span>
                                </button>
                                <button class="button-primary" @click="actionNavigation('menu.show',data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                                      </svg>                                      
                                    
                                    <span class="whitespace-nowrap">Artikel</span>
                                </button>
                                <button class="button-primary" @click="actionNavigation('menu.show',data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                      </svg>                                                                         
                                    
                                    <span class="whitespace-nowrap">Konfigurasi</span>
                                </button>
                            </div>
                            
                        </div>
                    </x-slot:content>
                </x-themes.basic.pages.asosiasi-list>
            </div>
                
        </div>

        <!--Menu-->
        <div x-cloak x-show="panel.startWith('menu')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <!--Back-->
            <button @click="showPage" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Navigation-->
            <div>
                <button class="button-primary" @click="panel.to('menu.show')">List</button>
                <button class="button-primary" @click="panel.to('menu.create')" >Create</button>
                <button class="button-primary" @click="menuReorder" >Reorder</button>
            </div>

            <!--Show-->
            <div x-cloak x-show="panel.is('menu.show')" class="relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                <div x-cloak x-show="load['menu.index']"><x-themes.basic.loading-content/></div>

                <!--List-->
                <div>
                    <h2>List Menu</h2>

                    <div>
                        <button class="button-secondary" @click="fetchMenu">refresh</button>
                    </div>

                    <!--Empty-->
                    <div x-cloak x-show="!load['menu.index'] && !children.menu?.menus?.length">
                        <x-themes.basic.empty-state/>
                    </div>

                    <!--Content-->
                    <div x-cloak x-show="children.menu?.menus?.length">

                        <template x-for="menu in children.menu?.menus">
                            <div class="flex gap-1">
                                <p x-text="menu.title"></p>
                                <p x-text="menu.link"></p>
                                <button class="button-secondary" @click="editMenu(menu)">Edit</button>
                                <button class="button-secondary" @click="deleteMenu(menu)">Hapus</button>
                            </div>

                        </template>

                    </div>

                </div>

            </div>

            <!--Create||Update-->
            <div x-cloak x-show="panel.is('menu.create') || panel.is('menu.update')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                <!--Form-area-->
                <div class="flex items-center justify-center max-w-md m-auto py-6">
                    <!--Form-->
                    <form x-ref="menuRef" class="main-form w-full md:w-3xl relative">
                        
                        <!--Loading-menuAction-->
                        <div  x-cloak x-show="load['menu.create'] || load['menu.update']">
                            <x-themes.basic.loading-content/>
                        </div>
                        
                        <!--Form-content-->
                        <div>    
                            
                            <!--Header-->
                            <div class="form-header flex items-center gap-2">
                                <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h9.75m4.5-4.5v12m0 0-3.75-3.75M17.25 21 21 17.25" />
                                    </svg>
                                    
                                </div>
                                <div class="flex flex-col">
                                    <h2 class="font-semibold text-base/7 text-gray-600" x-text="(panel.label('add')?__('add'):__('update'))+' menu'"></h2>
                                </div>
                                
                            </div>
                            
                            <!--Form-control-->
                            <div class="form-control my-2">
                                
                                <!--Group-1-->
                                <div class="col-span-5 my-2 col-span-5 grid grid-cols-1 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-2 sm:mx-10">
                                    
                                    <div class="sm:col-span-5 lg:col-span-2 with-label">
                                        <label for="title" x-text="__('form.field.title')+'*'"></label>
                                        <div class="mt-2 ">
                                            <input x-model="menuForm.field.title" type="text" id="title" class="input">
                                        </div>
                                    </div>
                                    
                                    <div class="sm:col-span-5 lg:col-span-2 with-label">
                                        <label for="link" x-text="__('form.field.link')"></label>
                                        <div class="mt-2 ">
                                            <input x-model="menuForm.field.link" type="text" id="link" class="input">
                                        </div>
                                    </div>
                                    
                                    <div class="sm:col-span-5 lg:col-span-2 with-label">
                                        <label for="parent" x-text="__('form.field.parent')"></label>
                                        <select x-model="menuForm.field.parent_id" class="input" id="parent_id">
                                            <option value=""></option>
                                            <template x-for="menuOpt in children.menu.menus">
                                                <option :value="menuOpt.id" x-text="menuOpt.title"></option>  
                                            </template>
                                        </select>
                                    </div>
                                    
                                </div>
                                
                                
                            </div>
                            
                            <!--Alert-->
                            <div x-cloak x-show="menuForm.errorForm">
                                <x-themes.basic.alert-form :form="'menuForm.errorForm'"></x-themes.basic.alert-form>
                            </div>
                            
                        </div>
                        
                        <!--Form-Navigation-->
                        <div class="form-navigation flex items-center justify-end gap-x-6 ">
                            <button class="button-optional" @click.prevent="showMenu" x-text="__('cancel')"></button>
                            <input @click.prevent="actionMenuCall" type="submit" :value="__(panel.label())" class="button-primary">
                        </div>
                        
                    </form>
                    
                </div>
            </div>

            <!--Reorder-->
            <div class="relative" x-cloak x-show="panel.is('menu.reorder')">

                <!--Loading-menu-reorder-->
                <div x-cloak x-show="load['menu.reorder']"><x-themes.basic.loading-content/></div>

                <h2>Reorder</h2>

                <!--Empty-->
                <div x-cloak x-show="!load['menu.reorder'] && !children.menu?.nested?.length">
                    <x-themes.basic.empty-state/>
                </div>

                <!--Content-->
                <div x-cloak x-show="children.menu?.nested?.length" class="max-w-md">
                    <div x-ref="rendermenu">

                    </div>
                    <button class="button-primary" @click='saveOrder'>save</button>
                </div>
            </div>

        </div>

        <!--Page-->
        <div x-cloak x-show="panel.startWith('page')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <!--Page-show-->
            <div>
                <h2>Show pages</h2>
            </div>

            <!--Page-create-update-->
            <div>
                <h2>Create or update</h2>
            </div>

        </div>

        <!--Artikel-->
        <div x-cloak x-show="panel.startWith('artikel')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <!--Artikel-show-->
            <div>
                <h2>Show artikel</h2>
            </div>

            <!--Artikel-create-update-->
            <div>
                <h2>create or update artikel</h2>
            </div>
        </div>

    </section>
</div>
</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('websiteController',()=>({
            routes:{
                "admin.asosiasi.index":"/api/admin/asosiasi",
                "admin.menu-asosiasi.index":"/api/admin/menu-asosiasi",
                "admin.menu-asosiasi.destroy":"/api/admin/menu-asosiasi",
                "admin.menu-asosiasi.store":"/api/admin/menu-asosiasi",
                "admin.menu-asosiasi.update":"/api/admin/menu-asosiasi",
                "admin.menu-asosiasi-reorder": "/api/admin/menu-asosiasi-reorder"
            },
            initVar(key)
            {
                const actions={
                    resetAction:()=>{
                        this.selectedAsosiasi=null
                        this.searching={
                            menu:''
                        }
                        this.children={
                            menu:[]
                        },
                        this.selectedNode={
                            menu:null
                        }
                    },
                    resetMenu:()=>{
                        this.menuConfig={
                            menus:[],
                            ulMenu:1,
                            flatMenu:[],
                        }

                        this.$refs.rendermenu.innerHTML='';
                    }
                }
                Actionable(actions,key)
            },
            init()
            {                        
                this.initVar();
                this.fetchAsosiasi(true);
            },
            panel:Panels,
            page:Page(['asosiasi','menu']),
            load:Loader(['asosiasi.index','menu.index','menu.create','menu.update','menu.reorder']),
            search(query)
            {
                this.searchKey=query
                this.page.init('asosiasi')
                this.fetchAsosiasi(true)         
            },
            searchKey:'',
            dataAsosiasi:[],
            fetchAsosiasi(initial=false)
            {
                let params = new URLSearchParams()
                
                params.append('page',this.page.value('asosiasi'))
                
                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }

                this.load.init(initial,'asosiasi.index')

                api.get(`${this.routes['admin.asosiasi.index']}?${params}`)
                .then(Res.statusCode(200,data=>this.dataAsosiasi = data.data))
                .finally(()=>this.load.init(initial,'asosiasi.index'))

            },
            asosiasiNav:{
                prev(){
                    this.page.dec('asosiasi')
                    this.fetchAsosiasi()
                },
                next(){
                    this.page.inc('asosiasi')
                    this.fetchAsosiasi()                    
                }
            },
            selectedAsosiasi:null,
            searching:null,
            children:null,
            selectedNode:null,
            menuConfig:null,
            showPage()
            {
                this.initVar(['resetAction'])
                this.panel.to('show')
            },
            actionNavigation(action,asosiasi)
            {
                this.selectedAsosiasi = asosiasi;

                if(action=='menu.show')
                {
                    this.fetchMenu()
                }

                this.panel.to(action);
            },
            menuForm:FormRequest(['title','link','parent_id']),
            showMenu()
            {
                this.panel.to('menu.show')
                this.menuForm.reset()
            },
            fetchMenu()
            {
                let params = new URLSearchParams()
                
                params.append('page',this.page.value('menu'))
                
                if(this.searching.menu!='')
                {
                    params.append('search',this.searching.menu)
                }

                this.load.toggle('menu.index')

                api.get(`${this.routes['admin.menu-asosiasi.index']}/${this.selectedAsosiasi.id}?${params}`)
                .then(Res.statusCode(200,(e)=>{
                    
                    this.children.menu = e.data                    
                    
                }))
                .finally(()=>this.load.toggle('menu.index'))
            },
            flattenTree(data)
            {
                const result = [];

                function recursive(nodes)
                {
                    for(const node of nodes)
                    {
                        result.push(node)
                        if(node.children?.length)
                        {
                            recursive(node.children)
                        }
                    }
                }

                recursive(data)

                return result;

            },
            actionMenuCall()
            {
                if(this.panel.is('menu.create'))
                {
                    this.addMenu()
                }

                if(this.panel.is('menu.update'))
                {
                    this.updateMenu()
                }
            },
            addMenu()
            {                
                this.menuForm.bind(this.$refs.menuRef)
                
                const schema = z.object({
                    'title':savedSchema.defaultString,
                    'link':savedSchema.defaultString.optional(),
                    'parent_id':savedSchema.defaultString.optional(),
                }).strict();
                
                this.menuForm.bindSchema(schema)
                
                this.menuForm.execute()
                .then(data=>{

                    this.load.toggle('menu.create')

                    api.post(`${this.routes['admin.menu-asosiasi.store']}/${this.selectedAsosiasi.id}`,data)
                    .then(e=>{
                        const status = {
                            201:()=>{
                                notif.success(__('action_success'))
                                this.showMenu()
                                this.fetchMenu()
                            }
                        }
                        
                        try{
                            status[e.status]()
                        }catch(f)
                        {
                            notif.warning(__('action_failed'))
                        }
                    })
                    .finally(()=>this.load.toggle('menu.create'))
                })
            },
            editMenu(menu)
            {
                this.panel.to('menu.update')

                this.menuForm.field.title = menu.title
                this.menuForm.field.link = menu.link
                this.menuForm.field.parent_id = menu.parent_id

                this.selectedNode.menu=menu.id
                
            },
            updateMenu()
            {
                this.menuForm.bind(this.$refs.menuRef)
                
                const schema = z.object({
                    'title':savedSchema.defaultString,
                    'link':savedSchema.defaultString.optional(),
                    'parent_id':savedSchema.defaultString.optional(),
                }).strict();
                
                this.menuForm.bindSchema(schema)
                
                this.menuForm.execute()
                .then(data=>{

                    this.load.toggle('menu.update')

                    api.put(`${this.routes['admin.menu-asosiasi.update']}/${this.selectedAsosiasi.id}/${this.selectedNode.menu}`,data)
                    .then(e=>{
                        const status = {
                            204:()=>{
                                notif.success(__('action_success'))
                                this.showMenu()
                                this.fetchMenu()
                            }
                        }
                        
                        try{
                            status[e.status]()
                        }catch(f)
                        {
                            notif.warning(__('action_failed'))
                        }
                    })
                    .finally(()=>this.load.toggle('menu.update'))
                })            },
            deleteMenu(menu)
            {
                prompter.show('delete')
                .then(e=>{
                    if(e)
                    {                        
                        api.delete(`${this.routes['admin.menu-asosiasi.destroy']}/${menu.asosiasi_id}/${menu.id}`)
                        .then(Res.statusCode(204,()=>{
                            notif.success(__('delete_success'))
                            this.fetchMenu()
                        }))
                        .finally(()=>{
                            prompter.close()
                        })
                        
                    }
                })   
            },
            menuReorder()
            {
                this.panel.to('menu.reorder')
                if(this.children.menu?.nested.length)
                {
                    this.initVar(['resetMenu'])
                    
                    this.menuConfig.menus = this.children.menu.nested
                    this.initSortable()
                }
            },
            initSortable()
            {   
                var m = this.traverse(this.menuConfig.menus)        
                
                this.$refs.rendermenu.appendChild(m)
                
                for(x=1;x<this.menuConfig.ulMenu;x++)
                {  
                    Sortable.create(document.getElementById(`menu-${x}`),{
                        onEnd:()=>{
                            this.updateOrder()
                        }
                    })
                }
            },
            traverse(items)
            {
                const ul = document.createElement('ul');
                ul.setAttribute('class','flex flex-col gap-2')
                ul.setAttribute('id',`menu-${this.menuConfig.ulMenu++}`)
                
                items.forEach(item => {
                    const li = document.createElement('li');
                    li.setAttribute('class','p-2 border hover:cursor-move')
                    li.setAttribute('data-id', item.id);
                    li.setAttribute('data-title', item.title);
                    
                    const titleDiv = document.createElement('div');
                    titleDiv.textContent = item.title;
                    
                    li.appendChild(titleDiv);
                    
                    if (Array.isArray(item.children) && item.children.length > 0) {
                        const childrenUl = this.traverse(item.children); // recursive call
                        li.appendChild(childrenUl);
                    }
                    
                    ul.appendChild(li);
                });
            
                return ul; 
            },
            flattenOrder(nested, parentId = null, flat = []) {
                nested.forEach((item, index) => {
                    const li = this.$refs.rendermenu.querySelector(`li[data-id="${item.id}"]`);
                    const title = li ? li.dataset.title : '';
                    
                    flat.push({
                        id: item.id,
                        parent_id: parentId,
                        sort_order: index,
                        title
                    });
                    
                    if (item.children?.length) {
                        this.flattenOrder(item.children, item.id, flat);
                    }
                });
                
                return flat;
            },
            updateOrder()
            {
                const getOrder = (ul, parentId = null) => {
                    return Array.from(ul.children)
                    .filter(el => el.tagName === 'LI')
                    .map((li, index) => {
                        const id = li.dataset.id;
                        const title = li.dataset.title
                        const childUL = li.querySelector(':scope > ul');            
                        return {
                            id,
                            title,
                            parent_id: parentId,
                            sort_order: index,
                            children: childUL ? getOrder(childUL, id) : []
                        };
                    });
                };
                
                var nested = getOrder(document.getElementById('menu-1'));
                this.menuConfig.flatMenu = this.flattenOrder(nested);
            },
            saveOrder() {

                this.load.toggle('menu.reorder')
                api.post(`${this.routes['admin.menu-asosiasi-reorder']}/${this.selectedAsosiasi.id}`, {
                    order: this.menuConfig.flatMenu
                })
                .then(Res.statusCode(204,()=>{
                    notif.success(__('action_success'))
                    this.fetchMenu()
                }))
                .catch((f)=>{
                    notif.alet(__('action_failed'))
                })
                .finally(()=>this.load.toggle('menu.reorder'))
            },
        }))
    })
</script>