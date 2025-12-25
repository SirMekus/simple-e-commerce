<?php

namespace App\Models;

use App\Enums\Currency;
use App\Enums\MediaCollection;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = ['name', 'price', 'quantity'];

    protected function casts(): array
    {
        return [
            'currency' => Currency::class,
        ];
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')->format('webp');
    }

    public function deleteOriginalMediaIfWebpExists(): void
    {
        foreach ($this->media as $media) {
            $disk = Storage::disk($media->disk);

            // Paths relative to the disk's root
            $originalPath = $media->getPath();
            $webpPath = $media->getPath('webp');

            // Check if both original and .webp conversion exist
            if (!$disk->exists($webpPath) || !$disk->exists($originalPath)) {
                continue;
            }

            // Target new path: move .webp from conversions/ to root folder
            $rootDir = dirname($originalPath);
            $newFileName = pathinfo($originalPath, PATHINFO_FILENAME) . '.webp';
            $newPath = rtrim($rootDir, '/') . '/' . $newFileName;

            // Move the .webp file out of conversions directory
            $disk->move($webpPath, $newPath);

            // Delete the original image
            $disk->delete($originalPath);

            // Update the media record
            $media->file_name = basename($newPath);
            $media->mime_type = $disk->mimeType($newPath);
            $media->generated_conversions = [];
            $media->save();
        }
    }

    public function image(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->getFirstMediaUrl(MediaCollection::PRODUCTS->value);
            }
        );
    }

    public function price(): Attribute
	{
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => $value * 100,
        );
	}

    protected function priceFormatted(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                return $this->currency->symbol().number_format($this->price, 2);
            },
        );
    }
}
