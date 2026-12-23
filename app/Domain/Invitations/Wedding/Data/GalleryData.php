<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class GalleryData
{
    /** @param  list<GalleryPhotoData>  $photos */
    public function __construct(
        private bool $enabled,
        public array $photos,
        public ?string $youtubeUrl,
    ) {}

    public function isVisible(): bool
    {
        return $this->enabled && ($this->photos !== [] || $this->youtubeUrl !== null);
    }
}
