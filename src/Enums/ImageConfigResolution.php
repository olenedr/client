<?php

namespace Gemini\Enums;

/**
 * Supported resolutions for image generation.
 *
 * https://ai.google.dev/api/generate-content#ImageConfig
 */
enum ImageConfigResolution: string
{
    /**
     * 1K
     */
    case ONE_K = '1K';

    /**
     * 2K
     */
    case TWO_K = '2K';

    /**
     * 4K
     */
    case FOUR_K = '4K';
}