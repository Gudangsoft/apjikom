<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi">
    <div x-data="welcomeController" class="relative z-10 pt-14 lg:w-full pb-5">
        
        <div class="pt-4"></div>

        <!--Slider-->
        <div class="flex flex-col xl:-mx-10 lg:flex-row items-start lg:items-center justify-end w-screen p-2 gap-2 lg:gap-2">

            <!-- <div x-data class="min-w-full sm:min-w-md lg:pl-10 lg:min-w-md">
                <h2 class="text-5xl lg:text-7xl" x-text="___(['pages.register','.'])"></h2>
                <h2 class="text-5xl lg:text-7xl" x-text="___(['pages.join','.'])"></h2>
                <div class="mt-3 lg:mt-6">
                    <h2 class="text-2xl text-gray-600 lg:text-3xl" x-text="__('pages.join_sempro')"></h2>
                    <h2 class="text-4xl text-gray-800 lg:text-6xl whitespace-nowrap" x-text="__('pages.get_certificate')"></h2>
                </div>
                <div class="flex gap-1 py-5 justify-end">
                    <div class="p-3 flex-grow bg-gray-200">
                        <p x-text="__('pages.get_benefit')"></p>
                    </div>
                    <a href="{{route('account.register.create')}}" class="button-primary-indigo rounded-none!" x-text="__('pages.register_now')"></a>
                </div>
            </div> -->

            <div class="relative w-full overflow-hidden">
              
                <!-- Slide container -->
                <div x-data id="carousel" class="flex w-full rounded-lg transition-transform duration-500 ease-in-out">

                    <template x-for="(a,x) in [1,2]">
                        <div class="w-full shrink-0 relative">
                            <img :src="`/assets/placeholders/slider-${a}.jpg`" class="object-cover rounded-lg object-center w-full shrink-0" />
                            <div class="absolute inset-x-0 bottom-0 flex justify-end rounded-b-lg backdrop-blur p-2 items-center">
                                <div class="max-w-md flex h-fit sm:h-12 items-start lg:items-center gap-1 overflow-hidden">
                                    <p class="text-white text-sm sm:text-medium leading-none">Agenda bersama pak bupati jawa timur seusai minum kopi siandia yalin kayak anita</p>
                                    <div class="shrink-0">
                                        <a  class="button-primary-indigo text-xs! sm:text-sm!" href="#">Join Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                 </div>
              
                <!-- Controls -->
                <button onclick="prev()" class="absolute top-1/2 left-3 -translate-y-1/2 bg-white/80 hover:bg-white text-black rounded-full px-3 py-1 shadow">
                  ❮
                </button>
                <button onclick="next()" class="absolute top-1/2 right-3 -translate-y-1/2 bg-white/80 hover:bg-white text-black rounded-full px-3 py-1 shadow">
                  ❯
                </button>
            </div>
              
              <script>
                const carousel = document.getElementById("carousel");
                const totalSlides = carousel.children.length;
                let currentIndex = 0;
              
                function updateCarousel() {
                  carousel.style.transform = `translateX(-${currentIndex * 100}%)`;
                }
              
                function prev() {
                  currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                  updateCarousel();
                }
              
                function next() {
                  currentIndex = (currentIndex + 1) % totalSlides;
                  updateCarousel();
                }
              
                // Autoplay every 5 seconds
                setInterval(next, 2000);
              </script>

        </div>

        <!--Latest-updates-->
        <div>
            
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

            @foreach($articles as $article)
                
                @if($loop->first)

                <!--Latest-article-->
                <div class="col-span-3">

                    <div class="bg-white border-gray-100 m-2 flex flex-col gap-2 shadow rounded-lg p-2 sm:p-8">

                        <p class="text-xl md:text-3xl font-semibold text-gray-700">{{$article->title}}</p>

                        <div class="flex flex-col lg:flex-row  gap-3 m-4">

                            <div class="shrink-0 sm:w-md xl:w-2xl h-96">

                                <!--Thumbail-->
                                <img class="object-contain w-full h-full" src="{{$article->thumbnail??asset('assets/placeholders/activity.svg')}}" alt="">
 
                            </div>

                            <div>
                                
                                <!--Article-content-->
                                <div class="h-96 overflow-hidden relative">
                                    <div x-data="{data:`{{$article->deskripsi}}`}">
                                        <div x-html="md.render(data)" class="prose"></div>
                                    </div>
                                    <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                                </div>
                                
                                <!--Read-more-->
                                <div class="flex items-center gap-1 justify-end">
                                    <a href="{{$article->url}}" class="flex gap-1 items-center">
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
                                <x-themes.basic.blades.avatar :user="$article->author"/>   
                                <p>-</p>
                                <p class="font-semibold text-gray-600">{{$article->category?->name}}</p>
                                <p class="text-gray-500">{{$article->published_label}}</p>
                            </div>
                        </div>

                    </div>

                </div>
                    
                @endif

            @endforeach

            </div>

        </div>

        <!--Seminar-->
        <div>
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
                <x-themes.basic.blades.sempro :sempro="$sempro" />
            </div>

            <div class="flex justify-center items-center">
                <hr class="w-full border-gray-300">
                <a class="text-gray-600 underline px-5 whitespace-nowrap" href="{{route('static.seminar-webinar.index')}}" x-text="___(['all','sempro'])"></a>
                <hr class="w-full border-gray-300">
            </div>
        </div>

        <!--Article-->
        <div>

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

                @foreach($articles as $article)

                @if(!$loop->first)
                    <!--Top-3-article-->
                    <div class="col-span-3 lg:col-span-1 sm:p-3 shadow bg-white rounded-lg m-2">
                            
                        <div class="p-4">

                            <div>
                                <a href="{{$article->url}}" class="hover:underline">
                                    <h2 class="font-semibold text-xl text-gray-700 leading-tight">{{$article->title}}</h2>
                                </a>
                            </div>

                            <!--Status-->
                            <div class="text-gray-500 text-sm flex flex-col gap-1 sm:flex-row sm:divide-x my-2 sm:divide-gray-300">
                                <div class="pr-2 flex gap-1">
                                    <div class="flex items-center gap-2">
                                        <div class="w-fit">
                                            <p class="text-xs px-1.5 whitespace-nowrap rounded-full border border-green-300 text-green-900 bg-green-200" x-text="__('{{strtolower($article->status_label)}}')"></p>
                                        </div>                            
                                        <p>{{$article->published_label}}</p>
                                    </div>
                                </div>
                                <div class="px-2">
                                    <p>{{$article->category?->name}}</p>
                                </div>
                            </div>

                            <!--Author-->
                            <div class="flex items-center">
                                <x-themes.basic.blades.avatar :user="$article->author" />
                                    <!--Reading-time-->
                                    <div class="p-2">
                                        <p class="font-semibold text-sm border-l px-2 border-gray-300 text-gray-600" x-text="readingTime(`{{$article->deskripsi}}`)"></p>
                                    </div>
                            </div>
                        </div>

                        <div class="px-4 my-3"> 
                                
                            @if($article->thumbnail)

                            <!--Thumbnail-->
                            <div class="h-48 overflow-hidden relative">
                                <img src="{{$article->thumbnail}}" alt="thumbnail">
                                <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                            </div>

                            <!--Read-more-->
                            <div class="flex py-4 my-4 items-center gap-1 justify-end">
                                <a href="{{$article->url}}" class="flex gap-1 items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M2 10a.75.75 0 0 1 .75-.75h12.59l-2.1-1.95a.75.75 0 1 1 1.02-1.1l3.5 3.25a.75.75 0 0 1 0 1.1l-3.5 3.25a.75.75 0 1 1-1.02-1.1l2.1-1.95H2.75A.75.75 0 0 1 2 10Z" clip-rule="evenodd" />
                                    </svg>
                                    <p x-text="__('pages.read_more')"></p>
                                </a>
                            </div>

                            @else

                            <!--Article-content-->
                            <div class="h-48 overflow-hidden relative">
                                <div x-data="{data:`{{$article->deskripsi}}`}">
                                    <div x-html="md.render(data)" class="prose"></div>
                                </div>
                                <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                            </div>

                            <!--Read-more-->
                            <div class="flex py-4 my-4 items-center gap-1 justify-end">
                                <a href="{{$article->url}}" class="flex gap-1 items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M2 10a.75.75 0 0 1 .75-.75h12.59l-2.1-1.95a.75.75 0 1 1 1.02-1.1l3.5 3.25a.75.75 0 0 1 0 1.1l-3.5 3.25a.75.75 0 1 1-1.02-1.1l2.1-1.95H2.75A.75.75 0 0 1 2 10Z" clip-rule="evenodd" />
                                    </svg>
                                    <p x-text="__('pages.read_more')"></p>
                                </a>
                            </div> 

                            @endif

                        </div>

                    </div> 
                @endif
                @endforeach
            </div>

            <div class="flex justify-center items-center">
                <hr class="w-full border-gray-300">
                <a class="text-gray-600 underline px-5 whitespace-nowrap" href="{{route('static.articles.index')}}" x-text="___(['all','pages.articles'])"></a>
                <hr class="w-full border-gray-300">
            </div>
        </div>


    </div>
</x-themes.basic.root-page>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('welcomeController',()=>({
            
        }))
    })
</script>