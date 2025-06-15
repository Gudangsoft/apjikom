<x-themes.basic.dashboard :menu="$menu">
<div x-data="manageArticle" class="main-area">

    <!--Main Navigation-->
    <nav x-cloak x-show="!load.initial" class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="panel.is('show')" @click.prevent="createArticle" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            
            <p x-text="___(['add','article'])"></p>
        </a>
    </nav>

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard">

        <!--Article-show-->
        <div x-cloak x-show="panel.is('show')">

            <div x-cloak x-show="load['article.index']"><x-themes.basic.loading-content/></div>

            <!--List-->
            <div>

                <!--Title-->
                <div @title_action="fetchArticle">
                    <x-themes.basic.pages.title title="___(['list','article'])" />
                </div>
                
                <!--Search-->
                <div class="flex gap-3 bg-gray-100 p-2 rounded-lg">
                    <div class="lg:w-96" @search="searchArticle($event.detail)">
                        <x-themes.basic.forms.searchbar/>
                    </div>
                </div>

                <!--Empty-->
                <div x-cloak x-show="!load['article.index'] && !articleData?.data?.length">
                    <x-themes.basic.empty-state/>
                </div>
                
                <!--Content-->
                <div x-cloak x-show="articleData?.data?.length">

                    <template x-for="article in articleData?.data">
                        <div class="flex gap-1">
                            <div class="flex flex-col">
                                <p x-text="article.title"></p>
                                <p class="text-sm text-gray-500" x-text="article.slug"></p>
                                <div class="flex gap-1">
                                    <p @click="copy.text(article.url)" x-text="article.url"></p>
                                    <a target="_blank" :href="article.url" class="hover:cursor-pointer text-blue-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                            <path d="M6.22 8.72a.75.75 0 0 0 1.06 1.06l5.22-5.22v1.69a.75.75 0 0 0 1.5 0v-3.5a.75.75 0 0 0-.75-.75h-3.5a.75.75 0 0 0 0 1.5h1.69L6.22 8.72Z" />
                                            <path d="M3.5 6.75c0-.69.56-1.25 1.25-1.25H7A.75.75 0 0 0 7 4H4.75A2.75 2.75 0 0 0 2 6.75v4.5A2.75 2.75 0 0 0 4.75 14h4.5A2.75 2.75 0 0 0 12 11.25V9a.75.75 0 0 0-1.5 0v2.25c0 .69-.56 1.25-1.25 1.25h-4.5c-.69 0-1.25-.56-1.25-1.25v-4.5Z" />
                                          </svg>
                                    </a>
                                </div>
                            </div>
                            <div>
                                <button class="button-secondary" @click="editArticle(article)">Edit</button>
                            </div>
                        </div>
                        
                    </template>

                    <!--Pagination-->
                    <div x-cloak x-show="articleData?.data?.length"  class="border-t border-gray-300 my-2">
                        <x-themes.basic.pagination :data="'articleData'" :nav="'articleNav'"/>
                    </div>
                    
                </div>
                
            </div>

        </div>
        
        <!--article-create-update-->
        <div x-cloak x-show="panel.is('create') || panel.is('update')">

            <!--Form-area-->
            <div class="flex items-center justify-center m-auto py-6">
                <!--Form-->
                <form x-ref="articleRef" class="main-form w-full md:w-3xl relative">
                    
                    <!--Loading-articleAction-->
                    <div  x-cloak x-show="load['create'] || load['update']">
                        <x-themes.basic.loading-content/>
                    </div>
                    
                    <!--Form-content-->
                    <div>    
                        
                        <!--Header-->
                        <div class="form-header flex items-center gap-2">
                            <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                                  </svg>
                                  
                            </div>
                            <div class="flex flex-col">
                                <h2 class="font-semibold text-base/7 text-gray-600" x-text="___([panel.label(),'article'])"></h2>
                            </div>
                            
                        </div>
                        
                        <!--Form-control-->
                        <div class="form-control my-2">
                            
                            <!--Group-1-->
                            <div class="col-span-5 my-2 grid grid-cols-1 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-2 sm:mx-10">
                                
                                <div class="col-span-5 with-label">
                                    <label for="title" x-text="__('form.field.title')+'*'"></label>
                                    <div class="mt-2">
                                        <input x-model="articleForm.field.title" type="text" id="title" class="input">
                                    </div>
                                </div>

                                <!--Thumbnail-->
                                <div class="flex flex-col gap-4">
                                    
                                    <!--Title-->
                                    <div class="flex items-start gap-1">
                                        <div class="text-gray-600 rounded">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                              </svg>                                                                                                    
                                        </div>
                                        <div class="flex flex-col ">
                                            <h2 class="text-gray-600">Thumbnail</h2>
                                        </div>
                                    </div>
                                    
                                    <!--Upload-->
                                    <div class="flex items-center relative">
                                        
                                        <div class="w-96 h-60 flex items-center justify-center border border-gray-200 rounded relative">
                                            
                                            <!--Loading-upload-->
                                            <div x-cloak x-show="load.certificates" class="absolute inset-0 flex items-center" >
                                                <x-themes.basic.forms.upload-progress :upload="'uploadThumbnail'"/>
                                            </div>
                                            
                                            <div>
                                                <img class="object-contain" :class="articleData?.thumbnail||'w-20'" :src="articleData?.thumbnail||app.defaultCamera" alt="">
                                            </div>
                                            
                                            <input type="file" @change="updateThumbnail" x-ref="thumbnailInput" hidden>
                                            <button @click="$refs.thumbnailInput.click()" class="absolute bottom-0 right-0 m-2 p-3 rounded-full bg-indigo-500 text-white hover:cursor-pointer">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                    </div>

                                </div>

                                <!--Text-editor-->
                                <div x-cloak x-show="true" class="col-span-5">
                                    <label for="deskripsi" x-text="__('form.field.content')"></label>
                                    <x-themes.basic.forms.text-editor :editor="'editorConfigArticle'" :el="'articleElement'"/>
                                </div>
                                
                            </div>
                            
                        </div>
                        
                        <!--Alert-->
                        <div x-cloak x-show="articleForm.errorForm">
                            <x-themes.basic.alert-form :form="'articleForm.errorForm'"></x-themes.basic.alert-form>
                        </div>
                        
                    </div>
                    
                    <!--Form-Navigation-->
                    <div class="form-navigation flex items-center justify-end gap-x-6 ">
                        <button class="button-optional" @click.prevent="showArticle" x-text="__('cancel')"></button>
                        <input @click.prevent="actionArticleCall" type="submit" :value="__(panel.views)" class="button-primary">
                    </div>
                    
                </form>
                
            </div>
            
        </div>  

    </section>
