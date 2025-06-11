@once
@push('scripts')
<script src="{{ asset('assets/js/Sortable.min.js') }}"></script>
@endpush
@endonce

<x-themes.basic.dashboard :menu="$menu">
    <div x-data="menuBuilderController" class="main-area">

    <!--Main Navigation-->
    <!-- <nav class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="panel.is('show')" @click.prevent="panel.to('add')" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            
            <p x-text="___(['add','menu'])"></p>
        </a>
    </nav> -->

    <!--Content-dashboard-->
    <section class="content-dashboard">

        <!--Select-asosiasi-->
        <div x-cloak x-show="panel.is('select-asosiasi')">
            <p>Pilih asosiasi</p>
            <select x-model="asosiasiSelected" class="input max-w-fit">
                <option value=""></option>
                <template x-for="asosiasi in users().data.asosiasi">
                    <option :value="asosiasi.id" x-text="asosiasi.nama"></option>
                </template>
            </select>

        </div>


        <!--List-menu-->
        <div x-cloak x-show="panel.is('show')">



        </div>

        <!--Create-or-update-->
        <div x-cloak x-show="panel.is('add') || panel.is('update')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"  >

            <!--Back-->
            <button @click="panel.to('show')" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Form-area-->
            <div class="flex items-center justify-center max-w-md m-auto py-6">
                <!--Form-->
                <form x-ref="menuRef" class="main-form w-full md:w-3xl relative">
                    
                    <!--Loading-menuAction-->
                    <div  x-cloak x-show="load['menuAction']">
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
                                <h2 class="font-semibold text-base/7 text-gray-600" x-text="(panel.is('add')?__('add'):__('update'))+' menu'"></h2>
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
                                        <template x-for="menuOpt in menusData">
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
                        <button class="button-optional" @click.prevent="showPage" x-text="__('cancel')"></button>
                        <input @click.prevent="actionCall" type="submit" :value="__(panel.views)" class="button-primary">
                    </div>
                    
                </form>
                
            </div>

        </div>

        <div>

        </div>

    </section>

    </div>
</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('menuBuilderController', () => ({
            routes: {
                "admin.menu-asosiasi.index": "/api/admin/menu-asosiasi",
                "admin.menu-asosiasi.store": "/api/admin/menu-asosiasi",
                "admin.menu-asosiasi-reorder": "/api/admin/menu-asosiasi-reorder"
            },
            init()
            {
                this.asosiasiSelected = '01jwzet93g4mgkjm835qherksn'
                this.panel.to('select-asosiasi')

                this.fetchMenu()
            },
            panel:Panels,
            menusData:[],
            menus: [],
            flatMenu: [],
            load:Loader(['initial','menuAction']),
            menuForm:FormRequest(['title','link','parent_id']),
            fetchMenu() {
                const asosiasi = '01jwzet93g4mgkjm835qherksn';
    
                api.get(`${this.routes['admin.menu-asosiasi.index']}/${asosiasi}`)
                    .then(response => {
                        this.menus = response.data.nested;
                        this.menusData = response.data.menus

                        console.log(this.menusData);
                        
                        // this.$nextTick(() => {
                        //     this.initSortable(this.$refs.menuList,0); // root level
                        //     this.$refs.menuList.querySelectorAll('ul').forEach(childUL => {
                        //         this.initSortable(childUL, true); // 1st child level
                        //     });
                        // });
                    });
            },
            showPage()
            {
                this.panel.to('show')
                this.menuForm.reset()
            },
            asosiasiSelected:null,
            actionCall()
            {
                if(this.panel.is('add'))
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
                       this.load.toggle('menuAction')
                        api.post(`${this.routes['admin.menu-asosiasi.store']}/${this.asosiasiSelected}`,data)
                        .then(e=>{
                            const status = {
                                201:()=>{
                                    notif.success(__('action_success'))
                                    this.showPage()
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
                        .finally(()=>this.load.toggle('menuAction'))
                    })
                }
            },
            initSortable(el, isChildLevel = false) {
                Sortable.create(el, {
                    // animation: 150,
                    group:'menus',
                    // group: {
                    //     name: 'menus',
                    //     pull: true,
                    //     put: (to, from, draggedEl) => {
                    //         // // Only allow drop into root list or into direct child UL
                    //         // if (to === this.$refs.menuList) return true;
                    //         // if (this.$refs.menuList.contains(to.parentElement?.parentElement)) {
                    //         //     return true;
                    //         // }
                    //         // return false; // prevent dropping into grandchildren
                    //     }
                    // },
                    // fallbackOnBody: true,
                    // fallbackTolerance: 3, // So that we can select items on mobile
                    // swapThreshold: 0.65,
                    // onEnd: () => this.updateOrder()
                });
            },
            sanitize(menus) {
                return menus.map(item => ({
                    ...item,
                    children: Array.isArray(item.children) ? this.sanitize(item.children) : []
                }));
            },
            updateOrder() {
                
                // const getOrder = (ul, parentId = null) => {
                //     console.log(ul,parentId);
                //     return Array.from(ul.children)
                //         .filter(el => el.tagName === 'LI')
                //         .map((li, index) => {
                //             const id = li.dataset.id;
                //             const childUL = li.querySelector(':scope > ul');
    
                //             return {
                //                 id,
                //                 parent_id: parentId,
                //                 sort_order: index,
                //                 children: childUL ? getOrder(childUL, id) : []
                //             };
                //         });
                // };
    
                // var nested = getOrder(this.$refs.menuList);
                // nested = this.sanitize(nested)
                // this.flatMenu = this.flattenOrder(nested);
            },
            flattenOrder(nested, parentId = null, flat = []) {
                nested.forEach((item, index) => {
                    const li = this.$refs.menuList.querySelector(`li[data-id="${item.id}"]`);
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
            saveOrder() {
                const asosiasi = '01jwzet93g4mgkjm835qherksn';
    
                api.post(`${this.routes['admin.menu-asosiasi-reorder']}/${asosiasi}`, {
                    order: this.flatMenu
                })
                .then(() => alert('Menu order saved!'))
                .catch(e => alert('Failed to save menu order: ' + e.message));
            }
        }));
    });
    </script>
    
