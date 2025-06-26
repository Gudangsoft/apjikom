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
            <div x-cloak x-show="panel.is('show')" class="ds-show">

                <div x-cloak x-show="load['page.index']"><x-themes.basic.loading-content/></div>

                <!--List-->
                <div>

                    <!--Title-->
                    <div @title_action="fetchPage">
                        <x-themes.basic.pages.title title="___(['list','page'])" />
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
                    
                    <!--Search-->
                    <div class="flex gap-3 bg-gray-100 p-2 rounded-lg">
                        <div class="lg:w-96" @search="searchPage($event.detail)">
                            <x-themes.basic.forms.searchbar/>
                        </div>
                    </div>

                    <!--Filter-->
                    <div class="my-2">
                        <div class="flex items-center gap-1">
                            <div class="bg-gray-200 p-2 shadow-xs rounded text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                                </svg>                              
                            </div>
                            <div class="w-full sm:w-60">
                                <select class="input px-2" @change="filterPublish" x-model="query.data.published">
                                    <option value="" selected x-text="__('all')"></option>
                                    <option value="1" x-text="__('published')"></option>
                                    <option value="0" x-text="__('not_publish')"></option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!--Empty-->
                    <div x-cloak x-show="!load['page.index'] && !pageData?.data?.length">
                        <x-themes.basic.empty-state/>
                    </div>
                    
                    <!--Content-->
                    <div x-cloak x-show="pageData?.data?.length" class="flex flex-col gap-2 divide-y divide-gray-300 -mx-2">

                        <template x-for="pages in pageData?.data">
                            <div class="flex flex-col md:flex-row md:justify-between gap-1 p-2 sm:p-4">
                                <div class="flex flex-col md:flex-row md:gap-2 md:items-end">
                                    <div class="flex flex-col">
                                        <p class="text-gray-600 font-semibold shrink-0" x-text="pages.title"></p>
                                        <div class="flex gap-1">
                                            <button @click="copy.text(pages.url)" :class="pages.url.length<200?'items-start':'items-center'" class="flex gap-2 my-2 text-gray-500 text-sm">
                                                
                                                <div class="flex bg-gray-200 hover:cursor-pointer rounded p-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 shrink-0">
                                                        <path fill-rule="evenodd" d="M8.914 6.025a.75.75 0 0 1 1.06 0 3.5 3.5 0 0 1 0 4.95l-2 2a3.5 3.5 0 0 1-5.396-4.402.75.75 0 0 1 1.251.827 2 2 0 0 0 3.085 2.514l2-2a2 2 0 0 0 0-2.828.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                                        <path fill-rule="evenodd" d="M7.086 9.975a.75.75 0 0 1-1.06 0 3.5 3.5 0 0 1 0-4.95l2-2a3.5 3.5 0 0 1 5.396 4.402.75.75 0 0 1-1.251-.827 2 2 0 0 0-3.085-2.514l-2 2a2 2 0 0 0 0 2.828.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <p class="text-xs">Copy</p>
                                                </div>
                                                
                                                <p class="text-start" x-text="pages.url"></p>
                                            </button>
                                            
                                            <a target="_blank" :href="pages.url" class="hover:cursor-pointer text-blue-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                    <path d="M6.22 8.72a.75.75 0 0 0 1.06 1.06l5.22-5.22v1.69a.75.75 0 0 0 1.5 0v-3.5a.75.75 0 0 0-.75-.75h-3.5a.75.75 0 0 0 0 1.5h1.69L6.22 8.72Z" />
                                                    <path d="M3.5 6.75c0-.69.56-1.25 1.25-1.25H7A.75.75 0 0 0 7 4H4.75A2.75 2.75 0 0 0 2 6.75v4.5A2.75 2.75 0 0 0 4.75 14h4.5A2.75 2.75 0 0 0 12 11.25V9a.75.75 0 0 0-1.5 0v2.25c0 .69-.56 1.25-1.25 1.25h-4.5c-.69 0-1.25-.56-1.25-1.25v-4.5Z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="shrink-0">
                                        <div class="flex items-center gap-1 w-fit p-1 rounded-xl px-2" :class="pages.published?'bg-green-200 text-green-900':'bg-red-200 text-red-900'" >
                                            <div>
                                                <svg x-cloak x-show="pages.published" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                    <path d="M8 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" />
                                                    <path fill-rule="evenodd" d="M1.38 8.28a.87.87 0 0 1 0-.566 7.003 7.003 0 0 1 13.238.006.87.87 0 0 1 0 .566A7.003 7.003 0 0 1 1.379 8.28ZM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" clip-rule="evenodd" />
                                                  </svg>                                                                                               
                                                  <svg x-cloak x-show="!pages.published" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                    <path fill-rule="evenodd" d="M3.28 2.22a.75.75 0 0 0-1.06 1.06l10.5 10.5a.75.75 0 1 0 1.06-1.06l-1.322-1.323a7.012 7.012 0 0 0 2.16-3.11.87.87 0 0 0 0-.567A7.003 7.003 0 0 0 4.82 3.76l-1.54-1.54Zm3.196 3.195 1.135 1.136A1.502 1.502 0 0 1 9.45 8.389l1.136 1.135a3 3 0 0 0-4.109-4.109Z" clip-rule="evenodd" />
                                                    <path d="m7.812 10.994 1.816 1.816A7.003 7.003 0 0 1 1.38 8.28a.87.87 0 0 1 0-.566 6.985 6.985 0 0 1 1.113-2.039l2.513 2.513a3 3 0 0 0 2.806 2.806Z" />
                                                  </svg>                                                  
                                            </div>
                                            <p class="text-xs" x-text="pages.published?__('published'):__('not_publish')"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="my-2">
                                    <button class="button-secondary flex items-center" @click="editPage(pages)">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                            <path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.262a1.75 1.75 0 0 0 0-2.474Z" />
                                            <path d="M4.75 3.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h6.5c.69 0 1.25-.56 1.25-1.25V9A.75.75 0 0 1 14 9v2.25A2.75 2.75 0 0 1 11.25 14h-6.5A2.75 2.75 0 0 1 2 11.25v-6.5A2.75 2.75 0 0 1 4.75 2H7a.75.75 0 0 1 0 1.5H4.75Z" />
                                          </svg>
                                            <p x-text="__('edit')"></p>                                          
                                    </button>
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
                                    <h2 class="font-semibold text-base/7 text-gray-600" x-text="___([panel.views,'page'])"></h2>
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

                                    <!--Published-->
                                    <div x-cloak x-show="panel.is('update')"  id="published" class=" col-span-5 flex justify-between sm:justify-start sm:gap-x-4">
                                        <label for="title" x-text="__('form.field.publish')"></label>
                                        <label class="my-toggle">
                                            <input type="checkbox" x-model="pageForm.field.published" :checked="pageForm.field.published"/>
                                            <span class="slider"></span>
                                        </label>                                    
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
            query:Query(['published']),
            filterPublish()
            {
                this.query.set('published',this.query.data.published)  
                this.pagePages.init('page')    
                this.fetchPage(true)   
            },
            panel:Panels,
            load:Loader(['page.index','create','update']),
            pageForm:FormRequest(['title','published']),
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
                up()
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

                this.query.valued().forEach(e=>{
                    
                    params.append(e.key,e.value) 
                }) 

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
                    'title':savedSchema.defaultString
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
                    'published':savedSchema.booleans.optional(),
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
                this.pageForm.field.published = !!data.published
                this.editorConfigPage.setValue(data['deskripsi']??'')

                this.editorConfigPage.setUpload(this.routes['admin.texteditor-upload']+`/page/${data.id}`)
                this.editorConfigPage.setCopy(this.routes['admin.texteditor-copy']+`/page/${data.id}`)
            }
        }))
    })
</script>
