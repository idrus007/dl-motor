@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="flex h-screen items-center justify-center bg-gray-100">
    <div class="flex flex-row w-full max-w-4xl bg-white rounded-2xl shadow border border-gray-100 overflow-hidden">    
        <div class="w-full md:w-1/2 p-8 flex flex-col gap-4">                  
          <div>
            <h2 class="text-3xl font-bold text-gray-800">Masuk ke Akun Anda</h2>
            <p class="text-sm text-gray-500 mt-1">Masuk menggunakan email dan kata sandi Anda</p>
          </div>
        
          @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded">
              {{ session('success') }}
            </div>
          @endif
    
          @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded text-left text-sm">
              <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif  
        
          <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf        
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
              <div class="relative mt-1">           
                <input
                  type="email"
                  name="email"
                  id="email"
                  placeholder="john@rhcp.com"
                  class="w-full border border-gray-300 text-sm px-4 py-2 rounded-lg focus:outline-none focus:ring focus:ring-[#49BBBD]"
                  required
                />
              </div>
            </div>
            
            <div>
              <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
              <div class="relative mt-1">           
                <input
                  type="password"
                  name="password"
                  id="password"
                  placeholder="••••••••"
                  class="w-full border border-gray-300 text-sm px-4 py-2 rounded-lg focus:outline-none focus:ring focus:ring-[#49BBBD]"
                  required
                />
                <span
                  class="absolute inset-y-0 right-3 flex items-center cursor-pointer text-gray-500"
                  onclick="togglePassword()"
                >
                  <i data-feather="eye" id="eye-icon" class="w-4 h-4"></i>
                </span>
              </div>
            </div>
            
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <input type="checkbox" id="remember-me" name="remember" class="h-4 w-4 text-blue-600 border-gray-300 rounded" />
                <label for="remember-me" class="ml-2 block text-sm text-gray-900">Ingat saya</label>
              </div>
              <a href="#" class="text-xs font-medium text-gray-800 hover:text-black">Lupa Kata Sandi?</a>
            </div>
            
            <button type="submit" class="bg-[#49BBBD] text-white w-full py-2.5 rounded-lg text-sm font-semibold hover:bg-[#3ca9aa] flex items-center justify-center cursor-pointer transition-colors duration-200">
                Masuk
            </button>
          </form>
            
          <div>
            <p class="text-xs text-gray-500">
                Belum punya akun?
              <a  class="font-medium text-black hover:underline ml-1">Daftar</a>
            </p>
          </div>
            
          <div class="flex items-center">
            <div class="flex-grow border-t border-gray-300"></div>
            <span class="px-3 text-gray-500 text-xs">OR</span>
            <div class="flex-grow border-t border-gray-300"></div>
          </div>
            
          <button type="button" class="flex w-full items-center justify-center border border-gray-300 text-sm font-medium rounded-lg py-2 hover:bg-gray-100 cursor-pointer">
            <img src="{{ asset('images/google-logo.png') }}" alt="Google Logo" class="h-6 w-6 mr-2" />
            Masuk dengan Google
          </button>
    
        </div>
    
        <div class="hidden md:block md:w-1/2 bg-gray-100">
          <img src="{{ asset('placeholder.svg') }}" alt="Login Illustration" class="object-cover w-full h-full" />
        </div>
      </div>
</div>
@endsection

<script src="https://unpkg.com/feather-icons"></script>
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById("password");
      const eyeIcon = document.getElementById("eye-icon");
  
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.setAttribute("data-feather", "eye-off");
      } else {
        passwordInput.type = "password";
        eyeIcon.setAttribute("data-feather", "eye");
      }
  
      feather.replace();
    }
  
    document.addEventListener("DOMContentLoaded", () => {
      feather.replace();
    });
  </script>