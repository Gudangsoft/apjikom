<x-themes.basic.dashboard :menu="$menu">
    <div x-data="asosiasiAccount" class="main-area">
    
        <!--Loading-initial-->
        <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

        <!--Content-dashboard-->
        <section x-cloak x-show="!load.initial" class="content-dashboard edges content-nonav">

            <!--List-asosiasi-->
            <div  x-cloak x-show="views=='show'" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                <!--Loading-index-->
                <div x-cloak x-show="load['asosiasi.index']"><x-themes.basic.loading-content/></div>

                <!--Title-->
                <div @title_action="fetchAsosiasi()" class="col-span-2">
                    <x-themes.basic.pages.title title="___(['list','asosiasi'])" />
                </div>

                <!--Navigation-->
                <div  class="flex flex-col gap-2 my-2">
                    
                    <!--Search-->
                    <div class="flex gap-3 bg-gray-100 p-2 rounded-lg">
                        <div class="lg:w-96" @search="search($event.detail)">
                            <x-themes.basic.forms.searchbar/>
                        </div>
                    </div>
                    
                </div>

                <!--Empty-list-->
                <div x-cloak x-show="!dataAsosiasi?.data?.length">
                    <x-themes.basic.empty-state/>
                </div>

                <!--Content-->
                <div x-cloak x-show="dataAsosiasi?.data?.length" class="rounded-lg col-span-2 md:col-span-2 grid grid-cols-1 md:grid-cols-2 my-2 gap-4">
                    <template x-for="data in dataAsosiasi?.data">
                        <div class="col-span-1 card flex flex-col gap-2">
                            <!--Title-asosiasi-->
                            <div class="flex mx-4 mt-4 flex-col sm:flex-row sm:items-center gap-1 justify-between">
                                <button  @click="actionProfileAsosiasi(data)" class="flex items-center order-2 sm:order-1 gap-1 min-h-12 hover:cursor-pointer hover:underline">
                                    <x-themes.basic.pages.avatar-default :image="'data.logo'" :default="'app.organisationImage'" :title="'data.nama'">
                                        @slot('content')
                                            <div>
                                                <p  class="text-gray-600 text-start  xl:text-xl hover:underline leading-none" x-text="Str.capitalize(data.nama)"></p>
                                            </div>
                                        @endslot
                                    </x-themes.basic.pages.avatar-default>
                                </button>

                                <div class="flex items-center gap-1 order-1 sm:order-2 justify-end my-2 sm:my-0">     
                                    <div>
                                        <button x-cloak x-show="!data?.membership" :disabled="load['asosiasi.join'] && selectedAsosiasi==data?.id" @click.prevent="wantJoin(data?.id)" class="button-primary-indigo p-1.5!">
                                            <div x-cloak x-show="load['asosiasi.join'] && selectedAsosiasi==data?.id" class="loading loading-sm loading-spinner"></div>
                                            <svg x-cloak x-show="!load['asosiasi.join']" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                            
                                            <p x-text="__('join')"></p>
                                        </button>
                                    </div>                               
                                    <!--Member-status-->
                                    <div x-cloak x-show="data?.membership" class="flex flex-col gap-1 items-center">
                                        <x-themes.basic.pages.status-member :status="'data?.membership'"/>
                                        <button x-clok x-show="data?.membership=='expired'" class="button-primary-indigo p-1.5!" :disabled="load['asosiasi.reactivate'] && selectedAsosiasi==data?.id" @click.prevent="reactivateMember(data?.id)">
                                            <div x-cloak x-show="load['asosiasi.reactivate'] && selectedAsosiasi==data?.id" class="loading loading-sm loading-spinner"></div>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                <path fill-rule="evenodd" d="M10 4.5c1.215 0 2.417.055 3.604.162a.68.68 0 0 1 .615.597c.124 1.038.208 2.088.25 3.15l-1.689-1.69a.75.75 0 0 0-1.06 1.061l2.999 3a.75.75 0 0 0 1.06 0l3.001-3a.75.75 0 1 0-1.06-1.06l-1.748 1.747a41.31 41.31 0 0 0-.264-3.386 2.18 2.18 0 0 0-1.97-1.913 41.512 41.512 0 0 0-7.477 0 2.18 2.18 0 0 0-1.969 1.913 41.16 41.16 0 0 0-.16 1.61.75.75 0 1 0 1.495.12c.041-.52.093-1.038.154-1.552a.68.68 0 0 1 .615-.597A40.012 40.012 0 0 1 10 4.5ZM5.281 9.22a.75.75 0 0 0-1.06 0l-3.001 3a.75.75 0 1 0 1.06 1.06l1.748-1.747c.042 1.141.13 2.27.264 3.386a2.18 2.18 0 0 0 1.97 1.913 41.533 41.533 0 0 0 7.477 0 2.18 2.18 0 0 0 1.969-1.913c.064-.534.117-1.071.16-1.61a.75.75 0 1 0-1.495-.12c-.041.52-.093 1.037-.154 1.552a.68.68 0 0 1-.615.597 40.013 40.013 0 0 1-7.208 0 .68.68 0 0 1-.615-.597 39.785 39.785 0 0 1-.25-3.15l1.689 1.69a.75.75 0 0 0 1.06-1.061l-2.999-3Z" clip-rule="evenodd" />
                                              </svg>
                                              
                                            <p x-text="__('revalidate')"></p>
                                        </button>
                                    </div>
                                    
                                </div>
                            </div>
                            <!--Detail-->
                            <div class="flex mx-4 h-full flex-col mb-4">
                                <div class="flex justify-between">
                                    <p class="text-sm px-2 text-gray-600 my-1 font-semibold w-fit" x-text="data.kode"></p>
                                    <a x-cloak x-show="data.website" target="_blank" :href="data.website" class="flex items-center gap-1">
                                        <span class="underline text-blue-500" x-text="data.website">
                                        </span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h5a.75.75 0 0 1 0 1.5h-5Z" clip-rule="evenodd" />
                                            <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </div>
                                <p class="border w-fit rounded px-1.5 bg-green-100 border-green-300 font-semibold text-green-900/70" x-text="Str.capitalize(data.pemilik)"></p>
                                <div class="text-gray-500 text-sm my-1">
                                    <div class="flex items-center gap-1">
                                        <x-themes.basic.pages.kontak :kontak="'data?.kontak'"/>
                                    </div>
                                    <p class="w-fit px-1" x-text="data.tipe_asosiasi_label"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                
                <!--Pagination-->
                <x-themes.basic.pagination :data="'dataAsosiasi'" :nav="'userNav'"/>
                    
            </div>

            <!--Asosiasi-->
            <div x-cloak x-show="views=='profile'" class="w-full" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                
                <!--Back-->
                <button @click="switchView('show')" class="back-button-content">
                    <x-themes.basic.forms.back-button/>
                </button>
                
                <!--detail-->
                <div x-cloak x-show="asosiasiDetail!==null"  >
                    <x-themes.basic.pages.asosiasi x-bind="asosiasiDetail"/>
                </div>
                
            </div>

        </section>

    </div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('asosiasiAccount',()=>({
            routes:{
                "account.asosiasi":"/api/v1/account/asosiasi",
                "account.asosiasi-join":"/api/v1/account/asosiasi-join",
                "account.asosiasi-reactivate":"/api/v1/account/asosiasi-reactivate"
            },
            init()
            {                        
                this.fetchAsosiasi(true);
            },
            load:Loader(['asosiasi.index']),
            views:'show',
            dataAsosiasi:[],
            asosiasiDetail:{},
            page:Page(['asosiasi']),
            selectedAsosiasi:null,
            userNav:{
                prev(){
                    this.page.dec('asosiasi')
                    this.fetchAsosiasi()
                },
                next(){
                    this.page.inc('asosiasi')
                    this.fetchAsosiasi()                    
                }
            },
            search(query)
            {
                this.searchKey=query
                this.page.init('asosiasi')
                this.fetchAsosiasi(true)         
                
            },
            searchKey:'',
            load:Loader(['asosiasi.index','asosiasi.join','asosiasi.reactivate']),
            fetchAsosiasi(initial=false)
            {
                let params = new URLSearchParams()
                
                params.append('page',this.page.value('asosiasi'))
                
                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }

                this.load.init(initial,'asosiasi.index')
                api.get(`${this.routes['account.asosiasi']}?${params}`)
                .then(Res.statusCode(200,data=>this.dataAsosiasi = data.data))
                .finally(()=>this.load.init(initial,'asosiasi.index'))
            },
            actionProfileAsosiasi(data)
            {
                this.switchView('profile')
                this.asosiasiDetail=data
            },
            switchView(view)
            {
                this.views = view
            },
            wantJoin(id)
            {
                this.selectedAsosiasi = id
                this.load.toggle('asosiasi.join')
                api.get(`${this.routes['account.asosiasi-join']}/${id}`)
                .then(Res.statusCode(201,()=>this.fetchAsosiasi()))
                .finally(()=>this.load.toggle('asosiasi.join'))
                
            },
            reactivateMember(id)
            {
                this.selectedAsosiasi = id
                this.load.toggle('asosiasi.reactivate')
                api.get(`${this.routes['account.asosiasi-reactivate']}/${id}`)
                .then(e=>{
                    const status = {
                        201:()=>{
                            this.fetchAsosiasi()
                        },
                        204:()=>{
                            notif.warning('Permintaan sedang diproses')
                        },
                        202:()=>{
                            notif.info(e.data['message'])
                        }
                    }

                    try{
                        status[e?.status]()
                    }catch(e){}
                })
                .finally(()=>{
                    this.load.toggle('asosiasi.reactivate')
                })
            },
            
        }))
    })
</script>