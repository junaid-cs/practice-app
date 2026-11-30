@extends('layout1.practice-masterlayout')
@section('title','About') 
@push('css')
    <style>
        body{
            background: rgb(207, 205, 205);
        }
    </style>
@endpush
@section('content')

this is about page

@endsection
@push('js')
    <script>
        document.write('hello');
    </script>
@endpush