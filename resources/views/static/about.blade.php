<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi">
                <div x-data class="relative bg-white z-10 pt-14">

                <div class="pt-4"></div>


                    <div class="relative p-2 sm:p-4 w-full lg:px-8 lg:py-6 lg:pr-0">
                        <div class="mx-auto max-w-4xl">
                            <div class="p-2">
                                <h2 class="text-xl sm:text-4xl font-extrabold text-gray-800" x-text="__('pages.about_us')"></h2>
                            </div>

                            <div class="p-2">
                                <div>
                                    <div x-data="{data:`{{$asosiasi->deskripsi}}`}">
                                        <div x-html="md.render(data)" class="prose"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</x-themes.basic.root-page>