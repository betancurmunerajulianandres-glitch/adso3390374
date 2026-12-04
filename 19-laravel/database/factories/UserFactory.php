<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Cuenta cuántas fotos se han descargado (máximo 50).
     */
    protected static int $photoCount = 0;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Primero se elige el género
        $gender = fake()->randomElement(['Male', 'Female']);
        $fakerGender = $gender === 'Male' ? 'male' : 'female';

        return [
            'document' => fake()->unique()->numerify('75######'),
            // 2. El nombre coincide con el género
            'fullname' => fake()->firstName($fakerGender) . ' ' . fake()->lastName(),
            'gender' => $gender,
            'birthdate' => fake()->date('Y-m-d'),
            // 3. La foto coincide con el género
            'photo' => $this->downloadPhoto($gender),
            'phone' => fake()->numerify('320#######'),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('12345'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Descarga una foto según el género, la guarda en public/images
     * y devuelve la URL completa. Solo descarga para los primeros 50.
     */
    private function downloadPhoto(string $gender): string
    {
        // A partir del usuario 51 ya no se descarga foto
        if (self::$photoCount >= 50) {
            return asset('images/no-photo.png');
        }

        $folder   = $gender === 'Male' ? 'men' : 'women';
        $number   = fake()->numberBetween(0, 99);
        $fileName = "{$folder}_{$number}.jpg";
        $dir      = public_path('images');
        $fullPath = "{$dir}/{$fileName}";

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Solo descarga si la foto aún no existe
        if (!file_exists($fullPath)) {
            try {
                $response = Http::timeout(15)
                    ->get("https://randomuser.me/api/portraits/{$folder}/{$number}.jpg");

                if (!$response->successful()) {
                    return asset('images/no-photo.png');
                }

                file_put_contents($fullPath, $response->body());
            } catch (\Throwable $e) {
                return asset('images/no-photo.png');
            }
        }

        self::$photoCount++;

        // Ej: http://127.0.0.1:8000/images/men_23.jpg
        return asset("images/{$fileName}");
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}