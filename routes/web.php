<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\LegacyModulesController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\OnboardingController;

// Public Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// FedaPay Subscription Workflow
Route::post('/subscribe', [LandingController::class, 'subscribe'])->name('subscribe.store');
Route::get('/subscribe/verify', [LandingController::class, 'showVerify'])->name('subscribe.verify');
Route::post('/subscribe/verify', [LandingController::class, 'verify'])->name('subscribe.verify.post');
Route::post('/subscribe/resend-otp', [LandingController::class, 'resendOtp'])->name('subscribe.resend-otp');
Route::get('/subscribe/pay', [LandingController::class, 'pay'])->name('subscribe.pay');
Route::get('/subscribe/callback', [LandingController::class, 'callback'])->name('subscribe.callback');
Route::post('/subscribe/webhook', [LandingController::class, 'webhook'])->name('subscribe.webhook');

// Authentication System
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Flow
Route::get('/forgot-password', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'lookupAccounts'])->name('password.lookup');
Route::post('/forgot-password/send-otp', [PasswordResetController::class, 'sendOtp'])->name('password.email');
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// Employee Activation Flow (Invitations)
Route::get('/invite/accept/{token}', [InvitationController::class, 'showSetup'])->name('invite.accept');
Route::post('/invite/accept/{token}', [InvitationController::class, 'setup'])->name('invite.setup');

// Public bulletin authenticity check (QR code)
Route::get('/bulletins/verify/{inscription}', [NoteController::class, 'verifyBulletin'])
    ->name('notes.bulletin.verify')
    ->middleware('signed');

// Public receipt authenticity check (QR code)
Route::get('/paiements/verify/{payment}', [PaiementController::class, 'verifyReceipt'])
    ->name('paiements.recu.verify')
    ->middleware('signed');

