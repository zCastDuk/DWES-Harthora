<x-layouts.app title="Editar perfil - Harthora">
    <!-- Hero de la sección -->
    <x-ui.hero-profile :name="$user->name . ' ' . $user->last_name"
                       :subtitle="$user->type === 'client'? 'Client' : 'Equipo Harthora'"
                       information="Modo edición">
    </x-ui.hero-profile>

    <!--Formulario para editar datos -->
    <form class="mt-10 space-y-6" method="POST" action= {{route ('profile.update')}}>
        @csrf
        @method('PATCH')
        <fieldset class="grid gap-6 md:grid-cols-2">
            <!-- Editar Nombre, apellidos o número de telefono -->
            <legend>Datos personales</legend>
            <div>
                <x-forms.label name="name" label="Nombre"/>
                <x-forms.input name="name" type="text" :value="$user->name" required />
            </div>
            <div>
                <x-forms.label name="last_name" label="Apellidos"/>
                <x-forms.input name="last_name" type="text" :value="$user->last_name" required />
            </div>
            <div>
                <x-forms.label name="phone" label="número de telefono"/>
                <x-forms.input name="phone" type="text" :value="$user->phone" />
            </div>
        </fieldset>

        @if($user->type === 'client')
            <fieldset legend="Datos fiscales"  class="grid gap-6 md:grid-cols-2">
                <legend>Datos fiscales</legend>
                <div>
                    <x-forms.label name="nif" label="NIF"/>
                    <x-forms.input name="nif" type="text" :value="$user->client->nif" required />
                </div>
                <div>
                    <x-forms.label name="tax_address" label="Dirección fiscal"/>
                    <x-forms.input name="tax_address" type="text" :value="$user->client->tax_address" required />
                </div>
            </fieldset>
        @endif
        <button type="submit" class="rounded-full bg-oro">Actualizar perfil</button>
    </form>


</x-layouts.app>
