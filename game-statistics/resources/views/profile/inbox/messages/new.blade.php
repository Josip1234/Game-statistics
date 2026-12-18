<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New message') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="post" action="{{ route('profile.inbox.storeEmail') }}" class="mt-6 space-y-6">
                        @csrf
                        <div>
                            <x-input-label for="subject" :value="__('Subject')" />
                            <x-text-input id="subject" name="subject" type="text" :value="old('subject')"
                                class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="message" :value="__('Insert reply message')" />
                            <textarea name="message" id="message" cols="30" rows="10" class="mt-1 block w-full">
                                {{old('message')}}
                            </textarea>
                            <x-input-error :messages="$errors->get('message')" class="mt-2" />
                        </div>

                         <div class="mb-4">
                             <x-input-label for="receiver" :value="__('Select new receiver email')" />
                             <select name="receiver" id="receiver" class="mt-1 block w-full">
                                @foreach($rec as $rc)
                                        <option value="{{ $rc->id }}" @selected(old('receiver',$rc->id)==$rc->id)>{{ $rc->email }} {{ __('-') }} {{ $rc->name }}
                                            {{ __('-') }} @if($rc->userType==1)
                                                {{ __('Administrator') }}
                                            @else
                                                {{ __('Običan korisnik') }}
                                            @endif
                                        </option>
                                @endforeach

                             </select>
                             <x-input-error :messages="$errors->get('receiver')" class="mt-2"/>
                        </div>



                        <input type="hidden" name="sender" value="{{ auth()->user()->id }}">
                        <input type="hidden" name="message_sent" value= "{{ \Carbon\Carbon::parse(now())->format('Y-m-d H:i:s') }}">
                    {{-- <input type="hidden" name="message_received" value="{{ \Carbon\Carbon::parse(now())->format('Y-m-d H:i:s') }}">
                     we do not need message received it will be updated when user reads actuall message first time  --}}


                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>

                        </div>
                    </form>
                </div>





            </div>

        </div>

    </div>









</x-app-layout>
