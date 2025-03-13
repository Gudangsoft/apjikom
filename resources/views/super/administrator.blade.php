<x-themes.basic.dashboard :menu="$menu">
    <div x-data="administrator" >
        <div>
            
            <div x-cloak x-show="modal" class="relative z-10" aria-labelledby="modal-title" x-ref="dialog" aria-modal="true">
                
                <div x-show="modal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-description="Background backdrop, show/hide based on modal state." class="fixed inset-0 bg-gray-500/75 transition-opacity" aria-hidden="true"></div>
                
                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4 text-center sm:items-center sm:p-0">
                        
                        <div x-show="modal" id="modal-content" class="relative my-32 transform overflow-hidden rounded-lg bg-white px-4 pt-5 pb-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-fit sm:p-6"  x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-description="Modal panel, show/hide based on modal state." >
                     
                        </div>
                        
                    </div>
                </div>
                
            </div> 

            <!--Modal Content-->

            <!--Create-->
            <template x-teleport="#modal-content">
            <div x-show="modalContent=='createAdmin'" class="mx-auto max-w-sm px-4 py-3  sm:px-0 sm:py-0">
                <div class="mx-auto ">
                    
                    <form @submit.prevent="addUser" x-ref="userAdmin">
                        <div class="space-y-12 ">
                            <div class="border-b border-gray-900/10 pb-5">
                                <h2 class="text-base/7 font-semibold text-gray-900">Profil</h2>
                                <p class="mt-1 text-sm/6 text-gray-400">Tambahkan akun administrator</p>
                                
                                <div class="mt-6 grid  grid-cols-1 gap-6 sm:grid-cols-5">

                                    <div class="sm:col-span-4 ">
                                        <label for="user-name" class="block text-sm/6 font-medium text-gray-900">Username</label>
                                        <div class="mt-2">
                                          <input type="text" x-model="userAdmin.username" name="user-name" id="user-name" autocomplete="given-name" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                                        </div>
                                    </div>
                                    <div class="sm:col-span-4 ">
                                        <label for="full-name" class="block text-sm/6 font-medium text-gray-900">Name</label>
                                        <div class="mt-2">
                                          <input type="text" x-model="userAdmin.name" name="full-name" id="full-name" autocomplete="given-name" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex items-center justify-end gap-x-6">
                            <button type="button" @click="cancelCreate" class="text-sm/6 font-semibold text-gray-900">Cancel</button>
                            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                        </div>
                    </form>
                    
                </div>
            </div>
            </template>

            <!--Delete-->


        </div>
        
        <nav>
            <a href="#" class="button" @click.prevent="createAdmin">Create</a>
            <a href="#" class="button" @click="toggle">Delete</a>
        </nav>
           
    </div>
</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('administrator',()=>({
            init(){

                axios.get('/api/user')
            },
            modalContent:'createAdmin',
            toggle(){
                this.modal = !this.modal
            },
            modal:true,
            createAdmin(){
                this.toggle()
                this.modalContent = 'createAdmin'
            },
            userAdmin:{
                username:'',
                name:''
            },
            url:'',
            addUser(el){
                let form = new FormData;

                form.append('username',this.userAdmin.username)
                form.append('name',this.userAdmin.name)

                axios.post('/api/super/admin',form)
                .then(e=>{
                    console.log(e);
                    
                })
                
            },
            cancelCreate(){
                this.$refs.userAdmin.reset()
                this.toggle()
            }   
        }))
    })
</script>