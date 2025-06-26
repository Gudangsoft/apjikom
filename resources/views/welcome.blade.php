<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi" x-bind="webAsosiasi">
    
    <div x-data="welcomeController(@js($additional))" class="z-10 pt-14 lg:w-full pb-5">
        
        <div class="sm:pt-4"></div>

        <!--Slider-->
        <div x-cloak x-show="banners.length" class="sm:absolute sm:w-screen left-0">

            <div class="relative sm:h-[32rem] overflow-hidden">
              
                <!-- Slide container -->
                <div id="carousel" x-ref="carousel" class="flex transition-transform duration-500 ease-in-out">

                    <template x-for="banner in banners">
                        <div class="w-full shrink-0 sm:h-[32rem] relative">
                            <img :src="banner.link" class="object-cover object-center sm:h-full w-full shrink-0" />
                            <div x-cloak x-show="banner.url || banner.caption" class="absolute inset-x-0 bottom-0 rounded-b-lg backdrop-blur p-2">
                                <div class="flex items-center xl:justify-center gap-1 justify-end overflow-hidden">
                                    <p x-cloak x-show="banner.caption" class="text-white text-sm xl:text-lg leading-none" x-text="banner.caption"></p>
                                    <div  x-cloak x-show="banner.url"  class="shrink-0">
                                        <a class="button-primary-indigo text-xs! sm:text-sm! xl:text-lg!" :href="banner.url" x-text="banner.url_text"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                 </div>
              
                <!-- Controls -->
                <button @click="carouselPrev" class="absolute top-1/2 left-3 -translate-y-1/2 bg-white/80 hover:bg-white text-black rounded-full px-3 py-1 shadow">
                  ❮
                </button>
                <button @click="carouselNext" class="absolute top-1/2 right-3 -translate-y-1/2 bg-white/80 hover:bg-white text-black rounded-full px-3 py-1 shadow">
                  ❯
                </button>
            </div>

        </div>

        <!--Slider-sr-->
        <div x-cloal x-show="banners.length" class="sm:h-[32rem]"></div>

        <!--Latest-updates-->
        <div x-cloak x-show="articles.length">
            
            <div class="my-4 p-2 flex gap-1">
                <div class="p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                      </svg>
                      
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800" x-text="__('latest_updates')"></h2>
                    <p class="text-gray-700" x-text="__('pages.latest_news')"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-2">

                <!--Latest-article-->
                <div x-data="{firstArticle:articles[0]}" class="col-span-3">

                    <div class="bg-white border-gray-100 m-2 flex flex-col gap-2 shadow rounded-lg p-2 sm:p-8">

                        <a :href="firstArticle?.url" class="hover:underline">
                            <p class="text-xl md:text-3xl font-semibold text-gray-700" x-text="firstArticle?.title"></p>
                        </a>

                        <div class="flex flex-col lg:flex-row  gap-3 m-4">
                            <div class="shrink-0 sm:w-md xl:w-2xl h-96">

                                <!--Thumbail-->
                                <img class="object-contain w-full h-full" :src="firstArticle?.thumbnail||app.defaultActivity" alt="">
 
                            </div>

                            <div>
                                <!--Article-content-->
                                <div class="h-96 overflow-hidden relative">
                                    <div >
                                        <div x-html="md.render(firstArticle?.deskripsi||'')" class="prose"></div>
                                    </div>
                                    <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                                </div>
                                                                
                                <!--Read-more-->
                                <div class="flex items-center gap-1 justify-end">
                                    <a :href="firstArticle?.url" class="flex gap-1 items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M2 10a.75.75 0 0 1 .75-.75h12.59l-2.1-1.95a.75.75 0 1 1 1.02-1.1l3.5 3.25a.75.75 0 0 1 0 1.1l-3.5 3.25a.75.75 0 1 1-1.02-1.1l2.1-1.95H2.75A.75.75 0 0 1 2 10Z" clip-rule="evenodd" />
                                        </svg>
                                        <p x-text="__('pages.read_more')"></p>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="flex justify-between items-center p-2">

                            <!--Author-->
                            <div class="flex items-center gap-2">
                                <x-themes.basic.pages.avatar-default :image="'firstArticle?.author?.avatar'" :default="'app.defaultUser'" :title="'firstArticle?.author?.name'" />
                                <p>-</p>
                                <p class="font-semibold text-gray-600" x-text="firstArticle?.category?.name"></p>
                                <p class="text-gray-500" x-text="firstArticle?.published_label"></p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!--Seminar-->
        <div x-cloak x-show="sempro.length">
            <div class="my-4 p-2 flex gap-1">
                <div class="p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75m9 0H18A2.25 2.25 0 0 1 20.25 6v12A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V6A2.25 2.25 0 0 1 6 3.75h1.5m9 0h-9" />
                    </svg>
                    
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800" x-text="__('pages.sempro')"></h2>
                    <p class="text-gray-700" x-text="__('pages.join_sempro')"></p>
                </div>
            </div>

            <div>
                <x-themes.basic.pages.sempro  :semproData="'sempro'"/>
            </div>
            
            <div class="flex justify-center items-center">
                <hr class="w-full border-gray-300">
                <a class="text-gray-600 underline px-5 whitespace-nowrap" :href="links?.all_sempro"  x-text="___(['all','sempro'])"></a>
                <hr class="w-full border-gray-300">
            </div>
        </div>

        <!--Article-->
        <div x-cloak x-show="articles.length > 1">

            <div class="my-4 p-2 flex gap-1">
                <div class="p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                      </svg>
                      
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800" x-text="__('pages.articles')"></h2>
                    <p class="text-gray-700" x-text="__('pages.latest_article')"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-2">
                <template x-for="(article,index) in articles">
                    <!--Top-3-article-->
                    <div x-cloak x-show="index!==0" class="col-span-3 lg:col-span-1 sm:p-3 shadow bg-white rounded-lg m-2">
                        <div class="p-4">

                            <div>
                                <a :href="article.url" class="hover:underline">
                                    <h2 class="font-semibold text-xl text-gray-700 leading-tight" x-text="article.title"></h2>
                                </a>
                            </div>

                            <!--Status-->
                            <div class="text-gray-500 text-sm flex flex-wrap gap-1 sm:flex-row sm:divide-x my-2 sm:divide-gray-300">
                                <div class="pr-2 flex gap-1">
                                    <div class="flex items-center gap-2">
                                        <div class="w-fit">
                                            <p class="text-xs px-1.5 whitespace-nowrap rounded-full border border-green-300 text-green-900 bg-green-200" x-text="__(article.status_label.toLowerCase())"></p>
                                        </div>                            
                                        <p x-text="article.published_label"></p>
                                    </div>
                                </div>
                                <div class="px-2">
                                    <p x-text="article?.category?.name"></p>
                                </div>
                            </div>

                            <!--Author-->
                            <div class="flex items-center">
                                <x-themes.basic.pages.avatar-default :image="'article?.author?.avatar'" :default="'app.defaultUser'" :title="'article?.author?.name'" />
                                <!--Reading-time-->
                                <div class="p-2">
                                    <p class="font-semibold text-sm border-l px-2 border-gray-300 text-gray-600" x-text="readingTime(article?.deskripsi)"></p>
                                </div>
                            </div>
                        </div>
                        <div class="px-4 my-3"> 

                            <!--Article-with-thumbnail-->
                            <div x-cloak x-show="article?.thumbnail" >
                                
                                <div class="h-48 overflow-hidden relative">
                                    <img :src="article?.thumbnail" alt="thumbnail">
                                    <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                                </div>
                                
                                <!--Read-more-->
                                <div class="flex py-4 my-4 items-center gap-1 justify-end">
                                    <a :href="article?.url" class="flex gap-1 items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M2 10a.75.75 0 0 1 .75-.75h12.59l-2.1-1.95a.75.75 0 1 1 1.02-1.1l3.5 3.25a.75.75 0 0 1 0 1.1l-3.5 3.25a.75.75 0 1 1-1.02-1.1l2.1-1.95H2.75A.75.75 0 0 1 2 10Z" clip-rule="evenodd" />
                                        </svg>
                                        <p x-text="__('pages.read_more')"></p>
                                    </a>
                                </div>
                                
                            </div>

                            <!--Article-content-->
                            <div x-cloak x-show="!article?.thumbnail">

                                <!--Article-content-->
                                <div class="h-48 overflow-hidden relative">
                                    <div>
                                        <div x-html="md.render(article?.deskripsi||'')" class="prose"></div>
                                    </div>
                                    <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                                </div>
                                
                                <!--Read-more-->
                                <div class="flex py-4 my-4 items-center gap-1 justify-end">
                                    <a :href="article.url" class="flex gap-1 items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M2 10a.75.75 0 0 1 .75-.75h12.59l-2.1-1.95a.75.75 0 1 1 1.02-1.1l3.5 3.25a.75.75 0 0 1 0 1.1l-3.5 3.25a.75.75 0 1 1-1.02-1.1l2.1-1.95H2.75A.75.75 0 0 1 2 10Z" clip-rule="evenodd" />
                                        </svg>
                                        <p x-text="__('pages.read_more')"></p>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </template>
            </div>


            <div class="flex justify-center items-center">
                <hr class="w-full border-gray-300">
                <a class="text-gray-600 underline px-5 whitespace-nowrap" :href="links?.all_article" x-text="___(['all','pages.articles'])"></a>
                <hr class="w-full border-gray-300">
            </div>

        </div>

        <!--Contact-->
        <div class="flex mx-2 flex-col lg:flex-row bg-white p-4 lg:p-8 rounded-lg shadow gap-4 my-4">

            <!--Secondary-contact-->
            <div class="my-4 max-w-md flex flex-col gap-2">

                <div>
                    <h2 class="text-2xl sm:text-4xl font-semibold text-gray-800" x-text="__('pages.contact_service')"></h2>
                    <p class="text-gray-500 leading-tight" x-text="__('pages.contact_service_label')"></p>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="bg-indigo-100 p-3 rounded-full text-indigo-900">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M1.5 4.5a3 3 0 0 1 3-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 0 1-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 0 0 6.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 0 1 1.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 0 1-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5Z" clip-rule="evenodd" />
                          </svg>                          
                        
                    </div>
                    <div>
                        
                        <p class="text-gray-600 font-semibold" x-text="__('form.field.kontak')"></p>
                        <p class="text-gray-600" x-text="asosiasi_contact"></p>
                    </div>
                </div>

                <div x-cloak x-show="webAsosiasi?.address" class="flex items-center gap-4">
                    <div class="bg-indigo-100 p-3 rounded-full text-indigo-900">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                        </svg>
                        
                    </div>
                    <div>
                        
                        <p class="text-gray-600 font-semibold" x-text="__('form.field.address')"></p>
                        <p class="text-gray-600" x-text="webAsosiasi?.address"></p>
                    </div>
                </div>
                
                <div x-cloak x-show="webAsosiasi?.email_asosiasi" class="flex items-center gap-4">
                    <div class="bg-indigo-100 p-3 rounded-full text-indigo-900">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M1.5 8.67v8.58a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3V8.67l-8.928 5.493a3 3 0 0 1-3.144 0L1.5 8.67Z" />
                            <path d="M22.5 6.908V6.75a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3v.158l9.714 5.978a1.5 1.5 0 0 0 1.572 0L22.5 6.908Z" />
                        </svg>                                          
                        
                    </div>
                    <div>
                        <p class="text-gray-600 font-semibold" x-text="__('form.field.email_asosiasi')"></p>
                        <p class="text-gray-600" x-text="webAsosiasi?.email_asosiasi"></p>
                    </div>
                </div>
                
                <div x-cloak x-show="webAsosiasi?.work_hour" class="flex items-center gap-4">
                    <div class="bg-indigo-100 p-3 rounded-full text-indigo-900">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 0 0 0-1.5h-3.75V6Z" clip-rule="evenodd" />
                        </svg>                                                                                  
                        
                    </div>
                    <div>
                        <p class="text-gray-600 font-semibold" x-text="__('form.field.work_hour')"></p>
                        <p class="text-gray-600 whitespace-pre-line" x-text="webAsosiasi?.work_hour"></p>
                    </div>
                </div>
                
            </div>

            <!--Maps-->
            <div x-cloak x-show="webAsosiasi?.maps">
                <div class="overflow-scroll w-full" x-html="webAsosiasi?.maps"></div>
            </div>

        </div>

    </div>

