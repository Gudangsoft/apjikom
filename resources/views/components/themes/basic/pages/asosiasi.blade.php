<!--Profile-asosiasi-->
<div x-data="asosiasiView" x-cloak x-show="_o.keys(asosiasiDetail).length" class="relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
    
    <!--Header-->
    <div class="detail-header">
        <!--Title-->
        <div class="flex flex-col sm:flex-row justify-between">
            <div class="order-2 sm:order-1">
                <h2 class="text-3xl font-bold text-gray-800" x-text="Str.capitalize(asosiasiDetail?.nama)"></h2>
                <a x-cloak x-show="asosiasiDetail?.website" target="_blank" :href="asosiasiDetail?.website" class="underline text-blue-500" x-text="asosiasiDetail?.website"></a>
            </div>
            <div class="flex items-center gap-1 order-1 sm:order-2 justify-end my-2 sm:my-0">
    
                <div>
                    <button x-cloak x-show="!isMember" :disabled="load.joinLoading" @click.prevent="joinAsosiasi(asosiasiDetail)" class="button-primary-indigo">
                        <div x-cloak x-show="load.joinLoading" class="loading loading-sm loading-spinner"></div>
                        <svg x-cloak x-show="!load.joinLoading" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        
                        <p x-text="__('join')"></p>
                    </button>
                </div>

                <!--Member-status-->
                <div x-cloak x-show="isMember" class="flex flex-col gap-1 items-center">
                    <x-themes.basic.pages.status-member :status="'memberStatus'"/>
                    <button x-clok x-show="memberStatus=='expired'" class="button-primary-indigo" :disabled="load.reactivate" @click.prevent="reactivateMember(asosiasiDetail)">
                        <div x-cloak x-show="load.reactivate" class="loading loading-sm loading-spinner"></div>
                        <svg x-cloak x-show="!load.reactivate" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 0 0-3.7-3.7 48.678 48.678 0 0 0-7.324 0 4.006 4.006 0 0 0-3.7 3.7c-.017.22-.032.441-.046.662M19.5 12l3-3m-3 3-3-3m-12 3c0 1.232.046 2.453.138 3.662a4.006 4.006 0 0 0 3.7 3.7 48.656 48.656 0 0 0 7.324 0 4.006 4.006 0 0 0 3.7-3.7c.017-.22.032-.441.046-.662M4.5 12l3 3m-3-3-3 3" />
                        </svg>
                          
                        <p x-text="__('revalidate')"></p>
                    </button>
                </div>
                
            </div>
        </div>
        
        <!--Detail-->
        <div class="flex flex-col sm:flex-row gap-2 ">
            <!--Logo-->
            <div class="p-2 rounded-lg flex items-center justify-center bg-white border border-gray-300">
                <img class="w-32 w-32 rounded-lg" :src="asosiasiDetail?.logo || app.organisationImage" alt="">
            </div>
            <!---->
            <div>
                <!--Contacts-->
                <div class="flex w-full flex-col sm:flex-row justify-between">
                    <div class="flex flex-col md:flex-row gap-2 text-gray-400 my-2">
                        <p class="border w-fit rounded px-1.5 bg-green-100 border-green-300 font-semibold text-green-900/70" x-text="Str.capitalize(asosiasiDetail?.pemilik)"></p>
                        <span class="hidden md:block">|</span>
                        <div class="flex items-center gap-x-1 text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                            </svg>
                            
                            <p x-text="asosiasiDetail?.kontak"></p>
                        </div>
                    </div>
                </div>
                <!--Group-->
                <div class="flex flex-col sm:flex-row sm:gap-2 text-gray-500">
                    <p class="font-semibold flex gap-1 items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                            <path fill-rule="evenodd" d="M1 6a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H4a3 3 0 0 1-3-3V6Zm4 1.5a2 2 0 1 1 4 0 2 2 0 0 1-4 0Zm2 3a4 4 0 0 0-3.665 2.395.75.75 0 0 0 .416 1A8.98 8.98 0 0 0 7 14.5a8.98 8.98 0 0 0 3.249-.604.75.75 0 0 0 .416-1.001A4.001 4.001 0 0 0 7 10.5Zm5-3.75a.75.75 0 0 1 .75-.75h2.5a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75Zm0 6.5a.75.75 0 0 1 .75-.75h2.5a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75Zm.75-4a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5h-2.5Z" clip-rule="evenodd" />
                        </svg>
                        
                        <span class="border bg-gray-600 text-white px-2" x-text="asosiasiDetail?.kode"></span>
                    </p>
                    <p class="px-6 sm:px-0 text-gray-600" x-text="asosiasiDetail?.tipe_asosiasi_label"></p>
                </div>
                <!--Contact-person-->
                <div x-cloak x-show="asosiasiDetail?.narahubung" class="flex flex-col sm:flex-row sm:gap-2 text-gray-500">
                    <div class="flex sm:justify-end items-end gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                            <path d="M10 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM16.25 5.75a.75.75 0 0 0-1.5 0v2h-2a.75.75 0 0 0 0 1.5h2v2a.75.75 0 0 0 1.5 0v-2h2a.75.75 0 0 0 0-1.5h-2v-2Z" />
                        </svg>
                        <p class="text-sm font-semibold" x-text="__('form.field.narahubung')"></p>
                    </div>
                    <p class="italic px-6 sm:px-0 underline" x-text="Str.capitalize(asosiasiDetail?.narahubung)"></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="my-4 p-4 sm:p-6">
        
        <div x-cloak x-show="asosiasiDetail?.deskripsi">
            <x-themes.basic.markdown-viewer :data="'asosiasiDetail?.deskripsi'"/>
        </div>
        
        <!--Empty-list-->
        <div x-cloak x-show="asosiasiDetail?.deskripsi==null">
            <x-themes.basic.empty-state/>
        </div>
        
    </div>
    
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('asosiasiView',()=>({
            get isMember()
            {
                return users().isMember(this.asosiasiDetail?.id)
            },
            get memberStatus()
            {
                return users().memberStatus(this.asosiasiDetail?.id)
            },
            load:Loader(['joinLoading','reactivate']),
            reactivateMember(data)
            {
                this.load.toggle('reactivate')
                api.get(`${this.routes['account.asosiasi-reactivate']}/${data.id}`)
                .then(e=>{
                    const status = {
                        201:()=>{
                            users().fetchUser()
                        },
                        204:()=>{
                            notif.warning('Permintaan sedang diproses')
                        },
                        202:()=>{
                            notif.info(e.data['message'])
                        }
                    }

                    status[e?.status]()
                })
                .finally(()=>{
                    this.load.toggle('reactivate')
                })
            },
            joinAsosiasi(data)
            {
                this.load.toggle('joinLoading')
                api.get(`${this.routes['account.asosiasi-join']}/${data.id}`)
                .then(e=>Res.statusCode(201,users().fetchUser()))
                .finally(()=>this.load.toggle('joinLoading'))
            }
        }))
    })
</script>