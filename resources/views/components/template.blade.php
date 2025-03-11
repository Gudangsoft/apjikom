<div>
    <div class="flex grow flex-col gap-y-5 overflow-y-auto  bg-white px-2">
        <nav class="flex flex-1 flex-col">
            <ul role="list" class="flex flex-1 flex-col gap-y-7">
                <li>
                    <ul role="list" class="-mx-2 space-y-1">
                        <li>
                            <a href="#" class="bg-gray-50 block rounded-md py-2 pr-2 pl-10 text-base/7  font-semibold text-gray-700" x-state:on="Current" x-state:off="Default" x-state-description="Current: &quot;bg-gray-50&quot;, Default: &quot;hover:bg-gray-50&quot;">Dashboard</a>
                        </li>
                        <li>
                            <div x-data="{ open: false }">
                                <button type="button" class="hover:bg-gray-50 flex items-center w-full text-left rounded-md p-2 gap-x-3 text-base/7  font-semibold text-gray-700" aria-controls="sub-menu-1" @click="open = !open" aria-expanded="false" x-bind:aria-expanded="open.toString()">
                                    <svg class="text-gray-400 size-5 shrink-0" x-state:on="Expanded" x-state:off="Collapsed" :class="{ 'rotate-90 text-gray-500': open, 'text-gray-400': !(open) }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                                        <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"></path>
                                    </svg>
                                    Teams
                                </button>
                                <ul x-description="Expandable link section, show/hide based on state." class="mt-1 px-2" id="sub-menu-1" x-show="open">
                                    <li>
                                        <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-9 text-base/7  text-gray-700">Engineering</a>
                                    </li>
                                    <li>
                                        <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-9 text-base/7  text-gray-700">Human Resources</a>
                                    </li>
                                    <li>
                                        <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-9 text-base/7  text-gray-700">Customer Success</a>
                                    </li>
                                    
                                </ul>
                            </div>
                        </li>
                        <li>
                            <div x-data="{ open: false }">
                                <button type="button" class="hover:bg-gray-50 flex items-center w-full text-left rounded-md p-2 gap-x-3 text-base/7  font-semibold text-gray-700" aria-controls="sub-menu-2" @click="open = !open" aria-expanded="false" x-bind:aria-expanded="open.toString()">
                                    <svg class="text-gray-400 size-5 shrink-0" x-state:on="Expanded" x-state:off="Collapsed" :class="{ 'rotate-90 text-gray-500': open, 'text-gray-400': !(open) }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                                        <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"></path>
                                    </svg>
                                    Projects
                                </button>
                                <ul x-description="Expandable link section, show/hide based on state." class="mt-1 px-2" id="sub-menu-2" x-show="open">
                                    <li>
                                        <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-9 text-base/7  text-gray-700">GraphQL API</a>
                                    </li>
                                    <li>
                                        <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-9 text-base/7  text-gray-700">iOS App</a>
                                    </li>
                                    <li>
                                        <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-9 text-base/7  text-gray-700">Android App</a>
                                    </li>
                                    <li>
                                        <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-9 text-base/7  text-gray-700">New Customer Portal</a>
                                    </li>
                                    
                                </ul>
                            </div>
                        </li>
                        <li>
                            <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-10 text-base/7  font-semibold text-gray-700" x-state-description="undefined: &quot;bg-gray-50&quot;, undefined: &quot;hover:bg-gray-50&quot;">Calendar</a>
                        </li>
                        <li>
                            <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-10 text-base/7  font-semibold text-gray-700" x-state-description="undefined: &quot;bg-gray-50&quot;, undefined: &quot;hover:bg-gray-50&quot;">Documents</a>
                        </li>
                        <li>
                            <a href="#" class="hover:bg-gray-50 block rounded-md py-2 pr-2 pl-10 text-base/7  font-semibold text-gray-700" x-state-description="undefined: &quot;bg-gray-50&quot;, undefined: &quot;hover:bg-gray-50&quot;">Reports</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</div>