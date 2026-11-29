<x-layouts.app title="{{$property->id}} - Harthora">
    {{-- Foto de la casa--}}
    <h1>Foto de la casa</h1>

    {{-- Titulo y precop--}}

    <h2>titulo e información</h2>

    {{-- Otras caracteristicas relevantes --}}
    <p>titulo e información</p>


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

        <button type="submit">Pedir visita </button>
    </form>
</x-layouts.app>
