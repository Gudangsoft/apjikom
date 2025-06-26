@once
@push('scripts')
<script src="{{ asset('assets/js/Sortable.min.js') }}"></script>
@endpush
@endonce

<x-themes.basic.dashboard :menu="$menu">

    <div x-data="menuBuilderController" class="main-area">

    <!-- Main Navigation-->
    <nav class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="panel.is('show')" @click.prevent="panel.to('create')" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            
            <p x-text="___(['add','menu'])"></p>
        </a>

        <a href="#" class="button-primary" x-cloak x-show="panel.is('show')" @click.prevent="menuReorder" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
              </svg>              
              
            <p x-text="___(['reorder','menu'])"></p>
        </a>
    </nav>

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard" :class="panel.is('show')||'content-nonav'">

        <!--Show-->
        <div x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <div x-cloak x-show="load['menu.index']"><x-themes.basic.loading-content/></div>
            
            <!--List-->
            <div>

                <!--Title-->
                <div @title_action="fetchMenu">
                    <x-themes.basic.pages.title title="___(['list','menu'])" />
                    <div class="flex items-center gap-2 border-b border-gray-200 py-2">
                        <div class="bg-gray-100 p-1 text-gray-600 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                            </svg>
                            
                        </div>
                        <div class="flex gap-1">
                            <span x-text="__('asosiasi')"></span>
                            <p>{{$asosiasi->asosiasi_label}}</p>
                        </div>
                    </div>
                </div>
                
                <!--Empty-->
                <div x-cloak x-show="!load['menu.index'] && !children.menu?.menus?.length">
                    <x-themes.basic.empty-state/>
                </div>
                
                <!--Content-->
                <div x-cloak x-show="children.menu?.menus?.length" class="divide-y divide-gray-100 -mx-2">
                    
                    <template x-for="menu in children.menu?.menus">

                        <div class="flex flex-col gap-2 p-4 lg:flex-row lg:justify-between">
                            <div class="fle flex-col gap-1 leading-tight">
                                <p class="text-gray-600 font-semibold" x-text="menu.title"></p>
                                <p class="text-sm text-gray-500" x-text="menu.link"></p>
                            </div>
                            <div class="flex gap-2">
                                <button class="button-secondary flex items-center gap-1" @click="editMenu(menu)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                        <path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.262a1.75 1.75 0 0 0 0-2.474Z" />
                                        <path d="M4.75 3.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h6.5c.69 0 1.25-.56 1.25-1.25V9A.75.75 0 0 1 14 9v2.25A2.75 2.75 0 0 1 11.25 14h-6.5A2.75 2.75 0 0 1 2 11.25v-6.5A2.75 2.75 0 0 1 4.75 2H7a.75.75 0 0 1 0 1.5H4.75Z" />
                                      </svg>
                                      
                                      <p x-text="__('edit')"></p>
                                </button>
                                <button class="button-optional" @click="deleteMenu(menu)">
                                    <p x-text="__('delete')"></p>
                                </button>
                            </div>
                        </div>
                        
                    </template>
                    
                </div>
                
            </div>
            
        </div>

        <!--Create||Update-->
        <div x-cloak x-show="panel.is('create') || panel.is('update')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <!--Form-area-->
            <div class="flex items-center justify-center max-w-md m-auto py-6">
                <!--Form-->
                <form x-ref="menuRef" class="main-form w-full md:w-3xl relative">
                    
                    <!--Loading-menuAction-->
                    <div  x-cloak x-show="load['create'] || load['update']">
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
                                <h2 class="font-semibold text-base/7 text-gray-600" x-text="___([panel.views,'menu'])"></h2>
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
                                        <input x-model="menuForm.field.link" placeholder="https://" type="text" id="link" class="input">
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
                        <input @click.prevent="actionMenuCall" type="submit" :value="__(panel.views)" class="button-primary">
                    </div>
                    
                </form>
                
            </div>
        </div>

        <!--Reorder-->
        <div class="relative sm:py-6" x-cloak x-show="panel.is('menu.reorder')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <!--Loading-menu-reorder-->
            <div x-cloak x-show="load['menu.reorder']"><x-themes.basic.loading-content/></div>

            <!--Back-->
            <button class="back-button-content" @click="panel.to('show')">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Area-->
            <div class="max-w-md m-auto p-2 sm:border sm:border-gray-300 sm:p-4 rounded-lg">
                
                <!--Header-->
                <div class="form-header flex items-center gap-2">
                    <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h9.75m4.5-4.5v12m0 0-3.75-3.75M17.25 21 21 17.25" />
                        </svg>
                        
                    </div>
                    <div class="flex flex-col">
                        <h2 class="font-semibold text-base/7 text-gray-600 leading-tight" x-text="__(panel.label())+' menu'"></h2>
                        <p class="text-sm text-gray-400" x-text="__('reorder_label')"></p>
                    </div>
                    
                </div>
                
                <!--Empty-->
                <div x-cloak x-show="!load['menu.reorder'] && !children.menu?.nested?.length">
                    <x-themes.basic.empty-state/>
                </div>
                
                <!--Content-->
                <div x-cloak x-show="children.menu?.nested?.length" class="max-w-md my-2">
                    <div x-ref="rendermenu">
                        
                    </div>

                    <div class="p-4 flex gap-2 justify-end">
                        <button class="button-optional" @click="showMenu" x-text="__('cancel')"></button>
                        <button class="button-primary" @click='saveOrder' x-text="__('save')"></button>
                    </div>
                </div>
                
            </div>

        </div>

    </section>

    </div>
