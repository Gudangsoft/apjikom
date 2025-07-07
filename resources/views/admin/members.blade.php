<x-themes.basic.dashboard :menu="$menu">
<div x-data="membersController" class="main-area">

<!--Content-dashboard-->
<section class="content-dashboard content-nonav">
    
    <!--List-member-->
    <div x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

        <div x-cloak x-show="load.memberInitial">
            <x-themes.basic.loading-page />
        </div>

        <div x-cloak x-show="!load.memberInitial">
            
            <!--Title-->
            <div  class="col-span-2">
                <div class="flex items-center gap-1">
                    <div class="text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>                             
                    </div>
                    <h2 class="text-xl font-semibold my-2 text-gray-600" x-text="__('membership')"></h2>
                </div>
            </div>
            
            <!--Asosiasi-->
            <div class="my-2 flex flex-col gap-2">
                
                <div>
                    <label class="text-gray-700" x-text="___(['choose','asosiasi'])"></label>
                    <x-themes.basic.comboboxes :combo="'comboData'" />
                </div>
                
                <div class="flex flex-col gap-2" x-cloak x-show="dataMember?.data">
                    
                    <div class="flex flex-col gap-2">
                        
                        <!--Title-->
                        <div class="flex justify-between">
                            <h2 class="my-2 text-gray-600 font-semibold" x-text="__('member_of')"></h2>
                            <button @click.prevent="fetchMembers(true)" class="refresh-button">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                    <path fill-rule="evenodd" d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z" clip-rule="evenodd" />
                                </svg>                                  
                            </button>
                        </div>

                        <!--Member-notification-->
                        <div class="flex flex-col border-y border-gray-300 py-5 justify-end gap-4 p-2 sm:p-4">
                            <x-themes.basic.pages.member-notification x-bind="memberNotification" />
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
                                <div class="w-full sm:w-60">
                                    <select class="input px-2" @change="filterMemberStatus" x-model="query.data.memberStatus">
                                        <option value="" selected x-text="__('all')"></option>
                                        <option value="active" x-text="__('member.active')"></option>
                                        <option value="pending" x-text="__('member.pending')"></option>
                                        <option value="expired" x-text="__('member.expired')"></option>
                                        <option value="revalidate" x-text="__('member.revalidate')"></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!--List-member-->
                        <div class="relative">
                            <div x-cloak x-show="load.member">
                                <x-themes.basic.loading-content />
                            </div>
                            <div class="flex flex-col gap-2 lg:grid lg:grid-cols-2 xl:grid-cols-3">
                                <template x-for="member in dataMember?.data">
                                    <button @click="detailMember(member)" class="py-2  hover:cursor-pointer hover:shadow-sm shadow-xs border border-gray-200 px-2 rounded-lg">
                                        <div class="flex gap-2 items-start h-full">
                                            <x-themes.basic.avatar :image="'member?.avatar||app.defaultUser'" />
                                            <div class="flex flex-col py-2 items-start">
                                                <p class="text-gray-700 font-semibold text-start leading-tight" x-text="Str.capitalize(member?.name)"></p>
                                                <div class="py-2 sm:my-0"> 
                                                    <x-themes.basic.pages.organisation-list :asosiasi="'member?.asosiasi'" :limit="'2'">
                                                        @slot('content')
                                                            <div class="flex flex-col gap-1">
                                                                <p  class="text-gray-600 text-sm sm:text-base lg:truncate lg:w-48 text-start leading-none" x-text="Str.capitalize(data?.nama)"></p>
                                                                <x-themes.basic.pages.status-member :status="'data?.member_status_label'" />
                                                            </div>
                                                        @endslot
                                                    </x-themes.basic.pages.organisation-list>
                                                    <div class="-mt-3 flex justify-end">
                                                        <p class="w-fit border border-gray-300 rounded-lg p-1 px-3 font-semibold text-gray-700" x-cloak x-show="member?.asosiasi.length>2" x-text="member?.asosiasi.length-2+' +'"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </button>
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

    </div>

    <!--Profile-->
    <div x-cloak x-show="panel.is('profile')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

        <!--Back-->
        <button @click="panel.to('show')" class="back-button-content">
            <x-themes.basic.forms.back-button/>
        </button>

        <div class="flex flex-col gap-2">
            <!--Information-account-->
            <div class="mx-4 flex flex-col gap-1">
                <div class="flex gap-2 items-center">
                    <x-themes.basic.pages.avatar-default :image="'memberProfile?.avatar'" :title="'memberProfile?.name'" :default="'app.defaultUser'">
                        @slot('content')
                            <p  class="text-gray-600 font-semibold text-start leading-none" x-text="Str.capitalize(memberProfile?.name)"></p>
                        @endslot
                    </x-themes.basic.pages.avatar-default>
                </div>
                <div class="text-gray-600 ml-12 flex flex-col sm:flex-row sm:justify-between gap-2">
                    <div class="w-fit">
                        <x-themes.basic.pages.email :email="'memberProfile?.email'" />
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:items-center md:items-start md:flex-row md:justify-between bg-gray-50 border-y lg:px-6 border-gray-200 p-4">
                
                <!--Detail-account-->
                <div class="order-2 md:order-1">
                    <template x-for="key in _o.keys(memberProfile?.detail)">
                        <div>
                            <div x-cloak x-show="key=='kontak'" class="lg:flex my-2 items-start">
                                <p class="font-semibold shrink-0 lg:w-28 text-gray-600/70" x-text="__('form.field.'+[key])"></p>
                                <x-themes.basic.pages.wa :kontak="'memberProfile?.detail[key]'"/>
                            </div>
                            <div  x-cloak x-show="key!='kontak'" class="lg:flex  items-start">
                                <p class="font-semibold shrink-0 lg:w-28 text-gray-600/70" x-text="__('form.field.'+[key])"></p>
                                <p class="text-gray-500/80 pl-2 text-sm sm:text-base" x-text="['email_institusi','url_sinta'].includes(key)?memberProfile.detail[key]||'-':Str.capitalize(memberProfile.detail[key]||'-')"></p>
                            </div>
                        </div>
                    </template>
                </div>
                
                <div class="h-80 w-64 self-center md:self-start edges mb-2 md:my-0 rounded-lg order-1 lg:order-2 relative">
                    
                    <div  x-cloak x-show="memberProfile?.avatar==null"  class="flex bg-white rounded-lg edges items-center justify-center h-full">
                        <img class="object-contain w-20" :src="app.defaultCamera" alt="">
                    </div>
                    <img class="object-contain max-w-full max-h-full rounded-lg" :src="memberProfile?.avatar" alt="">
                </div>
                
            </div>

            <!--Asosiation-->
            <div class="my-4 p-2">
                
                <div class="flex items-center gap-2">
                    <span class="text-gray-500 bg-gray-100 p-1 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                        </svg>
                    </span>
                    
                    <h2 class="font-semibold text-gray-600" x-text="___(['member_of','asosiasi'])"></h2>
                </div>
                
                <div x-cloak x-show="memberProfile!==null && !memberProfile.asosiasi.length">
                    <x-themes.basic.empty-state />
                </div>
                
                <div class="flex flex-col gap-3 m-4 mx-6" x-cloak x-show="memberProfile?.asosiasi">
                    
                    <template x-for="data in memberProfile?.asosiasi">
                        <div class="flex flex-col sm:justify-start sm:flex-row sm:items-start gap-2">
                            <div class="flex gap-1">
                                <x-themes.basic.pages.avatar-default :image="'data?.logo'" :default="'app.organisationImage'" :title="'data?.nama'">
                                    @slot('content')
                                    <div class="flex flex-col gap-1">
                                        <p  class="text-gray-600 text-sm sm:text-base text-start leading-none" x-text="Str.capitalize(data?.nama)"></p>
                                        <x-themes.basic.pages.status-member :status="'data?.member_status_label'" />

                                        <!--Actions-->
                                        <div class="my-1">
                                            <div  x-cloak x-show="data?.member_status_label=='pending'">
                                                <button :disabled="load.approve && actionAsosiasi == data?.id" @click="approveMember(data?.id)" class="button-primary-indigo">
                                                    <div x-cloak x-show="load.approve && actionAsosiasi == data?.id" class="loading loading-sm loading-spinner"></div>
                                                    <svg x-cloak x-show="!load.approve" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                    <p x-text="__('approve')"></p>
                                                </button>
                                            </div>
                                            <div  x-cloak x-show="data?.member_status_label=='revalidate'">
                                                <button :disabled="load.reactivate && actionAsosiasi==data?.id" @click="approveReactivate(data?.id)" class="button-primary-indigo">
                                                    <div x-cloak x-show="load.reactivate && actionAsosiasi==data?.id" class="loading loading-sm loading-spinner"></div>
                                                    <svg x-cloak x-show="!load.reactivate" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                    <p x-text="___(['approve','extend'])"></p>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endslot
                                </x-themes.basic.pages.avatar-default>
                            </div>
                        </div>
                    </template>
                </div>
                
            </div>

            <!--Back-->
            <button @click="panel.to('show')" class="back-button-content flex justify-end!">
                <div class="w-fit">
                    <x-themes.basic.forms.back-button/>
                </div>
            </button>
 
        </div>
    </div>

