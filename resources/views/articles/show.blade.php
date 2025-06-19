<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi">
                <div class="relative z-10 pt-14">

                    <svg class="absolute inset-y-0 right-8 hidden h-full w-80 translate-x-1/2 transform fill-white lg:block" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                        <polygon points="0,0 90,0 50,100 0,100"></polygon>
                    </svg>
                    
                    <div class="relative p-2 sm:p-4 w-full lg:px-8 lg:py-6 lg:pr-0">
                        <div class="mx-auto max-w-6xl">
                            <div class="p-2">
                                <h2 class="text-xl sm:text-4xl font-extrabold text-gray-800">{{$article->title}}</h2>
                            </div>

                            <div class="p-2">
                                <div>
                                    <div x-data="{data:`{{$article->deskripsi}}`}">
                                        <div x-html="md.render(data)" class="prose"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</x-themes.basic.root-page>