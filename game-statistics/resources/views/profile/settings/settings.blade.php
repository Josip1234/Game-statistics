<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User settings') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile setting information.") }}
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                       @if(session("status"))
                     <div class="mb-4 rounder-md bg-green-50 p-4 text-sm text-green-700">
                            {{ session('status') }}
                     </div>
                     @endif

                    <form method="post" action="{{ route('profile.settings.updateFolders',$set) }}"  class="mt-6 space-y-6">
                        @csrf
                        @method('put')
                        <div>

                            <x-input-label for="default_picture_upload_folder" :value="__('Default picture upload folder')" />
                            <x-text-input id="default_picture_upload_folder" name="default_picture_upload_folder"
                                type="text" :value="(old('default_picture_upload_folder',$set->default_picture_upload_folder)=='')?'null':old('default_picture_upload_folder',$set->default_picture_upload_folder)" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('default_picture_upload_folder')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="new_picture_upload_folder" :value="__('New picture upload folder')" />
                            <x-text-input id="new_picture_upload_folder" name="new_picture_upload_folder" type="text"
                                :value="(old('new_picture_upload_folder',$set->new_picture_upload_folder)=='')?'null':old('new_picture_upload_folder',$set->new_picture_upload_folder)" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('new_picture_upload_folder')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="default_file_upload_folder" :value="__('Default file upload folder')" />
                            <x-text-input id="default_file_upload_folder" name="default_file_upload_folder"
                                type="text" :value="(old('default_file_upload_folder',$set->default_file_upload_folder)=='')?'null':old('default_file_upload_folder',$set->default_file_upload_folder)" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('default_file_upload_folder')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="new_file_upload_folder" :value="__('New file upload folder')" />
                            <x-text-input id="new_file_upload_folder" name="new_file_upload_folder" type="text"
                                :value="(old('new_file_upload_folder',$set->new_file_upload_folder)=='')?'null':old('new_file_upload_folder',$set->new_file_upload_folder)" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('new_file_upload_folder')" class="mt-2" />
                        </div>

                        <div>

                            <h3 class="mb-4 font-semibold text-heading">{{ __('Confirm picture folder update') }}</h3>
                            <ul class="w-54 md:w-40 lg:w-72 select-none text-sm font-medium text-heading bg-neutral-primary-soft border border-default rounded-base"
                                id="checkboxValues">

                                <li class="w-full border-b border-default rounded-t-lg">
                                    <div class="flex items-center ps-3">
                                        <input id="confirm_picture_folder_update" type="checkbox" value="1"
                                            name="confirm_picture_folder_update"
                                            class="w-4 h-4 border border-default-medium rounded-xs bg-neutral-secondary-medium focus:ring-2 focus:ring-brand-soft"
                                            @checked($set->confirm_picture_folder_update)>
                                        <label for="confirm_picture_folder_update"
                                            class="w-full py-3 ms-2 text-sm font-medium text-heading">Update</label>
                                    </div>
                                </li>

                            </ul>



                            @error('confirm_picture_folder_update')
                                <p class="mt-2">{{ $message }}</p>
                            @enderror

                        </div>



                        <div>

                            <h3 class="mb-4 font-semibold text-heading">{{ __('Confirm file upload folder update') }}
                            </h3>
                            <ul
                                class="w-54 md:w-40 lg:w-72 select-none text-sm font-medium text-heading bg-neutral-primary-soft border border-default rounded-base">

                                <li class="w-full border-b border-default rounded-t-lg">
                                    <div class="flex items-center ps-3">
                                        <input id="confirm_file_upload_folder" type="checkbox" value="1"
                                            name="confirm_file_upload_folder"
                                            class="w-4 h-4 border border-default-medium rounded-xs bg-neutral-secondary-medium focus:ring-2 focus:ring-brand-soft"
                                             @checked($set->confirm_file_upload_folder)>
                                        <label for="confirm_file_upload_folder"
                                            class="w-full py-3 ms-2 text-sm font-medium text-heading">Update</label>
                                    </div>
                                </li>

                            </ul>



                            @error('confirm_file_upload_folder')
                                <p class="mt-2">{{ $message }}</p>
                            @enderror

                        </div>

                         <x-primary-button>{{ __('Save') }}</x-primary-button>

                    </form>




                </div>





            </div>

        </div>

    </div>
</x-app-layout>
