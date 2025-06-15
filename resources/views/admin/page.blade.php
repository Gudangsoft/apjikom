<x-themes.basic.dashboard :menu="$menu">
    <div x-data="managePage" class="main-area">

        <!--Main Navigation-->
        <nav x-cloak x-show="!load.initial" class="flex gap-3">
            <a href="#" class="button-primary" x-cloak x-show="panel.is('show')" @click.prevent="createPage" >
                
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                
                <p x-text="___(['add','page'])"></p>
            </a>
        </nav>

        <!--Loading-initial-->
        <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

        <!--Content-dashboard-->
        <section x-cloak x-show="!load.initial" class="content-dashboard">

            <!--Page-show-->
            <div x-cloak x-show="panel.is('show')">

                <div x-cloak x-show="load['page.index']"><x-themes.basic.loading-content/></div>

                <!--List-->
                <div>

                    <!--Title-->
                    <div @title_action="fetchPage">
                        <x-themes.basic.pages.title title="___(['list','page'])" />
                    </div>
                    
                    <!--Search-->
                    <div class="flex gap-3 bg-gray-100 p-2 rounded-lg">
                        <div class="lg:w-96" @search="searchPage($event.detail)">
                            <x-themes.basic.forms.searchbar/>
                        </div>
                    </div>

                    <!--Empty-->
                    <div x-cloak x-show="!load['page.index'] && !pageData?.data?.length">
                        <x-themes.basic.empty-state/>
                    </div>
                    
                    <!--Content-->
                    <div x-cloak x-show="pageData?.data?.length">

                        <template x-for="pages in pageData?.data">
                            <div class="flex gap-1">
                                <div class="flex flex-col">
                                    <p x-text="pages.title"></p>
                                    <p class="text-sm text-gray-500" x-text="pages.slug"></p>
                                    <div class="flex gap-1">
                                        <p @click="copy.text(pages.url)" x-text="pages.url"></p>
                                        <a target="_blank" :href="pages.url" class="hover:cursor-pointer text-blue-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                <path d="M6.22 8.72a.75.75 0 0 0 1.06 1.06l5.22-5.22v1.69a.75.75 0 0 0 1.5 0v-3.5a.75.75 0 0 0-.75-.75h-3.5a.75.75 0 0 0 0 1.5h1.69L6.22 8.72Z" />
                                                <path d="M3.5 6.75c0-.69.56-1.25 1.25-1.25H7A.75.75 0 0 0 7 4H4.75A2.75 2.75 0 0 0 2 6.75v4.5A2.75 2.75 0 0 0 4.75 14h4.5A2.75 2.75 0 0 0 12 11.25V9a.75.75 0 0 0-1.5 0v2.25c0 .69-.56 1.25-1.25 1.25h-4.5c-.69 0-1.25-.56-1.25-1.25v-4.5Z" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div>
                                    <button class="button-secondary" @click="editPage(pages)">Edit</button>
                                </div>
                            </div>
                            
                        </template>

                        <!--Pagination-->
                        <div x-cloak x-show="pageData?.data?.length"  class="border-t border-gray-300 my-2">
                            <x-themes.basic.pagination :data="'pageData'" :nav="'pageNav'"/>
                        </div>
                        
                    </div>
                    
                </div>

            </div>

            <!--Page-create-update-->
            <div x-cloak x-show="panel.is('create') || panel.is('update')">

                <!--Form-area-->
                <div class="flex items-center justify-center m-auto py-6">
                    <!--Form-->
                    <form x-ref="pageRef" class="main-form w-full md:w-3xl relative">
                        
                        <!--Loading-pageAction-->
                        <div  x-cloak x-show="load['create'] || load['update']">
                            <x-themes.basic.loading-content/>
                        </div>
                        
                        <!--Form-content-->
                        <div>    
                            
                            <!--Header-->
                            <div class="form-header flex items-center gap-2">
                                <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                                    </svg>
                                    
                                </div>
                                <div class="flex flex-col">
                                    <h2 class="font-semibold text-base/7 text-gray-600" x-text="__(panel.label())+' page'"></h2>
                                </div>
                                
                            </div>
                            
                            <!--Form-control-->
                            <div class="form-control my-2">
                                
                                <!--Group-1-->
                                <div class="col-span-5 my-2 grid grid-cols-1 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-2 sm:mx-10">
                                    
                                    <div class="col-span-5 with-label">
                                        <label for="title" x-text="__('form.field.title')+'*'"></label>
                                        <div class="mt-2">
                                            <input x-model="pageForm.field.title" type="text" id="title" class="input">
                                        </div>
                                    </div>

                                    <!--Text-editor-->
                                    <div x-cloak x-show="panel.is('update')" class="col-span-5">
                                        <label for="deskripsi" x-text="__('form.field.content')"></label>
                                        <x-themes.basic.forms.text-editor :editor="'editorConfigPage'"/>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            
                            <!--Alert-->
                            <div x-cloak x-show="pageForm.errorForm">
                                <x-themes.basic.alert-form :form="'pageForm.errorForm'"></x-themes.basic.alert-form>
                            </div>
                            
                        </div>
                        
                        <!--Form-Navigation-->
                        <div class="form-navigation flex items-center justify-end gap-x-6 ">
                            <button class="button-optional" @click.prevent="showPage" x-text="__('cancel')"></button>
                            <input @click.prevent="actionPageCall" type="submit" :value="__(panel.views)" class="button-primary">
                        </div>
                        
                    </form>
                    
                </div>
                
            </div>
        
        </section>

    </div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('managePage',()=>({
            routes:{
                "admin.page-asosiasi.index":"/api/admin/page-asosiasi",
                "admin.page-asosiasi.store":"/api/admin/page-asosiasi",
                "admin.page-asosiasi.update":"/api/admin/page-asosiasi",
                "admin.libraries.index":"/api/admin/libraries",
                "admin.texteditor-upload":"/api/admin/texteditor-upload",
                "admin.texteditor-copy":"/api/admin/texteditor-copy",
            },
            initVar(key)
            {
                const actions={
                    resetForm:()=>{
                        this.editorConfigPage.reset()
                        this.pageForm.reset()
                        this.selectedPage=null
                    }

                }

                Actionable(actions,key)
            },
            init()
            {
                this.editorConfigPage = TextEditor(this.routes['admin.libraries.index'])
                this.editorConfigPage.reset()

                this.selectedAsosiasi = window.location.pathname.split('/').pop()  

                this.fetchPage(true)
            },
            pageNav:{
                prev(){
                    this.pagePages.dec('page')
                    this.fetchPage()
                },
                next(){
                    this.pagePages.inc('page')
                    this.fetchPage()                    
                }
            },
            panel:Panels,
            load:Loader(['page.index','create','update']),
            pageForm:FormRequest(['title']),
            editorConfigPage:{},
            pagePages:Page(['page']),
            pageData:null,
            searchingPage:'',
            selectedPage:null,
            searchPage(data)
            {
                this.searchingPage = data
                this.pagePages.init('page')
                this.fetchPage()  
                
            },
            showPage()
            {
                this.initVar(['resetForm'])
                this.panel.to('show')
            },
            actionPageCall()
            {
                if(this.panel.is('create'))
                {
                    this.addPage()
                }

                if(this.panel.is('update'))
                {
                    this.updatePage()
                }
            },
            createPage()
            {
                this.initVar(['resetForm'])
                this.panel.to('create')
            },
            fetchPage()
            {
                let params = new URLSearchParams()
                
                params.append('page',this.pagePages.value('page'))
                
                if(this.searchingPage!='')
                {
                    params.append('search',this.searchingPage)
                }

                this.load.toggle('page.index')

                api.get(`${this.routes['admin.page-asosiasi.index']}/${this.selectedAsosiasi}?${params}`)
                .then(Res.statusCode(200,(e)=>{
                    
                    this.pageData = e.data                   
                                        
                }))
                .finally(()=>this.load.toggle('page.index'))
            },
            addPage()
            {
            
                this.pageForm.bind(this.$refs.pageRef)
                
                const schema = z.object({
                    'title':savedSchema.defaultString,
                    'deskripsi':savedSchema.markdownSchema.optional(),
                }).strict();
                
                this.pageForm.bindSchema(schema)
                
                this.pageForm.execute()
                .then(data=>{

                    this.load.toggle('create')

                    api.post(`${this.routes['admin.page-asosiasi.store']}/${this.selectedAsosiasi}`,data)
                    .then(e=>{
                        const status = {
                            202:()=>{
                                notif.success(__('action_success'))
                                this.editPage(e.data['message'])
                            }
                        }
                        
                        try{
                            status[e.status]()
                        }catch(f)
                        {
                            notif.warning(__('action_failed'))
                        }
                    })
                    .finally(()=>this.load.toggle('create'))
                })
            },
            editPage(page)
            {
                this.syncForm(page)
                this.selectedPage = page
                this.panel.to('update');                
            },
            updatePage()
            {

                this.pageForm.bind(this.$refs.pageRef)
                
                const schema = z.object({
                    'title':savedSchema.defaultString,
                    'deskripsi':savedSchema.markdownSchema.optional(),
                }).strict();

                this.pageForm.field.deskripsi=this.editorConfigPage.getValue()

                this.pageForm.bindSchema(schema)
                
                this.pageForm.execute()
                .then(data=>{

                    this.load.toggle('update')

                    api.put(`${this.routes['admin.page-asosiasi.update']}/${this.selectedAsosiasi}/${this.selectedPage.id}`,data)
                    .then(e=>{
                        const status = {
                            204:()=>{
                                notif.success(__('action_success'))
                                this.fetchPage(true)
                                this.showPage()
                            }
                        }
                        
                        try{
                            status[e.status]()
                        }catch(f)
                        {
                            notif.warning(__('action_failed'))
                        }
                    })
                    .finally(()=>this.load.toggle('update'))
                })          
                
            },
            deletePage(page)
            {

            },
            syncForm(data)
            {
                this.pageForm.field.title = data.title
                this.editorConfigPage.setValue(data['deskripsi']??'')

                this.editorConfigPage.setUpload(this.routes['admin.texteditor-upload']+`/page/${data.id}`)
                this.editorConfigPage.setCopy(this.routes['admin.texteditor-copy']+`/page/${data.id}`)
            }
        }))
    })
</script>