</section>

</div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('membersController',()=>({
            routes:{
                "admin.share-asosiasi":"/api/admin/share-asosiasi",
                "admin.member":"/api/admin/member",
                "admin.member-approve":"/api/admin/member-approve",
                "admin.asosiasi.show":"/api/admin/asosiasi",
                "admin.member-approve-reactivate":"/api/admin/member-approve-reactivate",
                "member-notification":"/api/admin/member-notification"
            },
            init(){     
                this.comboData = ComboBox(this.routes['admin.share-asosiasi'],'id','nama')

                this.$watch('comboData',e=>{

                    this.query.remove('asosiasi_id')

                    if(e?.selected?.id)
                    {
                        this.query.set('asosiasi_id',e.selected.id)
                    }
                    
                    this.fetchMembers(true)   
                })

                this.fetchMembers(true)
                this.fetchMemberNotification()

            },
            memberNotification:null,
            fetchMemberNotification()
            {
                api.get(`${this.routes['member-notification']}`)
                    .then(e=>{
                        this.memberNotification = e.data['message']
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
            actionAsosiasi:null,
            approveMember(asosiasi_id)
            {
                this.actionAsosiasi = asosiasi_id;
                this.load.toggle('approve')
                api.get(`${this.routes['admin.member-approve']}/${asosiasi_id}/${this.memberProfile.id}`)
                .then(Res.statusCode(201,()=>{
                    notif.success(__('action_success'))
                    this.panel.to('show')
                    this.fetchMembers(true)
                    this.fetchMemberNotification()
                }))
                .finally(()=>this.load.toggle('approve'))
                
            },
            approveReactivate(asosiasi_id)
            {
                this.actionAsosiasi = asosiasi_id;
                this.load.toggle('reactivate')
                api.get(`${this.routes['admin.member-approve-reactivate']}/${asosiasi_id}/${this.memberProfile.id}`)
                    .then(e=>{
                        let status ={
                            201:()=>{
                                notif.success(__('action_success'))
                                this.fetchMembers(true)
                                this.fetchMemberNotification()
                                this.panel.to('show')
                            },
                            202:()=>{
                                notif.warning(__('action_failure'))
                            }
                        }
                        
                        status?.[e.status]()
                    })
                    .finally(()=>this.load.toggle('reactivate'))
            },
            query:Query(['memberStatus','asosiasi_id']),
            searchKeyMember:'',
            comboData:null,
            panel:Panels,
            selectedAsosiasi:'',
            dataMember:null,
            memberProfile:null,
            isInitial:false,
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
            load:Loader(['member','approve','reactivate','memberInitial']),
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

                params.append('per_page',12);
    
                this.load.toggle('member')
                api.get(`${this.routes['admin.member']}?${params}`)
                .then(e=>{
                    this.dataMember = e.data
                })
                .catch(Res.statusCode(401,()=>{
                    this.selectedAsosiasi=''
                    this.comboData.reset()
                }))
                .finally(()=>{
                    if(this.isInitial)
                    {
                        this.isInitial=false
                    }
                    this.load.toggle('member')})
            },
            detailMember(data)
            {
                this.panel.to('profile')
                this.memberProfile=data                
            }
        }))
    })
</script>