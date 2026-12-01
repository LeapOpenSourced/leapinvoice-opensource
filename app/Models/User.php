<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\InvitationType;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use App\Support\Countries;
use Laravel\Paddle\Billable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use Billable;
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'business_name',
        'business_address',
        'business_city',
        'business_state',
        'business_postal_code',
        'business_country',
        'business_phone',
        'tenant_id',
        'default_currency',
        'onboarding_completed',
        'identification',
        'company_logo',
        'currencies',
        'is_admin',
        'is_owner',
        'country',
        'parsing_limit',
        'parsing_limit_refresh',
        'economic_agreement_grant_token',
        'economic_expense_journal_number',
        'economic_expense_contra_account',
        'is_pro',
        'usage_limit',
        'usage_refresh',
        'subscription_starts_at',
        'subscription_ends_at',
        'subscription_status',
        'overdue_day_count',
        'is_partner',
        'tax_on',
        'super_admin',
        'email_verified_at',
        'google2fa_secret',
        'google2fa_enabled',
        'google2fa_recovery_codes',
        'google2fa_confirmed_at',
        'default_language',
        'slug',
        'promo',
        'scan_limit'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'currencies' => 'array',
            'is_admin' => 'boolean',
            'is_owner' => 'boolean',
            'parsing_limit_refresh' => 'datetime',
            'economic_agreement_grant_token' => 'encrypted',
            'is_pro' => 'boolean',
            'usage_refresh' => 'datetime',
            'subscription_starts_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
            'tax_on' => 'boolean',
            'google2fa_enabled' => 'boolean',
            'google2fa_recovery_codes' => 'array',
            'google2fa_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Send the verification email through the email trigger API instead of Laravel's mailer.
     */
    public function sendEmailVerificationNotification(): void
    {
        if (blank(config('app.email_trigger_verification.api_url'))) {
            parent::sendEmailVerificationNotification();

            return;
        }

        $verificationLink = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(config('auth.verification.expire', 60)),
            [
                'locale' => app()->getLocale(),
                'id' => $this->getKey(),
                'hash' => sha1($this->getEmailForVerification()),
            ]
        );

        $this->triggerLinkEmail('app.email_trigger_verification', $verificationLink, 'Verification email failed');
    }

    /**
     * Send the password reset email through the email trigger API instead of Laravel's mailer.
     */
    public function sendPasswordResetNotification($token): void
    {
        if (blank(config('app.email_trigger_password_reset.api_url'))) {
            parent::sendPasswordResetNotification($token);

            return;
        }

        $resetLink = route('password.reset', [
            'locale' => app()->getLocale(),
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ]);

        $this->triggerLinkEmail('app.email_trigger_password_reset', $resetLink, 'Password reset email failed');
    }

    /**
     * The verification and password reset templates both take the link as "password_reset_link".
     */
    private function triggerLinkEmail(string $configKey, string $link, string $errorMessage): void
    {
        $token = config("{$configKey}.api_key");
        $baseUrl = config("{$configKey}.api_url");
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$token}",
                'Content-Type' => 'application/json',
            ])->post($baseUrl, [
                'fields' => [
                    'password_reset_link' => $link,
                ],
                'name' => $this->name,
                'email' => $this->email,
            ]);

            if ($response->getStatusCode() >= 400) {
                Log::error($errorMessage, [
                    'user_id' => $this->getKey(),
                    'status' => $response->getStatusCode(),
                    'response' => $response->json(),
                ]);
            }
        } catch (\Exception $e) {
            Log::error($errorMessage.': '.$e->getMessage(), ['user_id' => $this->getKey()]);
        }
    }

    public function getCompanyLogoUrlAttribute()
    {
        return $this->company_logo
            ? asset('storage/'.$this->company_logo)
            : asset(''); // fallback if no logo
    }

    public function vats()
    {
        return $this->hasMany(VatReport::class, 'user_id');
    }

    public function nav()
    {
        return $this->hasOne(NavAccount::class, 'user_id')
            ->whereNotNull('nav_login')
            ->whereNotNull('nav_password')
            ->whereNotNull('nav_tax')
            ->whereNotNull('nav_sign_key')
            ->whereNotNull('nav_ex_key');
    }

    public function hasEconomic(): bool
    {
        return ! empty($this->economic_agreement_grant_token);
    }

    public function isDenmark(): bool
    {
        return $this->isInCountry('DK');
    }

    public function isHungary(): bool
    {
        return $this->isInCountry('HU');
    }

    /**
     * users.country holds a countries.country_id; compare by ISO code so
     * nothing depends on how the countries table was numbered.
     */
    public function isInCountry(string $iso2): bool
    {
        $id = Countries::idFor($iso2);

        return $id !== null && (int) $this->country === $id;
    }

    public function invoiceLimit()
    {
        if ($this->usage_limit <= 0) {
            return false;
        }

        return $this->decrement('usage_limit');
    }

    public function pendingInvoiceRequests()
    {
        return $this->hasMany(PendingInvoiceRequest::class, 'from_user_id');
    }

    public function member()
    {
        return $this->belongsTo(ClientMember::class, 'id', 'client_owner_id');
    }

    public function partner()
    {
        return $this->belongsTo(ClientMember::class, 'id', 'partner_id');
    }

    public function invitations()
    {
        return $this->hasMany(LeapInvitation::class, 'invitee_id', 'id')->where('accepted', false);
    }

    public function access_invitations()
    {
        return $this->hasMany(LeapInvitation::class, 'invitee_id', 'id')->where('accepted', false)->where('type', InvitationType::ACCESS_REQUEST->value);
    }

    public function partner_invitations()
    {
        return $this->hasMany(LeapInvitation::class, 'invitee_id', 'id')->where('accepted', false)->where('type', InvitationType::PARTNER_REQUEST->value);
    }

    public function client_invitations()
    {
        return $this->hasMany(LeapInvitation::class, 'partner_id', 'id')->where('accepted', false)->where('type', InvitationType::PARTNER_REQUEST->value);
    }
}
