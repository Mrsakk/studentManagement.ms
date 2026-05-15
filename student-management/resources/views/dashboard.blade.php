<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<style>
    /* Background */
body {
    background: linear-gradient(135deg, #eef2ff, #f8fafc);
    font-family: 'Segoe UI', sans-serif;
}

/* Header Title */
.dashboard-title {
    font-size: 22px;
    font-weight: 600;
    color: #1e293b;
}

/* Container */
.dashboard-container {
    padding: 40px 20px;
    display: flex;
    justify-content: center;
}

/* Card */
.dashboard-card {
    width: 100%;
    max-width: 800px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    transition: 0.3s ease;
}

/* Hover Effect */
.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
}

/* Content */
.dashboard-content {
    padding: 30px;
    font-size: 18px;
    color: #334155;
    text-align: center;
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-card {
        margin: 0 10px;
    }

    .dashboard-content {
        font-size: 16px;
        padding: 20px;
    }
}
</style>