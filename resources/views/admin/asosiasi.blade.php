<x-themes.basic.dashboard :menu="$menu">
<div x-data="asosiasi" class="main-area">

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard content-nonav">

        <!--List-asosiasi-->
        <div  x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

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

                    <div class="col-span-1 card flex flex-col gap-1">

                        <!--Title-asosiasi-->
                        <div class="flex mx-4 mt-4 flex-col sm:flex-row sm:items-center gap-1 justify-between">
                            <button  @click="actionProfileAsosiasi(data)" class="flex items-center order-2 sm:order-1 gap-1 min-h-12 hover:cursor-pointer hover:underline">
                                <x-themes.basic.pages.avatar-default :image="'data.logo'" :default="'app.organisationImage'" :title="'data.nama'">
                                    @slot('content')
                                        <p  class="text-gray-600 text-start  xl:text-xl hover:underline leading-none" x-text="Str.capitalize(data.nama)"></p>
                                    @endslot
                                </x-themes.basic.pages.avatar-default>
                            </button>
                        </div>

                        <!--Detail-->
                        <div class="flex mx-4 h-full flex-col">
                            <div class="flex flex-col sm:flex-row justify-between">
                                <p class="text-sm px-2 my-1 order-2 sm:order-1 font-semibold text-gray-600 w-fit" x-text="data.kode"></p>
                                <a x-cloak x-show="data.website" target="_blank"  :href="data.website" class="flex order-1 sm:order-2 items-center gap-1">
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
                                <div x-cloak x-show="data.id == defaultAsosiasi" class="w-fit my-2">
                                    <div class="flex items-center border border-indigo-300 p-1 rounded bg-indigo-100">
                                        <div class="text-indigo-900">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                            </svg>
                                        </div>
                                        
                                        <p class="text-indigo-900 font-semibold">Default Asosiasi</p>
                                    </div>
                                </div>
                                <button :disabled="load.settingConfig" x-cloak x-show="data.id != defaultAsosiasi" @click="setDefaultAsosiasi(data.id)" class="button-optional">
                                    <div x-cloak x-show="load.settingConfig && actionAsosiasi==data.id" class="loading loading-sm loading-spinner"></div>
                                    Set default
                                </button>
                            </div>
                        </div>

                        <!--Navigation-->
                        <div class="card-navigation">
                            <div class="flex gap-1 overflow-scroll scroll-container overflow-y-hidden">
                                <button class="button-primary" @click="actionEditAsosiasi(data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 0 0 3 3.5v13A1.5 1.5 0 0 0 4.5 18h11a1.5 1.5 0 0 0 1.5-1.5V7.621a1.5 1.5 0 0 0-.44-1.06l-4.12-4.122A1.5 1.5 0 0 0 11.378 2H4.5ZM10 8a.75.75 0 0 1 .75.75v1.5h1.5a.75.75 0 0 1 0 1.5h-1.5v1.5a.75.75 0 0 1-1.5 0v-1.5h-1.5a.75.75 0 0 1 0-1.5h1.5v-1.5A.75.75 0 0 1 10 8Z" clip-rule="evenodd" />
                                    </svg>
                                    
                                    
                                    <span  >Artikel</span>
                                </button>
                                <button class="button-primary" @click="actionEditAsosiasi(data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM6 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM1.49 15.326a.78.78 0 0 1-.358-.442 3 3 0 0 1 4.308-3.516 6.484 6.484 0 0 0-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 0 1-2.07-.655ZM16.44 15.98a4.97 4.97 0 0 0 2.07-.654.78.78 0 0 0 .357-.442 3 3 0 0 0-4.308-3.517 6.484 6.484 0 0 1 1.907 3.96 2.32 2.32 0 0 1-.026.654ZM18 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM5.304 16.19a.844.844 0 0 1-.277-.71 5 5 0 0 1 9.947 0 .843.843 0 0 1-.277.71A6.975 6.975 0 0 1 10 18a6.974 6.974 0 0 1-4.696-1.81Z" />
                                    </svg>
                                    
                                    <span class="whitespace-nowrap">Kerjasama Kampus</span>
                                </button>
                                <button class="button-primary" @click="actionEditAsosiasi(data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path d="M10.75 16.82A7.462 7.462 0 0 1 15 15.5c.71 0 1.396.098 2.046.282A.75.75 0 0 0 18 15.06v-11a.75.75 0 0 0-.546-.721A9.006 9.006 0 0 0 15 3a8.963 8.963 0 0 0-4.25 1.065V16.82ZM9.25 4.065A8.963 8.963 0 0 0 5 3c-.85 0-1.673.118-2.454.339A.75.75 0 0 0 2 4.06v11a.75.75 0 0 0 .954.721A7.506 7.506 0 0 1 5 15.5c1.579 0 3.042.487 4.25 1.32V4.065Z" />
                                    </svg>
                                    
                                    <span>Jurnal</span>
                                </button>
                            </div>
                            
                        </div>

                    </div>
                    
                </template>

            </div>
            
            <!--Pagination-->
            <x-themes.basic.pagination :data="'dataAsosiasi'" :nav="'userNav'"/>
                
        </div>

        <!--Profile-asosiasi-->
        <div x-cloak x-show="panel.is('profile') && _o.keys(editAsosiasi).length" class="relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <!--Back-->
            <button class="back-button-content" @click="panel.to('show')">
                <x-themes.basic.forms.back-button/>
            </button>
            
            <!--Header-->
            <div class="detail-header">
                <!--Title-->
                <div class="flex flex-col sm:flex-row justify-between">
                    <div class=" order-2 sm:order-1">
                        <h2 class="text-3xl font-bold text-gray-800" x-text="Str.capitalize(editAsosiasi?.nama)"></h2>
                        <a x-cloak x-show="editAsosiasi?.website" target="_blank" :href="editAsosiasi?.website" class="underline text-blue-500" x-text="editAsosiasi?.website"></a>
                    </div>
                </div>
                
                <!--Detail-->
                <div class="flex flex-col sm:flex-row gap-2 ">
                    <!--Logo-->
                    <div class="p-2 rounded-lg flex items-center justify-center bg-white border border-gray-300">
                        <img class="w-32 w-32 rounded-lg" :src="editAsosiasi?.logo || app.organisationImage" alt="">
                    </div>
                    <!---->
                    <div>
                        <!--Contacts-->
                        <div class="flex w-full flex-col sm:flex-row justify-between">
                            <div class="flex flex-col md:flex-row gap-2 text-gray-400 my-2">
                                <p class="border w-fit rounded px-1.5 bg-green-100 border-green-300 font-semibold text-green-900/70" x-text="Str.capitalize(editAsosiasi?.pemilik)"></p>
                                <div class="flex items-center gap-x-1 text-gray-500">
                                    <x-themes.basic.pages.kontak :kontak="'editAsosiasi?.kontak'"/>
                                </div>
                            </div>
                        </div>
                        <!--Group-->
                        <div class="flex flex-col sm:flex-row sm:gap-2 text-gray-500">
                            <p class="font-semibold flex gap-1 items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                                    <path fill-rule="evenodd" d="M1 6a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H4a3 3 0 0 1-3-3V6Zm4 1.5a2 2 0 1 1 4 0 2 2 0 0 1-4 0Zm2 3a4 4 0 0 0-3.665 2.395.75.75 0 0 0 .416 1A8.98 8.98 0 0 0 7 14.5a8.98 8.98 0 0 0 3.249-.604.75.75 0 0 0 .416-1.001A4.001 4.001 0 0 0 7 10.5Zm5-3.75a.75.75 0 0 1 .75-.75h2.5a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75Zm0 6.5a.75.75 0 0 1 .75-.75h2.5a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75Zm.75-4a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5h-2.5Z" clip-rule="evenodd" />
                                </svg>
                                
                                <span class="border bg-gray-600 text-white px-2" x-text="editAsosiasi?.kode"></span>
                            </p>
                            <p class="px-6 sm:px-0 text-gray-600" x-text="editAsosiasi?.tipe_asosiasi_label"></p>
                        </div>
                        <!--Contact-person-->
                        <div x-cloak x-show="editAsosiasi?.narahubung" class="flex flex-col sm:flex-row sm:gap-2 text-gray-500">
                            <div class="flex sm:justify-end items-end gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                                    <path d="M10 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM16.25 5.75a.75.75 0 0 0-1.5 0v2h-2a.75.75 0 0 0 0 1.5h2v2a.75.75 0 0 0 1.5 0v-2h2a.75.75 0 0 0 0-1.5h-2v-2Z" />
                                </svg>
                                <p class="text-sm font-semibold" x-text="__('form.field.narahubung')"></p>
                            </div>
                            <p class="italic px-6 sm:px-0 underline" x-text="Str.capitalize(editAsosiasi?.narahubung)"></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="my-4 p-4 sm:p-6">

                <div x-cloak x-show="editAsosiasi?.deskripsi">
                    <x-themes.basic.markdown-viewer :data="'editAsosiasi?.deskripsi'"/>
                </div>

                <!--Empty-list-->
                <div x-cloak x-show="editAsosiasi?.deskripsi==null">
                    <x-themes.basic.empty-state/>
                </div>

            </div>
            
            <div class="back-button-nav">
                <!--Back-->
                <button class="back-button-content" @click="panel.to('show')">
                    <x-themes.basic.forms.back-button/>
                </button>            
            </div>
        </div>

    </section>

