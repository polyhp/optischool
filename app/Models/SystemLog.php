<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemLog extends Model
{
    protected $table = 'system_logs';
    public $timestamps = false;

    protected $fillable = [
        'ecole_id',
        'user_id',
        'action',
        'ip_address',
        'location',
        'device',
    ];

    protected static function booted()
    {
        static::creating(function ($log) {
            $request = request();
            if ($request) {
                if (!$log->ip_address) {
                    $log->ip_address = $request->ip();
                }
                if (!$log->location) {
                    $log->location = static::resolveLocation($log->ip_address);
                }
                if (!$log->device) {
                    $log->device = static::resolveDevice($request->userAgent());
                }
            }
        });
    }

    public static function resolveLocation($ip)
    {
        if (empty($ip) || $ip === '127.0.0.1' || $ip === '::1') {
            return 'Réseau Local (Localhost)';
        }
        
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return 'Réseau Privé / Interne';
        }

        try {
            $ctx = stream_context_create([
                'http' => [
                    'timeout' => 1.0,
                ]
            ]);
            $response = @file_get_contents("http://ip-api.com/json/{$ip}", false, $ctx);
            if ($response) {
                $data = json_decode($response, true);
                if (isset($data['status']) && $data['status'] === 'success') {
                    $city = $data['city'] ?? '';
                    $country = $data['country'] ?? '';
                    if ($city && $country) {
                        return "{$city}, {$country}";
                    } elseif ($country) {
                        return $country;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Ignore and fallback
        }
        
        return 'Localisation Inconnue';
    }

    public static function resolveDevice($userAgent)
    {
        if (empty($userAgent)) {
            return 'Équipement Inconnu';
        }

        $os = 'Système Inconnu';
        $browser = 'Navigateur Inconnu';

        if (preg_match('/iphone/i', $userAgent)) {
            $os = 'iPhone';
        } elseif (preg_match('/ipad/i', $userAgent)) {
            $os = 'iPad';
        } elseif (preg_match('/android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/windows|win32/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/linux/i', $userAgent)) {
            $os = 'Linux';
        }

        if (preg_match('/chrome/i', $userAgent)) {
            $browser = 'Chrome';
            if (preg_match('/edg/i', $userAgent)) {
                $browser = 'Edge';
            } elseif (preg_match('/opr/i', $userAgent)) {
                $browser = 'Opera';
            }
        } elseif (preg_match('/firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/safari/i', $userAgent) && !preg_match('/chrome/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/msie|trident/i', $userAgent)) {
            $browser = 'Internet Explorer';
        }

        return "{$browser} sur {$os}";
    }

    /**
     * Get the user who performed the action.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the school where the log belongs.
     */
    public function ecole()
    {
        return $this->belongsTo(Ecole::class, 'ecole_id');
    }
}
