<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi">
    <div class="relative z-10 pt-14">
        
         <div class="pt-4"></div>

        <div class="relative p-2 sm:p-4 w-full lg:px-8 lg:py-6 lg:pr-0">
            
            <div class="max-w-md">
                
                <h2>Articles</h2>
                
                @foreach($articles as $article)
                
                <a href="{{$article->url}}" class="text-xl sm:text-4xl font-extrabold text-gray-800">{{$article->title}}</a>
                
                <div class="h-64 overflow-hidden relative rounded-lg">
                    <div class="bg-gradient-to-t from-gray-200/60 to-indigo-50/10 absolute inset-0 rounded-lg"></div>
                    <div class="my-2">
                        <img src="{{$article->thumbnail}}" alt="">
                    </div>
                    <div class="p-2">
                        <div>
                            <div x-data="{data:`{{$article->deskripsi}}`}">
                                <div x-html="md.render(data)" class="prose"></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
        </div>
    </div>
</x-themes.basic.root-page>