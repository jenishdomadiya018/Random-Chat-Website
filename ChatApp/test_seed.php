<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::firstOrCreate(['email' => 'test@test.com'], ['name' => 'Agent Test', 'password' => bcrypt('password')]);
$partner = \App\Models\User::firstOrCreate(['email' => 'partner@test.com'], ['name' => 'Partner Test', 'password' => bcrypt('password')]);

$chat = \App\Models\Chat::create(['user1_id' => $user->id, 'user2_id' => $partner->id, 'status' => 'active']);
$msg = \App\Models\Message::create(['chat_id' => $chat->id, 'sender_id' => $user->id, 'message' => 'Hello this is a test message.']);

echo "Seeded successfully. Log in as test@test.com / password\n";
