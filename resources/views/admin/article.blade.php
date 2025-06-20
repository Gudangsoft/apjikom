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
        <a href="#" class="button-primary" x-cloak x-show="panel.is('show')" @click.prevent="categoryPage" >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25A2.25 2.25 0 0 0 10.5 18v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25V18A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75H18a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z" />
              </svg>
              
            <p x-text="__('category')"></p>
        </a>
    </nav>

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" :class="panel.is('show')||'content-nonav'" class="content-dashboard">

        <!--Article-show-->
        <div x-cloak x-show="panel.is('show')" class="ds-show">

            <div x-cloak x-show="load['article.index']"><x-themes.basic.loading-content/></div>

            <!--List-->
            <div>

                <!--Title-->
                <div @title_action="fetchArticle">
                    <x-themes.basic.pages.title title="___(['list','article'])" />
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
                    <div class="lg:w-96" @search="searchArticle($event.detail)">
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
                            <select class="input px-2" @change="filterPublish" x-model="query.data.articleStatus">
                                <option value="" selected x-text="__('all')"></option>
                                <template x-for="status in _o.keys(app.articleStatus)">
                                    <option :value="app.articleStatus[status]" x-text="Str.capitalizeFirst(status)"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </div>

                <!--Empty-->
                <div x-cloak x-show="!load['article.index'] && !articleData?.data?.length">
                    <x-themes.basic.empty-state/>
                </div>
                
                <!--Content-->
                <div x-cloak x-show="articleData?.data?.length" class="flex flex-col gap-2 p-2 max-w-3xl m-auto divide-y divide-gray-300 -mx-4">

                    <template x-for="article in articleData?.data">
                        <div class="flex flex-col gap-1 p-4">
                            <div class="flex flex-col">

                                <!--Title-->
                                <a target="_blank" :href="article.url" class="hover:cursor-pointer hover:underline ">
                                    <span>
                                        <span class="text-gray-600 font-semibold inline text-lg leading-0" x-text="article.title"></span>
                                        <div class="inline-block text-blue-500" >
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                <path d="M6.22 8.72a.75.75 0 0 0 1.06 1.06l5.22-5.22v1.69a.75.75 0 0 0 1.5 0v-3.5a.75.75 0 0 0-.75-.75h-3.5a.75.75 0 0 0 0 1.5h1.69L6.22 8.72Z" />
                                                <path d="M3.5 6.75c0-.69.56-1.25 1.25-1.25H7A.75.75 0 0 0 7 4H4.75A2.75 2.75 0 0 0 2 6.75v4.5A2.75 2.75 0 0 0 4.75 14h4.5A2.75 2.75 0 0 0 12 11.25V9a.75.75 0 0 0-1.5 0v2.25c0 .69-.56 1.25-1.25 1.25h-4.5c-.69 0-1.25-.56-1.25-1.25v-4.5Z" />
                                            </svg>
                                        </div>
                                    </span>

                                </a>

                                <!--Status-->
                                <div class="text-gray-500 text-sm flex flex-col gap-1 sm:flex-row sm:divide-x my-2 sm:divide-gray-300">
                                    <div class="pr-2 flex gap-1">
                                        <x-themes.basic.pages.status-article :status="'article.status_label'"/>
                                        <p x-cloak x-show="article?.status == app.articleStatus.PUBLISHED" x-text="article?.published_label"></p>
                                    </div>
                                    <div class="px-2" x-cloak x-show="article?.category">
                                        <p class="text-indigo-950 text-sm underline" x-text="Str.capitalize(article?.category?.name)"></p>
                                    </div>
                                    <div class="px-2 flex gap-1" x-cloak x-show="article?.created">
                                        <p x-text="__('created')"></p>
                                        <p x-text="article?.created"></p>
                                    </div>
                                </div>

                                <!--Author-->
                                <div class="flex">
                                    <x-themes.basic.pages.avatar-default :image="'article.author.avatar'" :default="'app.defaultUser'" :title="'article.author.name'" />
                                </div>

                                <!--Content-->
                                <div class="h-64 overflow-hidden relative p-2">
                                    <x-themes.basic.markdown-viewer :data="'article.deskripsi'"/>
                                    <div x-cloak x-show="!article?.deskripsi">
                                        <h1 x-text="__('no_content')"></h1>
                                    </div>
                                    <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                                </div>
                            </div>

                            <!--Edit-button-->
                            <div x-cloak x-show="article.author.id == users().data.id" class="my-2">
                                <button class="button-secondary flex items-center" @click="editArticle(article)">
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
                                <h2 class="font-semibold text-base/7 text-gray-600" x-text="___([panel.views,'article'])"></h2>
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
                                <div x-cloak x-show="panel.is('update')" class="flex flex-col gap-4">
                                    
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
                                            <div x-cloak x-show="load['upload.thumbnail']" class="absolute inset-0 flex items-center" >
                                                <x-themes.basic.forms.upload-progress :upload="'uploadThumbnailProgress'"/>
                                            </div>
                                            
                                            <div class="w-64 h-56 overflow-hidden">
                                                <img class="object-contain w-64 h-56" :class="selectedArticle?.thumbnail||'w-20'" :src="selectedArticle?.thumbnail||app.defaultCamera" alt="">
                                            </div>
                                            
                                            <input type="file" @change="updateThumbnail" x-ref="thumbnailInput" hidden>
                                            <button @click.prevent="$refs.thumbnailInput.click()" class="absolute bottom-0 right-0 m-2 p-3 rounded-full bg-indigo-500 text-white hover:cursor-pointer">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                    </div>

                                </div>

                                <!--Category-->
                                <div x-cloak x-show="panel.is('update')" class="col-span-5">
                                    <label for="title" x-text="__('form.field.category')"></label>
                                    <select class="input pr-12!" :class="!articleCategory.length||'w-fit!'" x-model="articleForm.field.category_id" id="category_id">
                                        <option value=""></option>
                                        <template x-for="category in articleCategory">
                                            <option  :value="category.id" x-text="category.name"></option>
                                        </template>
                                    </select>
                                </div>

                                <!--Status-->
                                <div x-cloak x-show="panel.is('update')" class="col-span-5">
                                    <label for="title" x-text="__('form.field.publish')"></label>
                                    <select class="input w-fit! pr-12!" id="published" x-model="articleForm.field.published">
                                        <template x-for="status in _o.keys(app.articleStatus)">
                                            <option :value="app.articleStatus[status]" x-text="Str.capitalizeFirst(status)"></option>
                                        </template>
                                    </select>
                                </div>

                                <!--Text-editor-->
                                <div x-cloak x-show="panel.is('update')" class="col-span-5">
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

        <!--Category-->
        <div x-cloak x-show="panel.is('category')" class="ds-show relative">

            <!--Loading-categori-index-->
            <div  x-cloak x-show="load['category.index']">
                <x-themes.basic.loading-content/>
            </div>

            <!--Back-->
            <button @click="showArticle" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Add-->
            <div x-cloak x-show="!load['category.index']" class="max-w-md border rounded-lg border-gray-300 p-4 m-auto">

                <form x-ref="categoryRef" class="flex flex-col gap-2 relative">

                    <!--Loading-articleAction-->
                    <div  x-cloak x-show="load['category.store'] || load['category.update']">
                        <x-themes.basic.loading-content/>
                    </div>
                    
                    <div class="flex gap-1 items-center text-gray-600">
                        <div class="p-1 bg-gray-200 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25A2.25 2.25 0 0 0 10.5 18v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25V18A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75H18a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </div>
                          
                        <h2 class="font-semibold" x-text="__('category')"></h2>
                    </div>

                    <div class="with-label">
                        <label for="name" x-text="__('form.field.names')+'*'"></label>
                        <div class="mt-2">
                            <input x-model="categoryForm.field.names" type="text" id="names" class="input">
                        </div>
                    </div>
                    
                    <!--Alert-->
                    <div x-cloak x-show="categoryForm.errorForm">
                        <x-themes.basic.alert-form :form="'categoryForm.errorForm'"></x-themes.basic.alert-form>
                    </div>

                    <div class="flex justify-end gap-x-2">
                        <button @click.prevent="initVar(['resetCategoryForm'])" class="button-optional" x-text="__('reset')"></button>
                        <button @click.prevent="callCategoryAction" class="button-primary-indigo" x-text="__(categoryAction)"></button>
                    </div>

                </form>
            </div>

            <!--List-->
            <div x-cloak x-show="!load['category.index']" class="my-4">
                <div class="flex flex-wrap gap-1">    
                    <template x-for="category in categoryData">
                        <div class="flex items-center border border-gray-600 rounded-full w-fit">
                            <button @click="editCategory(category)" class="hover:cursor-pointer px-2">
                                <p class="text-gray-800 text-sm" x-text="category.name"></p>
                            </button>
                            <button @click="deleteCategory(category)" class="hover:cursor-pointer text-gray-600 hover:text-red-900">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>                              
                            </button>
                        </div>
                    </template>
                </div>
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
                "admin.article-category.index":"/api/admin/article-category",
                "admin.article-category.store":"/api/admin/article-category",
                "admin.article-category.update":"/api/admin/article-category",
                "admin.article-category.delete":"/api/admin/article-category",
                "admin.article-upload-thumbnail":"/api/admin/article-upload-thumbnail"
            },
            initVar(key)
            {
                const actions={
                    resetForm:()=>{
                        this.editorConfigArticle.reset()
                        this.articleForm.reset()
                        this.selectedArticle=null
                    },
                    resetCategoryForm:()=>{
                        this.categoryForm.reset()
                        this.categoryAction = 'add'
                    }

                }

                Actionable(actions,key)
            },
            init()
            {
                this.editorConfigArticle = TextEditor(this.routes['admin.libraries.index'])
                this.editorConfigArticle.reset()
                
                this.selectedAsosiasi = window.location.pathname.split('/').pop()  
                this.initVar()
                
                this.fetchArticle(true);
                this.fetchArticleCategory();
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
            load:Loader(['article.index','article.create','article.update','category.index','category.store','category.update','upload.thumbnail']),
            articleForm:FormRequest(['title','category_id','published','deskripsi']),
            categoryForm:FormRequest(['names']),
            query:Query(['articleStatus']),
            editorConfigArticle:{},
            articlePage:Page(['article']),
            articleData:null,
            articleCategory:[],
            searchingArticle:'',
            selectedPage:null,
            categoryAction:'add',
            categoryData:[],
            categorySelected:null,
            articleNav:{
                prev(){
                    this.articlePage.dec('article')
                    this.fetchArticle()
                },
                next(){
                    this.articlePage.inc('article')
                    this.fetchArticle()                    
                }
            },
            updateThumbnail(e)
            {
                let files = e.target.files[0];
                
                const schema =z.object({
                    image:savedSchema.imageLargeSchema
                });
                
                const result = this.articleForm.checkSchema(schema,{image:files})
                
                const {success,data} =result
                
                if(!success){
                    return notification(__('image'),data.value,'alert')
                }

                const formData = new FormData();
                formData.append('image', files, 'thumbnail.jpg');
                this.load.toggle('upload.thumbnail')
                api.post(this.routes['admin.article-upload-thumbnail']+"/"+this.selectedArticle.id,formData,{
                    headers:{
                        'Content-Type': 'multipart/form-data'
                    },
                    onUploadProgress:e=>this.uploadThumbnailProgress.percentage(e),
                    signal:this.uploadThumbnailProgress.signal()
                })
                .then(Res.statusCode(202,(e)=>{
                    const message = e.data['message']                                      
                    this.selectedArticle.thumbnail = message
                    this.fetchArticle()
                }))
                .catch(e=>{
                    if(axios.isCancel(e))
                    {
                        this.uploadThumbnailProgress.init()                        
                    }                      
                })
                .finally(()=>this.load.toggle('upload.thumbnail'))

                                        
            },
            callCategoryAction()
            {
                if(this.categoryAction=='add')
                {
                   this.addCategory() 
                }

                if(this.categoryAction=='update')
                {
                    this.updateCategory()
                }
            },
            categoryPage()
            {
                this.panel.to('category')
                this.fetchCategory()
            },
            addCategory()
            {
                this.categoryForm.bind(this.$refs.categoryRef)

                const schema = z.object({
                    'names':savedSchema.defaultString
                });

                this.categoryForm.bindSchema(schema);                

                this.categoryForm.execute()
                .then(data=>{
                    
                    this.load.toggle('category.store')                
                    
                    api.post(`${this.routes['admin.article-category.store']}/${this.selectedAsosiasi}`,data)
                    .then(Res.statusCode(201,()=>{
                        this.initVar(['resetCategoryForm'])
                        this.fetchCategory()
                    }))
                    .finally(()=>this.load.toggle('category.store'))
                })
            },
            editCategory(category)
            {
                this.categoryForm.field.names = category.name
                this.categoryAction='update'
                this.categorySelected = category
            },
            updateCategory()
            {
                this.categoryForm.bind(this.$refs.categoryRef)
                
                const schema = z.object({
                    'names':savedSchema.defaultString
                });
                
                this.categoryForm.bindSchema(schema);                
                
                this.categoryForm.execute()
                .then(data=>{
                    
                    this.load.toggle('category.update')
                    
                    api.put(`${this.routes['admin.article-category.update']}/${this.categorySelected.id}`,data)
                    .then(Res.statusCode(204,()=>{
                        this.initVar(['resetCategoryForm'])
                        this.fetchCategory()
                    }))
                    .finally(()=>this.load.toggle('category.update'))
                })             
            },
            deleteCategory(category)
            {
                prompter.show('delete')
                .then(e=>{
                    if(e)
                    {
                        api.delete(`${this.routes['admin.article-category.delete']}/${category.id}`)
                        .then(Res.statusCode(204,()=>{
                            this.fetchCategory()
                        }))
                        .finally(()=>prompter.close())
                    }
                })
            },
            fetchCategory()
            {
                this.load.toggle('category.index')

                api.get(`${this.routes['admin.article-category.index']}/${this.selectedAsosiasi}`)
                .then(Res.statusCode(200,e=>{
                    this.categoryData = e.data['message']  
                    this.articleCategory=e.data['message']                  
                }))
                .finally(()=>this.load.toggle('category.index'))
                
  
            },
            searchArticle(data)
            {
                this.searchingArticle = data
                this.articlePage.init('article')
                this.fetchArticle()  
                
            },
            filterPublish()
            {
                this.query.set('articleStatus',this.query.data.articleStatus)  
                this.articlePage.init('article')
                this.fetchArticle(true)   
            },
            fetchArticleCategory()
            {
                api.get(`${this.routes['admin.article-category.index']}/${this.selectedAsosiasi}`)
                .then(Res.statusCode(200,e=>this.articleCategory=e.data['message']))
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

                this.query.valued().forEach(e=>{
                    
                    params.append(e.key,e.value) 
                }) 

                this.load.toggle('article.index')

                api.get(`${this.routes['admin.article-asosiasi.index']}/${this.selectedAsosiasi}?${params}`)
                .then(Res.statusCode(200,(e)=>{
                    
                    this.articleData = e.data                                       
                                        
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
                                this.fetchArticle()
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
                this.articleForm.field.category_id = article.category_id
                this.articleForm.field.published = article.status
                this.panel.to('update');                
            },
            updateArticle()
            {

                this.articleForm.bind(this.$refs.articleRef)
                
                const schema = z.object({
                    'title':savedSchema.defaultString,
                    'category_id':savedSchema.defaultString.optional(),
                    'published':z.coerce.number().optional(),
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
            uploadThumbnailProgress:uploadInit(),
        }))
    })
</script>