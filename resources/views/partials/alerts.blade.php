@if (session('message'))
    <link rel="stylesheet" href="{{ asset('styles/alerts.css') }}">
    <div class="alert alert-{{ session('status') }} fixed top-5 left-1/2 -translate-x-1/2 px-6 py-4 rounded-lg shadow-lg z-50 animate-fade-in-out font-mono text-base max-w-[80%] text-center" role="alert">
        {{ session('message') }}
    </div>
@endif

<style>
@keyframes fadeIn {
    from { opacity: 0; top: 0; }
    to { opacity: 1; top: 1.25rem; }
}
@keyframes fadeOut {
    from { opacity: 1; top: 1.25rem; }
    to { opacity: 0; top: 0; visibility: hidden; }
}
.animate-fade-in-out {
    animation: fadeIn 0.3s ease-in-out, fadeOut 0.5s ease-in-out 4.5s forwards;
}
</style>