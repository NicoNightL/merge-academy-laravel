@extends('auth.auth-form')

@php
    $title = 'Создать аккаунт';
    $formRoute = 'register';
    $buttonText = 'Зарегистрироваться';
    $switchText = 'Уже есть аккаунт? ';
    $switchRoute = 'login';
    $switchAction = 'Войти';
@endphp

@section('content')
@include('auth.auth-form')
@endsection