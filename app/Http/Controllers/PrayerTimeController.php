<?php

namespace App\Http\Controllers;

use App\Models\PrayerTimesCache;
use App\Services\IslamicCalculations;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PrayerTimeController extends Controller
{
    public function __construct(
        protected IslamicCalculations $calculations
    ) {}

    /**
     * Display today's prayer times for the user.
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = Auth::user();
        $date = $request->input('date', date('Y-m-d'));

        // Load guest settings if user is not logged in
        $guestSettings = session()->get('guest_prayer_settings', []);

        // Retrieve inputs with fallback order: request -> user profile -> guest session -> default Dhaka coordinates
        $city = $request->input('city', $user->city ?? $guestSettings['city'] ?? 'Dhaka');
        $country = $request->input('country', $user->country ?? $guestSettings['country'] ?? 'Bangladesh');
        $latitude = (float) $request->input('lat', $user->latitude ?? $guestSettings['latitude'] ?? 23.8103);
        $longitude = (float) $request->input('lng', $user->longitude ?? $guestSettings['longitude'] ?? 90.4125);
        $method = $request->input('method', $user->prayer_calculation_method ?? $guestSettings['method'] ?? 'Karachi');
        $madhab = $request->input('madhab', $user->madhab ?? $guestSettings['madhab'] ?? 'Hanafi');

        // Persist settings if they were submitted in the request
        if ($request->hasAny(['city', 'country', 'lat', 'lng', 'method', 'madhab'])) {
            if ($user) {
                $user->update([
                    'city' => $city,
                    'country' => $country,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'prayer_calculation_method' => $method,
                    'madhab' => $madhab,
                ]);

                // Invalidate cache for today so we fetch fresh times
                // Invalidate cache for today so we fetch fresh times
                PrayerTimesCache::where('user_id', $user->id)
                    ->whereDate('date', $date)
                    ->delete();
            } else {
                // Save to guest session
                session()->put('guest_prayer_settings', [
                    'city' => $city,
                    'country' => $country,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'method' => $method,
                    'madhab' => $madhab,
                ]);
            }
        }

        // Check if cached values exist
        $cached = null;
        if ($user) {
            $cached = PrayerTimesCache::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->first();
        }

        if ($cached) {
            $timings = [
                'fajr' => $cached->fajr_time,
                'dhuhr' => $cached->dhuhr_time,
                'asr' => $cached->asr_time,
                'maghrib' => $cached->maghrib_time,
                'isha' => $cached->isha_time,
                'sunrise' => $cached->sunrise_time ?? '05:30',
                'sunset' => $cached->sunset_time ?? '18:40',
                'source' => 'Database Cache',
            ];
        } else {
            // Fetch fresh timings
            $timings = $this->calculations->getPrayerTimes($latitude, $longitude, $date, $method, $madhab);

            // Save in cache if user is authenticated
            if ($user) {
                // Delete existing first to prevent unique constraint failures
                PrayerTimesCache::where('user_id', $user->id)
                    ->whereDate('date', $date)
                    ->delete();

                PrayerTimesCache::create([
                    'user_id' => $user->id,
                    'date' => $date,
                    'location' => "{$city}, {$country}",
                    'fajr_time' => $timings['fajr'],
                    'dhuhr_time' => $timings['dhuhr'],
                    'asr_time' => $timings['asr'],
                    'maghrib_time' => $timings['maghrib'],
                    'isha_time' => $timings['isha'],
                    'sunrise_time' => $timings['sunrise'],
                    'sunset_time' => $timings['sunset'],
                    'calculation_method' => $method,
                ]);
            }
        }

        $locationInfo = [
            'city' => $city,
            'country' => $country,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'method' => $method,
            'madhab' => $madhab,
        ];

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'date' => $date,
                'location' => $locationInfo,
                'timings' => $timings,
            ]);
        }

        return view('prayers.times', compact('timings', 'locationInfo', 'date'));
    }

    /**
     * API specific prayer times fetch.
     */
    public function apiGetTimes(Request $request): JsonResponse
    {
        $date = $request->input('date', date('Y-m-d'));
        $latitude = (float) $request->input('lat', 23.8103);
        $longitude = (float) $request->input('lng', 90.4125);
        $method = $request->input('method', 'Karachi');
        $madhab = $request->input('madhab', 'Hanafi');

        $timings = $this->calculations->getPrayerTimes($latitude, $longitude, $date, $method, $madhab);

        return response()->json([
            'status' => 'success',
            'date' => $date,
            'location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'method' => $method,
                'madhab' => $madhab,
            ],
            'timings' => $timings,
        ]);
    }

    /**
     * Detect the user's location via server-side IP geolocation (CORS & secure origin-safe).
     */
    public function detectLocation(Request $request): JsonResponse
    {
        $ip = $request->ip();

        // In local development, the IP is a loopback address, so we query without specifying
        // the IP (which automatically geolocates the server/user's public IP).
        $isLocal = in_array($ip, ['127.0.0.1', '::1']) || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.');

        try {
            if ($isLocal) {
                $response = Http::timeout(5)->get('https://ipapi.co/json/');
            } else {
                $response = Http::timeout(5)->get("https://ipapi.co/{$ip}/json/");
            }

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['latitude']) && isset($data['longitude'])) {
                    return response()->json([
                        'success' => true,
                        'latitude' => (float) $data['latitude'],
                        'longitude' => (float) $data['longitude'],
                        'city' => $data['city'] ?? 'Detected City',
                        'country' => $data['country_name'] ?? 'Detected Country',
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Log or ignore, fallback to backup
        }

        // Backup Geolocation using freeipapi.com
        try {
            if ($isLocal) {
                $response = Http::timeout(5)->get('https://freeipapi.com/api/json');
            } else {
                $response = Http::timeout(5)->get("https://freeipapi.com/api/json/{$ip}");
            }

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['latitude']) && isset($data['longitude'])) {
                    return response()->json([
                        'success' => true,
                        'latitude' => (float) $data['latitude'],
                        'longitude' => (float) $data['longitude'],
                        'city' => $data['cityName'] ?? 'Detected City',
                        'country' => $data['countryName'] ?? 'Detected Country',
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Both failed
        }

        return response()->json([
            'success' => false,
            'message' => 'Unable to detect location. Please enter details manually.',
        ], 422);
    }
}
