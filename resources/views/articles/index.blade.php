<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi">
    <div x-data="articleController(@js($asosiasi))" class="relative bg-white z-10 pt-14">
        
         <div class="pt-4"></div>

        <div class="relative p-2 sm:p-4 w-full lg:px-8 lg:py-6 lg:pr-0 flex">
            
            <div class="w-full">
                
                <!--Title-->
                <div>
                    <h2 class="text-xl sm:text-4xl font-extrabold text-gray-800" x-text="__('article')"></h2>
                </div>

                <!--Category-->
                <div class="flex items-center gap-2 my-4">
                    <div>
                        <p class="text-sm font-semibold text-gray-600" x-text="__('category')"></p>
                    </div>
                    <div class="p-2 overflow-scroll scroll-container overflow-y-hidden">
                        <div class="flex gap-1">
                            @foreach($articleCategories as $category)
                            <a @click.prevent="filterWithCategory('{{$category->name}}')" class="inline-block border p-1 bg-gray-100 border border-gray-300" href="#">
                                <p class="whitespace-nowrap text-sm text-gray-600">{{$category->name}}</p>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex w-full gap-4">
                    
                    <!--Article-->
                    <div class="xl:w-3xl xl:shrink-0">
                        
                        <div class="flex justify-between">
                            
                            <!--Filter-page-->
                            <div class="flex" @refresh="fetchArticle">
                                <x-themes.basic.forms.filter-view :query="'query'"/>
                            </div>
                            
                            <div x-data="{open:false}" class="relative">
                                <button @click="open=!open" @click.outside="open=false" class="flex hover:cursor-pointer items-center gap-2">
                                    <p class="text-gray-600" x-text="isOldest?__('oldest'):__('latest')"></p>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5" />
                                        </svg>
                                    </div>
                                </button>
                                
                                <!-- Dropdown below the parent -->
                                <div x-cloak x-show="open" class="absolute top-full left-0 rounded-lg border border-gray-100 w-22 bg-white shadow-md my-1">
                                    <div class="flex flex-col gap-1 text-sm">
                                        <button @click="changeSort(false)" class="hover:cursor-pointer hover:bg-gray-100 p-2" x-text="__('latest')"></button>
                                        <button @click="changeSort(true)" class="hover:cursor-pointer hover:bg-gray-100 p-2" x-text="__('oldest')"></button>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        
                        <!--Article-->
                        <div class="max-w-3xl md:px-8 flex flex-col gap-6">
                            
                            <div x-cloak x-show="load.initial">
                                <x-themes.basic.loading-page/>
                            </div>
                            
                            <!--Content-->
                            <div x-cloak x-show="articleData?.data?.length" class="flex flex-col gap-2 p-2 divide-y divide-gray-300" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                                <template x-for="article in articleData?.data">
                                    
                                    <div class="flex flex-col gap-1 sm:p-4">
                                        <div class="flex flex-col">
                                            <!--Title-->
                                            <a :href="article.url" class="hover:cursor-pointer hover:underline ">
                                                <span>
                                                    <span class="text-gray-600 font-semibold inline text-lg sm:text-2xl leading-0" x-text="article.title"></span>
                                                </span>
                                            </a>
                                            
                                            <!--Status-->
                                            <div class="text-gray-500 text-sm flex flex-wrap gap-1 sm:flex-row sm:divide-x my-2 sm:divide-gray-300">
                                                <div class="pr-2 flex gap-1">
                                                    <x-themes.basic.pages.status-article :status="'article.status_label'"/>
                                                    <p x-cloak x-show="article?.status == app.articleStatus.PUBLISHED" x-text="article?.published_label"></p>
                                                </div>
                                                <div class="px-2" x-cloak x-show="article?.category">
                                                    <a href="#" @click.prevent="filterWithCategory(article?.category?.name)">
                                                        <p class="text-indigo-950 text-sm underline" x-text="Str.capitalize(article?.category?.name)"></p>
                                                    </a>
                                                </div>
                                                <div class="px-2 flex gap-1" x-cloak x-show="article?.created">
                                                    <p x-text="__('created')"></p>
                                                    <p x-text="article?.created"></p>
                                                </div>
                                            </div>
                                            
                                            <!--Author-->
                                            <div class="flex items-center">
                                                <a href="#" class="hover:underline" @click.prevent="filterByAuthor(article.author)">
                                                    <x-themes.basic.pages.avatar-default :image="'article.author.avatar'" :default="'app.defaultUser'" :title="'article.author.name'" />
                                                </a>
                                                <!--Reading-time-->
                                                <div class="p-2">
                                                    <p class="font-semibold text-sm border-l px-2 border-gray-300 text-gray-600" x-text="readingTime(article?.deskripsi)"></p>
                                                </div>
                                            </div>
                                            
                                            <!--Thumbnail-->
                                            <div x-cloak x-show="article?.thumbnail" class="my-3">
                                                <img class="object-contain w-full h-full" :src="article?.thumbnail" alt="">
                                            </div>
                                            
                                            <!--Content-->
                                            <div class="h-64 overflow-hidden relative sm:p-2 my-3">
                                                <x-themes.basic.markdown-viewer :data="'article.deskripsi'"/>
                                                <div x-cloak x-show="!article?.deskripsi">
                                                    <h1 x-text="__('no_content')"></h1>
                                                </div>
                                                <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                                            </div>
                                            
                                            <!--Read-more-->
                                            <div class="flex items-center justify-center">
                                                <div>
                                                    <a :href="article.url" class="flex flex-col hover:underline items-center px-2 py-1" >
                                                        <p class="text-sm text-gray-600 leading-tight" x-text="__('pages.read_more')"></p>
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                                        </svg>
                                                        
                                                    </a>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    
                                </template>
                                
                                <!--load-more-->
                                <div class="flex items-center justify-center">
                                    <button :disabled="load.article" class="button-accent-indigo w-fit flex gap-2" x-show="articleActive<articleData?.last_page" @click="loadMore">
                                        <div x-cloak x-show="load.article" class="loading loading-spinner"></div>
                                        <p x-text="__('load_more')"></p>
                                    </button>
                                </div>
                            </div>
                            
                            <!--Empty-->
                            <div x-cloak x-show="!load['article'] && !articleData?.data?.length">
                                <x-themes.basic.empty-state/>
                            </div>
                            
                        </div>
                        
                        
                    </div>
                    
                    <div class="hidden xl:block xl:w-full">

                        <!--News-article-->
                        <div class="p-4">

                            <div class="flex gap-2">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                                    </svg>
                                </div>
                                  
                                <h2 x-text="__('news')"></h2>
                            </div>

                            <!--Content-news-->
                            <div x-cloak x-show="newsArticle.length" class="my-2">
                                <div class="flex flex-col gap-2">
                                    
                                    <template x-for="news in newsArticle">
                                        <div>
                                            <div>
                                                <a :href="news?.url" class="hover:underline">
                                                    <h3 class="font-semibold text-gray-800" x-text="news.title"></h3>
                                                </a>
                                                <div class="flex items-center">
                                                    <div class="flex items-center text-gray-400 gap-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                            <path fill-rule="evenodd" d="M1 8a7 7 0 1 1 14 0A7 7 0 0 1 1 8Zm7.75-4.25a.75.75 0 0 0-1.5 0V8c0 .414.336.75.75.75h3.25a.75.75 0 0 0 0-1.5h-2.5v-3.5Z" clip-rule="evenodd" />
                                                        </svg>
                                                        
                                                        <p class="text-gray-500 text-sm" x-text="news?.published_label"></p>
                                                    </div>
                                                    <!--Reading-time-->
                                                    <div class="p-2">
                                                        <p class="font-semibold text-sm text-gray-600" x-text="readingTime(news?.deskripsi)"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--Thumbnail-->
                                            <div x-cloak x-show="news?.thumbnail" class="my-1 h-16 overflow-hidden">
                                                <img class="object-cover w-full" :src="news?.thumbnail" alt="">
                                            </div>
                                            <div class="relative">
                                                <!--Content-->
                                                <div class="h-16 overflow-hidden relative">
                                                    <x-themes.basic.markdown-viewer :data="'news.deskripsi'"/>
                                                    <div x-cloak x-show="!news?.deskripsi">
                                                        <h1 x-text="__('no_content')"></h1>
                                                    </div>
                                                    <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    
                                </div>
                            </div>

                            <!--Empty-news-->
                            <div x-cloak x-show="!newsArticle.length" class="h-32 flex items-center justify-center">
                                <div class="flex items-center gap-2">
                                    <div class="text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
                                        </svg>
                                    </div>
                                      
                                      <p class="text-sm text-gray-500" x-text="__('stay_tune')"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
            </div>
            
        </div>
    </div>
