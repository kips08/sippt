@extends('beautymail::templates.minty')
@section('content')
@include('beautymail::templates.minty.contentStart')
<tr>
    <td class="title">
        Dear Admin,
    </td>
</tr>
<tr>
    <td width="100%" height="10"></td>
</tr>
<tr>
    <td class="paragraph">
        <p>Here are the details:</p>
        <p>Fullname: {{ $fullname }}</p>
        <p>Email: {{ $email }}</p>
        <p>HP: {{ $hp }}</p>
        <p>Subject: {{ $subject }}</p>
        <p>Message: {{ $user_message }}</p>
        <p>Thank You</p>
    </td>
</tr>
<tr>
    <td width="100%" height="25"></td>
</tr>
@include('beautymail::templates.minty.contentEnd')
@stop