// Super-Admin Routes
Route::middleware(['auth', 'super-admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\SuperAdminController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/schools', [\App\Http\Controllers\SuperAdminController::class, 'schools'])->name('schools');
    Route::post('/schools/{id}/suspend', [\App\Http\Controllers\SuperAdminController::class, 'suspendSchool'])->name('schools.suspend');
    Route::post('/schools/{id}/reactivate', [\App\Http\Controllers\SuperAdminController::class, 'reactivateSchool'])->name('schools.reactivate');
    Route::delete('/schools/{id}', [\App\Http\Controllers\SuperAdminController::class, 'deleteSchool'])->name('schools.delete');
    
    Route::get('/users', [\App\Http\Controllers\SuperAdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/suspend', [\App\Http\Controllers\SuperAdminController::class, 'suspendUser'])->name('users.suspend');
    Route::post('/users/{id}/reactivate', [\App\Http\Controllers\SuperAdminController::class, 'reactivateUser'])->name('users.reactivate');
    Route::delete('/users/{id}', [\App\Http\Controllers\SuperAdminController::class, 'deleteUser'])->name('users.delete');
    
    Route::get('/logs', [\App\Http\Controllers\SuperAdminController::class, 'logs'])->name('logs');
    
    Route::get('/invitations', [\App\Http\Controllers\SuperAdminController::class, 'invitations'])->name('invitations');
    Route::post('/invitations/send', [\App\Http\Controllers\SuperAdminController::class, 'sendInvitation'])->name('invitations.send');
    Route::delete('/invitations/{id}/cancel', [\App\Http\Controllers\SuperAdminController::class, 'cancelInvitation'])->name('invitations.cancel');
});

// Authenticated & Scoped School Routes
Route::middleware(['auth', 'subscription'])->group(function () {

    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

    // Initial school setup wizard (before dashboard access)
    Route::prefix('onboarding')->name('onboarding.')->group(function () {
        Route::get('/', [OnboardingController::class, 'index'])->name('index');
        Route::post('/year', [OnboardingController::class, 'storeYear'])->name('year');
        Route::post('/year/next', [OnboardingController::class, 'advanceFromYear'])->name('year.next');
        Route::post('/cycles', [OnboardingController::class, 'storeCycle'])->name('cycles.store');
        Route::post('/cycles/next', [OnboardingController::class, 'advanceFromCycles'])->name('cycles.next');
        Route::post('/niveaux', [OnboardingController::class, 'storeNiveau'])->name('niveaux.store');
        Route::post('/niveaux/next', [OnboardingController::class, 'advanceFromNiveaux'])->name('niveaux.next');
        Route::post('/classes', [OnboardingController::class, 'storeClasse'])->name('classes.store');
        Route::post('/classes/next', [OnboardingController::class, 'advanceFromClasses'])->name('classes.next');
        Route::post('/types', [OnboardingController::class, 'storeTypePaiement'])->name('types.store');
        Route::post('/montants', [OnboardingController::class, 'storeMontants'])->name('montants.store');
        Route::post('/tranches', [OnboardingController::class, 'storeTranche'])->name('tranches.store');
        Route::post('/complete', [OnboardingController::class, 'complete'])->name('complete');

        // Navigation arrière et suppressions pour modifications
        Route::post('/previous', [OnboardingController::class, 'previousStep'])->name('previous');
        Route::delete('/cycles/{id}', [OnboardingController::class, 'destroyCycle'])->name('cycles.destroy');
        Route::delete('/niveaux/{id}', [OnboardingController::class, 'destroyNiveau'])->name('niveaux.destroy');
        Route::delete('/classes/{id}', [OnboardingController::class, 'destroyClasse'])->name('classes.destroy');
    });

    // Premium upgrade (accessible even during onboarding or expired trial)
    Route::get('/premium/upgrade', [SubscriptionController::class, 'upgrade'])->name('subscription.upgrade');
    Route::get('/premium/pay', [SubscriptionController::class, 'pay'])->name('subscription.pay');
    Route::get('/premium/callback', [SubscriptionController::class, 'callback'])->name('subscription.callback');

    Route::middleware(['onboarding.complete', 'menu.access', 'active.year.write'])->group(function () {

    // Dashboard (redirected from root / if authenticated)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Page access check (called dynamically via AJAX)
    Route::get('/check-current-page-access', [AuthController::class, 'checkPageAccess'])->name('auth.check-access');

    // School Profile / Logo Update
    Route::post('/admin/logo', [AdminController::class, 'updateLogo'])->name('admin.logo');

    // Access Control & Logs
    Route::get('/admin/permissions', [AdminController::class, 'permissions'])->name('admin.permissions');
    Route::post('/admin/permissions/update', [AdminController::class, 'updatePermissions'])->name('admin.permissions.update');
    Route::get('/admin/logs', [AdminController::class, 'logs'])->name('admin.logs');
    Route::post('/admin/logs/delete', [AdminController::class, 'destroyLogs'])->name('admin.logs.destroy');
    Route::post('/admin/logs/purge', [AdminController::class, 'purgeLogs'])->name('admin.logs.purge');

    // Apprenants & Inscriptions
    Route::get('/apprenants', [ApprenantController::class, 'index'])->name('apprenants.index');
    Route::post('/apprenants/store', [ApprenantController::class, 'store'])->name('apprenants.store');
    Route::match(['POST', 'PUT'], '/apprenants/update/{id}', [ApprenantController::class, 'update'])->name('apprenants.update');
    Route::post('/apprenants/store-inscription', [ApprenantController::class, 'storeInscription'])->name('apprenants.store-inscription');
    Route::post('/apprenants/abandon/{id}', [ApprenantController::class, 'abandon'])->name('apprenants.abandon');
    Route::get('/apprenants/search-parent', [ApprenantController::class, 'searchParent'])->name('apprenants.search-parent');
    Route::post('/apprenants/store-parent', [ApprenantController::class, 'storeParent'])->name('apprenants.parents');
    Route::post('/apprenants/link-parent/{id}', [ApprenantController::class, 'linkParent'])->name('apprenants.link-parent');
    Route::post('/apprenants/unlink-parent/{id}', [ApprenantController::class, 'unlinkParent'])->name('apprenants.unlink-parent');
    Route::post('/apprenants/update-status/{id}', [ApprenantController::class, 'updateStatus'])->name('apprenants.status');
    Route::post('/apprenants/{id}/send-late-payment-email', [ApprenantController::class, 'sendLatePaymentEmail'])->name('apprenants.send-late-payment-email');

    // Presences (Attendance)
    Route::get('/presences', [PresenceController::class, 'index'])->name('presences.index');
    Route::post('/presences/load-students', [PresenceController::class, 'loadStudents'])->name('presences.load-students');
    Route::post('/presences/store', [PresenceController::class, 'store'])->name('presences.store');

    // Paiements (Payments)
    Route::get('/paiements', [PaiementController::class, 'index'])->name('paiements.index');
    Route::post('/paiements/store', [PaiementController::class, 'store'])->name('paiements.store');
    Route::post('/paiements/annuler/{id}', [PaiementController::class, 'annuler'])->name('paiements.annuler');
    Route::get('/paiements/inscription/{id}/balances', [PaiementController::class, 'getStudentBalances'])->name('paiements.student-balances');
    Route::get('/paiements/recu/{id}', [PaiementController::class, 'downloadReceipt'])->name('paiements.recu');
    Route::post('/paiements/recu/{id}/send-email', [PaiementController::class, 'sendReceiptEmail'])->name('paiements.recu.send-email');
    Route::post('/paiements/recu/bulk-send-email', [PaiementController::class, 'bulkSendReceiptEmails'])->name('paiements.recu.bulk-send-email');
    Route::get('/paiements/impayes', [PaiementController::class, 'impayes'])->name('paiements.impayes');
    Route::get('/paiements/impayes/pdf', [PaiementController::class, 'impayesPdf'])->name('paiements.impayes.pdf');
    Route::get('/paiements/impayes/apprenant/{id}/paiements', [PaiementController::class, 'impayesStudentPayments'])->name('paiements.impayes.student-payments');
    Route::post('/paiements/moratoires', [PaiementController::class, 'storeMoratoire'])->name('paiements.moratoires');
    Route::get('/paiements/moratoires/pdf', [PaiementController::class, 'downloadMoratoirePdf'])->name('paiements.moratoires.pdf');
    Route::post('/paiements/types-paiement/store', [PaiementController::class, 'storeTypePaiement'])->name('paiements.types-paiement.store');
    Route::post('/paiements/types-paiement/update/{id}', [PaiementController::class, 'updateTypePaiement'])->name('paiements.types-paiement.update');
    Route::post('/paiements/types-paiement/delete/{id}', [PaiementController::class, 'deleteTypePaiement'])->name('paiements.types-paiement.delete');
    Route::post('/paiements/montant-frais/store', [PaiementController::class, 'storeMontantFrais'])->name('paiements.montant-frais.store');
    Route::post('/paiements/montant-frais/delete/{id}', [PaiementController::class, 'deleteMontantFrais'])->name('paiements.montant-frais.delete');

    // Notes & Bulletins (Grades & Report cards)
    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::post('/notes/load-details', [NoteController::class, 'loadDetails'])->name('notes.load-details');
    Route::post('/notes/check-existing', [NoteController::class, 'checkExisting'])->name('notes.check-existing');
    Route::post('/notes/store', [NoteController::class, 'store'])->name('notes.store');
    Route::get('/bulletins', [NoteController::class, 'bulletins'])->name('notes.bulletins');
    Route::post('/bulletins/save-decisions', [NoteController::class, 'saveDecisions'])->name('notes.bulletins.save-decisions');
    Route::post('/notes/save-annual-decisions', [NoteController::class, 'saveAnnualDecisions'])->name('notes.save-annual-decisions');
    Route::post('/bulletins/{id}/sign', [NoteController::class, 'signBulletin'])->name('parent.bulletin.sign');
    Route::get('/bulletins/download-all', [NoteController::class, 'downloadAllPDFs'])->name('notes.bulletins.download-all');
    Route::get('/bulletins/{id_inscription}/download', [NoteController::class, 'downloadPDF'])->name('notes.bulletin.download');
    Route::get('/bulletins/{id_inscription}/preview', [NoteController::class, 'previewBulletin'])->name('notes.bulletin.preview');
    Route::post('/bulletins/{id_inscription}/send-email', [NoteController::class, 'sendEmail'])->name('notes.bulletin.email');
    Route::get('/bulletins/{id_inscription}/ajax-html', [NoteController::class, 'getBulletinHtml'])->name('notes.bulletin.ajax-html');

    // Settings & Configurations
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/switch-year', [SettingsController::class, 'switchYear'])->name('settings.switch-year');
    Route::post('/settings/update-active-year', [SettingsController::class, 'updateActiveYear'])->name('settings.update-active-year');
    Route::post('/settings/store-year', [SettingsController::class, 'storeYear'])->name('settings.store-year');
    Route::post('/settings/store-cycle', [SettingsController::class, 'storeCycle'])->name('settings.store-cycle');
    Route::post('/settings/store-niveau', [SettingsController::class, 'storeNiveau'])->name('settings.store-niveau');
    Route::post('/settings/store-classe', [SettingsController::class, 'storeClasse'])->name('settings.store-classe');
    Route::post('/settings/store-type-evaluation', [SettingsController::class, 'storeTypeEvaluation'])->name('settings.store-type-evaluation');
    Route::post('/settings/store-scolarite', [SettingsController::class, 'storeScolarite'])->name('settings.store-scolarite');
    Route::post('/settings/store-tranche', [SettingsController::class, 'storeTranche'])->name('settings.store-tranche');
    Route::delete('/settings/tranche/{id}', [SettingsController::class, 'destroyTranche'])->name('settings.destroy-tranche');
    Route::post('/settings/update-niveau/{id}', [SettingsController::class, 'updateNiveau'])->name('settings.update-niveau');
    Route::post('/settings/update-classe/{id}', [SettingsController::class, 'updateClasse'])->name('settings.update-classe');
    Route::post('/settings/update-cycle/{id}', [SettingsController::class, 'updateCycle'])->name('settings.update-cycle');
    Route::delete('/settings/cycle/{id}', [SettingsController::class, 'destroyCycle'])->name('settings.destroy-cycle');
    Route::post('/settings/update-type-evaluation/{id}', [SettingsController::class, 'updateTypeEvaluation'])->name('settings.update-type-evaluation');
    Route::delete('/settings/type-evaluation/{id}', [SettingsController::class, 'destroyTypeEvaluation'])->name('settings.destroy-type-evaluation');

    // Parent Payments (Online Fee Payments)
    Route::post('/parent/payment/initiate', [\App\Http\Controllers\ParentPaymentController::class, 'initiate'])->name('parent.payment.initiate');
    Route::get('/parent/payment/callback', [\App\Http\Controllers\ParentPaymentController::class, 'callback'])->name('parent.payment.callback');
    Route::get('/parent/payment/success/{id}', [\App\Http\Controllers\ParentPaymentController::class, 'successView'])->name('parent.payment.success-view');

    // School Settings (FedaPay settings and Payouts)
    Route::post('/settings/update-payment-settings', [\App\Http\Controllers\SettingsController::class, 'updatePaymentSettings'])->name('settings.update-payment-settings');
    Route::post('/settings/update-school', [\App\Http\Controllers\SettingsController::class, 'updateSchool'])->name('settings.update-school');
    Route::post('/payout/store', [\App\Http\Controllers\PayoutController::class, 'store'])->name('payout.store');

    // Dynamic Legacy Modules Bridges (Expenses, Employees, Salaries, Lessons)
    Route::get('/depenses', [LegacyModulesController::class, 'depenses'])->name('depenses.index');
    Route::post('/depenses/store', [LegacyModulesController::class, 'storeDepense'])->name('depenses.store');
    Route::post('/depenses/store-type', [LegacyModulesController::class, 'storeTypeDepense'])->name('depenses.store-type');
    Route::post('/depenses/store-direction', [LegacyModulesController::class, 'storeDirection'])->name('depenses.store-direction');

    Route::get('/employes', [LegacyModulesController::class, 'employes'])->name('employes.index');
    Route::post('/employes/store', [LegacyModulesController::class, 'storeEmploye'])->name('employes.store');
    Route::post('/employes/store-type', [LegacyModulesController::class, 'storeTypeEmploye'])->name('employes.store-type');

    Route::get('/salaires', [LegacyModulesController::class, 'salaires'])->name('salaires.index');
    Route::post('/salaires/store', [LegacyModulesController::class, 'storeSalaire'])->name('salaires.store');
    Route::post('/salaires/payment', [LegacyModulesController::class, 'storeSalairePaiement'])->name('salaires.payment.store');
    Route::get('/salaires/balance/{idemploye}/{mois}/{annee}', [LegacyModulesController::class, 'getSalaryBalance'])->name('salaires.balance');

    Route::get('/stock', [LegacyModulesController::class, 'stock'])->name('stock.index');
    Route::get('/stock/report', [LegacyModulesController::class, 'downloadStockReport'])->name('stock.report');
    Route::post('/materiels/categories/store', [LegacyModulesController::class, 'storeMaterielCategory'])->name('materiels.categories.store');
    Route::post('/materiels/items/store', [LegacyModulesController::class, 'storeMaterielItems'])->name('materiels.items.store');
    Route::post('/materiels/items/assign', [LegacyModulesController::class, 'assignMaterielItem'])->name('materiels.items.assign');
    Route::post('/materiels/items/return', [LegacyModulesController::class, 'returnMaterielItem'])->name('materiels.items.return');
    Route::post('/materiels/items/state', [LegacyModulesController::class, 'updateMaterielItemState'])->name('materiels.items.state');
    Route::post('/materiels/store', [LegacyModulesController::class, 'storeMateriel'])->name('materiels.store');
    Route::post('/materiels/movement', [LegacyModulesController::class, 'storeMaterielMovement'])->name('materiels.movement.store');

    Route::get('/lessons', [LegacyModulesController::class, 'lessons'])->name('lessons.index');
    Route::post('/lessons/store-course', [LegacyModulesController::class, 'storeCourse'])->name('lessons.store-course');
    Route::post('/lessons/update-course/{id}', [LegacyModulesController::class, 'updateCourse'])->name('lessons.update-course');
    Route::post('/lessons/delete-course/{id}', [LegacyModulesController::class, 'deleteCourse'])->name('lessons.delete-course');
    Route::post('/lessons/store-lecon', [LegacyModulesController::class, 'storeLecon'])->name('lessons.store-lecon');

    }); // onboarding.complete + menu.access + active.year.write
});
