<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"  />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>


               <div>
            <label for="dbirth">Date of birth</label>
            <input type="date" name="dbirth" id="dbirth" class="mt-1 block w-full" value="{{ old('dbirth') }}">
           <x-input-error :messages="$errors->get('dbirth')" class="mt-2" />

        </div>
        <div>
            <label for="nickname">Nickname</label>
            <input type="text" name="nickname" id="nickname" class="mt-1 block w-full" value="{{ old('nickname') }}">
                <x-input-error :messages="$errors->get('nickname')" class="mt-2" />

        </div>
        <div>

            <label for="profilePicture">Profile picture</label>
            <input type="file" name="profilePicture" value="{{ old('profilePicture') }}" class="mt-1 block w-full" id="profilePicture">
              <x-input-error :messages="$errors->get('profilePicture')" class="mt-2" />
        </div>


        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            value="{{ old('password') }}"
                         />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation"  value="{{ old('password_confirmation') }}" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
