<x-themes.basic.dashboard :menu="$menu">
    <div x-data="adminDashboard">

<h1>Administrator User</h1>
<div class="bg-indigo-100/50 w-fit p-5 px-6 rounded-xl border-4 border-white shadow">
    <p class="font-bold text-6xl text-indigo-500">12</p>
</div>

<div>
    <p></p>
</div>

<div class="bg-white rounded-xl my-6 shadow w-fit p-2">
    <div class="flex gap-2 bg-indigo-300 shadow-md font-semibold text-gray-900 w-fit py-1.5 px-4 rounded-full">
        <p>Mon</p>
        <p>Sun</p>
        <p>Tue</p>
        <p>Wed</p>
        <p>Fri</p>
        <p>Sat</p>
    </div>
    
</div>

<button @click="popup">Popup</button>
</div>

</x-themes.basic.dashboard>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('adminDashboard',()=>({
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