</div>
</x-themes.basic.dashboard>
<script>
document.addEventListener('alpine:init',()=>{
        Alpine.data('asosiasi',()=>({
            routes:{
                "admin.asosiasi.index":"/api/admin/asosiasi",
            },
            config:{},
            init()
            {                        
                this.fetchAsosiasi(true);
            },
            defaultAsosiasi:null,
            actionAsosiasi:null,
            setDefaultAsosiasi(id)
            {
                this.actionAsosiasi =id
                this.load.toggle('settingConfig')
                Alpine.store('adminConfiguration')
                    .setConfig('default_asosiasi',id)
                    .then(Res.statusCode(201,()=>this.fetchAsosiasi(true)))
                    .finally(()=>this.load.toggle('settingConfig'))
            },
            panel:Panels,
            dataAsosiasi:[],
            editAsosiasi:{},
            page:Page(['asosiasi']),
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
            load:Loader(['asosiasi.index','settingConfig']),
            fetchAsosiasi(initial=false)
            {
                let params = new URLSearchParams()
                
                params.append('page',this.page.value('asosiasi'))
                
                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }

                this.load.init(initial,'asosiasi.index')
                Alpine.store('adminConfiguration').getConfig('default_asosiasi')
                .then(Res.statusCode(200,(e)=>{
                    this.defaultAsosiasi = e.data['message']
                    api.get(`${this.routes['admin.asosiasi.index']}?${params}`)
                    .then(Res.statusCode(200,data=>this.dataAsosiasi = data.data))
                    .finally(()=>this.load.init(initial,'asosiasi.index'))
                }))

            },
            actionProfileAsosiasi(data)
            {
                this.panel.to('profile')
                this.editAsosiasi=data
            }
        }))
    })
</script>