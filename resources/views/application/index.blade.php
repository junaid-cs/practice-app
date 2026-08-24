@extends('layout1.job_layout')
@section('content')
<div class="min-h-screen bg-gray-50 p-8">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Job Applications</h1>
            <p class="text-sm text-gray-400">Track every application in one place</p>
        </div>
        <a href="{{ route('application.create') }}" class="inline-flex items-center gap-2 bg-gray-600 hover:bg-indigo-500 text-indigo text-sm font-medium rounded-lg px-4 py-2.5 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add Application
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Applications</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">5</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Interviews</p>
            <p class="text-2xl font-bold text-amber-500 mt-1">2</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Offers</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">1</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Rejected</p>
            <p class="text-2xl font-bold text-red-500 mt-1">0</p>
        </div>
    </div>

    <div class="flex items-center gap-2 mb-6">
        <button class="px-4 py-1.5 rounded-full text-sm font-medium bg-gray-900 text-white">All</button>
        <button class="px-4 py-1.5 rounded-full text-sm font-medium bg-gray-100 text-gray-600 hover:bg-gray-200">Applied</button>
        <button class="px-4 py-1.5 rounded-full text-sm font-medium bg-gray-100 text-gray-600 hover:bg-gray-200">Interview</button>
        <button class="px-4 py-1.5 rounded-full text-sm font-medium bg-gray-100 text-gray-600 hover:bg-gray-200">Offer</button>
        <button class="px-4 py-1.5 rounded-full text-sm font-medium bg-gray-100 text-gray-600 hover:bg-gray-200">Rejected</button>
    </div>

    @php
        $statusStyles = [
            'interview' => 'bg-amber-100 text-amber-700',
            'applied' => 'bg-indigo-100 text-indigo-700',
            'offer' => 'bg-emerald-100 text-emerald-700',
            'rejected' => 'bg-red-100 text-red-700',
        ];

       
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @foreach ($applications as $application)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900">{{ $application['company'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $application['role'] }}</p>
                    </div>
                    <span class="text-xs  font-medium px-3 py-1 rounded-full {{ $statusStyles[$application['status']] }}">
                        {{ $application['status'] }}
                    </span>
                </div>
                <div class="flex items-center gap-1.5 text-xs text-gray-400 mt-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    {{ $application['applied_at'] }}
                </div>
                <div class="flex items-center gap-4 mt-4">
                    <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Edit</a>
                    <a href="#" class="text-sm font-medium text-red-500 hover:text-red-600">Delete</a>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
