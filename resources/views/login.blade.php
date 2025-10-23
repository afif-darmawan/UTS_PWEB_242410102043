@extends('layouts.app')

@section('title', 'Login - Spud House')

@section('page_title', 'Halaman Login Kasir')

@section('content')
<div class="flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-lg shadow-xl p-6 md:p-8 border border-gray-200">
        <h2 class="text-2xl font-bold text-center text-[#DF3128] mb-6">
            Masuk ke Sistem
        </h2>

        <form action="{{ route('login.handle') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">
                    Username Kasir
                </label>
                <div class="mt-1">
                    <input id="username" name="username" type="text" required
                           class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#DF3128] focus:border-[#DF3128] sm:text-sm bg-white text-gray-900"
                           placeholder="cth: Afif Darmawan">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Password
                </label>
                <div class="mt-1 relative">
                    <input id="password" name="password" type="password" required
                           class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#DF3128] focus:border-[#DF3128] sm:text-sm bg-white text-gray-900 pr-10"
                           placeholder="*********">
                    
                    {{-- Tombol Ikon Mata --}}
                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                      {{-- Ikon Mata Default --}}
                      <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                      </svg>
                      {{-- Ikon Mata Coret --}}
                      <svg id="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.243 4.243L6.228 6.228" />
                      </svg>
                    </button>
                </div>
            </div>

            <div>
                <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#DF3128] hover:bg-[#c02a22] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#DF3128] transition duration-150">
                    Login
                </button>
            </div>
        </form>
        
    </div>
</div>

{{-- JavaScript untuk password --}}
<script>
  document.addEventListener('DOMContentLoaded', function () {
    
    const toggleButton = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const iconEye = document.getElementById('icon-eye');
    const iconEyeSlash = document.getElementById('icon-eye-slash');

    if (toggleButton && passwordInput && iconEye && iconEyeSlash) {
      
      toggleButton.addEventListener('click', function () {

        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        iconEye.classList.toggle('hidden');
        iconEyeSlash.classList.toggle('hidden');
      });
    }
  });
</script>
@endsection


