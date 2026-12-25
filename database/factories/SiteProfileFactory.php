<?php

namespace Database\Factories;

use App\Models\SiteProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteProfile>
 */
class SiteProfileFactory extends Factory
{
    protected $model = SiteProfile::class;

    public function definition(): array
    {
        return [
            'institution_name' => 'Institut Seni dan Budaya',
            'history' => fake()->paragraphs(3, true),
            'description' => fake()->paragraph(),
            'vision' => 'Menjadi pusat pendidikan seni dan budaya yang unggul, adaptif, dan berdaya saing global.',
            'mission' => "Menyelenggarakan pendidikan seni yang berkualitas.\nMengembangkan penelitian dan kekayaan budaya Nusantara.\nMelayani masyarakat melalui seni dan budaya.",
            'welcome_message' => fake()->paragraphs(2, true),
            'logo' => null,
            'contact_email' => 'info@institutsenibudaya.ac.id',
            'contact_phone' => '(022) 1234 5678',
            'address' => 'Jalan Budaya Nusantara No. 7, Bandung, Jawa Barat',
        ];
    }
}