</div>
</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('manageArticle',()=>({
            routes:{
                "admin.article-asosiasi.index":"/api/admin/article-asosiasi",
                "admin.article-asosiasi.store":"/api/admin/article-asosiasi",
                "admin.article-asosiasi.update":"/api/admin/article-asosiasi",
                "admin.libraries.index":"/api/admin/libraries",
                "admin.texteditor-upload":"/api/admin/texteditor-upload",
                "admin.texteditor-copy":"/api/admin/texteditor-copy",
            },
            initVar(key)
            {
                const actions={
                    resetForm:()=>{
                        this.editorConfigArticle.reset()
                        this.articleForm.reset()
                        this.selectedArticle=null
                    }

                }

                Actionable(actions,key)
            },
            init()
            {
                this.editorConfigArticle = TextEditor(this.routes['admin.libraries.index'])
                this.editorConfigArticle.reset()

                this.selectedAsosiasi = window.location.pathname.split('/').pop()  

                this.fetchArticle(true);

                // this.panel.to('create')

            },
            pageNav:{
                prev(){
                    this.articlePage.dec('page')
                    this.fetchArticle()
                },
                next(){
                    this.articlePage.inc('page')
                    this.fetchArticle()                    
                }
            },
            panel:Panels,
            load:Loader(['article.index','article.create','article.update']),
            articleForm:FormRequest(['title']),
            editorConfigArticle:{},
            articlePage:Page(['article']),
            articleData:null,
            searchingArticle:'',
            selectedPage:null,
            searchPage(data)
            {
                this.searchingArticle = data
                this.articlePage.init('article')
                this.fetchArticle()  
                
            },
            showArticle()
            {
                this.initVar(['resetForm'])
                this.panel.to('show')
            },
            actionArticleCall()
            {
                if(this.panel.is('create'))
                {
                    this.addArticle()
                }

                if(this.panel.is('update'))
                {
                    this.updateArticle()
                }
            },
            createArticle()
            {
                this.initVar(['resetForm'])
                this.panel.to('create')
            },
            fetchArticle()
            {
                let params = new URLSearchParams()
                
                params.append('page',this.articlePage.value('article'))
                
                if(this.searchingArticle!='')
                {
                    params.append('search',this.searchingArticle)
                }

                this.load.toggle('article.index')

                api.get(`${this.routes['admin.article-asosiasi.index']}/${this.selectedAsosiasi}?${params}`)
                .then(Res.statusCode(200,(e)=>{
                    
                    this.articleData = e.data 
                    console.log(this.articleData);
                                      
                                        
                }))
                .finally(()=>this.load.toggle('article.index'))
            },
            addArticle()
            {
            
                this.articleForm.bind(this.$refs.articleRef)
                
                const schema = z.object({
                    'title':savedSchema.defaultString,
                    'deskripsi':savedSchema.markdownSchema.optional(),
                }).strict();
                
                this.articleForm.bindSchema(schema)
                
                this.articleForm.execute()
                .then(data=>{

                    this.load.toggle('create')

                    api.post(`${this.routes['admin.article-asosiasi.store']}/${this.selectedAsosiasi}`,data)
                    .then(e=>{
                        const status = {
                            202:()=>{
                                notif.success(__('action_success'))
                                this.editArticle(e.data['message'])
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
            editArticle(article)
            {
                this.syncForm(article)
                this.selectedArticle = article
                this.panel.to('update');                
            },
            updateArticle()
            {

                this.articleForm.bind(this.$refs.articleRef)
                
                const schema = z.object({
                    'title':savedSchema.defaultString,
                    'deskripsi':savedSchema.markdownSchema.optional(),
                }).strict();

                this.articleForm.field.deskripsi=this.editorConfigArticle.getValue()

                this.articleForm.bindSchema(schema)
                
                this.articleForm.execute()
                .then(data=>{

                    this.load.toggle('update')

                    api.put(`${this.routes['admin.article-asosiasi.update']}/${this.selectedArticle.id}`,data)
                    .then(e=>{
                        const status = {
                            204:()=>{
                                notif.success(__('action_success'))
                                this.fetchArticle(true)
                                this.showArticle()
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
                this.articleForm.field.title = data.title
                this.editorConfigArticle.setValue(data['deskripsi']??'')

                this.editorConfigArticle.setUpload(this.routes['admin.texteditor-upload']+`/article/${data.id}`)
                this.editorConfigArticle.setCopy(this.routes['admin.texteditor-copy']+`/article/${data.id}`)
            },
            uploadThumbnail:uploadInit(),
        }))
    })
</script>