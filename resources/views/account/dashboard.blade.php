<x-themes.basic.dashboard :menu="$menu">
    <!--Content-dashboard-->
    <section x-data="accountDashboard" class="content-dashboard edges content-nonav">

        <!--Main Area-->
        <div class="md:flex md:justify-between ">
            
            <!--Feed-->
            <div x-cloak x-show="views=='feed'" class="p-4 h-screen" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                <!--Title-->
                <div class="flex items-center gap-2">
                    <div class="bg-gray-200 p-2 text-gray-600 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                    </div>
                    <h2 class="text-gray-500 font-semibold" x-text="__('latest_news')"></h2>
                </div>

                <!--Upcoming-event-->
                <div>

                </div>

                <!--Activity-Log-->
                <div>

                </div>
            </div>

            <!--Asosiasi-->
            <div x-cloak x-show="views=='asosiasi'" class="w-full" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                <!--Back-->
                <button @click="showPage('feed')" class="back-button-content">
                    <x-themes.basic.forms.back-button/>
                </button>

                <!--detail-->
                <div x-cloak x-show="asosiasiDetail!==null"  >
                    <x-themes.basic.pages.asosiasi x-bind="asosiasiDetail"/>
                </div>

            </div>

            <!--Right-sidebar-->
            <div x-data="{open:false}" class="fixed lg:relative bg-white lg:w-1/4 shrink-0 lg:h-screen left-0 right-0 bottom-0" @click.outside="open=false" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <div class="lg:hidden">
                    <button @click="open=!open" class="flex items-center gap-1 text-gray-500 border border-gray-300  font-semibold  w-full hover:cursor-pointer">
                        <div class="p-2 bg-gray-400 text-white">
                            <svg x-cloak x-show="!open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 18.75 7.5-7.5 7.5 7.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 7.5-7.5 7.5 7.5" />
                            </svg>
                            <svg x-cloak x-show="open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 5.25 7.5 7.5 7.5-7.5m-15 6 7.5 7.5 7.5-7.5" />
                            </svg>
                        </div>
                          
                          <p x-text="__('recomendation')"></p>
                    </button>
                </div>
                <div x-cloak :class="open||'hidden'" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"  class="lg:block border-l shadow lg:rounded-tr-lg lg:rounded-br-lg border-gray-300 p-4 lg:h-full">

                    <!--Title-content-->
                    <div class="flex items-center border-b pb-4 mb-6 border-gray-300/50 gap-1">
                        <div class="bg-gray-200/70 p-1 text-gray-600 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                            </svg>
                        </div>
                        <p class="text-gray-500 font-semibold" x-text="___(['asosiasi','latest'])"></p>
                    </div>

                    <!--Content-->
                    <div class="my-4">
                        <div class="flex flex-col gap-2">
                            <template x-for="asosiasi in asosiasiData?.data">
                                <button @click="showAsosiasiDetail(asosiasi),open=false" class="flex gap-1 hover:cursor-pointer">
                                    <div class="flex gap-1" >
                                        <x-themes.basic.avatar :image="'asosiasi.logo?asosiasi.logo:app.organisationImage'"/>
                                    </div>
                                    <div class="flex" :class="asosiasi?.nama.length<100?'items-center':'items-start'">
                                        <p  class="text-gray-500 text-start text-sm hover:underline" x-text="Str.capitalize(asosiasi?.nama)"></p>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        
    </section>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('accountDashboard',()=>({
            routes:{
                "asosiasi.index":"/api/v1/asosiasi",
                "account.asosiasi-join":"/api/v1/account/asosiasi-join",
                "account.profile":"/api/v1/account/profile",
                "account.asosiasi-reactivate":"/api/v1/account/asosiasi-reactivate"
            },
            account:null,
            init(){
                this.fetchAsosiasi()
                this.fetchProfile()
            },
            views:'feed',
            showPage(page)
            {
                this.views = page
            },
            asosiasiDetail:null,
            asosiasiData:null,
            showAsosiasiDetail(data)
            {
                this.asosiasiDetail=data
                this.showPage('asosiasi')
            },
            fetchProfile()
            {
                api.get(`${this.routes['account.profile']}`)
                    .then(Res.statusCode(200,(data)=>{
                        if(data.data['message'])
                        {
                            this.account = data.data['message']  
                            users().setAsosiasi(this.account?.asosiasi)                          
                        }
                    }))
            },
            fetchAsosiasi()
            {
                api.get(`${this.routes['asosiasi.index']}?per_page=5`)
                .then(e=>{
                    this.asosiasiData = e.data
                    
                })
            }
            
        }))
    })
</script>