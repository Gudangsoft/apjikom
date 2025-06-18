<x-layouts.default>
<div x-data="sortable" class="max-w-md">
  <div class="flex border gap-1 flex-wrap p-2">
        <template x-for="(data,index) in tags">
          <div class="rounded border border-gray-300 flex items-center">
            <div class="flex items-center gap-1 rounded-full px-2 py-1">
              <p class="text-sm text-gray-700" x-text="data"></p>
              <button class="p-1 rounded-full border border-gray-700 text-gray-900" @click="removeTag(data)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                  <path d="M5.28 4.22a.75.75 0 0 0-1.06 1.06L6.94 8l-2.72 2.72a.75.75 0 1 0 1.06 1.06L8 9.06l2.72 2.72a.75.75 0 1 0 1.06-1.06L9.06 8l2.72-2.72a.75.75 0 0 0-1.06-1.06L8 6.94 5.28 4.22Z" />
                </svg>
              </button>
            </div>
          </div>
        </template>
        <span class="w-32 ">
          <input type="text" class="input" placeholder="tag" x-model="tag" @keyup.enter="addData">
        </span>

        <button @click="console.log(tags)">oko</button>
  </div>
</div>

</x-layouts.default>
<script>
  document.addEventListener('alpine:init',()=>{
    Alpine.data('sortable',()=>({
      tags:[],
      tag:'',
      addData()
      {
        if(this.tag!=='' && !this.tags.includes(this.tag))
          {
            this.tags.push(this.tag.trim())

            this.tag = ''

          }
      },
      removeTag(data)
      {
          if(this.tags.includes(data))
          {
            this.tags = this.tags.filter(e=>e!==data)
          }
      }
    }))
  })
</script>