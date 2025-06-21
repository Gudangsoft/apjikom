<x-themes.basic.dashboard :menu="$menu">
<div x-data="websiteController" class="main-area">

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>
    
    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard content-nonav">

        <!--List-asosiasi-->
        <div  class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <div @refresh="fetchAsosiasi()">
                <x-themes.basic.pages.asosiasi-list x-bind="dataAsosiasi">
                    <x-slot:content>

                        <div class="card-navigation">
                            <div class="flex gap-1 overflow-scroll scroll-container overflow-y-hidden">
                                <a class="button-primary" :href="goto('menu',data.id)">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                      </svg>                                      
                                    
                                    <span class="whitespace-nowrap">Menu</span>
                                </a>
                                <a class="button-primary" :href="goto('page',data.id)">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                                    </svg>
                                    
                                    <span class="whitespace-nowrap" x-text="__('page')"></span>
                                </a>
                                <a class="button-primary" :href="goto('article',data.id)">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                                      </svg>                                      
                                    
                                    <span class="whitespace-nowrap" x-text="__('article')"></span>
                                </a>
                                <a class="button-primary" :href="goto('web_asosiasi',data.id)">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                      </svg>                                                                         
                                    
                                    <span class="whitespace-nowrap" x-text="__('configuration')"></span>
                                </a>
                            </div>
                            
                        </div>
                    </x-slot:content>
                </x-themes.basic.pages.asosiasi-list>
            </div>
                
        </div>

    </section>
</div>
</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('websiteController',()=>({
            routes:{
                "admin.asosiasi.index":"/api/admin/asosiasi",
                "admin.menu-asosiasi.create":"/admin/menu-asosiasi",
                "admin.page-asosiasi.create":"/admin/page-asosiasi",
                "admin.article-asosiasi.create":"/admin/article-asosiasi",
                "admin.web-asosiasi":"/admin/web-asosiasi"
            },
            init()
            {                        
                this.fetchAsosiasi(true);
            },
            goto(page,asosiasi)
            {
                const pages = {
                    'menu':this.routes['admin.menu-asosiasi.create'],
                    'page':this.routes['admin.page-asosiasi.create'],
                    'article':this.routes['admin.article-asosiasi.create'],
                    'web_asosiasi':this.routes['admin.web-asosiasi']
                }

                return pages[page]+'/'+asosiasi
            },
            page:Page(['asosiasi']),
            load:Loader(['asosiasi.index']),
            search(query)
            {
                this.searchKey=query
                this.page.init('asosiasi')
                this.fetchAsosiasi(true)         
            },
            searchKey:'',
            dataAsosiasi:[],
            fetchAsosiasi(initial=false)
            {
                let params = new URLSearchParams()
                
                params.append('page',this.page.value('asosiasi'))
                
                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }

                this.load.init(initial,'asosiasi.index')

                api.get(`${this.routes['admin.asosiasi.index']}?${params}`)
                .then(Res.statusCode(200,data=>this.dataAsosiasi = data.data))
                .finally(()=>this.load.init(initial,'asosiasi.index'))
            },
            asosiasiNav:{
                prev(){
                    this.page.dec('asosiasi')
                    this.fetchAsosiasi()
                },
                next(){
                    this.page.inc('asosiasi')
                    this.fetchAsosiasi()                    
                }
            }
        }))
    })
</script>