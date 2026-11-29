<x-layouts.app>
    <!-- Hero con el nombre -->
    <x-ui.hero-profile :name="$user->name . ' ' . $user->last_name"
                       :subtitle="$user->type() === 'client'? 'Client' : 'Equipo Harthora'">
        <x-forms.button :href="route('profile.edit')" class='mt-6'> Editar Perfil </x-forms.button>
    </x-ui.hero-profile>

    <!-- Caja con datos de perfil -->
    <div class="mx-auto max-w-6xl space-y-6 px-6 py12">
        <x-ui.list title="Datos personales">
            <x-ui.row label="Nombre" :value="$user->name" />
            <x-ui.row label="Apellidos" :value="$user->last_name" />
            <x-ui.row label="Correo electrónico" :value="$user->email" />
            <x-ui.row label="Telefono" :value="$user->phone" />
        </x-ui.list>

        @if($user->type === 'client')
            <x-ui.list title="Datos Fiscales">
                <x-ui.row label="NIF" :value="$user->client?->nif" />
                <x-ui.row label="Dirección" :value="$user->client?->tax_address" />
                <x-ui.row label="Plan mensual" :value="$user->client?->is_premium ? 'Premium' : 'Estandar'" />
            </x-ui.list>
        @endif

    </div>

    <!-- Cards o bloques de contenido para perfil (pdf descargables o informes) -->


</x-layouts.app>
