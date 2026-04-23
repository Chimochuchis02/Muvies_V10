<x-app-layout>
    <x-slot name="header">
        {{ __('Gestión de Seguridad y Perfil') }}
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                
                <!-- Sección: Información Personal -->
                <div class="row align-items-start">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <div class="pe-xl-5">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-indigo-600 bg-opacity-10 p-2 rounded-3 text-indigo-400">
                                    <i class="bi bi-person-badge fs-4"></i>
                                </div>
                                <h3 class="h5 fw-black text-white uppercase tracking-tighter m-0">Información del Perfil</h3>
                            </div>
                            <p class="text-secondary small lh-sm">Actualiza los datos básicos de tu cuenta, como tu nombre público y la dirección de correo electrónico donde recibes notificaciones.</p>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card bg-zinc-900 border border-white border-opacity-10 rounded-4 shadow-sm">
                            <div class="card-body p-4 p-md-5">
                                @include('profile.partials.update-profile-information-form')
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="border-white border-opacity-10 my-5">

                <!-- Sección: Seguridad -->
                <div class="row align-items-start">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <div class="pe-xl-5">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-indigo-600 bg-opacity-10 p-2 rounded-3 text-indigo-400">
                                    <i class="bi bi-shield-lock fs-4"></i>
                                </div>
                                <h3 class="h5 fw-black text-white uppercase tracking-tighter m-0">Actualizar Contraseña</h3>
                            </div>
                            <p class="text-secondary small lh-sm">Garantiza la seguridad de tu acceso utilizando una clave robusta y manteniéndola actualizada periódicamente.</p>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card bg-zinc-900 border border-white border-opacity-10 rounded-4 shadow-sm">
                            <div class="card-body p-4 p-md-5">
                                @include('profile.partials.update-password-form')
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="border-white border-opacity-10 my-5">

                <!-- Sección: Peligro -->
                <div class="row align-items-start pb-5">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <div class="pe-xl-5">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-danger bg-opacity-10 p-2 rounded-3 text-danger">
                                    <i class="bi bi-exclamation-triangle fs-4"></i>
                                </div>
                                <h3 class="h5 fw-black text-danger uppercase tracking-tighter m-0">Eliminar Cuenta</h3>
                            </div>
                            <p class="text-secondary small lh-sm">Ten en cuenta que esta acción es irreversible. Todos tus datos y preferencias se borrarán de forma permanente del sistema.</p>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card bg-zinc-900 border border-danger border-opacity-20 rounded-4 shadow-sm" style="border-style: dashed !important;">
                            <div class="card-body p-4 p-md-5">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>