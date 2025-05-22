<x-themes.basic.dashboard :menu="$menu">
<div x-data="membersController" class="main-area">

<!--Content-dashboard-->
<section class="content-dashboard content-nonav">
    
    <!--List-member-->
    <div x-cloak x-show="views=='show'" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

        <!--Title-->
        <div  class="col-span-2">
            <div class="flex items-center gap-1">
                <div class="text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                      </svg>                             
                </div>
                <h2 class="text-xl font-semibold my-2 text-gray-600">Membership</h2>
            </div>
        </div>

        <!--Asosiasi-->
        <div class="my-2 flex flex-col gap-2">

            <div>
                <x-themes.basic.comboboxes :combo="'comboData'" />
            </div>

            <div class="flex flex-col gap-2" x-cloak x-show="dataMember?.data">

                <div >
                    
                    <!--Title-->
                    <div class="flex justify-between">
                        <h2 class="my-2 text-gray-600 font-semibold">Members</h2>
                        <button @click.prevent="fetchMembers(true)" class="refresh-button">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z" clip-rule="evenodd" />
                            </svg>                                  
                        </button>
                    </div>
                    
                    <!--Filter-->
                    <div class="flex flex-col gap-2">
                        <div class="bg-gray-100 p-2 rounded-lg">
                            <div class="sm:w-96" @search="searchMember($event.detail)">
                                <x-themes.basic.forms.searchbar/>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            <div class="bg-gray-200 p-2 shadow-xs rounded text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                                </svg>                              
                            </div>
                            <div class="w-32">
                                <select class="input px-2" @change="filterMemberStatus" x-model="query.data.memberStatus">
                                    <option value="" selected>Semua</option>
                                    <option value="active">Aktif</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!--List-member-->
                    <div class="relative">
                        <div x-cloak x-show="load.member">
                            <x-themes.basic.loading-content />
                        </div>
                        <div class="flex flex-col gap-2">
                            <template x-for="member in dataMember?.data">
                                <div class="py-2 shadow-xs border border-gray-200 px-2 rounded-lg">
                                    <div class="flex gap-2 items-center">
                                        <x-themes.basic.avatar :image="'member?.avatar||app.defaultUser'" />
                                        <div>
                                            <p class="text-gray-700" x-text="Str.capitalize(member?.name)"></p>
                                            <x-themes.basic.pages.status-member :status="'member.validate_at'" />
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                    
                    <!--Pagination-->
                    <div x-cloak x-show="dataMember?.data.length">
                        <!--Pagination-->
                        <x-themes.basic.pagination :data="'dataMember'" :nav="'userNav'"/>
                    </div>
                    
                </div>

                <!--Empty-state-->
                <div x-cloak x-show="!dataMember?.data.length">
                    <x-themes.basic.empty-state />
                </div>

            </div>

        </div>

    </div>

    <!--Profile-->
    <div>

    </div>


</section>

</div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('membersController',()=>({
            routes:{
                "admin.share-asosiasi":"/api/admin/share-asosiasi",
                "admin.members":"/api/admin/member"
            },
            init(){
        
                this.comboData = ComboBox(this.routes['admin.share-asosiasi'],'id','nama')

                this.$watch('comboData',e=>{

                    if(e?.selected!=='')
                    {
                        this.dataMember=null
                    }

                    if(e?.selected?.id)
                    {
                        this.selectedAsosiasi = e.selected.id
                        this.fetchMembers(true)   
                    }

                })

            },
            searchMember(query)
            {
                this.searchKeyMember=query
                this.fetchMembers(true) 
            },
            filterMemberStatus(){
                this.query.set('memberStatus',this.query.data.memberStatus)      
                this.fetchMembers(true)          
            },
            query:Query(['memberStatus']),
            searchKeyMember:'',
            comboData:null,
            views:'show',
            selectedAsosiasi:'',
            dataMember:null,
            page:Page(['member']),
            userNav:{
                prev(){
                    this.page.dec('member')
                    this.fetchMembers()
                },
                next(){
                    this.page.inc('member')
                    this.fetchMembers()                    
                },
            },
            load:Loader(['member']),
            fetchMembers(initial=false)
            {
                let params = new URLSearchParams()

                if(initial)
                {
                    this.page.init('member')
                }
                
                params.append('page',this.page.value('member'))
                
                if(this.searchKeyMember)
                {
                    params.append('search',this.searchKeyMember)
                }

                this.query.valued().forEach(e=>{

                    params.append(e.key,e.value) 

                }) 
    
                this.load.toggle('member')
                api.get(`${this.routes['admin.members']}/${this.selectedAsosiasi}?${params}`)
                .then(e=>{
                    this.dataMember = e.data
                })
                .finally(()=>this.load.toggle('member'))
            }
        }))
    })
</script>