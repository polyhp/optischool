@extends('layouts.app')

@section('title', 'Gestion des Cours & Classes')
@section('page-title', 'Gestion des Cours & Classes')

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Formulaires d'ajout -->
        <div class="col-12 col-lg-4">
            <!-- Ajouter un cours -->
            <div class="premium-card mb-4">
                <div class="premium-card-header bg-gradient bg-primary text-white">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-book-open fs-5"></i>
                        <span>Ajouter un Cours</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('lessons.store-course') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-600 text-secondary">Nom du Cours</label>
                            <input type="text" name="libellecours" class="form-control premium-input" placeholder="Ex: Mathématiques" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 premium-btn premium-btn-primary">
                            <i class="fa-solid fa-save me-2"></i> Enregistrer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Affecter un cours à une classe (Leçon) -->
            <div class="premium-card">
                <div class="premium-card-header bg-gradient bg-success text-white">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-chalkboard-user fs-5"></i>
                        <span>Affecter à une classe</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('lessons.store-lecon') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-600 text-secondary">Choisir une classe / Niveau</label>
                            <select name="id_niveau" class="form-select premium-input" required>
                                <option value="">Choisir la classe</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->IdNiveau }}">{{ $class->Code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-600 text-secondary">Choisir le Cours</label>
                            <select name="idcours" class="form-select premium-input" required>
                                <option value="">Choisir le cours</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->idcours }}">{{ $course->libellecours }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-600 text-secondary">Coefficient</label>
                            <input type="number" name="coef" step="0.1" class="form-control premium-input" placeholder="Ex: 1" value="1" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 premium-btn text-white">
                            <i class="fa-solid fa-link me-2"></i> Affecter
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste des Cours & Affectations -->
        <div class="col-12 col-lg-8">
            <!-- Liste des Cours -->
            <div class="premium-card mb-4">
                <div class="premium-card-header bg-gradient bg-primary text-white">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-list fs-5"></i>
                        <span>Catalogue des Cours</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        @forelse($courses as $course)
                            <div class="col-12 col-md-4">
                                <div class="premium-card p-3 h-100 bg-white border border-light d-flex align-items-center justify-content-between">
                                    <span class="fw-bold text-dark fs-6">{{ $course->libellecours }}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <!-- Edit trigger modal -->
                                        <button class="btn btn-link p-0 text-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $course->idcours }}">
                                            <i class="fa-solid fa-edit"></i>
                                        </button>
                                        <!-- Delete action -->
                                        <form action="{{ route('lessons.delete-course', $course->idcours) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?');">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" class="btn btn-link p-0 text-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $course->idcours }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('lessons.update-course', $course->idcours) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Modifier le cours</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Nom du cours</label>
                                                    <input type="text" name="edit_libelle" class="form-control premium-input" value="{{ $course->libellecours }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4 text-muted">
                                Aucun cours enregistré.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Affectation des Cours par Classe -->
            <div class="premium-card">
                <div class="premium-card-header bg-gradient bg-primary text-white">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-table-list fs-5"></i>
                        <span>Liste des Matières par Classe</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($classes->isEmpty())
                        <div class="text-center py-4 text-muted">
                            Aucune classe configurée pour le moment.
                        </div>
                    @else
                        <!-- Tabs list -->
                        <ul class="nav nav-pills gap-2 mb-4 border-bottom pb-3" id="class-lessons-tab" role="tablist">
                            @foreach($classes as $index => $class)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-2 {{ $index === 0 ? 'active' : '' }}" 
                                            id="tab-class-{{ $class->IdNiveau }}" 
                                            data-bs-toggle="pill" 
                                            data-bs-target="#panel-class-{{ $class->IdNiveau }}" 
                                            type="button" 
                                            role="tab" 
                                            aria-controls="panel-class-{{ $class->IdNiveau }}" 
                                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                                        <i class="fa-solid fa-school small"></i>
                                        {{ $class->Code }}
                                        @php
                                            $count = $lecons->where('id_niveau', $class->IdNiveau)->count();
                                        @endphp
                                        <span class="badge bg-secondary text-white rounded-pill ms-1" style="font-size: 10px;">{{ $count }}</span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Tab content panels -->
                        <div class="tab-content" id="class-lessons-tabContent">
                            @foreach($classes as $index => $class)
                                <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                                     id="panel-class-{{ $class->IdNiveau }}" 
                                     role="tabpanel" 
                                     aria-labelledby="tab-class-{{ $class->IdNiveau }}">
                                    
                                    @php
                                        $classLecons = $lecons->where('id_niveau', $class->IdNiveau);
                                    @endphp
                                    
                                    @if($classLecons->isEmpty())
                                        <div class="text-center py-5 text-muted bg-light rounded-4">
                                            <i class="fa-solid fa-book-open-reader fs-2 d-block mb-2 text-slate-400 opacity-50"></i>
                                            Aucune matière affectée à la classe <strong>{{ $class->Libelle ?? $class->Code }}</strong> pour le moment.
                                        </div>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table premium-table align-middle">
                                                <thead>
                                                    <tr>
                                                        <th>Cours / Matière</th>
                                                        <th class="text-end">Coefficient</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($classLecons as $lec)
                                                        <tr>
                                                            <td class="fw-bold text-secondary">
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                                        <i class="fa-solid fa-book text-primary" style="font-size: 12px;"></i>
                                                                    </div>
                                                                    <span>{{ $lec->cours->libellecours ?? 'N/A' }}</span>
                                                                </div>
                                                            </td>
                                                            <td class="text-end fw-bold text-success font-monospace" style="font-size: 15px;">{{ number_format($lec->coef, 1) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
