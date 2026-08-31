<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model {
    protected $fillable = [
        'name',
        'address',
        'price',
        'type',
        'category_id',
        'facilities',
        'description',
        'rules',
        'is_available',
        'image',
        'images'
    ];

    protected $casts = [
        'images' => 'array',
        'is_available' => 'boolean'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function bookings() {
        return $this->hasMany(Booking::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class)->latest();
    }

    /**
     * Get list of all available images from gambarkossementara
     */
    public static function getLocalImages(): array {
        $folder = public_path('gambarkossementara');
        if (is_dir($folder)) {
            $files = glob($folder . '/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
            if (!empty($files)) {
                natsort($files);
                return array_values(array_map('basename', $files));
            }
        }
        return [
            'WhatsApp Image 2026-08-19 at 17.55.27.jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.27 (1).jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.28.jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.28 (1).jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.28 (2).jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.29.jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.29 (1).jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.29 (2).jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.30.jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.30 (1).jpeg',
            'WhatsApp Image 2026-08-19 at 17.55.31.jpeg',
        ];
    }

    /**
     * Get primary image URL based on ID from gambarkossementara
     */
    public function getPhotoUrlAttribute(): string {
        if (!empty($this->attributes['image'])) {
            $img = $this->attributes['image'];
            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                return $img;
            }
            return asset($img);
        }

        if (!empty($this->images) && is_array($this->images) && count($this->images) > 0) {
            $first = $this->images[0];
            if (str_starts_with($first, 'http://') || str_starts_with($first, 'https://')) {
                return $first;
            }
            return asset($first);
        }

        $images = self::getLocalImages();
        if (!empty($images)) {
            $index = (($this->id ?? 1) - 1) % count($images);
            if ($index < 0) $index = 0;
            return asset('gambarkossementara/' . rawurlencode($images[$index]));
        }

        return asset('gambarkossementara/' . rawurlencode('WhatsApp Image 2026-08-19 at 17.55.27.jpeg'));
    }

    /**
     * Get secondary image URL (for room options / extra views)
     */
    public function getSecondaryPhotoUrlAttribute(): string {
        if (!empty($this->images) && is_array($this->images) && count($this->images) > 1) {
            $second = $this->images[1];
            return str_starts_with($second, 'http') ? $second : asset($second);
        }

        $images = self::getLocalImages();
        if (!empty($images)) {
            $index = (($this->id ?? 1)) % count($images);
            return asset('gambarkossementara/' . rawurlencode($images[$index]));
        }

        return $this->photo_url;
    }

    /**
     * Get list of gallery photos for this kost
     */
    public function getGalleryPhotosAttribute(): array {
        if (!empty($this->images) && is_array($this->images) && count($this->images) > 0) {
            return array_map(function($img) {
                return (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) ? $img : asset($img);
            }, $this->images);
        }

        if (!empty($this->attributes['image'])) {
            return [$this->photo_url];
        }

        $images = self::getLocalImages();
        if (empty($images)) {
            return [$this->photo_url];
        }

        $count = count($images);
        $start = (($this->id ?? 1) - 1) % $count;
        $gallery = [];
        for ($i = 0; $i < min(5, $count); $i++) {
            $idx = ($start + $i) % $count;
            $gallery[] = asset('gambarkossementara/' . rawurlencode($images[$idx]));
        }
        return $gallery;
    }

    /**
     * Get array of facilities
     */
    public function getFacilitiesListAttribute(): array {
        if (empty($this->facilities)) {
            return ['Kasur', 'Lemari', 'WiFi'];
        }
        return array_map('trim', explode(',', $this->facilities));
    }

    /**
     * Get array of rules and housing regulations
     */
    public function getRulesListAttribute(): array {
        $rawRules = !empty($this->rules) ? trim($this->rules) : null;

        // Fallback to description if rules is not set
        if (empty($rawRules) && !empty($this->description)) {
            $rawRules = trim($this->description);
        }

        if (empty($rawRules)) {
            return [
                'Tamu menginap wajib konfirmasi kepada pengelola/penjaga kost.',
                'Dilarang merokok di dalam kamar ber-AC.',
                'Menjaga ketenangan bersama di atas pukul 22.00 WIB.',
                'Parkir kendaraan roda dua & empat pada area yang telah ditentukan.'
            ];
        }

        // Split by newlines or semicolons
        $lines = preg_split('/\r\n|\r|\n|;/', $rawRules);
        $cleaned = [];
        foreach ($lines as $line) {
            $line = trim($line);
            // Remove leading bullet points, hyphens, numbers
            $line = preg_replace('/^(\d+[\.\)]|\-|\*|•)\s*/u', '', $line);
            $line = trim($line);
            if (!empty($line)) {
                $cleaned[] = $line;
            }
        }

        return !empty($cleaned) ? $cleaned : [
            'Tamu menginap wajib konfirmasi kepada pengelola/penjaga kost.',
            'Dilarang merokok di dalam kamar ber-AC.',
            'Menjaga ketenangan bersama di atas pukul 22.00 WIB.',
            'Parkir kendaraan roda dua & empat pada area yang telah ditentukan.'
        ];
    }

    /**
     * Dynamic rating score calculated from real reviews
     */
    public function getRatingScoreAttribute(): string {
        if ($this->relationLoaded('reviews')) {
            $avg = $this->reviews->avg('rating');
            if ($avg) {
                return number_format($avg, 1, '.', '');
            }
        } else {
            $avg = $this->reviews()->avg('rating');
            if ($avg) {
                return number_format($avg, 1, '.', '');
            }
        }
        return '5.0';
    }

    /**
     * Dynamic review count
     */
    public function getReviewCountAttribute(): int {
        if ($this->relationLoaded('reviews')) {
            return $this->reviews->count();
        }
        return $this->reviews()->count();
    }

    /**
     * Get breakdown of ratings (5, 4, 3, 2, 1 stars) with count and percentage
     */
    public function getRatingBreakdownAttribute(): array {
        $reviews = $this->relationLoaded('reviews') ? $this->reviews : $this->reviews()->get();
        $total = $reviews->count();
        $breakdown = [];

        for ($star = 5; $star >= 1; $star--) {
            $count = $reviews->where('rating', $star)->count();
            $percentage = $total > 0 ? round(($count / $total) * 100) : 0;
            $breakdown[$star] = [
                'count' => $count,
                'percentage' => $percentage,
            ];
        }

        return $breakdown;
    }

    /**
     * Get review given by a specific user
     */
    public function userReview($userId) {
        if (!$userId) return null;
        if ($this->relationLoaded('reviews')) {
            return $this->reviews->firstWhere('user_id', $userId);
        }
        return $this->reviews()->where('user_id', $userId)->first();
    }
}