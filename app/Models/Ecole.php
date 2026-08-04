<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Ecole extends Model
{
    protected $table = 'ecoles';

    protected $fillable = [
        'name',
        'logo',
        'email',
        'phone',
        'is_active',
        'plan',
        'trial_ends_at',
        'premium_at',
        'premium_ends_at',
        'fedapay_public_key',
        'fedapay_secret_key',
        'fedapay_environment',
        'onboarding_step',
        'onboarding_completed_at',
        'referral_code',
    ];

    public const ONBOARDING_STEPS = [
        'year',
        'cycles',
        'niveaux',
        'classes',
        'payments',
        'completed',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'trial_ends_at' => 'datetime',
        'premium_at' => 'datetime',
        'premium_ends_at' => 'datetime',
        'onboarding_completed_at' => 'datetime',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'ecole_id');
    }

    public function apprenants()
    {
        return $this->hasMany(Apprenant::class, 'ecole_id');
    }

    public function isPremium(): bool
    {
        return $this->plan === 'premium' && ($this->premium_ends_at === null || now()->lessThanOrEqualTo($this->premium_ends_at));
    }

    public function subscriptions()
    {
        return $this->hasMany(SchoolSubscription::class, 'ecole_id');
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class, 'ecole_id');
    }

    public function isOnTrial(): bool
    {
        return !$this->isPremium() && $this->trial_ends_at !== null;
    }

    public function isTrialExpired(): bool
    {
        if ($this->isPremium()) {
            return false;
        }

        return $this->trial_ends_at !== null && now()->greaterThan($this->trial_ends_at);
    }

    public function trialDaysRemaining(): int
    {
        if ($this->isPremium() || !$this->trial_ends_at) {
            return 0;
        }

        return max(0, (int) now()->diffInDays($this->trial_ends_at, false));
    }

    public function apprenantsCount(): int
    {
        return $this->apprenants()->count();
    }

    public function trialApprenantsRemaining(): int
    {
        if ($this->isPremium()) {
            return PHP_INT_MAX;
        }

        return max(0, config('opticlass.trial_max_apprenants') - $this->apprenantsCount());
    }

    public function hasReachedApprenantLimit(): bool
    {
        if ($this->isPremium()) {
            return false;
        }

        return $this->apprenantsCount() >= config('opticlass.trial_max_apprenants');
    }

    public function canUseApplication(): bool
    {
        return $this->is_active && ($this->isPremium() || !$this->isTrialExpired());
    }

    public function canAddApprenant(): bool
    {
        if (!$this->canUseApplication()) {
            return false;
        }

        if ($this->isPremium()) {
            return true;
        }

        return !$this->hasReachedApprenantLimit();
    }

    public function subscriptionSummary(): array
    {
        $maxApprenants = config('opticlass.trial_max_apprenants');
        $count = $this->apprenantsCount();

        return [
            'plan' => $this->plan,
            'is_premium' => $this->isPremium(),
            'is_trial' => $this->isOnTrial(),
            'is_trial_expired' => $this->isTrialExpired(),
            'trial_days_remaining' => $this->trialDaysRemaining(),
            'trial_ends_at' => $this->trial_ends_at,
            'apprenants_count' => $count,
            'apprenants_limit' => $maxApprenants,
            'apprenants_remaining' => $this->trialApprenantsRemaining(),
            'has_reached_apprenant_limit' => $this->hasReachedApprenantLimit(),
            'can_add_apprenant' => $this->canAddApprenant(),
            'premium_price' => config('opticlass.premium_price'),
        ];
    }

    public function startTrial(): void
    {
        $this->update([
            'is_active' => true,
            'plan' => 'trial',
            'trial_ends_at' => now()->addDays(config('opticlass.trial_days')),
            'premium_at' => null,
        ]);
    }

    public function upgradeToPremium(): void
    {
        $this->update([
            'is_active' => true,
            'plan' => 'premium',
            'premium_at' => now(),
        ]);
    }

    public function hasCompletedOnboarding(): bool
    {
        return $this->onboarding_completed_at !== null;
    }

    public function currentOnboardingStep(): string
    {
        if ($this->hasCompletedOnboarding()) {
            return 'completed';
        }

        $step = $this->onboarding_step ?? 'year';

        return in_array($step, self::ONBOARDING_STEPS, true) ? $step : 'year';
    }

    public function onboardingStepLabel(): string
    {
        return match ($this->currentOnboardingStep()) {
            'year' => 'Année scolaire',
            'cycles' => 'Cycles scolaires',
            'niveaux' => 'Niveaux d\'étude',
            'classes' => 'Classes',
            'payments' => 'Frais & paiements',
            default => 'Configuration',
        };
    }

    public function advanceOnboardingStep(string $nextStep): void
    {
        if (!in_array($nextStep, self::ONBOARDING_STEPS, true)) {
            return;
        }

        if ($nextStep === 'completed') {
            $this->update([
                'onboarding_step' => 'completed',
                'onboarding_completed_at' => now(),
            ]);

            return;
        }

        $this->update(['onboarding_step' => $nextStep]);
    }
}
