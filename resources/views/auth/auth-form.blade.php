@extends('layouts.auth')

@section('title', $title ?? 'Authentication')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="mx-auto h-12 w-auto text-indigo-600">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Merge Academy
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                {{$title ?? 'Sign in to your account'}}
            </p>
        </div>
        
        <form class="mt-8 space-y-6" method="POST" action="{{ route($formRoute) }}">
            @csrf
            
            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4">
                    <div class="flex">
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Ошибки валидации</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{$error}}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="space-y-4">
                @include('partials.auth-fields')
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{$buttonText ?? 'Sign in'}}
                </button>
            </div>
        </form>

        <div class="text-center">
            <p class="text-sm text-gray-600">
                {{$switchText}}
                <a href="{{ route($switchRoute) }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                    {{$switchAction}}
                </a>
            </p>
        </div>
    </div>
</div>
@endsection