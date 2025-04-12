<x-layouts.default>
  <div x-data="notification" class="max-w-md mx-auto">
      <button @click="tester" class="button">click</button>
  </div>
</x-layouts.default>

<script>
  document.addEventListener('alpine:init',()=>{
    Alpine.data('notification',()=>({
      tester(){
        api.get('/api/sample')
        // .catch(Res.catchValidation)
      }
    })) 
  })
</script>