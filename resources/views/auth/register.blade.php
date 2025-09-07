<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-900">
        <div class="w-full max-w-md bg-gray-800 rounded-2xl shadow-lg p-8">

            
            <h2 class="text-3xl font-bold text-white text-center mb-6">Create Your Account</h2>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <x-input-label for="name" :value="__('Full Name')" class="text-gray-200"/>
                    <x-text-input id="name" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                        type="text" name="name" :value="old('name')" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Email')" class="text-gray-200"/>
                    <x-text-input id="email" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                        type="email" name="email" :value="old('email')" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                </div>

                <!-- Username -->
                <div class="mb-4">
                    <x-input-label for="username" :value="__('Username')" class="text-gray-200"/>
                    <x-text-input id="username" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                        type="text" name="username" :value="old('username')" />
                    <x-input-error :messages="$errors->get('username')" class="mt-2 text-red-400" />
                </div>

                <!-- Avatar -->
                <div class="mb-4">
                    <x-input-label for="avatar" :value="__('Avatar')" class="text-gray-200"/>
                    <input id="avatar" type="file" name="avatar" class="block w-full text-gray-200 bg-gray-700 border border-gray-600 rounded-md focus:ring-indigo-500 focus:border-indigo-500" accept="image/*">
                    <x-input-error :messages="$errors->get('avatar')" class="mt-2 text-red-400" />
                </div>

                <!-- Phone -->
                <div class="mb-4">
                    <x-input-label for="phone" :value="__('Phone')" class="text-gray-200"/>
                    <x-text-input id="phone" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                        type="text" name="phone" :value="old('phone')" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2 text-red-400" />
                </div>

                <!-- Address -->
                <div class="mb-4">
                    <x-input-label for="address" :value="__('Address')" class="text-gray-200"/>
                    <x-text-input id="address" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                        type="text" name="address" :value="old('address')" required />
                    <x-input-error :messages="$errors->get('address')" class="mt-2 text-red-400" />
                </div>

                <!-- Blood Group -->
                <div class="mb-4">
                    <x-input-label for="blood_group" :value="__('Blood Group')" class="text-gray-200"/>
                    <select id="blood_group" name="blood_group" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                    <x-input-error :messages="$errors->get('blood_group')" class="mt-2 text-red-400" />
                </div>

                <!-- Location -->
                <div class="mb-4">
                    <x-input-label for="location" :value="__('Location')" class="text-gray-200"/>
                    <x-text-input id="location" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                        type="text" name="location" :value="old('location')" />
                    <x-input-error :messages="$errors->get('location')" class="mt-2 text-red-400" />
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Password')" class="text-gray-200"/>
                    <x-text-input id="password" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                        type="password" name="password" required autocomplete="new-password" p/>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-200"/>
                    <x-text-input id="password_confirmation" class="block mt-1 w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-md focus:ring-indigo-500 focus:border-indigo-500" 
                        type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
                </div>

                <!-- Already Registered & Register Button -->
                <div class="flex flex-col sm:flex-row items-center justify-between mt-6 gap-4">
                    <a href="{{ route('login') }}" class="text-sm text-indigo-400 hover:text-indigo-600">
                        {{ __('Already registered?') }}
                    </a>

                    <x-primary-button class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>

            </form>
        </div>
    </div>
</x-guest-layout>
