@extends('widget-layout')

@section('content')
    <x-header-item headTitle="Antecedentes del vecino"> </x-header-item>

    <div class="bg-white rounded-b-xl divide-y divide-sky-200">
        <x-accordion-item label="Turnos médicos" value="Lautaro Pereira">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-nurse">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 5c2.941 0 6.685 1.537 9 3l-2 11h-14l-2 -11c2.394 -1.513 6.168 -3.005 9 -3" />
                <path d="M10 12h4" />
                <path d="M12 10v4" />
            </svg>
            <x-slot name="content">
                📅 Próximo turno: 25/09/2025 <br>
                🏥 Hospital Municipal
            </x-slot>
        </x-accordion-item>

        <x-accordion-item label="Turnos de licencias de conducir" value="Lautaro Pereira">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-car">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                <path d="M5 17h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5" />
            </svg>
            <x-slot name="content">
                🚗 Renovación: 10/10/2025 <br>
                📍 Dirección de Tránsito
            </x-slot>
        </x-accordion-item>

        <x-accordion-item label="Reclamos" value="Lautaro Pereira">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-exclamation-circle">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                <path d="M12 9v4" />
                <path d="M12 16v.01" />
            </svg>
            <x-slot name="content">
                ⚠️ Reclamo #12345 en curso. <br>
                Estado: Pendiente de resolución.
            </x-slot>
        </x-accordion-item>
    </div>
@endsection
