@extends('layout1.job_layout')
@section('content')
@include('application.partials._popup')
<div class="min-h-screen bg-gray-50 p-8">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Job Applications</h1>
            <p class="text-sm text-gray-400">Track every application in one place</p>
        </div>
        <a href="{{ route('application.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-indigo text-sm font-medium rounded-lg px-4 py-2.5 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add Application
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Applications</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stat['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Interviews</p>
            <p class="text-2xl font-bold text-amber-500 mt-1">{{ $stat['interview'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Offers</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stat['offer'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Rejected</p>
            <p class="text-2xl font-bold text-red-500 mt-1">{{ $stat['rejected'] }}</p>
        </div>
    </div>

    <div class="flex items-center gap-2 mb-6">
        <a href="{{route('application.index')}}" class="px-4 py-1.5 rounded-full text-sm font-medium {{!$status ? 'bg-gray-900 text-white ' : 'bg-gray-100 text-gray-600'}} ">All</a>

        @foreach (['applied' => 'Applied','interview'=>'Interview','offer'=>'Offer','rejected'=>'Rejected' ]  as $key => $item)
                <a href="{{route('application.index',['status'=>$key])}}" class="px-4 py-1.5 rounded-full text-sm font-medium {{$status == $key ? 'bg-gray-900 text-white ' : 'bg-gray-100 text-gray-600' }}  hover:bg-gray-200">{{$item}}</a>
 
        @endforeach

    </div>

    @php
        $statusStyles = [
            'interview' => 'bg-amber-100 text-amber-700',
            'applied' => 'bg-indigo-100 text-indigo-700',
            'offer' => 'bg-emerald-100 text-emerald-700',
            'rejected' => 'bg-red-100 text-red-700',
        ];

       
    @endphp

@if($applications->isNotEmpty())
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @foreach ($applications as $application)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900">{{ $application['company_name'] }}</h3>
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
                    <a href="{{route('application.edit',$application)}}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Edit</a>
                    <form action="{{route('application.destroy',$application)}}" method="post">
                            @csrf
                            @method('delete')
                        <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-600">Delete</button>
                        
                    </form>
                </div>
            </div>
        @endforeach
    </div>
   
    @else
 <div class="col-span-full flex flex-col items-center justify-center text-center bg-white rounded-2xl border border-dashed border-gray-200 py-16 px-6">
                <div class="flex items-center justify-center w-14 h-14 rounded-full bg-gray-50">
                    <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 13.5h6m-6-3h6m-9 9h12a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 18 4.5H6a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 6 19.5Z" />
                    </svg>
                </div>
                <p class="mt-4 text-base font-semibold text-gray-900">No applications found</p>
                <p class="mt-1 text-sm text-gray-400 max-w-xs">There is no data to show for this filter yet. Try a different status or add a new application.</p>
                <a href="{{ route('application.create') }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add Application
                </a>
            </div>
@endif
</div>
@endsection
