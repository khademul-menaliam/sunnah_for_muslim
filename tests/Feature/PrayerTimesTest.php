<?php

use App\Models\PrayerTimesCache;
use App\Models\User;
use App\Services\IslamicCalculations;
use Illuminate\Support\Facades\Http;

test('guest can access prayer times calculator with default settings', function () {
    $response = $this->get('/prayer-times');

    $response->assertStatus(200);
    $response->assertSee('Prayer Times Calculator');
    $response->assertSee('Dhaka');
    $response->assertSee('Bangladesh');
});

test('guest setting updates are persisted in session', function () {
    $response = $this->get('/prayer-times?city=London&country=United Kingdom&lat=51.5074&lng=-0.1278&method=MWL&madhab=Standard');

    $response->assertStatus(200);
    $this->assertEquals('London', session('guest_prayer_settings.city'));
    $this->assertEquals('United Kingdom', session('guest_prayer_settings.country'));
    $this->assertEquals(51.5074, session('guest_prayer_settings.latitude'));
    $this->assertEquals(-0.1278, session('guest_prayer_settings.longitude'));
    $this->assertEquals('MWL', session('guest_prayer_settings.method'));
    $this->assertEquals('Standard', session('guest_prayer_settings.madhab'));
});

test('logged in user has their location and school updated automatically when submitted', function () {
    $user = User::factory()->create([
        'city' => 'Dhaka',
        'country' => 'Bangladesh',
        'latitude' => 23.8103,
        'longitude' => 90.4125,
        'prayer_calculation_method' => 'Karachi',
        'madhab' => 'Hanafi',
    ]);

    $response = $this->actingAs($user)
        ->get('/prayer-times?city=Cairo&country=Egypt&lat=30.0444&lng=31.2357&method=Egypt&madhab=Standard');

    $response->assertStatus(200);

    // Assert user model was updated
    $user->refresh();
    $this->assertEquals('Cairo', $user->city);
    $this->assertEquals('Egypt', $user->country);
    $this->assertEquals(30.0444, $user->latitude);
    $this->assertEquals(31.2357, $user->longitude);
    $this->assertEquals('Egypt', $user->prayer_calculation_method);
    $this->assertEquals('Standard', $user->madhab);
});

test('submitting a location change invalidates the database cache', function () {
    $user = User::factory()->create();
    $date = date('Y-m-d');

    // Seed dummy cached record for today
    PrayerTimesCache::create([
        'user_id' => $user->id,
        'date' => $date,
        'location' => 'Dhaka, Bangladesh',
        'fajr_time' => '04:30',
        'dhuhr_time' => '12:00',
        'asr_time' => '15:30',
        'maghrib_time' => '18:30',
        'isha_time' => '19:45',
        'sunrise_time' => '05:30',
        'sunset_time' => '18:40',
        'calculation_method' => 'Karachi',
    ]);

    $this->assertTrue(PrayerTimesCache::where('user_id', $user->id)->whereDate('date', $date)->exists());

    // Submit location change
    $response = $this->actingAs($user)
        ->get('/prayer-times?city=Medina&country=Saudi Arabia&lat=24.5247&lng=39.5692&method=Makkah&madhab=Standard');

    $response->assertStatus(200);

    // Old cache should be gone or replaced with new values
    $cache = PrayerTimesCache::where('user_id', $user->id)->first();
    $this->assertNotNull($cache);
    $this->assertEquals('Medina, Saudi Arabia', $cache->location);
    $this->assertEquals('Makkah', $cache->calculation_method);
});

test('islamic calculations service correctly estimates prayer times offline', function () {
    $calc = new IslamicCalculations;
    $times = $calc->getPrayerTimes(21.4225, 39.8262, '2026-05-31', 'Makkah', 'Standard');

    $this->assertArrayHasKey('fajr', $times);
    $this->assertArrayHasKey('dhuhr', $times);
    $this->assertArrayHasKey('asr', $times);
    $this->assertArrayHasKey('maghrib', $times);
    $this->assertArrayHasKey('isha', $times);
    $this->assertArrayHasKey('sunrise', $times);
    $this->assertArrayHasKey('sunset', $times);
});

test('server side detect location endpoint returns correct structure', function () {
    Http::fake([
        'https://ipapi.co/*' => Http::response([
            'latitude' => 51.5074,
            'longitude' => -0.1278,
            'city' => 'London',
            'country_name' => 'United Kingdom',
        ], 200),
    ]);

    $response = $this->get('/prayer-times/detect');

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
        'latitude' => 51.5074,
        'longitude' => -0.1278,
        'city' => 'London',
        'country' => 'United Kingdom',
    ]);
});
