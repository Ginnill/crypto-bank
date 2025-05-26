<section class="container mx-auto px-5">
    <div class="rounded-2xl border p-5 dark:border-neutral-700 dark:bg-white/[0.03] lg:p-6">
        <h3 class="mb-5 text-lg font-semibold flex justify-between dark:text-white/90 lg:mb-7">
            Profile

            <a wire:click="logout"
                class="text-neutral-300 text-sm flex gap-2 hover:text-white cursor-pointer items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="red"
                    class="bi bi-escape" viewBox="0 0 16 16">
                    <path
                        d="M8.538 1.02a.5.5 0 1 0-.076.998 6 6 0 1 1-6.445 6.444.5.5 0 0 0-.997.076A7 7 0 1 0 8.538 1.02" />
                    <path
                        d="M7.096 7.828a.5.5 0 0 0 .707-.707L2.707 2.025h2.768a.5.5 0 1 0 0-1H1.5a.5.5 0 0 0-.5.5V5.5a.5.5 0 0 0 1 0V2.732z" />
                </svg>
                Exit
            </a>
        </h3>

        <div class="p-5 mb-6 border rounded-2xl dark:border-neutral-700 lg:p-6">
            <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex flex-col items-center w-full gap-6 xl:flex-row">
                    <p
                        class="w-20 h-20 text-white text-3xl flex items-center bg-neutral-600/40 justify-center border rounded-full dark:border-neutral-700">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </p>
                    <div class="order-3 xl:order-2">
                        <h4 class="mb-2 text-lg font-semibold text-center dark:text-white/90 xl:text-left">
                            {{ $profile->name }}
                        </h4>
                        <div class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left">
                            <p class="text-sm dark:text-gray-400">
                                {{ $profile->email }}
                            </p>
                            <div class="hidden h-3.5 w-px dark:bg-gray-700 xl:block"></div>
                            <p class="text-sm dark:text-gray-400">
                                {{ $profile->country ?? '--' }}, {{ $profile->city ?? '--' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-5 mb-6 border rounded-2xl dark:border-neutral-700 lg:p-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <h4 class="text-lg font-semibold dark:text-white/90 lg:mb-6">
                        Personal Information
                    </h4>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-7 2xl:gap-x-32">
                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                First Name
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ explode(' ', $profile->name)[0] }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Last Name
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ explode(' ', $profile->name)[count(explode(' ', $profile->name)) - 1] }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Email address
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->email }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Phone
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->phone ?? '--' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Passport ID
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->passport_id ?? '--' }}
                            </p>
                        </div>
                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Driver's License
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->driver_license ?? '--' }}
                            </p>
                        </div>
                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Card ID
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->card_id ?? '--' }}
                            </p>
                        </div>
                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                CPF
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->cpf ?? '--' }}
                            </p>
                        </div>
                    </div>
                </div>

                <button wire:click="openModal('profile')"
                    class="clean flex w-full items-center justify-center gap-2 rounded-full border px-4 py-3 text-sm font-medium dark:border-gray-700 dark:bg-neutral-300 dark:text-neutral-900 cursor-pointer dark:hover:bg-green-600 dark:hover:text-gray-200 lg:inline-flex lg:w-auto">
                    <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z"
                            fill=""></path>
                    </svg>
                    Edit
                </button>
            </div>
        </div>

        <div class="p-5 border rounded-2xl dark:border-neutral-700 lg:p-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <h4 class="text-lg font-semibold dark:text-white/90 lg:mb-6">
                        Address
                    </h4>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Country
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->country ?? '--' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                City/State
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->city ?? '--' }}, {{ $profile->state ?? '--' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Postal Code
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->postal_code ?? '--' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs leading-normal dark:text-gray-400">
                                Address
                            </p>
                            <p class="text-sm font-medium dark:text-white/90">
                                {{ $profile->address ?? '--' }}
                            </p>
                        </div>
                    </div>
                </div>

                <button wire:click="openModal('address')"
                    class="clean flex w-full items-center justify-center gap-2 rounded-full border px-4 py-3 text-sm font-medium dark:border-gray-700 dark:bg-neutral-300 dark:text-neutral-900 cursor-pointer dark:hover:bg-green-600 dark:hover:text-gray-200 lg:inline-flex lg:w-auto">
                    <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z"
                            fill="">
                        </path>
                    </svg>
                    Edit
                </button>
            </div>
        </div>
    </div>
    <!-- Profile Info Modal -->
    <div @class([
        'fixed inset-0 z-10 flex items-center justify-center bg-black/70',
        'hidden' => $modal === false,
    ])>

        <form wire:submit.prevent='editProfile'
            class="p-5 bg-neutral-800 border min-w-[350px] shadow-xl border-neutral-500 rounded-2xl">
            @if ($profileModal === true)
                <h2 class="text-center font-bold text-3xl">Edit Profile</h2>

                <div class="grid gap-4 mt-5 mb-4">
                    <label class="text-sm text-neutral-500">Name</label>
                    <input
                        class="hover:bg-neutral-800 hover:placeholder:text-neutral-300 hover:border-neutral-300 transition"
                        type="text" {{ $disable == false ? 'disabled' : '' }} placeholder="Name"
                        wire:model='name' />
                    <label class="text-sm text-neutral-500">Phone</label>
                    <input
                        class="hover:bg-neutral-800 hover:placeholder:text-neutral-300 hover:border-neutral-300 transition"
                        type="text" {{ $disable == false ? 'disabled' : '' }} placeholder="Phone"
                        wire:model='phone' />
                </div>

                <div class="flex gap-2 items-center justify-start pl-1 mb-5">
                    <input type="checkbox" wire:model.live="disable" id="disable-profile" name="disable-profile"
                        value="{{ $disable }}" />
                    <label for="disable-profile" class="text-sm text-neutral-500">Disable fields</label>
                </div>

                <div class="grid grid-cols-2 gap-3 border-t border-t-neutral-700 pt-5">
                    <input class="py-2 text-[14px]" type="submit" value="Confirm">
                    <input class="py-2 text-[14px] hover:bg-white hover:text-black transition cursor-pointer"
                        type="button" wire:click='closeModal' value="Cancel">
                </div>
            @endif

            @if ($addressModal === true)
                <h2 class="text-center font-bold text-2xl">Edit Address</h2>

                <div class="grid gap-4 my-5">
                    <label class="text-sm text-neutral-500">Country</label>
                    <input
                        class="hover:bg-neutral-800 hover:placeholder:text-neutral-300 hover:border-neutral-300 transition"
                        type="text" placeholder="Country" {{ $disable == false ? 'disabled' : '' }}
                        wire:model='country' />
                    <label class="text-sm text-neutral-500">State</label>
                    <input
                        class="hover:bg-neutral-800 hover:placeholder:text-neutral-300 hover:border-neutral-300 transition"
                        type="text" placeholder="State" {{ $disable == false ? 'disabled' : '' }}
                        wire:model='state' />
                    <label class="text-sm text-neutral-500">City</label>
                    <input
                        class="hover:bg-neutral-800 hover:placeholder:text-neutral-300 hover:border-neutral-300 transition"
                        type="text" placeholder="City" {{ $disable == false ? 'disabled' : '' }}
                        wire:model='city' />
                    <label class="text-sm text-neutral-500">Address</label>
                    <input
                        class="hover:bg-neutral-800 hover:placeholder:text-neutral-300 hover:border-neutral-300 transition"
                        type="text" placeholder="Address" {{ $disable == false ? 'disabled' : '' }}
                        wire:model='address' />
                    <label class="text-sm text-neutral-500">Postal Code</label>
                    <input
                        class="hover:bg-neutral-800 hover:placeholder:text-neutral-300 hover:border-neutral-300 transition"
                        type="text" placeholder="Postal Code" {{ $disable == false ? 'disabled' : '' }}
                        wire:model='postalCode' />
                </div>

                <div class="flex gap-2 items-center justify-start pl-1 mb-5">
                    <input type="checkbox" wire:model.live="disable" id="disable-profile" name="disable-profile"
                        value="{{ $disable }}" />
                    <label for="disable-profile" class="text-sm text-neutral-500">Disable fields</label>
                </div>

                <div class="grid grid-cols-2 gap-3 border-t border-t-neutral-700 pt-5">
                    <input class="py-2 text-[14px]" type="submit" value="Confirm">
                    <input class="py-2 text-[14px] hover:bg-white hover:text-black transition cursor-pointer"
                        type="button" wire:click='closeModal()' value="Cancel">
                </div>
            @endif
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" wire:target='editProfile'
                wire:loading.class.remove="hidden" fill="currentColor"
                class="bi bi-arrow-clockwise animate-spin mx-auto mt-5 hidden" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                <path
                    d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
            </svg>
            @if (session('message'))
                <p class="text-center mt-5 text-green-600">{{ session('message') }}</p>
            @endif
        </form>
    </div>
</section>
