<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi">
    <div x-data="articleController(@Js($additional))" class="relative bg-white z-10 pt-14">
        
        <div class="pt-4"></div>
        
        <div class="relative flex p-2 sm:p-4 w-full lg:px-8 lg:py-6 lg:pr-0">
            <div class="max-w-3xl">
                <div class="p-2">
                    <h2 class="text-xl sm:text-4xl font-extrabold text-gray-800" x-text="article?.title"></h2>
                </div>

                <!--Status-->
                <div class="px-2">

                    <div class="text-gray-500 text-sm flex flex-wrap gap-1 sm:flex-row sm:divide-x sm:my-2 sm:divide-gray-300">
                        <div class="pr-2 flex gap-1">
                            <div class="flex items-center gap-2">
                                <div class="w-fit">
                                    <p class="text-xs px-1.5 whitespace-nowrap rounded-full border border-green-300 text-green-900 bg-green-200" x-text="__(article?.status_label.toLowerCase())"></p>
                                </div>                            
                                <p x-text="article?.published_label"></p>
                            </div>
                        </div>
                        <div class="px-2">
                            <p x-text="article?.category?.name"></p>
                        </div>
                        <div class="px-2 flex gap-1 items-center">
                            <p x-text="__('created')"></p>
                            <p x-text="article?.created"></p>
                        </div>

                        <!--Share-button-->
                        <div class="px-2">
                            <div x-data="{open:false}" class="relative">
                                <button @click="open=!open" @click.outside="open=false" class="flex hover:cursor-pointer items-center gap-2">
                                    <p class="text-gray-600" x-text="__('share')"></p>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path d="M13 4.5a2.5 2.5 0 1 1 .702 1.737L6.97 9.604a2.518 2.518 0 0 1 0 .792l6.733 3.367a2.5 2.5 0 1 1-.671 1.341l-6.733-3.367a2.5 2.5 0 1 1 0-3.475l6.733-3.366A2.52 2.52 0 0 1 13 4.5Z" />
                                          </svg>
                                          
                                    </div>
                                </button>
                              
                                <!-- Dropdown below the parent -->
                                <div x-cloak x-show="open" class="absolute top-full w-fit left-0 rounded-lg border border-gray-100 w-22 bg-white shadow-md my-1">
                                  <div class="flex p-2 gap-2 text-sm">
                                    <a  :href="app.socmedShare.facebook+article?.url" target="_blank">
                                        <svg height="24px" width="24px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 474.294 474.294" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle style="fill:#3A5A98;" cx="237.111" cy="236.966" r="236.966"></circle> <path style="fill:#345387;" d="M404.742,69.754c92.541,92.541,92.545,242.586-0.004,335.134 c-92.545,92.541-242.593,92.541-335.134,0L404.742,69.754z"></path> <path style="fill:#2E4D72;" d="M472.543,263.656L301.129,92.238l-88.998,88.998l5.302,5.302l-50.671,50.667l41.474,41.474 l-5.455,5.452l44.901,44.901l-51.764,51.764l88.429,88.429C384.065,449.045,461.037,366.255,472.543,263.656z"></path> <path style="fill:#FFFFFF;" d="M195.682,148.937c0,7.27,0,39.741,0,39.741h-29.115v48.598h29.115v144.402h59.808V237.276h40.134 c0,0,3.76-23.307,5.579-48.781c-5.224,0-45.485,0-45.485,0s0-28.276,0-33.231c0-4.962,6.518-11.641,12.965-11.641 c6.436,0,20.015,0,32.587,0c0-6.623,0-29.481,0-50.592c-16.786,0-35.883,0-44.306,0C194.201,93.028,195.682,141.671,195.682,148.937 z"></path> </g></svg>
                                    </a>
                                    <a :href="app.socmedShare.linkedin+article?.url" target="_blank">
                                    <svg height="24px" width="24px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 473.931 473.931" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle style="fill:#4A86C5;" cx="236.966" cy="236.966" r="236.966"></circle> <path style="fill:#3D80B2;" d="M404.518,69.383c92.541,92.549,92.549,242.59,0,335.138c-92.541,92.541-242.593,92.541-335.134,0 L404.518,69.383z"></path> <path style="fill:#4A86C5;" d="M462.646,309.275c0.868-2.713,1.658-5.456,2.432-8.206 C464.307,303.823,463.496,306.562,462.646,309.275z"></path> <g> <polygon style="fill:#377CA5;" points="465.097,301.017 465.097,301.017 465.082,301.07 "></polygon> <path style="fill:#377CA5;" d="M465.097,301.017L336.721,172.641l-29.204,29.204l-20.303-20.303l-16.946,16.946L171.032,99.25 l-6.155-2.346l-38.08,38.08l45.968,45.964l-44.998,44.995l43.943,43.943l-48.048,48.052L276.475,470.59 c87.984-14.78,159.5-77.993,186.175-161.311c0.849-2.716,1.658-5.452,2.432-8.206C465.082,301.055,465.09,301.032,465.097,301.017z "></path> </g> <path style="fill:#FFFFFF;" d="M358.565,230.459v87.883h-50.944v-81.997c0-20.595-7.375-34.656-25.811-34.656 c-14.084,0-22.458,9.474-26.147,18.634c-1.343,3.278-1.688,7.835-1.688,12.423v85.593H203.02c0,0,0.681-138.875,0-153.259h50.952 V186.8c-0.094,0.161-0.236,0.34-0.329,0.498h0.329V186.8c6.769-10.425,18.862-25.324,45.923-25.324 C333.432,161.479,358.565,183.384,358.565,230.459z M149.7,91.198c-17.429,0-28.838,11.439-28.838,26.473 c0,14.716,11.072,26.495,28.164,26.495h0.344c17.766,0,28.823-11.779,28.823-26.495C177.857,102.636,167.137,91.198,149.7,91.198z M123.886,318.341h50.944V165.083h-50.944V318.341z"></path> </g></svg>
                                    </a>
                                    <a :href="app.socmedShare.twitter+article?.url" target="_blank">
                                        <svg height="24px" width="24px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 474.006 474.006" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle style="fill:#13B3CA;" cx="237.003" cy="237.003" r="237.003"></circle> <path style="fill:#10ABB6;" d="M404.567,69.421c92.545,92.541,92.552,242.59-0.004,335.142 c-92.545,92.549-242.601,92.549-335.142,0.007L404.567,69.421z"></path> <path style="fill:#0EA2A4;" d="M471.821,268.565l-64.048-64.048l-5.28,5.276l-80.684-80.68l-4.183,4.18l-9.684-9.684l-11.831,11.831 l-9.586-9.583l-15.42,15.416l18.817,18.814l-72.257,72.265l-70.42-70.412l-15.416,15.412l20.295,20.292l-14.282,14.279l23.3,23.3 l-10.271,10.271l28.385,28.389l-4.632,4.636l26.054,26.058l-30.604,30.608l-22.799-22.795l-22.02,22.02l-27.322-27.326l-5.493,5.497 l160.787,160.787C365.993,465.726,457.071,379.242,471.821,268.565z"></path> <path style="fill:#FFFFFF;" d="M370.487,226.792c18.941-1.56,31.783-10.174,36.729-21.856c-6.836,4.198-28.044,8.774-39.756,4.412 c-0.572-2.746-1.212-5.366-1.841-7.719c-8.924-32.774-39.479-59.168-71.494-55.984c2.589-1.044,5.224-2.021,7.839-2.892 c3.521-1.265,24.198-4.632,20.946-11.929c-2.746-6.417-28.007,4.853-32.763,6.327c6.279-2.361,16.662-6.425,17.77-13.639 c-9.62,1.317-19.061,5.867-26.353,12.483c2.63-2.84,4.629-6.294,5.055-10.013c-25.665,16.389-40.654,49.432-52.778,81.488 c-9.523-9.227-17.964-16.497-25.541-20.531c-21.242-11.397-46.641-23.285-86.513-38.084c-1.224,13.19,6.522,30.735,28.845,42.398 c-4.838-0.647-13.672,0.801-20.756,2.492c2.885,15.113,12.288,27.562,37.773,33.586c-11.644,0.767-17.661,3.416-23.113,9.126 c5.295,10.511,18.237,22.881,41.504,20.34c-25.867,11.15-10.541,31.812,10.514,28.729c-35.921,37.103-92.556,34.379-125.076,3.349 c84.908,115.699,269.485,68.422,296.98-43.019c20.61,0.172,32.725-7.139,40.235-15.199 C396.817,232.674,379.609,230.593,370.487,226.792z"></path> </g></svg>
                                    </a>
                                    <a :href="app.socmedShare.whatsapp+article?.url" target="_blank">
                                        <svg width="24px" height="24px" viewBox="0 0 48 48" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <defs> </defs> <g id="Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Color-" transform="translate(-700.000000, -360.000000)" fill="#67C15E"> <path d="M723.993033,360 C710.762252,360 700,370.765287 700,383.999801 C700,389.248451 701.692661,394.116025 704.570026,398.066947 L701.579605,406.983798 L710.804449,404.035539 C714.598605,406.546975 719.126434,408 724.006967,408 C737.237748,408 748,397.234315 748,384.000199 C748,370.765685 737.237748,360.000398 724.006967,360.000398 L723.993033,360.000398 L723.993033,360 Z M717.29285,372.190836 C716.827488,371.07628 716.474784,371.034071 715.769774,371.005401 C715.529728,370.991464 715.262214,370.977527 714.96564,370.977527 C714.04845,370.977527 713.089462,371.245514 712.511043,371.838033 C711.806033,372.557577 710.056843,374.23638 710.056843,377.679202 C710.056843,381.122023 712.567571,384.451756 712.905944,384.917648 C713.258648,385.382743 717.800808,392.55031 724.853297,395.471492 C730.368379,397.757149 732.00491,397.545307 733.260074,397.27732 C735.093658,396.882308 737.393002,395.527239 737.971421,393.891043 C738.54984,392.25405 738.54984,390.857171 738.380255,390.560912 C738.211068,390.264652 737.745308,390.095816 737.040298,389.742615 C736.335288,389.389811 732.90737,387.696673 732.25849,387.470894 C731.623543,387.231179 731.017259,387.315995 730.537963,387.99333 C729.860819,388.938653 729.198006,389.89831 728.661785,390.476494 C728.238619,390.928051 727.547144,390.984595 726.969123,390.744481 C726.193254,390.420348 724.021298,389.657798 721.340985,387.273388 C719.267356,385.42535 717.856938,383.125756 717.448104,382.434484 C717.038871,381.729275 717.405907,381.319529 717.729948,380.938852 C718.082653,380.501232 718.421026,380.191036 718.77373,379.781688 C719.126434,379.372738 719.323884,379.160897 719.549599,378.681068 C719.789645,378.215575 719.62006,377.735746 719.450874,377.382942 C719.281687,377.030139 717.871269,373.587317 717.29285,372.190836 Z" id="Whatsapp"> </path> </g> </g> </g></svg>                                   
                                    </a>
                                    <a :href="app.socmedShare.telegram+article?.url" target="_blank">
                                        <svg width="24px" height="24px" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="16" cy="16" r="14" fill="url(#paint0_linear_87_7225)"></circle> <path d="M22.9866 10.2088C23.1112 9.40332 22.3454 8.76755 21.6292 9.082L7.36482 15.3448C6.85123 15.5703 6.8888 16.3483 7.42147 16.5179L10.3631 17.4547C10.9246 17.6335 11.5325 17.541 12.0228 17.2023L18.655 12.6203C18.855 12.4821 19.073 12.7665 18.9021 12.9426L14.1281 17.8646C13.665 18.3421 13.7569 19.1512 14.314 19.5005L19.659 22.8523C20.2585 23.2282 21.0297 22.8506 21.1418 22.1261L22.9866 10.2088Z" fill="white"></path> <defs> <linearGradient id="paint0_linear_87_7225" x1="16" y1="2" x2="16" y2="30" gradientUnits="userSpaceOnUse"> <stop stop-color="#37BBFE"></stop> <stop offset="1" stop-color="#007DBB"></stop> </linearGradient> </defs> </g></svg>                                    
                                    </a>
                                  </div>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>

                <!--Author-->
                <div class="flex p-2">
                    
                    <x-themes.basic.pages.avatar-default :image="'article?.author?.avatar'" :default="'app.defaultUser'" :title="'article?.author?.name'" />

                    <!--Reading-time-->
                    <div class="p-2">
                        <p class="font-semibold border-l px-2 border-gray-300 text-gray-600" x-text="readingTime(article?.deskripsi)"></p>
                    </div>
                </div>

                <div x-cloak x-show="article?.thumbnail" class="px-2">
                    <img class="object-contain w-full h-full" :src="article?.thumbnail" alt="">
                </div>

                <!--content-->
                <div class="p-2">
                    <div>
                        <div>
                            <div x-html="md.render(article?.deskripsi)" class="prose"></div>
                        </div>
                    </div>
                </div>


                <!--Share-it-->
                <div class="p-2 flex items-center">
                    <p class="text-gray-500 font-semibold" x-text="__('share_it')"></p>
                    <div class="flex p-2 gap-4 text-sm">
                        <a  :href="app.socmedShare.facebook+article?.url" target="_blank">
                            <svg height="24px" width="24px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 474.294 474.294" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle style="fill:#3A5A98;" cx="237.111" cy="236.966" r="236.966"></circle> <path style="fill:#345387;" d="M404.742,69.754c92.541,92.541,92.545,242.586-0.004,335.134 c-92.545,92.541-242.593,92.541-335.134,0L404.742,69.754z"></path> <path style="fill:#2E4D72;" d="M472.543,263.656L301.129,92.238l-88.998,88.998l5.302,5.302l-50.671,50.667l41.474,41.474 l-5.455,5.452l44.901,44.901l-51.764,51.764l88.429,88.429C384.065,449.045,461.037,366.255,472.543,263.656z"></path> <path style="fill:#FFFFFF;" d="M195.682,148.937c0,7.27,0,39.741,0,39.741h-29.115v48.598h29.115v144.402h59.808V237.276h40.134 c0,0,3.76-23.307,5.579-48.781c-5.224,0-45.485,0-45.485,0s0-28.276,0-33.231c0-4.962,6.518-11.641,12.965-11.641 c6.436,0,20.015,0,32.587,0c0-6.623,0-29.481,0-50.592c-16.786,0-35.883,0-44.306,0C194.201,93.028,195.682,141.671,195.682,148.937 z"></path> </g></svg>
                        </a>
                        <a :href="app.socmedShare.linkedin+article?.url" target="_blank">
                            <svg height="24px" width="24px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 473.931 473.931" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle style="fill:#4A86C5;" cx="236.966" cy="236.966" r="236.966"></circle> <path style="fill:#3D80B2;" d="M404.518,69.383c92.541,92.549,92.549,242.59,0,335.138c-92.541,92.541-242.593,92.541-335.134,0 L404.518,69.383z"></path> <path style="fill:#4A86C5;" d="M462.646,309.275c0.868-2.713,1.658-5.456,2.432-8.206 C464.307,303.823,463.496,306.562,462.646,309.275z"></path> <g> <polygon style="fill:#377CA5;" points="465.097,301.017 465.097,301.017 465.082,301.07 "></polygon> <path style="fill:#377CA5;" d="M465.097,301.017L336.721,172.641l-29.204,29.204l-20.303-20.303l-16.946,16.946L171.032,99.25 l-6.155-2.346l-38.08,38.08l45.968,45.964l-44.998,44.995l43.943,43.943l-48.048,48.052L276.475,470.59 c87.984-14.78,159.5-77.993,186.175-161.311c0.849-2.716,1.658-5.452,2.432-8.206C465.082,301.055,465.09,301.032,465.097,301.017z "></path> </g> <path style="fill:#FFFFFF;" d="M358.565,230.459v87.883h-50.944v-81.997c0-20.595-7.375-34.656-25.811-34.656 c-14.084,0-22.458,9.474-26.147,18.634c-1.343,3.278-1.688,7.835-1.688,12.423v85.593H203.02c0,0,0.681-138.875,0-153.259h50.952 V186.8c-0.094,0.161-0.236,0.34-0.329,0.498h0.329V186.8c6.769-10.425,18.862-25.324,45.923-25.324 C333.432,161.479,358.565,183.384,358.565,230.459z M149.7,91.198c-17.429,0-28.838,11.439-28.838,26.473 c0,14.716,11.072,26.495,28.164,26.495h0.344c17.766,0,28.823-11.779,28.823-26.495C177.857,102.636,167.137,91.198,149.7,91.198z M123.886,318.341h50.944V165.083h-50.944V318.341z"></path> </g></svg>
                        </a>
                        <a :href="app.socmedShare.twitter+article?.url" target="_blank">
                            <svg height="24px" width="24px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 474.006 474.006" xml:space="preserve" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle style="fill:#13B3CA;" cx="237.003" cy="237.003" r="237.003"></circle> <path style="fill:#10ABB6;" d="M404.567,69.421c92.545,92.541,92.552,242.59-0.004,335.142 c-92.545,92.549-242.601,92.549-335.142,0.007L404.567,69.421z"></path> <path style="fill:#0EA2A4;" d="M471.821,268.565l-64.048-64.048l-5.28,5.276l-80.684-80.68l-4.183,4.18l-9.684-9.684l-11.831,11.831 l-9.586-9.583l-15.42,15.416l18.817,18.814l-72.257,72.265l-70.42-70.412l-15.416,15.412l20.295,20.292l-14.282,14.279l23.3,23.3 l-10.271,10.271l28.385,28.389l-4.632,4.636l26.054,26.058l-30.604,30.608l-22.799-22.795l-22.02,22.02l-27.322-27.326l-5.493,5.497 l160.787,160.787C365.993,465.726,457.071,379.242,471.821,268.565z"></path> <path style="fill:#FFFFFF;" d="M370.487,226.792c18.941-1.56,31.783-10.174,36.729-21.856c-6.836,4.198-28.044,8.774-39.756,4.412 c-0.572-2.746-1.212-5.366-1.841-7.719c-8.924-32.774-39.479-59.168-71.494-55.984c2.589-1.044,5.224-2.021,7.839-2.892 c3.521-1.265,24.198-4.632,20.946-11.929c-2.746-6.417-28.007,4.853-32.763,6.327c6.279-2.361,16.662-6.425,17.77-13.639 c-9.62,1.317-19.061,5.867-26.353,12.483c2.63-2.84,4.629-6.294,5.055-10.013c-25.665,16.389-40.654,49.432-52.778,81.488 c-9.523-9.227-17.964-16.497-25.541-20.531c-21.242-11.397-46.641-23.285-86.513-38.084c-1.224,13.19,6.522,30.735,28.845,42.398 c-4.838-0.647-13.672,0.801-20.756,2.492c2.885,15.113,12.288,27.562,37.773,33.586c-11.644,0.767-17.661,3.416-23.113,9.126 c5.295,10.511,18.237,22.881,41.504,20.34c-25.867,11.15-10.541,31.812,10.514,28.729c-35.921,37.103-92.556,34.379-125.076,3.349 c84.908,115.699,269.485,68.422,296.98-43.019c20.61,0.172,32.725-7.139,40.235-15.199 C396.817,232.674,379.609,230.593,370.487,226.792z"></path> </g></svg>
                        </a>
                        <a :href="app.socmedShare.whatsapp+article?.url" target="_blank">
                            <svg width="24px" height="24px" viewBox="0 0 48 48" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>Whatsapp-color</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Color-" transform="translate(-700.000000, -360.000000)" fill="#67C15E"> <path d="M723.993033,360 C710.762252,360 700,370.765287 700,383.999801 C700,389.248451 701.692661,394.116025 704.570026,398.066947 L701.579605,406.983798 L710.804449,404.035539 C714.598605,406.546975 719.126434,408 724.006967,408 C737.237748,408 748,397.234315 748,384.000199 C748,370.765685 737.237748,360.000398 724.006967,360.000398 L723.993033,360.000398 L723.993033,360 Z M717.29285,372.190836 C716.827488,371.07628 716.474784,371.034071 715.769774,371.005401 C715.529728,370.991464 715.262214,370.977527 714.96564,370.977527 C714.04845,370.977527 713.089462,371.245514 712.511043,371.838033 C711.806033,372.557577 710.056843,374.23638 710.056843,377.679202 C710.056843,381.122023 712.567571,384.451756 712.905944,384.917648 C713.258648,385.382743 717.800808,392.55031 724.853297,395.471492 C730.368379,397.757149 732.00491,397.545307 733.260074,397.27732 C735.093658,396.882308 737.393002,395.527239 737.971421,393.891043 C738.54984,392.25405 738.54984,390.857171 738.380255,390.560912 C738.211068,390.264652 737.745308,390.095816 737.040298,389.742615 C736.335288,389.389811 732.90737,387.696673 732.25849,387.470894 C731.623543,387.231179 731.017259,387.315995 730.537963,387.99333 C729.860819,388.938653 729.198006,389.89831 728.661785,390.476494 C728.238619,390.928051 727.547144,390.984595 726.969123,390.744481 C726.193254,390.420348 724.021298,389.657798 721.340985,387.273388 C719.267356,385.42535 717.856938,383.125756 717.448104,382.434484 C717.038871,381.729275 717.405907,381.319529 717.729948,380.938852 C718.082653,380.501232 718.421026,380.191036 718.77373,379.781688 C719.126434,379.372738 719.323884,379.160897 719.549599,378.681068 C719.789645,378.215575 719.62006,377.735746 719.450874,377.382942 C719.281687,377.030139 717.871269,373.587317 717.29285,372.190836 Z" id="Whatsapp"> </path> </g> </g> </g></svg>                                   
                        </a>
                        <a :href="app.socmedShare.telegram+article?.url" target="_blank">
                            <svg width="24px" height="24px" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="16" cy="16" r="14" fill="url(#paint0_linear_87_7225)"></circle> <path d="M22.9866 10.2088C23.1112 9.40332 22.3454 8.76755 21.6292 9.082L7.36482 15.3448C6.85123 15.5703 6.8888 16.3483 7.42147 16.5179L10.3631 17.4547C10.9246 17.6335 11.5325 17.541 12.0228 17.2023L18.655 12.6203C18.855 12.4821 19.073 12.7665 18.9021 12.9426L14.1281 17.8646C13.665 18.3421 13.7569 19.1512 14.314 19.5005L19.659 22.8523C20.2585 23.2282 21.0297 22.8506 21.1418 22.1261L22.9866 10.2088Z" fill="white"></path> <defs> <linearGradient id="paint0_linear_87_7225" x1="16" y1="2" x2="16" y2="30" gradientUnits="userSpaceOnUse"> <stop stop-color="#37BBFE"></stop> <stop offset="1" stop-color="#007DBB"></stop> </linearGradient> </defs> </g></svg>                                    
                        </a>
                    </div>
                </div>

            </div>

            <div class="hidden xl:w-sm xl:items-end xl:block">
                
                <!--News-article-->
                <div class="p-4">
                    
                    <div class="flex gap-2">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                            </svg>
                        </div>
                        
                        <h2 x-text="__('news')"></h2>
                    </div>
                    
                    <!--Content-news-->
                    <div x-cloak x-show="newsArticle.length" class="my-2">
                        <div class="flex flex-col gap-2">
                            
                            <template x-for="news in newsArticle">
                                <div>
                                    <div>
                                        <a :href="news?.url" class="hover:underline">
                                            <h3 class="font-semibold text-gray-800" x-text="news.title"></h3>
                                        </a>
                                        <div class="flex items-center">
                                            <div class="flex items-center text-gray-400 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                    <path fill-rule="evenodd" d="M1 8a7 7 0 1 1 14 0A7 7 0 0 1 1 8Zm7.75-4.25a.75.75 0 0 0-1.5 0V8c0 .414.336.75.75.75h3.25a.75.75 0 0 0 0-1.5h-2.5v-3.5Z" clip-rule="evenodd" />
                                                </svg>
                                                
                                                <p class="text-gray-500 text-sm" x-text="news?.published_label"></p>
                                            </div>
                                            <!--Reading-time-->
                                            <div class="p-2">
                                                <p class="font-semibold text-sm text-gray-600" x-text="readingTime(news?.deskripsi)"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Thumbnail-->
                                    <div x-cloak x-show="news?.thumbnail" class="my-1 h-16 overflow-hidden">
                                        <img class="object-cover w-full" :src="news?.thumbnail" alt="">
                                    </div>
                                    <div class="relative">
                                        <!--Content-->
                                        <div class="h-16 overflow-hidden relative">
                                            <x-themes.basic.markdown-viewer :data="'news.deskripsi'"/>
                                            <div x-cloak x-show="!news?.deskripsi">
                                                <h1 x-text="__('no_content')"></h1>
                                            </div>
                                            <div class="bg-gradient-to-t from-white to-transparent absolute inset-0"></div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            
                        </div>
                    </div>
                    
                    <!--Empty-news-->
                    <div x-cloak x-show="!newsArticle.length" class="h-32 flex items-center justify-center">
                        <div class="flex items-center gap-2">
                            <div class="text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
                                </svg>
                            </div>
                            
                            <p class="text-sm text-gray-500" x-text="__('stay_tune')"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        
    </div>
</x-themes.basic.root-page>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('articleController',(additional)=>({
            routes:{
                "public.article.index":"/api/v1/public/article"
            },
            additional,
            article:null,
            newsArticle:[],
            asosiasi:null,
            init()
            {
                this.article = additional.article
                this.asosiasi=this.additional.asosiasi_id
                this.$nextTick(()=>{
                    this.fetchNewsArticle()
                })
            },
            fetchNewsArticle()
            {
                const category='berita'

                api.get(`${this.routes['public.article.index']}/${this.asosiasi}?category=${category}`)
                    .then(Res.statusCode(200,e=>{
                        this.newsArticle=e.data.data                        
                    }))
            },
        }))
    })
</script>