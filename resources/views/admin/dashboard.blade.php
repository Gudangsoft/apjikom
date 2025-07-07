<x-themes.basic.dashboard :menu="$menu">
    <section x-data="adminDashboard(@Js($resume))" class="content-dashboard edges content-nonav">
        
        <!--Card-->
        <div class="flex flex-col gap-4 p-2 sm:p-4">
            <!--Title-->
            <div class="flex items-center gap-2">
                <div class="bg-gray-200 p-2 text-gray-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" />
                      </svg>                      
                    
                </div>
                <h2 class="text-gray-500 font-semibold">Dashboard</h2>
            </div>   
            
            <!--Counter-->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
                <!--Member-->
                <div class="rounded-lg p-4 shadow bg-blue-300 relative">
                    <p class="text-white pt-4 text-2xl font-semibold"  x-text="counter.member"></p>
                    <p class="text-white font-semibold" x-text="__('active_member')"></p>
                    <div class="absolute p-2 top-0 right-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8 text-blue-800">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                          </svg>
                          
                    </div>
                </div>
                <!--Payment-paid-->
                <div class="rounded-lg p-4 shadow bg-green-400 relative">
                    <p class="text-white pt-4 text-2xl font-semibold" x-text="Str.currency(counter.payment_paid.sum||'0',true)"></p>
                    <span class="text-white">
                        <span class="font-semibold" x-text="counter.payment_paid.count"></span>
                        <span x-text="__('payment_paid')"></span>
                    </span>
                    <div class="absolute p-2 top-0 right-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-green-800">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                          </svg>
                    </div>
                </div>
                <div class="rounded-lg p-4 shadow bg-lime-400 relative">
                    <p class="text-white pt-4 text-2xl font-semibold"  x-text="Str.currency(counter.payment_pending.sum||'0',true)"></p>
                    <span class="text-white">
                        <span class="font-semibold" x-text="counter.payment_pending.count"></span>
                        <span x-text="__('payment_pending')"></span>
                    </span>
                    <div class="absolute p-2 top-0 right-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-lime-800">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                          </svg>
                          
                          
                    </div>
                </div>
                <!--Prosiding-->
                <div class="rounded-lg p-4 shadow bg-red-300 relative">
                    <p class="text-white pt-4 text-2xl font-semibold"  x-text="counter.sempro.prosiding"></p>
                    <p class="text-white font-semibold">Prosiding</p>
                    <div class="absolute p-2 top-0 right-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8 text-red-900">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                          </svg>                          
                          
                    </div>
                </div>
                <!--Seminar-->
                <div class="rounded-lg p-4 shadow bg-red-300 relative">
                    <p class="text-white pt-4 text-2xl font-semibold"  x-text="counter.sempro.seminar"></p>
                    <p class="text-white font-semibold">Seminar</p>
                    <div class="absolute p-2 top-0 right-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8 text-red-900">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                          </svg>                          
                          
                    </div>
                </div>
            </div>
        </div>

        <!--Member-notification-->
        <div class="flex flex-col border-y border-gray-300 py-5 justify-end gap-4 p-2 sm:p-4">
            <x-themes.basic.pages.member-notification x-bind="memberNotification" />
        </div>

        <!--Activities-->
        <div x-cloak x-show="activities" class="flex flex-col gap-4 p-2 sm:p-4">
            
            <!--Title-->
            <div class="flex items-center gap-2">
                <div class="bg-gray-200 p-2 text-gray-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 0 1 .778-.332 48.294 48.294 0 0 0 5.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                    </svg>
                    
                </div>
                <h2 class="text-gray-500 font-semibold" x-text="__('latest_activity')"></h2>
            </div>

            <template x-for=" data in activities?.data">
                <div class="flex flex-col shadow rounded-lg p-4 sm:p-6">

                    <div class="flex flex-col sm:flex-row gap-1 items-start sm:items-center">
                        <!--Initiator-->
                        <div class="pb-4 sm:pb-0">
                            <div>
                                <x-themes.basic.pages.avatar-default :image="'data.initiator.avatar'" :title="'data.initiator.name'" :default="'app.defaultUser'" />
                            </div>
                        </div>
                        
                        <!--Action-->
                        <div>
                            <p class="font-semibold shrink-0 whitespace-nowrap text-gray-700 text-sm" x-text="activity(data.activity.action)"></p>
                        </div>
                    </div>

                    <!--Subject-->
                    <div x-cloak x-show="data.activity.type!=='initiator'" class="border border-gray-300 my-2 rounded-lg p-4">
                        <!--Asosiasi-->
                        <template x-if="data.activity.type=='asosiasi'">
                            <div>
                                <x-themes.basic.pages.avatar-default :image="'data.activity.logo'" :title="'data.activity.name'" :default="'app.defaultOrganisation'" />
                            </div>
                        </template>
                        <!--Sempro-->
                        <template x-if="data.activity.type=='sempro'">
                            <div>
                                <h2 class="leading-tight text-gray-800 text-sm sm:text-medium" x-text="data.activity.judul"></h2>
                            </div>
                        </template>
                    </div>

                    <!--Time-->
                    <div class="flex gap-1 text-gray-500 items-center my-4">
                        <span class="circle-sm bg-gray-400!"></span>
                        <p class="shrink-0 text-xs text-gray-500" x-text="data.activity.at"></p>
                    </div>

                </div>
            </template>
            
        </div>

    </section>
</x-themes.basic.dashboard>

<script>

    document.addEventListener('alpine:init',()=>{

        Alpine.data('adminDashboard',(resume)=>({
            routes:{
                "member-notification":"/api/admin/member-notification"
            },
            resume,
            activities:null,
            counter:null,
            memberNotification:null,
            init()
            {
                this.activities = this.resume.activities
                this.counter = this.resume.counter
                this.fetchMemberNotification()

            },
            fetchMemberNotification()
            {
                api.get(`${this.routes['member-notification']}`)
                    .then(e=>{
                        this.memberNotification = e.data['message']
                    })
            },
            popup(){
                prompter()
                .then(e=>{

                })
                .catch(f=>{
                    console.log(f);
                    
                })
            }
        }))
    })

</script>