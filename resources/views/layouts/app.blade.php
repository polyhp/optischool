<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'OptiSchool'){{ Auth::user() && Auth::user()->ecole ? ' - ' . Auth::user()->ecole->name : '' }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 & FontAwesome (Localised) -->
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    
    <!-- jQuery (Localised) -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

    <!-- ChoicesJS (Localised) -->
    <link rel="stylesheet" href="{{ asset('vendor/choices/choices.min.css') }}">
    <script src="{{ asset('vendor/choices/choices.min.js') }}"></script>

    <!-- Custom Premium Styles -->
    <link href="{{ asset('css/premium.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body class="{{ !empty($isViewingInactiveYear) ? 'year-readonly-mode' : '' }}">
    @php
        $currentYearLibelle = \App\Services\SchoolYearService::activeYearLibelleFromDb() ?? '2024-2025';

        if (!function_exists('mapReferToUrl')) {
            function mapReferToUrl($refer) {
                switch ($refer) {
                    case 'creerApprenant.php':
                        return url('/apprenants');
                    case 'presence.php':
                        return url('/presences');
                    case 'paie.php':
                        return url('/paiements');
                    case 'impaye.php':
                        return url('/paiements/impayes');
                    case 'statPay.php':
                        return url('/paiements');
                    case 'note.php':
                        return url('/notes');
                    case 'bulletin.php':
                        return url('/bulletins');
                    case 'settings.php':
                        return url('/settings');
                    case 'depenses.php':
                        return url('/depenses');
                    case 'employes.php':
                        return url('/employes');
                    case 'salaire.php':
                        return url('/salaires');
                    case 'definirScolarite.php':
                        return url('/settings?tab=fees');
                    case 'typeEv.php':
                        return url('/settings?tab=evals');
                    case 'lessons.php':
                        return url('/lessons');
                    case 'perso.php':
                        return url('/settings?tab=school');
                    default:
                        return $refer ? url('/' . str_replace('.php', '', $refer)) : '#';
                }
            }
        }

        if (!function_exists('isReferActive')) {
            function isReferActive($refer) {
                $mapped = mapReferToUrl($refer);
                $path = parse_url($mapped, PHP_URL_PATH);
                $query = parse_url($mapped, PHP_URL_QUERY);
                
                if ($path === '/') {
                    return Request::is('/');
                }
                
                if (!Request::is(trim($path, '/') . '*')) {
                    return false;
                }
                
                if ($query) {
                    parse_str($query, $qParams);
                    if (isset($qParams['tab'])) {
                        return Request::get('tab') === $qParams['tab'];
                    }
                } else {
                    if (Request::has('tab') && str_contains($path, 'settings')) {
                        return false;
                    }
                }
                
                return true;
            }
        }

        if (!function_exists('getMenuIcon')) {
            function getMenuIcon($libelle) {
                switch (strtoupper($libelle)) {
                    case 'APPRENANTS':
                        return 'fa-graduation-cap';
                    case 'ADMINISTRATION':
                        return 'fa-folder-open';
                    case 'STOCK':
                        return 'fa-boxes-stacked';
                    case 'DEVIS':
                        return 'fa-file-invoice-dollar';
                    case 'PARAMETRES GESTION':
                        return 'fa-sliders';
                    case 'PARAMETRES SYSTEME':
                        return 'fa-gears';
                    default:
                        return 'fa-folder';
                }
            }
        }

        if (!function_exists('getSubmenuIcon')) {
            function getSubmenuIcon($libelle) {
                switch (mb_strtolower($libelle, 'UTF-8')) {
                    case 'inscription':
                        return 'fa-id-card';
                    case 'paiement':
                        return 'fa-credit-card';
                    case 'stat paye':
                        return 'fa-chart-column';
                    case 'impayés':
                    case 'impayes':
                        return 'fa-triangle-exclamation';
                    case 'présence':
                    case 'presence':
                        return 'fa-calendar-check';
                    case 'note':
                        return 'fa-file-signature';
                    case 'bulletin':
                        return 'fa-file-invoice';
                    case 'dépense':
                    case 'depense':
                        return 'fa-wallet';
                    case 'salaire':
                        return 'fa-hand-holding-dollar';
                    case 'leçons':
                    case 'lecons':
                        return 'fa-book-open';
                    case 'employés':
                    case 'employes':
                        return 'fa-user-tie';
                    case 'materiel':
                        return 'fa-screwdriver-wrench';
                    case 'affectation':
                        return 'fa-share-nodes';
                    case 'tenir classe':
                        return 'fa-chalkboard-user';
                    case 'personaliser':
                        return 'fa-paint-roller';
                    case 'configurations':
                        return 'fa-gear';
                    case 'scolarité':
                    case 'scolarite':
                        return 'fa-sack-dollar';
                    case 'type evaluation':
                        return 'fa-paste';
                    case 'session':
                        return 'fa-clock';
                    case 'historique':
                        return 'fa-clock-rotate-left';
                    case 'habilitations':
                        return 'fa-user-shield';
                    case 'journal de logs':
                        return 'fa-list-check';
                    default:
                        return 'fa-circle-dot';
                }
            }
        }

        $dbMenus = \Illuminate\Support\Facades\DB::table('menus')->orderBy('ordreMenu')->get();
        $onboardingLocked = $onboardingLocked ?? (
            Auth::check()
            && Auth::user()->ecole
            && !Auth::user()->ecole->hasCompletedOnboarding()
        );
    @endphp

    <div class="wrapper {{ $onboardingLocked ? 'onboarding-mode' : '' }}">
        <!-- Sidebar -->
        <aside class="sidebar {{ $onboardingLocked ? 'sidebar-onboarding-locked' : '' }}" id="sidebar">
            <div class="sidebar-brand d-flex align-items-center gap-2">
                @if(Auth::user() && Auth::user()->ecole && Auth::user()->ecole->logo)
                    <img src="{{ asset('storage/' . Auth::user()->ecole->logo) }}" alt="Logo" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
                @else
                    <img src="{{ asset('images/optischool_logo.png') }}" alt="OptiSchool Logo" class="rounded-3" style="width: 35px; height: 35px; object-fit: cover; border: 1px solid rgba(255, 255, 255, 0.2);">
                @endif
                <span class="text-truncate" style="max-width: 180px; font-weight: 700; font-size: 19px; letter-spacing: 0.5px;">
                    @if(Auth::user() && Auth::user()->role === 'super-admin')
                        SUPER-ADMIN
                    @else
                        {{ (Auth::user() && Auth::user()->ecole) ? Auth::user()->ecole->name : 'OptiSchool' }}
                    @endif
                </span>
            </div>
            
            <ul class="sidebar-menu">
                @if(Auth::user() && Auth::user()->role === 'super-admin')
                    <li class="menu-item {{ Request::routeIs('super-admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('super-admin.dashboard') }}">
                            <i class="fa-solid fa-chart-line"></i>
                            <span>Tableau de Bord</span>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::routeIs('super-admin.schools*') ? 'active' : '' }}">
                        <a href="{{ route('super-admin.schools') }}">
                            <i class="fa-solid fa-school"></i>
                            <span>Établissements</span>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::routeIs('super-admin.users*') ? 'active' : '' }}">
                        <a href="{{ route('super-admin.users') }}">
                            <i class="fa-solid fa-users"></i>
                            <span>Utilisateurs</span>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::routeIs('super-admin.logs*') ? 'active' : '' }}">
                        <a href="{{ route('super-admin.logs') }}">
                            <i class="fa-solid fa-list-check"></i>
                            <span>Journal de logs</span>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::routeIs('super-admin.invitations*') ? 'active' : '' }}">
                        <a href="{{ route('super-admin.invitations') }}">
                            <i class="fa-solid fa-envelope-open-text"></i>
                            <span>Invitations</span>
                        </a>
                    </li>
                @else
                    @if($onboardingLocked)
                        <li class="menu-item onboarding-setup-item {{ Request::routeIs('onboarding.*') ? 'active' : '' }}">
                            <a href="{{ route('onboarding.index') }}">
                                <i class="fa-solid fa-list-check"></i>
                                <span>Configuration initiale</span>
                            </a>
                        </li>
                    @endif
                <li class="menu-item {{ $onboardingLocked ? 'menu-locked' : '' }} {{ !$onboardingLocked && Request::routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ $onboardingLocked ? '#' : route('dashboard') }}"
                       @if($onboardingLocked) onclick="return false;" title="Disponible après la configuration initiale" @endif>
                        @if(Auth::user() && Auth::user()->role === 'parent')
                            <i class="fa-solid fa-users-viewfinder"></i>
                            <span>Espace Parent</span>
                        @else
                            <i class="fa-solid fa-chart-line"></i>
                            <span>Tableau de Bord</span>
                        @endif
                    </a>
                </li>
                
                @if(Auth::user() && Auth::user()->role !== 'parent')
                @foreach($dbMenus as $menu)
                    @php
                        $submenusQuery = \Illuminate\Support\Facades\DB::table('submenus')
                            ->where('idmenu', $menu->idmenu)
                            ->whereNotNull('refer')
                            ->where('refer', '<>', '');

                        if (Auth::user() && Auth::user()->role !== 'admin') {
                            $submenusQuery->whereIn('idsubmenu', function($q) {
                                $q->select('idsubmenu')
                                  ->from('user_menu_permissions')
                                  ->where('user_id', Auth::id());
                            });
                        }

                        $submenus = $submenusQuery->orderBy('ordre')->get();
                        
                        if ($submenus->isEmpty()) {
                            continue;
                        }
                        
                        $isMenuExpanded = false;
                        foreach($submenus as $sub) {
                            if (isReferActive($sub->refer)) {
                                $isMenuExpanded = true;
                                break;
                            }
                        }
                    @endphp
                    
                    <li class="menu-item {{ $onboardingLocked ? 'menu-locked' : '' }}">
                        <a class="d-flex align-items-center justify-content-between {{ $isMenuExpanded && !$onboardingLocked ? '' : 'collapsed' }}" 
                           @if(!$onboardingLocked) data-bs-toggle="collapse" @endif
                           href="{{ $onboardingLocked ? '#' : '#collapseMenu' . $menu->idmenu }}" 
                           role="button" 
                           aria-expanded="{{ $isMenuExpanded && !$onboardingLocked ? 'true' : 'false' }}" 
                           aria-controls="collapseMenu{{ $menu->idmenu }}"
                           @if($onboardingLocked) onclick="return false;" title="Disponible après la configuration initiale" @endif>
                            <div class="d-flex align-items-center gap-3">
                                <i class="fa-solid {{ getMenuIcon($menu->libellemenu) }}"></i>
                                <span>{{ $menu->libellemenu }}</span>
                            </div>
                            <i class="fa-solid fa-chevron-down fs-7 ms-auto"></i>
                        </a>
                        <div class="collapse {{ $isMenuExpanded && !$onboardingLocked ? 'show' : '' }}" id="collapseMenu{{ $menu->idmenu }}">
                            <ul class="nav flex-column ps-4 mt-2 gap-1">
                                @foreach($submenus as $sub)
                                    <li class="menu-sub-item {{ !$onboardingLocked && isReferActive($sub->refer) ? 'active' : '' }}">
                                        <a href="{{ $onboardingLocked ? '#' : mapReferToUrl($sub->refer) }}" class="py-2 d-flex align-items-center gap-2"
                                           @if($onboardingLocked) onclick="return false;" @endif>
                                            <i class="fa-solid {{ getSubmenuIcon($sub->submenu) }} fs-6"></i>
                                            <span>{{ $sub->submenu }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endforeach
                @endif
                @endif
            </ul>
        </aside>

        <!-- Main Panel -->
        <div class="main-panel">
            <!-- Topbar -->
            <header class="topbar d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary d-lg-none" id="sidebarCollapse">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="topbar-title">@yield('page-title', 'Tableau de Bord')</h1>
                </div>
                
                <div class="d-flex align-items-center gap-4">
                    @if(Auth::user() && Auth::user()->role !== 'super-admin')
                    <div class="d-none d-md-flex align-items-center gap-2">
                        <i class="fa-regular fa-calendar-days text-secondary"></i>
                        @if($onboardingLocked)
                            <span class="school-year-badge py-2 px-3 text-muted" style="min-width: 180px; display: inline-block; text-align: center; background: #e2e8f0; color: #64748b; border-radius: 30px; font-weight: 700; font-size: 12px;">
                                <i class="fa-solid fa-lock me-1"></i> Menus verrouillés
                            </span>
                        @elseif(isset($allAnnees) && count($allAnnees) > 0)
                            @php
                                $yearBadgeStyle = !empty($isViewingInactiveYear)
                                    ? 'background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.25);'
                                    : 'background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);';
                            @endphp
                            <form action="{{ route('settings.switch-year') }}" method="POST" id="switch-year-form" class="m-0" data-allow-inactive-year>
                                @csrf
                                <select name="annee_id" class="form-select form-select-sm school-year-badge border-0 py-2 px-3" title="Changer l'année affichée (consultation)" style="cursor: pointer; color: white; border-radius: 30px; font-weight: 700; min-width: 200px; text-align-last: center; {{ $yearBadgeStyle }}" onchange="document.getElementById('switch-year-form').submit();">
                                    @foreach($allAnnees as $annee)
                                        @php
                                            $isSelected = isset($activeAnnee) && $activeAnnee->IdAnneeScolaire == $annee->IdAnneeScolaire;
                                            $isDbActive = isset($dbActiveAnnee) && $dbActiveAnnee->IdAnneeScolaire == $annee->IdAnneeScolaire;
                                        @endphp
                                        <option value="{{ $annee->IdAnneeScolaire }}" {{ $isSelected ? 'selected' : '' }} style="color: #333;">
                                            {{ $isDbActive ? '★ ' : '' }}{{ $annee->libelle }}{{ $isDbActive ? ' (active)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <span class="school-year-badge py-2 px-3" style="min-width: 180px; display: inline-block; text-align: center; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 30px; font-weight: 700; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);">Année: {{ $currentYearLibelle }}</span>
                        @endif
                    </div>
                    @endif
                    
                    <div class="dropdown">
                        <button class="btn btn-link p-0 dropdown-toggle text-dark d-flex align-items-center gap-2 text-decoration-none" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1e3a8a&color=fff&rounded=true" alt="Avatar" width="36" height="36" class="rounded-circle">
                            <span class="fw-semibold d-none d-md-inline">{{ Auth::user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="userMenu">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('account.index') }}"><i class="fa-solid fa-user-gear me-2 text-secondary"></i> Mon compte</a>
                            </li>
                            <li>
                                @if($onboardingLocked)
                                    <span class="dropdown-item py-2 text-muted"><i class="fa-solid fa-gear me-2"></i> Configurations <small>(après setup)</small></span>
                                @else
                                    <a class="dropdown-item py-2" href="{{ url('/settings') }}"><i class="fa-solid fa-gear me-2 text-secondary"></i> Configurations</a>
                                @endif
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item py-2 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
                   <!-- Secondary Top Bar for Mobile Year Switcher -->
            @if(Auth::user() && Auth::user()->role !== 'super-admin' && !empty($allAnnees) && count($allAnnees) > 0 && !$onboardingLocked)
                @php
                    $yearBadgeStyle = !empty($isViewingInactiveYear)
                        ? 'background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.25);'
                        : 'background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);';
                @endphp
                <div class="mobile-year-switcher d-md-none">
                    <form action="{{ route('settings.switch-year') }}" method="POST" id="switch-year-form-mobile" class="m-0 d-flex align-items-center justify-content-center gap-2" data-allow-inactive-year>
                        @csrf
                        <i class="fa-regular fa-calendar-days text-secondary"></i>
                        <span class="small fw-bold text-secondary">Année :</span>
                        <select name="annee_id" class="form-select form-select-sm school-year-badge border-0 py-1 px-3" style="cursor: pointer; color: white; border-radius: 30px; font-weight: 700; width: auto; max-width: 200px; text-align-last: center; {{ $yearBadgeStyle }}" onchange="document.getElementById('switch-year-form-mobile').submit();">
                            @foreach($allAnnees as $annee)
                                @php
                                    $isSelected = isset($activeAnnee) && $activeAnnee->IdAnneeScolaire == $annee->IdAnneeScolaire;
                                    $isDbActive = isset($dbActiveAnnee) && $dbActiveAnnee->IdAnneeScolaire == $annee->IdAnneeScolaire;
                                @endphp
                                <option value="{{ $annee->IdAnneeScolaire }}" {{ $isSelected ? 'selected' : '' }} style="color: #333;">
                                    {{ $isDbActive ? '★ ' : '' }}{{ $annee->libelle }}{{ $isDbActive ? ' (active)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @endif

            <!-- Content Area -->
            <main class="content-wrapper animate-fade-in">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="border-left: 5px solid #10b981 !important;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-success fs-5"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="border-left: 5px solid #ef4444 !important;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-danger fs-5"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('info'))
                    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="border-left: 5px solid #3b82f6 !important;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-info text-primary fs-5"></i>
                            <div>{{ session('info') }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(!empty($onboardingLocked) && !Request::routeIs('onboarding.*'))
                    <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4" role="alert">
                        <i class="fa-solid fa-lock me-2"></i>
                        Terminez la <a href="{{ route('onboarding.index') }}" class="alert-link">configuration initiale</a> pour déverrouiller les menus.
                    </div>
                @endif

                @if(!empty($isViewingInactiveYear))
                    <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" role="alert">
                        <div>
                            <div class="fw-bold mb-1"><i class="fa-solid fa-eye me-2"></i>Mode consultation — année non active</div>
                            <small class="text-secondary">
                                Vous consultez l'année <strong>{{ $activeAnnee->libelle ?? '' }}</strong> via le sélecteur du header.
                                Les ajouts et modifications sont bloqués tant que cette année n'est pas définie comme active.
                                @if(isset($dbActiveAnnee))
                                    Année active actuelle : <strong>{{ $dbActiveAnnee->libelle }}</strong>.
                                @endif
                                @if(Auth::user()->role === 'admin')
                                    Rendez-vous dans <a href="{{ route('settings.index') }}" class="alert-link">Configurations → Années & Cycles</a> pour changer l'année active.
                                @else
                                    Seul l'administrateur de l'école peut définir l'année active dans les paramètres.
                                @endif
                            </small>
                        </div>
                        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                            @if(isset($dbActiveAnnee))
                                <form action="{{ route('settings.switch-year') }}" method="POST" class="m-0" data-allow-inactive-year>
                                    @csrf
                                    <input type="hidden" name="annee_id" value="{{ $dbActiveAnnee->IdAnneeScolaire }}">
                                    <button type="submit" class="btn btn-sm btn-outline-warning fw-bold rounded-pill px-4">
                                        <i class="fa-solid fa-arrow-rotate-left me-1"></i>Revenir à l'année active
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif

                @php
                    $schoolEcole = Auth::user()->ecole ?? null;
                    $schoolSubscription = ($schoolEcole && !$schoolEcole->isPremium()) ? $schoolEcole->subscriptionSummary() : null;
                @endphp

                @if($schoolSubscription)
                    <div class="alert border-0 shadow-sm rounded-4 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 {{ $schoolSubscription['is_trial_expired'] || $schoolSubscription['has_reached_apprenant_limit'] ? 'alert-warning' : 'alert-info' }}" role="alert">
                        <div>
                            <div class="fw-bold mb-1">
                                <i class="fa-solid fa-gift me-2"></i>Essai gratuit
                                @if($schoolSubscription['is_trial_expired'])
                                    — expiré
                                @else
                                    — {{ $schoolSubscription['trial_days_remaining'] }} jour{{ $schoolSubscription['trial_days_remaining'] > 1 ? 's' : '' }} restant{{ $schoolSubscription['trial_days_remaining'] > 1 ? 's' : '' }}
                                @endif
                            </div>
                            <small class="text-secondary">
                                {{ $schoolSubscription['apprenants_count'] }} / {{ $schoolSubscription['apprenants_limit'] }} apprenants utilisés.
                                @if($schoolSubscription['has_reached_apprenant_limit'])
                                    Limite atteinte —
                                @endif
                                Passez en Premium pour un accès illimité ({{ number_format($schoolSubscription['premium_price'], 0, ',', ' ') }} FCFA/an).
                            </small>
                        </div>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('subscription.upgrade') }}" class="btn btn-sm {{ $schoolSubscription['is_trial_expired'] || $schoolSubscription['has_reached_apprenant_limit'] ? 'btn-warning' : 'btn-primary' }} fw-bold rounded-pill px-4 flex-shrink-0">
                                <i class="fa-solid fa-crown me-1"></i> Passer en Premium
                            </a>
                        @endif
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS (Localised) -->
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    
    <script>
        $(document).ready(function() {
            // Toggle Sidebar on mobile
            $('#sidebarCollapse').on('click', function() {
                $('#sidebar').toggleClass('active');
            });
            
            // Close sidebar when clicking outside on mobile
            $(document).on('click', function(e) {
                if ($(window).width() < 992) {
                    if (!$(e.target).closest('#sidebar').length && !$(e.target).closest('#sidebarCollapse').length) {
                        $('#sidebar').removeClass('active');
                    }
                }
            });

            @if(Auth::check() && Auth::user()->role !== 'admin')
            // Periodically check if the user still has access to the current page
            setInterval(function() {
                let currentPath = window.location.pathname;
                
                $.ajax({
                    url: "{{ route('auth.check-access') }}",
                    method: "GET",
                    data: { path: currentPath },
                    dataType: "json",
                    success: function(response) {
                        if (response && response.has_access === false) {
                            // Automatically reload to trigger middleware redirect and show access denied message
                            window.location.reload();
                        }
                    }
                });
            }, 10000); // Check every 10 seconds
            @endif

            @if(!empty($isViewingInactiveYear))
            (function () {
                const allowed = 'form[data-allow-inactive-year], #switch-year-form, #set-active-year-form';

                document.querySelectorAll('form').forEach(function (form) {
                    if (form.matches(allowed) || form.closest(allowed)) {
                        return;
                    }
                    form.setAttribute('data-readonly-year', '1');
                    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
                        btn.disabled = true;
                        btn.title = 'Disponible uniquement sur l\'année scolaire active';
                    });
                    form.querySelectorAll('input:not([type="hidden"]), select, textarea').forEach(function (field) {
                        if (field.type === 'checkbox' || field.type === 'radio') {
                            field.disabled = true;
                        } else {
                            field.readOnly = true;
                        }
                    });
                });

                document.querySelectorAll('[data-requires-active-year]').forEach(function (el) {
                    el.classList.add('disabled');
                    el.setAttribute('aria-disabled', 'true');
                    if (el.tagName === 'BUTTON' || el.tagName === 'A') {
                        el.addEventListener('click', function (e) {
                            e.preventDefault();
                        });
                    }
                });
            })();
            @endif
        });
    </script>
    @yield('scripts')
    @stack('modals')
</body>
</html>
