<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'features',
        'img_path',
        'website_url',
        'github_url',
        'sort_order',
        'published_at',
    ];

    /**
     * Public URL of the work's image.
     *
     * Seeded works use absolute public paths ("/images/x.png") or full URLs;
     * images uploaded in the admin are stored on the public disk
     * ("img_paths/x.png") and served through the /storage symlink.
     */
    public function imageUrl(): string
    {
        $path = (string) $this->img_path;

        if (str_starts_with($path, '/') || preg_match('#^https?://#', $path)) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }
}
