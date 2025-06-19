<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi">
    <div x-data="articleController(@js($asosiasi))" class="relative bg-white z-10 pt-14">
        
         <div class="pt-4"></div>

        <div class="relative p-2 sm:p-4 w-full lg:px-8 lg:py-6 lg:pr-0">
            
            <div>
                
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
                            <a class="inline-block border p-1 bg-gray-100 border border-gray-300" href="#">
                                <p class="whitespace-nowrap text-sm text-gray-600">{{$category->name}}</p>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!--Article-->
                <div class="max-w-3xl">

                    <div class="flex justify-end">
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
                    <div class="max-w-3xl md:px-8 flex flex-col gap-6 ">
                        <!--Content-->
                        <div x-cloak x-show="articleData?.data?.length" class="flex flex-col gap-2 p-2 divide-y divide-gray-300 -mx-4">
                            <template x-for="article in articleData?.data">
                                <div class="flex flex-col gap-1 p-4">
                                    <div class="flex flex-col">

                                        <!--Title-->
                                        <a :href="article.url" class="hover:cursor-pointer hover:underline ">
                                            <span>
                                                <span class="text-gray-600 font-semibold inline text-lg sm:text-2xl leading-0" x-text="article.title"></span>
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
                                        <div class="h-32 overflow-hidden relative p-2">
                                            <x-themes.basic.markdown-viewer :data="'article.deskripsi'"/>
                                            <div x-cloak x-show="!article?.deskripsi">
                                                <h1 x-text="__('no_content')"></h1>
                                            </div>
                                            <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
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
                    </div>

                    <!--Sidebar-->
                    <div>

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
                })
            },
            articleData:null,
            page:Page(['article']),
            load:Loader(['article']),
            query:Query(['isOldest']),
            articleActive:1,
            loadMore()
            {
                this.page.inc('article')
                this.fetchArticle()  
            },
            changeSort(isOldest)
            {                
                this.isOldest = isOldest;
                this.query.set('isOldest',isOldest?1:0)
                this.fetchArticle(true)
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

                this.load.toggle('article')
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
                .finally(()=>this.load.toggle('article'))
            }
        }))
    })
</script>