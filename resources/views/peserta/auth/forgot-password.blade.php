<x-layouts.default>
<h1>Forgot Password</h1>

<form action="/forgot-password" method="post">
    {{csrf_field()}}
    <input type="text" name="email" placeholder="email">
    <input type="submit" value="send">
</form>




@if($errors->any())

@foreach($errors->all() as $error)
<p>{{$error}}</p>

@endforeach

@endif</x-layouts.default>