</x-themes.basic.root-page>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('welcomeController',(additional)=>({
            asosiasi_contact:null,
            links:null,
            additional,
            banners:[],
            articles:[],
            sempro:[],
            webAsosiasi:null,
            init()
            {
                this.banners = additional.banners
                this.webAsosiasi = additional.webAsosiasi
                this.articles = additional.articles
                this.links=additional.links
                this.sempro = additional.sempro
                this.asosiasi_contact = this.additional.asosiasi_contact                
                    
                this.$nextTick(()=>{
                    this.carouselInit()
                })
                
            },
            carouselConfig:{
                totalSlides:0,
                currentIndex:0
            },
            carouselInit()
            {
                const carousel = this.$refs.carousel;

                this.carouselConfig.totalSlides = this.banners.length;

                if (this.banners.length) {
                    setInterval(() => {
                        this.carouselNext();
                    }, 5000);
                }

            },
            updateCarousel()
            {
                this.$refs.carousel.style.transform = `translateX(-${this.carouselConfig.currentIndex * 100}%)`;;
            },  
            carouselPrev()
            {
                this.carouselConfig.currentIndex = (this.carouselConfig.currentIndex-1+this.carouselConfig.totalSlides)%this.carouselConfig.totalSlides;
                this.updateCarousel();

            },
            carouselNext()
            {                
                this.carouselConfig.currentIndex = (this.carouselConfig.currentIndex+1)%this.carouselConfig.totalSlides;
                this.updateCarousel();

            }
        }))
    })
</script>