<?php

declare(strict_types=1);

namespace Gemini\Data;

use Gemini\Contracts\Arrayable;
use Gemini\Enums\ImageConfigResolution;

/**
 * Config for image generation features.
 *
 * https://ai.google.dev/api/generate-content#ImageConfig
 */
final class ImageConfig implements Arrayable
{
    /**
     * @param  string  $aspectRatio  The aspect ratio of the image to generate. Supported aspect ratios: 1:1, 2:3, 3:2, 3:4, 4:3, 9:16, 16:9, 21:9. If not specified, the model will choose a default aspect ratio based on any reference images provided.
     * @param  ImageConfigResolution  $resolution  The resolution of the image to generate. If not specified, the default resolution is 1K.
     */
    public function __construct(
        public readonly string $aspectRatio,
        public readonly ImageConfigResolution $resolution = ImageConfigResolution::ONE_K,
    ) {}

    /**
     * @param  array{ aspectRatio: string, resolution: string }  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            aspectRatio: $attributes['aspectRatio'],
            resolution: ImageConfigResolution::from($attributes['resolution']),
        );
    }

    public function toArray(): array
    {
        return [
            'aspectRatio' => $this->aspectRatio,
            'resolution' => $this->resolution->value,
        ];
    }
}
