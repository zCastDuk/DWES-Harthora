<x-layouts.app title="{{$property->id}} - Harthora">
    {{-- Foto de la casa--}}


    {{-- Titulo y precop--}}


    {{-- Otras caracteristicas relevantes --}}


    {{--Forrmulario para contactar una visita--}}
    <form method="POST" action="">
        @csrf
        <fieldset>
            <x-forms.label name="date" label="Selecciona la fecha" />
            <x-forms.input name="date" type="date" :min="now()->addDay()->toDateString()" required />
        </fieldset>
        <fieldset>
            <x-forms.label name="time_slot" label="Selecciona la fecha" />
            <x-forms.select name="time_slot" :options="\App\Models\Visit::TIME_SLOTS" required />
        </fieldset>

        <button type="submit">Concertar cita</button>
    </form>
</x-layouts.app>