</x-themes.basic.root-page>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('articleController',(asosiasi)=>({
            routes:{
                "public.article.index":"/api/v1/public/article"
            },
            asosiasi,
            isOldest:false,
            init()
            {
                this.$nextTick(()=>{
                    this.fetchArticle(true)
                    this.fetchNewsArticle()
                })
            },
            articleData:null,
            page:Page(['article']),
            load:Loader(['article','initial','category']),
            query:Query(['isOldest']),
            articleActive:1,
            newsArticle:[],
            loadMore()
            {
                this.page.inc('article')
                this.fetchArticle()  
            },
            changeSort(isOldest)
            {                
                if(this.isOldest==isOldest)return
                this.isOldest = isOldest;
                this.query.set('isOldest',isOldest?1:0,true)
                if(!isOldest)this.query.remove('isOldest')
                this.fetchArticle(true)
            },
            filterByAuthor(author)
            {
                this.query.set('author',author.id,true)
                this.fetchArticle(true)
            },
            filterWithCategory(category)
            {
                this.query.set('category',category)
                this.fetchArticle(true)                
            },
            fetchNewsArticle()
            {
                const category='berita'

                api.get(`${this.routes['public.article.index']}/${this.asosiasi.id}?category=${category}`)
                    .then(Res.statusCode(200,e=>{
                        this.newsArticle=e.data.data                        
                    }))
            },
            fetchArticle(initial=false)
            {
                let params = new URLSearchParams()

                if(initial)
                {
                    this.articleData =null
                    this.page.init('article')
                    this.articleActive=1
                }
                    
                params.append('page',this.page.value('article'))

                this.query.valued().forEach(e=>{
                   params.append(e.key,e.value) 
                })

                this.load.init(initial,'article')
                api.get(`${this.routes['public.article.index']}/${this.asosiasi.id}?${params}`)
                .then(Res.statusCode(200,(e)=>{
                                        
                    if(this.articleData==null)
                    {
                        this.articleData = e?.data
                        
                    }else{
                        this.articleData.data = [...this.articleData?.data,...e?.data?.data]
                    }

                    this.articleActive++
                                        
                }))
                .finally(()=>this.load.init(initial,'article'))
            }
        }))
    })
</script>