</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('menuBuilderController', () => ({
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
                this.selectedAsosiasi = window.location.pathname.split('/').pop()  
                this.fetchMenu(true)
            },
            panel:Panels,
            page:Page(['asosiasi','menu']),
            load:Loader(['asosiasi.index','menu.index','menu.create','menu.update','menu.reorder']),
            searchKey:'',
            dataAsosiasi:[],
            selectedAsosiasi:null,
            searching:null,
            children:null,
            selectedNode:null,
            menuConfig:null,
            showMain()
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

                console.log(action);
                

                if(action=='article.show')
                {
                    
                }

                this.panel.to(action);
                
            },
            menuForm:FormRequest(['title','link','parent_id']),
            showMenu()
            {
                this.panel.to('show')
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

                this.load.init('initial','menu.index')

                api.get(`${this.routes['admin.menu-asosiasi.index']}/${this.selectedAsosiasi}?${params}`)
                .then(Res.statusCode(200,(e)=>{
                    
                    this.children.menu = e.data                    
                    
                }))
                .finally(()=>this.load.init('initial','menu.index'))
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
                if(this.panel.is('create'))
                {
                    this.addMenu()
                }

                if(this.panel.is('update'))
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

                    api.post(`${this.routes['admin.menu-asosiasi.store']}/${this.selectedAsosiasi}`,data)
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
                this.panel.to('update')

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

                    api.put(`${this.routes['admin.menu-asosiasi.update']}/${this.selectedAsosiasi}/${this.selectedNode.menu}`,data)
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
                ul.setAttribute('class','flex flex-col gap-2 ')
                ul.setAttribute('id',`menu-${this.menuConfig.ulMenu++}`)
                
                items.forEach(item => {
                    const li = document.createElement('li');
                    li.setAttribute('class','p-2 border text-gray-600 border-gray-300/50 hover:cursor-move')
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
                api.post(`${this.routes['admin.menu-asosiasi-reorder']}/${this.selectedAsosiasi}`, {
                    order: this.menuConfig.flatMenu
                })
                .then(Res.statusCode(204,()=>{
                    notif.success(__('action_success'))
                    this.fetchMenu()
                    this.showMenu()
                }))
                .catch((f)=>{
                    notif.alert(__('action_failed'))
                })
                .finally(()=>this.load.toggle('menu.reorder'))
            }
        }));
    });
    </script>
    
