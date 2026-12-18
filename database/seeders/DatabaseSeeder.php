<?php

namespace Database\Seeders;

use App\Enums\AnswerStatus;
use App\Models\Prompt;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create(['name' => 'admin', 'email' => 'admin@nia.test']);
        $admin->forceFill(['role' => 'admin'])->save();

        $player = User::factory()->create(['name' => 'joueur', 'email' => 'joueur@nia.test']);

        $prompt = Prompt::create([
            'user_id' => $player->id,
            'original_text' => "C'est quoi Laravel ?",
            'normalized_text' => 'c est quoi laravel',
        ]);

        $prompt->answers()->create([
            'user_id' => $player->id,
            'body' => 'Un framework PHP.',
            'status' => AnswerStatus::Validated,
            'validated_at' => now(),
        ]);
    }
}
