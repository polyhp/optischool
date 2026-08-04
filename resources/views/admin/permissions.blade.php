@extends('layouts.app')

@slot('title', 'Gestion des Habilitations')

@section('page-title', 'Habilitations des Employés')

@section('content')
<div class="row g-4">
    <!-- Sidebar: Employee Selection -->
    <div class="col-12 col-md-4">
        <div class="card premium-card border-0 shadow-sm">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="m-0 fw-bold"><i class="fa-solid fa-users me-2"></i>Liste des Employés</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($employees as $emp)
                        <a href="{{ route('admin.permissions', ['employee_id' => $emp->id]) }}" 
                           class="list-group-item list-group-item-action py-3 px-4 d-flex justify-content-between align-items-center border-bottom {{ $selectedEmployee && $selectedEmployee->id == $emp->id ? 'active bg-light text-primary fw-bold' : '' }}">
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($emp->name) }}&background=3b82f6&color=fff&rounded=true" alt="Avatar" width="40" height="40">
                                <div>
                                    <span class="d-block fw-bold">{{ $emp->name }}</span>
                                    <span class="small text-muted font-monospace d-block">{{ $emp->username ?? 'Non activé' }}</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary py-0 px-2 rounded-pill mt-1" style="font-size: 0.7rem;">
                                        {{ $emp->employe->typeEmploye->libelletypesemploye ?? 'Employé' }}
                                    </span>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right small text-secondary"></i>
                        </a>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-user-slash fs-2 mb-2 d-block"></i>
                            Aucun employé trouvé.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Main Section: Menu Permissions checklist -->
    <div class="col-12 col-md-8">
        @if($selectedEmployee)
            <form action="{{ route('admin.permissions.update') }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ $selectedEmployee->id }}">

                <div class="card premium-card border-0 shadow-sm">
                    @php
                        $isAdminEmployee = strtolower($selectedEmployee->employe->typeEmploye->libelletypesemploye ?? '') === 'admin';
                    @endphp
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <div>
                            <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-user-shield me-2 text-primary"></i>Habilitations de: <span class="text-primary">{{ $selectedEmployee->name }}</span></h5>
                            <span class="text-muted small">
                                @if($isAdminEmployee)
                                    Cet employé possède le rôle d'Administrateur et dispose de tous les accès par défaut.
                                @else
                                    Cochez les sous-menus auxquels cet employé est autorisé à accéder
                                @endif
                            </span>
                        </div>
                        @if(!$isAdminEmployee)
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="toggleAllCheckboxes(true)">Tout cocher</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="toggleAllCheckboxes(false)">Tout décocher</button>
                            </div>
                        @endif
                    </div>

                    @if($isAdminEmployee)
                        <div class="alert alert-info border-0 shadow-sm rounded-4 m-4" role="alert" style="border-left: 5px solid #0ea5e9 !important;">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fa-solid fa-circle-info text-info fs-4"></i>
                                <div>
                                    <strong class="d-block text-dark mb-1">Accès Administrateur Complet</strong>
                                    Cet utilisateur est un administrateur. Les administrateurs ont un accès illimité à l'ensemble des modules et fonctionnalités de l'établissement sans restriction d'habilitation.
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="card-body p-4">
                        <div class="row g-4">
                            @foreach($menus as $menu)
                                @php $submenus = $submenusGrouped[$menu->idmenu] ?? collect(); @endphp
                                @if($submenus->count() > 0)
                                    <div class="col-12 col-lg-6">
                                        <div class="p-3 border rounded-4 bg-light shadow-sm h-100">
                                            <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                                                <i class="fa-solid {{ \App\Http\Controllers\DashboardController::class ? 'fa-folder' : 'fa-folder' }}"></i>
                                                {{ $menu->libellemenu }}
                                            </h6>
                                            
                                            <div class="d-flex flex-column gap-2">
                                                @foreach($submenus as $sub)
                                                    @php $isChecked = in_array($sub->idsubmenu, $activePermissions); @endphp
                                                    <div class="form-check form-switch py-1">
                                                        <input class="form-check-input" type="checkbox" name="submenus[]" value="{{ $sub->idsubmenu }}" id="subCheck{{ $sub->idsubmenu }}" {{ $isChecked || $isAdminEmployee ? 'checked' : '' }} {{ $isAdminEmployee ? 'disabled' : '' }}>
                                                        <label class="form-check-label fw-semibold text-dark cursor-pointer" style="cursor: pointer;" for="subCheck{{ $sub->idsubmenu }}">
                                                            {{ $sub->submenu }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    @if(!$isAdminEmployee)
                        <div class="card-footer bg-light p-3 text-end">
                            <button type="submit" class="btn premium-btn premium-btn-primary px-5 py-3">
                                <i class="fa-solid fa-circle-check me-2"></i>Enregistrer les Habilitations
                            </button>
                        </div>
                    @endif
                </div>
            </form>
        @else
            <div class="card premium-card border-0 shadow-sm p-5 text-center">
                <i class="fa-solid fa-arrow-left fs-1 text-secondary mb-3 animate-bounce"></i>
                <h5 class="fw-bold text-dark">Sélectionnez un employé</h5>
                <p class="text-muted small">Veuillez choisir un employé dans la liste latérale pour gérer ses habilitations d'accès.</p>
            </div>
        @endif
    </div>
</div>

<script>
    function toggleAllCheckboxes(checked) {
        document.querySelectorAll('input[name="submenus[]"]').forEach(cb => {
            cb.checked = checked;
        });
    }
</script>
@endsection
