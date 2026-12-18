<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Inbox') }}
            {{ __('User') }}
            {{ auth()->user()->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                     @include('layouts.navigation2')
                     @if(session("status"))
                     <div class="mb-4 rounder-md bg-green-50 p-4 text-sm text-green-700">
                            {{ session('status') }}
                     </div>
                     @elseif(session("error"))
                     <div class="mb-4 rounder-md bg-red-50 p-4 text-sm text-red-700">
                            {{ session('error') }}
                     </div>
                     @else
                     @endif
                      <div class="overflow-x-auto">
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="border px-3 py-2 text-left">Subject</th>

                            <th class="border px-3 py-2 text-left">Sender name</th>

                            <th class="border px-3 py-2 text-left">Sender email</th>

                            <th class="border px-3 py-2 text-left">Message received</th>

                            <th class="border px-3 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inbox as $inb)
                            <tr>
                                <td class="border px-3 py-2">
                                    {{ $inb->subject }}
                                </td>
                                <td class="border px-3 py-2">
                                    {{ $inb->senders->name }}
                                </td>
                                  <td class="border px-3 py-2">
                                    {{ $inb->senders->email }}
                                </td>
                                <td class="border px-3 py-2">
                                    @if($inb->message_received==null)
                                         {{ __("Message has not been recieved yet.") }}
                                    @else
                                          {{-- if there is no values it takes default value for some reason --}}
                                          {{ \Carbon\Carbon::parse($inb->message_received)->format('d.m.Y H:i:s') }}
                                    @endif

                                </td>
                                <td class="border px-3 py-2">
                                    <a href="{{ route('profile.inbox.showMessage',$inb) }}" class="text-blue-600">View message</a>
                                            <form method="POST"
                                                      action="{{ route('profile.inbox.deleteMessage', $inb) }}"
                                                      style="display: inline"
                                                      onsubmit="return confirm('Do you want to delete this message?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:underline">
                                                        <i class="bi bi-trash icon-delete"></i>
                                                    </button>
                                                </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-6 flex justify-center">
                        {{ $inbox->links() }}
                </div>
            </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

