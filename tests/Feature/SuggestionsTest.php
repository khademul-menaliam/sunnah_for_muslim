<?php

use App\Models\Suggestion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('guest can submit an anonymous suggestion', function () {
    $response = $this->post('/suggestions', [
        'message' => 'This is a fantastic improvement suggestion for the prayer times app!',
    ]);

    $response->assertStatus(302);
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('suggestions', [
        'email' => null,
        'message' => 'This is a fantastic improvement suggestion for the prayer times app!',
    ]);
});

test('guest can submit a suggestion with email', function () {
    $response = $this->post('/suggestions', [
        'email' => 'user@example.com',
        'message' => 'Please add dark mode toggle directly to the front page header.',
    ]);

    $response->assertStatus(302);
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('suggestions', [
        'email' => 'user@example.com',
        'message' => 'Please add dark mode toggle directly to the front page header.',
    ]);
});

test('submitting invalid suggestion triggers validation errors', function () {
    // Too short message (less than 5 characters)
    $response = $this->post('/suggestions', [
        'message' => 'Hi',
    ]);

    $response->assertStatus(302);
    $response->assertSessionHasErrors(['message']);
});

test('submitting more than 10 suggestions per hour from same IP triggers rate limit', function () {
    $ip = '127.0.0.1';

    // Seed 10 existing suggestions from this IP in the last hour
    for ($i = 0; $i < 10; $i++) {
        Suggestion::create([
            'email' => "user{$i}@example.com",
            'message' => "This is suggestion number {$i} from this user.",
            'ip_address' => $ip,
        ]);
    }

    $response = $this->withServerVariables(['REMOTE_ADDR' => $ip])
        ->post('/suggestions', [
            'message' => 'This is the 11th suggestion from the same IP address.',
        ]);

    $response->assertStatus(302);
    $response->assertSessionHasErrors(['suggestion_limit']);
});

test('guest can submit suggestion with reference image', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('reference.png');

    $response = $this->post('/suggestions', [
        'message' => 'This is a suggestion with a screenshot attachment for reference.',
        'image' => $file,
    ]);

    $response->assertStatus(302);
    $response->assertSessionHas('success');

    $suggestion = Suggestion::latest()->first();
    expect($suggestion->image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($suggestion->image_path);
});
