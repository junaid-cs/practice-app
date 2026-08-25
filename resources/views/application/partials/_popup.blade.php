@if (session('success'))
    <div>{{session('success')}}</div>
@else
    <div>{{session('error')}}</div>
@endif