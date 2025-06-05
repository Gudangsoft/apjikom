<x-themes.basic.dashboard :menu="$menu">
    <div x-data="profiles">

    <x-themes.basic.forms.croppie :config="'croppieConfig'"/>
        
    <div x-cloak x-show="load.profileLoad">
        <x-themes.basic.loading-page/>
    </div>

    <!--Content-dashboard-->
    <section x-cloak x-show="!load.profileLoad" class="content-dashboard m-0! mb-6!">

        <!--Show-->
        <div x-cloak x-show="profile && views=='show'" class="p-2" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <!--Title-->
            <div class="flex items-center gap-1 mx-2">
                <div class="text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd" />
                    </svg>                        
                </div>
                <div>
                    <h2 class="text-xl font-semibold my-2 text-gray-600" x-text="__('your_profile')"></h2>
                </div>
            </div>
            
            <!--Information-account-->
            <div class="my-4 flex flex-col gap-1">
                <div class="flex gap-2 items-center">
                    <x-themes.basic.pages.avatar-default :image="'profile?.avatar'" :title="'profile?.name'" :default="'app.defaultUser'">
                        @slot('content')
                            <p  class="text-gray-600 font-semibold text-start leading-none" x-text="Str.capitalize(profile?.name)"></p>
                        @endslot
                    </x-themes.basic.pages.avatar-default>                </div>
                <div class="text-gray-600 ml-12 flex flex-col sm:flex-row sm:justify-between gap-2">
                    <div class="w-fit">
                        <x-themes.basic.pages.email :email="'profile?.email'" />
                    </div>
                    <div>
                        <button @click="updateProfile" class="button-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                            
                            <p x-text="___(['update','data'])"></p>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col md:items-center md:items-start md:flex-row md:justify-between bg-gray-50 border-y lg:px-6 border-gray-200 -m-2 p-4">
                
                <!--Detail-account-->
                <div class="order-2 md:order-1">
                    <template x-for="key in _o.keys(profile?.detail)">
                        <div>
                            <div x-cloak x-show="key=='kontak'" class="lg:flex my-2 items-start">
                                <p class="font-semibold items-start shrink-0 lg:w-28 text-gray-600/70" x-text="__('form.field.'+[key])"></p>
                                <x-themes.basic.pages.wa :kontak="'profile?.detail[key]'"/>
                            </div>
                            <div  x-cloak x-show="key!='kontak'" class="lg:flex  items-start">
                                <p class="font-semibold shrink-0 lg:w-28 text-gray-600/70" x-text="__('form.field.'+[key])"></p>
                                <p class="text-gray-500/80 pl-2 text-sm sm:text-base" x-text="['email_institusi','url_sinta'].includes(key)?profile.detail[key]||'-':Str.capitalize(profile.detail[key]||'-')"></p>
                            </div>
                        </div>
                    </template>
                </div>
                
                <div class="h-80 w-64 self-center md:self-start edges mb-2 md:my-0 rounded-lg order-1 lg:order-2 relative">
                    
                    <!--Loading-upload-->
                    <div x-cloak x-show="load.uploadAvatar" class="absolute inset-0 flex items-center" >
                        <x-themes.basic.forms.upload-progress :upload="'uploader'"/>
                    </div>
                    
                    <div  x-cloak x-show="!profile?.avatar"  class="flex bg-white rounded-lg edges items-center justify-center h-full">
                        <img class="object-contain w-20" :src="app.defaultCamera" alt="">
                    </div>
                    <img  x-cloak x-show="profile?.avatar!=null || profile?.avatar!==''" class="object-contain max-w-full max-h-full rounded-lg" :src="profile?.avatar" alt="">
                    <button @click="changeAvatar" class="absolute bottom-0 right-0 m-2 p-3 rounded-full bg-indigo-500 text-white hover:cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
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
                
                <div x-cloak x-show="profile!==null && !profile.asosiasi.length">
                    <x-themes.basic.empty-state />
                </div>
                
                <div class="flex flex-col gap-3 m-4 mx-6" x-cloak x-show="profile?.asosiasi">
                    
                    <template x-for="data in profile?.asosiasi">
                        <div class="flex flex-col sm:justify-start sm:flex-row sm:items-start gap-2">
                            <div class="flex gap-1">
                                <x-themes.basic.pages.avatar-default :image="'data?.logo'" :default="'app.organisationImage'" :title="'data?.nama'">
                                    @slot('content')
                                    <div class="flex flex-col gap-1">
                                        <p  class="text-gray-600 text-sm sm:text-base text-start leading-none" x-text="Str.capitalize(data?.nama)"></p>
                                        <x-themes.basic.pages.status-member :status="'data?.member_status_label'" />
                                        <button :disabled="load.membercardDownload" x-cloak x-show="data?.membercard" @click="showMembercard(data)" class="flex items-center w-fit border my-2 p-1 font-semibold rounded bg-indigo-500 border-indigo-700 hover:bg-indigo-400 hover:cursor-pointer text-white gap-1">
                                            <svg x-cloak x-show="!load.membercardDownload" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                                            </svg>
                                            <div x-cloak x-show="load.membercardDownload" class="loading loading loading-spinner"></div>
                                            <p class="text-sm">Kartu anggota</p>
                                        </button>
                                    </div>
                                    @endslot
                                </x-themes.basic.pages.avatar-default>
                            </div>
                        </div>
                    </template>
                </div>
                
            </div>
            
        </div>


        <!--Update-data-->
        <div x-cloak x-show="views=='update'" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            <!--Back-->
            <button @click="showPage" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>
            
            <x-themes.basic.pages.update-account x-bind="fetchProfile" />
        </div>
        
    </section>
        
    </div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('profiles',()=>({
            routes:{
                "account.profile":"/api/v1/account/profile",
                "account.reset-password":"/api/v1/account/reset-password",
                "account.update-avatar":"/api/v1/account/update-avatar",
                "account.update-profile":"/api/v1/account/update-profile",
                "account.asosiasi-membercard-download":"/api/v1/account/asosiasi-membercard-download"
            },
            init(){
                this.fetchProfile()
                this.$watch('croppieConfig.file',f=>{
                    if(f!==null)
                    {
                        this.updateAvatar(f)
                    }       
                })
            },
            views:'show',
            uploader:uploadInit(),
            croppieConfig:{
                dialogs:{
                    content:'',
                },
                width:256,
                height:320,
                file:null,
                extension:'png'
            },
            changeAvatar()
            {
                this.croppieConfig.dialogs.content='croppieDialog'
                this.$nextTick(()=>{
                    dialog.toggle()
                })                
            },
            editAccount:null,
            updateProfile()
            {
                this.editAccount = this.profile;
                this.views = 'update'
            },
            showPage()
            {
                this.views='show'
                this.editAccount=null
            },
            updateAvatar(file)
            {
                const formData = new FormData();
                formData.append('image', file, 'cropped-image.png');
                
                this.load.toggle('uploadAvatar')
                api.post(this.routes['account.update-avatar'],formData,{
                headers:{
                    'Content-Type': 'multipart/form-data'
                },
                onUploadProgress:e=>this.uploader.percentage(e),
                signal:this.uploader.signal()
                })
                .then(Res.statusCode(202,(e)=>{
                    this.profile.avatar = e.data['message']
                    users().fetchUser()
                }))
                .catch(e=>{
                    if(axios.isCancel(e))
                    {
                        this.uploader.init()                        
                    }                      
                })
                .finally(()=>this.load.toggle('uploadAvatar'))
            },
            load:Loader(['profileLoad','uploadAvatar']),
            profile:null,
            fetchProfile()
            {
                this.load.toggle('profileLoad')
                api.get(this.routes['account.profile'])
                .then(Res.statusCode(200,e=>{
                    this.profile = e.data['message']                 
                }))
                .finally(()=>this.load.toggle('profileLoad'))
            },
            load:Loader(['resetPassword','updateName','membercardDownload']),
            forms:FormRequest(['name']),
            resetPassword(){
                let form =new FormData;

                form.append('email','{{auth()->user()->email}}')

                this.load.toggle('resetPassword')

                api.post(this.routes['account.reset-password'],form)
                .then(Res.statusCode(200,(e)=>{
                    notification('',e.data.message)
                }))
                .finally(()=>this.load.toggle('resetPassword'))
            },
            showMembercard(data)
            {            
                this.load.toggle('membercardDownload')
                api.get(`${this.routes['account.asosiasi-membercard-download']}/${data.id}`,{
                    responseType:'blob'
                })
                .then(Res.statusCode(200,(e)=>{
                        const blob = new Blob([e.data])
                        const link = document.createElement('a')
                        link.href=URL.createObjectURL(blob)
                        link.download='membercard.pdf'
                        link.click();
                }))
                .finally(()=>this.load.toggle('membercardDownload'))
            }
        }))
    })
</script>