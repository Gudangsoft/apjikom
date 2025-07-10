<x-themes.basic.dashboard :menu="$menu">
    <!--Content-dashboard-->
    <section x-data="accountDashboard(@Js($collections))" class="content-dashboard edges content-nonav">

        <!--Dialogs-->
        <div>            
            <!--Create-->
            <template x-teleport="#dialog-content">
                <div x-show="dialogs.content=='suggestAsosiasi'" class="relative bg-white rounded-lg w-100">
                    
                    <!--Content placeholder-->
                    <div class="p-4 relative">


                        <div class="flex gap-2 items-center text-lg font-semibold text-gray-600">
                            <div class="bg-yellow-100 rounded p-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-yellow-600">
                                    <path d="M16.881 4.345A23.112 23.112 0 0 1 8.25 6H7.5a5.25 5.25 0 0 0-.88 10.427 21.593 21.593 0 0 0 1.378 3.94c.464 1.004 1.674 1.32 2.582.796l.657-.379c.88-.508 1.165-1.593.772-2.468a17.116 17.116 0 0 1-.628-1.607c1.918.258 3.76.75 5.5 1.446A21.727 21.727 0 0 0 18 11.25c0-2.414-.393-4.735-1.119-6.905ZM18.26 3.74a23.22 23.22 0 0 1 1.24 7.51 23.22 23.22 0 0 1-1.41 7.992.75.75 0 1 0 1.409.516 24.555 24.555 0 0 0 1.415-6.43 2.992 2.992 0 0 0 .836-2.078c0-.807-.319-1.54-.836-2.078a24.65 24.65 0 0 0-1.415-6.43.75.75 0 1 0-1.409.516c.059.16.116.321.17.483Z" />
                                  </svg>
                                  
                            </div>
                              
                            <h2><span x-text="__('hello')"></span>, <span x-text="Str.capitalize(users().data.name)"></span> !</h2>
                        </div>

                        <div class="my-3 flex flex-col gap-3">
                            <span class="text-gray-600" x-text="__('suggest_asosiasi_label')"></span>
                            <span>
                                <a class="button-primary-indigo" href="/asosiasi">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path d="M8.25 10.875a2.625 2.625 0 1 1 5.25 0 2.625 2.625 0 0 1-5.25 0Z" />
                                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-1.125 4.5a4.125 4.125 0 1 0 2.338 7.524l2.007 2.006a.75.75 0 1 0 1.06-1.06l-2.006-2.007a4.125 4.125 0 0 0-3.399-6.463Z" clip-rule="evenodd" />
                                    </svg>
                                    
                                    <p x-text="__('asosiasi')"></p>
                                </a>
                            </span>
                        </div>

                        <!--Close-->
                        <a href="#" @click.prevent="closeDialogSuggest" class="absolute top-0 right-0">
                            <div class="text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-8">
                                    <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-1.72 6.97a.75.75 0 1 0-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 1 0 1.06 1.06L12 13.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L13.06 12l1.72-1.72a.75.75 0 1 0-1.06-1.06L12 10.94l-1.72-1.72Z" clip-rule="evenodd" />
                                </svg>
                            </div>
                              
                        </a>
                    </div>
                </div>
            </template>
            
        </div>

        <!--Main Area-->
        <div class="md:flex md:justify-between">
            
            <!--Feed-->
            <div x-cloak x-show="views=='feed'" class="p-4 flex flex-col gap-2 w-full" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                
                <!--Upcoming-event-->
                <div class="hidden">
                    <!--Title-->
                    <div class="flex items-center gap-2">
                        <div class="bg-gray-200 p-2 text-gray-600 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                            </svg>
                        </div>
                        <h2 class="text-gray-500 font-semibold" x-text="__('latest_news')"></h2>
                    </div>

                </div>

                <!--Activity-Log-->
                <div class="flex flex-col gap-y-2">

                    <!--Title-->
                    <div class="flex items-center gap-2">
                        <div class="bg-gray-200 p-2 text-gray-600 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 0 1 .778-.332 48.294 48.294 0 0 0 5.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                              </svg>
                              
                        </div>
                        <h2 class="text-gray-500 font-semibold" x-text="__('member_activity')"></h2>
                    </div>

                    <!--Activities-->
                    <div x-cloak x-show="activities?.data?.length" >

                        <div class="flex flex-col gap-2">

                        <template x-for="data in activities?.data">
                            <div>

                                <!--Asosiasi-->
                                <template x-if="data.activity.type=='asosiasi'">
                                    <div class="flex flex-col p-3 sm:p-4 border border-gray-200 shadow-sm rounded-md">

                                        <!--Content-->
                                        <div class="flex flex-col">

                                            <!--Account-->
                                            <div class="flex flex-col xl:flex-row xl:flex-wrap xl:items-center gap-2">
                                                <div class="pb-4 xl:pb-0">
                                                    <x-themes.basic.pages.avatar-default :image="'data.account.avatar'" :title="'data.account.name'" :default="'app.defaultUser'">
                                                        @slot('content')
                                                        <p  class="text-gray-600 text-sm" x-text="data.account.name"></p>
                                                        @endslot
                                                    </x-themes.basic.pages.avatar-default>
                                                </div>
                                                <p class="shrink-0 text-sm font-semibold text-gray-700" x-text="__(activity(data.action))"></p>
                                            </div>
                                            
                                            <!--Activity-action-->
                                            <div class="xl:mx-4 py-1">
                                                <x-themes.basic.pages.avatar-default :image="'data.activity.log'" :title="'data.activity.name'" :default="'app.organisationImage'" />
                                            </div>
                                        </div>

                                        <!--Time-->
                                        <div class="flex gap-1 text-gray-500 items-center my-2">
                                            <span class="circle-sm bg-gray-400!"></span>
                                            <p class="shrink-0 text-xs text-gray-500" x-text="data.activity.at"></p>
                                        </div>

                                    </div>
                                </template>

                                <!--Sempro-->
                                <template x-if="data.activity.type=='sempro'">
                                    <div class="flex flex-col p-3 sm:p-4 border border-gray-200 shadow-sm rounded-md">

                                        <!--Content-->
                                        <div class="flex flex-col">
                                            
                                            <!--Account-->
                                            <div class="flex flex-col xl:flex-row xl:flex-wrap xl:items-center gap-2">                                                
                                                <div class="pb-4 xl:pb-0">
                                                    <x-themes.basic.pages.avatar-default :image="'data.account.avatar'" :title="'data.account.name'" :default="'app.defaultUser'" />
                                                </div>
                                                <p class="shrink-0 text-sm font-semibold text-gray-700" x-text="activity(data.action)"></p>
                                            </div>

                                            <!--Activity-action-->
                                            <div class="flex gap-1 flex-col my-2 sm:my-4 border border-gray-200 rounded-lg p-2">
                                                <h3 class="text-gray-600 font-semibold sm:text-lg leading-tight" x-text="data.activity.judul"></h3>
                                                <div>

                                                    <!--Dates-->
                                                    <div class="flex gap-1 items-center">
                                                        <span class="text-gray-600">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                                            </svg>
                                                        </span>
                                                        <div class="text-white text-sm font-semibold flex items-center  bg-blue-600 w-fit px-2 gap-2 py-1.5">
                                                            <p x-text="data.activity.tgl_buka"></p>
                                                            <span>-</span>
                                                            <p x-text="data.activity.tgl_selesai"></p>
                                                        </div>
                                                    </div>

                                                    <!--Pricing-->
                                                    <div class="my-2 hidden max-w-sm">
                                                        <div class="flex gap-1 items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-gray-400">
                                                                <path fill-rule="evenodd" d="M4.5 2A2.5 2.5 0 0 0 2 4.5v2.879a2.5 2.5 0 0 0 .732 1.767l4.5 4.5a2.5 2.5 0 0 0 3.536 0l2.878-2.878a2.5 2.5 0 0 0 0-3.536l-4.5-4.5A2.5 2.5 0 0 0 7.38 2H4.5ZM5 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                                                            </svg>
                                                            
                                                            <p class="font-semibold text-gray-600" x-text="__('pricing')"></p>
                                                        </div>
                                                        <div class="">
                                                            <template x-for="c_two in ['member','non_member']">
                                                                <div class="grid grid-cols-3 border-b border-gray-200 md:grid-cols-6  text-gray-500/80">
                                                                    <p class="col-span-1 text-sm  sm:col-span-1" x-text="__('form.field.'+c_two)"></p>
                                                                    <div class="sm:col-span-5">
                                                                        <p class="w-fit p-1 font-bold text-indigo-950" x-text="Str.currency(data.activity?.[c_two],true)"></p>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>

                                        </div>

                                        <!--Time-->
                                        <div class="flex gap-1 text-gray-500 items-center my-2">
                                            <span class="circle-sm bg-gray-400!"></span>
                                            <p class="text-xs " x-text="data.activity.at"></p>
                                        </div>

                                    </div>
                                </template>
                            </div>
                        </template>
                        </div>
                    </div>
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
            <div x-data="{open:false}" class="fixed lg:relative bg-white lg:w-1/3 xl:w-1/4 shrink-0 lg:rounded-r-lg left-0 right-0 bottom-0" @click.outside="open=false" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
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
        Alpine.data('accountDashboard',(collections)=>({
            routes:{
                "account.asosiasi":"/api/v1/account/asosiasi",
                "account.asosiasi-join":"/api/v1/account/asosiasi-join",
                "account.asosiasi-reactivate":"/api/v1/account/asosiasi-reactivate"
            },
            collections,
            activities:null,
            account:null,
            init(){
                this.activities=this.collections.activities;                
                this.fetchAsosiasi()
                if(this.collections.newUser)
                {
                    this.showDialogSuggest()
                }
                console.log(this.collections);
                
            },
            closeDialogSuggest()
            {
                this.dialogs.content=''
                dialog.toggle()
            },
            showDialogSuggest()
            {
                this.dialogs.content='suggestAsosiasi'
                dialog.toggle();
            },
            dialogs:{
                content:'',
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
            fetchAsosiasi()
            {
                api.get(`${this.routes['account.asosiasi']}?per_page=5`)
                .then(e=>{
                    this.asosiasiData = e.data
                    
                })
            }
            
        }))
    })
</script>