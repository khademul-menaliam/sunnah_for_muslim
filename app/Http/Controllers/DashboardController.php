<?php

namespace App\Http\Controllers;

use App\Models\Hadith;
use App\Models\PrayerLog;
use App\Models\PrayerTimesCache;
use App\Models\Sunnah;
use App\Models\SunnahLog;
use App\Services\IslamicCalculations;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected IslamicCalculations $calculations
    ) {}

    /**
     * Display today's dashboard.
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = Auth::user();
        $date = date('Y-m-d');

        // Load guest settings if user is not logged in
        $guestSettings = session()->get('guest_prayer_settings', []);

        // 1. Get today's prayer times
        $latitude = $user->latitude ?? $guestSettings['latitude'] ?? 23.8103;
        $longitude = $user->longitude ?? $guestSettings['longitude'] ?? 90.4125;
        $method = $user->prayer_calculation_method ?? $guestSettings['method'] ?? 'Karachi';
        $madhab = $user->madhab ?? $guestSettings['madhab'] ?? 'Hanafi';

        $cached = null;
        if ($user) {
            $cached = PrayerTimesCache::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->first();
        }

        if ($cached) {
            $timings = [
                'Fajr' => $cached->fajr_time,
                'Dhuhr' => $cached->dhuhr_time,
                'Asr' => $cached->asr_time,
                'Maghrib' => $cached->maghrib_time,
                'Isha' => $cached->isha_time,
            ];
        } else {
            $raw = $this->calculations->getPrayerTimes($latitude, $longitude, $date, $method, $madhab);
            $timings = [
                'Fajr' => $raw['fajr'],
                'Dhuhr' => $raw['dhuhr'],
                'Asr' => $raw['asr'],
                'Maghrib' => $raw['maghrib'],
                'Isha' => $raw['isha'],
            ];

            if ($user) {
                // Delete existing first to prevent unique constraint failures
                PrayerTimesCache::where('user_id', $user->id)
                    ->whereDate('date', $date)
                    ->delete();

                PrayerTimesCache::create([
                    'user_id' => $user->id,
                    'date' => $date,
                    'location' => ($user->city ?? 'Dhaka').', '.($user->country ?? 'Bangladesh'),
                    'fajr_time' => $raw['fajr'],
                    'dhuhr_time' => $raw['dhuhr'],
                    'asr_time' => $raw['asr'],
                    'maghrib_time' => $raw['maghrib'],
                    'isha_time' => $raw['isha'],
                    'sunrise_time' => $raw['sunrise'] ?? '05:30',
                    'sunset_time' => $raw['sunset'] ?? '18:40',
                    'calculation_method' => $method,
                ]);
            }
        }

        // 2. Determine Next Prayer & Countdown
        $currentTime = date('H:i');
        $nextPrayerName = 'Fajr';
        $nextPrayerTime = $timings['Fajr'];

        foreach ($timings as $name => $time) {
            if ($currentTime < $time) {
                $nextPrayerName = $name;
                $nextPrayerTime = $time;
                break;
            }
        }

        // 3. Get today's prayer logs
        $prayerLogs = [];
        if ($user) {
            $prayerLogs = PrayerLog::where('user_id', $user->id)
                ->where('date', $date)
                ->pluck('status', 'prayer_id')
                ->toArray();
        } else {
            // Guest session tracking support
            $sessionLogs = session()->get("prayer_logs.{$date}", []);
            foreach ($sessionLogs as $pId => $log) {
                $prayerLogs[(int) $pId] = $log['status'] ?? 'unlogged';
            }
        }

        // 4. Get today's Sunnah progress
        $totalSunnahs = Sunnah::count();
        $completedSunnahs = 0;
        $sunnahProgress = 0;

        if ($user && $totalSunnahs > 0) {
            $completedSunnahs = SunnahLog::where('user_id', $user->id)
                ->where('date', $date)
                ->where('completed', true)
                ->count();
            $sunnahProgress = round(($completedSunnahs / $totalSunnahs) * 100);
        } elseif ($totalSunnahs > 0) {
            // Guest session tracking support
            $completedSunnahs = count(session()->get("sunnah_logs.{$date}", []));
            $sunnahProgress = round(($completedSunnahs / $totalSunnahs) * 100);
        }

        // 5. Random Hadith of the Day (seeded hadiths)
        $dayOfYear = (int) date('z');
        $hadithCount = Hadith::count();
        $hadithOfDay = null;
        if ($hadithCount > 0) {
            $hadithId = ($dayOfYear % $hadithCount) + 1;
            $hadithOfDay = Hadith::find($hadithId) ?? Hadith::inRandomOrder()->first();
        }

        // 6. Quran Verse of the Day
        $quranVerses = [
            [
                'surah' => 'Al-Baqarah',
                'number' => '2:186',
                'arabic' => 'وَإِذَا سَأَلَكَ عِبَادِي عَنِّي فَإِنِّي قَرِيبٌ ۖ أُجِيبُ دَعْوَةَ الدَّاعِ إِذَا دَعَانِ',
                'translation' => 'And when My servants ask you concerning Me, indeed I am near. I respond to the invocation of the supplicant when he calls upon Me.',
            ],
            [
                'surah' => 'Al-Baqarah',
                'number' => '2:152',
                'arabic' => 'فَاذْكُرُونِي أَذْكُرْكُمْ وَاشْكُرُوا لِي وَلَا تَكْفُرُونِ',
                'translation' => 'So remember Me; I will remember you. And be grateful to Me and do not deny Me.',
            ],
            [
                'surah' => 'Al-Baqarah',
                'number' => '2:286',
                'arabic' => 'لَا يُكَلِّفُ اللَّهُ نَفْسًا إِلَّا وُسْعَهَا',
                'translation' => 'Allah does not burden a soul beyond that it can bear.',
            ],
            [
                'surah' => 'Ash-Sharh',
                'number' => '94:6',
                'arabic' => 'إِنَّ مَعَ الْعُسْرِ يُسْرًا',
                'translation' => 'Indeed, with hardship [will be] ease.',
            ],
            [
                'surah' => 'Az-Zumar',
                'number' => '39:53',
                'arabic' => 'قُلْ يَا عِبَادِيَ الَّذِينَ أَسْرَفُوا عَلَىٰ أَنفُسِهِمْ لَا تَقْنَطُوا مِن رَّحْمَةِ اللَّهِ',
                'translation' => 'Say, "O My servants who have transgressed against themselves, do not despair of the mercy of Allah. Indeed, Allah forgives all sins."',
            ],
            [
                'surah' => 'At-Talaq',
                'number' => '65:3',
                'arabic' => 'وَمَن يَتَوَكَّلْ عَلَى اللَّهِ فَهُوَ حَسْبُهُ',
                'translation' => 'And whoever relies upon Allah - then He is sufficient for him.',
            ],
            [
                'surah' => 'Taha',
                'number' => '20:46',
                'arabic' => 'لَا تَخَافَا ۖ إِنَّنِي مَعَكُمَا أَسْمَعُ وَأَرَىٰ',
                'translation' => 'Fear not. Indeed, I am with you both; I hear and I see.',
            ],
            [
                'surah' => 'Ibrahim',
                'number' => '14:7',
                'arabic' => 'لَئِن شَكَرْتُمْ لَأَزِيدَنَّكُمْ',
                'translation' => 'If you are grateful, I will surely increase you [in favor].',
            ],
            [
                'surah' => 'Al-Anfal',
                'number' => '8:33',
                'arabic' => 'وَمَا كَانَ اللَّهُ مُعَذِّبَهُمْ وَهُمْ يَسْتَغْفِرُونَ',
                'translation' => 'And Allah would not punish them while they seek forgiveness.',
            ],
            [
                'surah' => 'Al-Imran',
                'number' => '3:139',
                'arabic' => 'وَلَا تَهِنُوا وَلَا تَحْزَنُوا وَأَنتُمُ الْأَعْلَوْنَ إِن كُنتُم مُّؤْمِنِينَ',
                'translation' => 'So do not weaken and do not grieve, and you will be superior if you are [true] believers.',
            ],
        ];
        $verseIdx = $dayOfYear % count($quranVerses);
        $quranVerse = $quranVerses[$verseIdx];

        $dashboardData = [
            'timings' => $timings,
            'next_prayer' => [
                'name' => $nextPrayerName,
                'time' => $nextPrayerTime,
            ],
            'prayer_logs' => $prayerLogs,
            'sunnah' => [
                'total' => $totalSunnahs,
                'completed' => $completedSunnahs,
                'percentage' => $sunnahProgress,
            ],
            'hadith_of_day' => $hadithOfDay,
            'quran_verse' => $quranVerse,
        ];

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'data' => $dashboardData,
            ]);
        }

        return view('dashboard', compact('timings', 'nextPrayerName', 'nextPrayerTime', 'prayerLogs', 'totalSunnahs', 'completedSunnahs', 'sunnahProgress', 'hadithOfDay', 'quranVerse'));
    }
}
