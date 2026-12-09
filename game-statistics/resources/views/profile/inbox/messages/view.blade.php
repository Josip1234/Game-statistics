<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Message details') }}
            <br>
            {{ __('Subject:') }}
            <br>
            {{ $inb->subject }}
            <br>
            {{ __('Sender:') }}
             <br>
             {{ $inb->senders->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   <p>
                    {{ $inb->message }}
                   </p>
                   <p>
                    <a href="{{ route('profile.inbox.reply',$inb) }}">Reply</a>
                   </p>
                </div>





            </div>

        </div>

    </div>
</x-app-layout>
