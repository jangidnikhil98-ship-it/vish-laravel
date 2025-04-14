<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'email_verified_at',
        'job_title',
        'company_name',
        'country',
        'city',
        'phone',
        'country_code',
        'agreed_to_terms',
        'agreed_to_marketing',
        'remember_token',
        'password',
        'is_email_verify',
        'role',
        'last_login_at',
        'country_latlng',
        'city_latlng',
        'stripe_customer_id',
        'profile_img',
        'xero_contact_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function primaryAddress()
    {
        return $this->hasOne(Address::class)->where('is_primary', 1);
    }
    public function companyDetails()
    {
        return $this->hasOne(CompanyDetail::class);
    }

    public function billingDetails()
    {
        return $this->hasOne(BillingAddress::class)->where('is_primary', 1);
    }

    public function subscription()
    {
        return $this->hasOne(SubscriptionHistory::class, 'id', 'current_subscription_id')
            ->where('payment_status', 'succeeded')
            ->where('expire_date', '>', now())
            ->orderByDesc('expire_date');
    }

    public function isSubscribed()
    {
        return $this->subscription()->exists();
    }

    public function hasActiveSubscription($planName = null)
    {
        $subscription = $this->subscription; // Get the subscription relationship
        
        if (!$subscription || $subscription->expire_date <= now()) {
            return false;
        }
    
        if ($planName) {
            // Ensure that user exists before accessing subscription_name
            return isset($subscription->user) && 
                   trim(strtolower($subscription->user->subscription_name)) === trim(strtolower($planName));
        }
    
        return true;
    }

    public function nextPaymentDate()
    {
        return optional($this->subscription)->next_payment_date;
    }

    public function subscriptionName()
    {
        return $this->subscription ? $this->subscription->subscription_name : 'Free';
    }
}
