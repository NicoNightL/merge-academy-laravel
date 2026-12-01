@extends('auth.auth-form')

@php
    $title = 'Добро пожаловать обратно';
    $formRoute = 'login';
    $buttonText = 'Войти';
    $switchText = 'Нет аккаунта? ';
    $switchRoute = 'register';
    $switchAction = 'Зарегистрироваться';
@endphp

@section('content')
@include('auth.auth-form')
@endsection