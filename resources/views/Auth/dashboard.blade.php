@extends('layout1.job_layout')
@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center p-8">

    <div class="w-full max-w-md text-center bg-white rounded-2xl border border-gray-100 shadow-sm p-10">
        <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-gray-400 mt-1">You're signed in to your dashboard.</p>

        
            <a href="{{ route('logout') }}" class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg px-4 py-2.5 transition-colors">
                Logout
            </a>
        
    </div>

</div>
@endsection
