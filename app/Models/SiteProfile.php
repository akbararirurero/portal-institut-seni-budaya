<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution_name',
        'history',
        'description',
        'vision',
        'mission',
        'welcome_message',
        'logo',
        'contact_email',
        'contact_phone',
        'address',
    ];

    public static function current(): ?self
    {
        return static::query()->first();
    }

    public function missionPoints(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->mission))
            ->map(fn (string $line) => trim(ltrim($line, "-•* \t")))
            ->filter()
            ->values()
            ->all();
    }
}
