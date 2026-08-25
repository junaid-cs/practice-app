@extends('layout1.job_layout')
@section('content')
<div class="min-h-screen bg-gray-50 p-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-6">Add Application</h1>

    <form action="{{ route('application.update',$application) }}" method="POST" class="max-w-2xl bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
        @csrf
        @method('PUT')
       @include('application.partials._form')
        <div class="flex items-center gap-4">
            <button type="submit" class="bg-gray-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-lg px-3 py-2.5 transition-colors">
                Update Application
            </button>
            <a href="{{ route('application.index') }}" class="text-sm font-medium text-gray-400 hover:text-gray-600">Cancel</a>
        </div>
    </form>

</div>
@endsection
