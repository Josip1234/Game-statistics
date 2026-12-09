<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Message reply') }}
            <br>
            {{ __('Subject:') }}
            <br>
            {{ $inb->subject }}
            <br>
            {{ __('Reply to:') }}
             <br>
             {{ $inb->senders->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="post" action="{{ route('profile.inbox.send',$inb) }}" class="mt-6 space-y-6">
                        @csrf
                        <div>
                            <x-input-label for="subject" :value="__('Subject')" />
                            <x-text-input id="subject" name="subject" type="text" :value="old('subject',$inb->subject)"
                                class="mt-1 block w-full" readonly />
                            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="message" :value="__('Insert reply message')" />
                            <textarea name="message" id="message" cols="30" rows="10" class="mt-1 block w-full">
                                {{ old('message') }}
                            </textarea>
                            <x-input-error :messages="$errors->get('message')" class="mt-2" />
                        </div>

                        <input type="hidden" name="sender" value="{{ auth()->user()->id }}">
                         <input type="hidden" name="receiver" value="{{ $inb->sender }}">

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>

                        </div>
                    </form>
                </div>





            </div>

        </div>

    </div>









</x-app-layout>
