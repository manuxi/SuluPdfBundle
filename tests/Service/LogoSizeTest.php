<?php

declare(strict_types=1);

namespace Manuxi\SuluPdfBundle\Tests\Service;

use Manuxi\SuluPdfBundle\Service\PdfRenderer;
use PHPUnit\Framework\TestCase;

/**
 * The logo sits between the top margin (10 mm) and the rule (22 mm): logo_width is the largest width, 10 mm the
 * largest height, the aspect ratio stays.
 */
class LogoSizeTest extends TestCase
{
    public function testAWideLogoGetsTheConfiguredWidth(): void
    {
        // 1000 x 200 px at 50 mm: 50 x 10 mm
        $this->assertSame([50.0, 10.0], PdfRenderer::fitLogo(1000, 200, 50.0));
    }

    public function testAFlatLogoKeepsItsWidth(): void
    {
        [$width, $height] = PdfRenderer::fitLogo(1000, 100, 50.0);

        $this->assertSame(50.0, $width);
        $this->assertEqualsWithDelta(5.0, $height, 0.0001);
    }

    public function testATallLogoIsLimitedToTenMillimetres(): void
    {
        // square at 50 mm would be 50 mm high and run through the rule
        [$width, $height] = PdfRenderer::fitLogo(400, 400, 50.0);

        $this->assertSame(PdfRenderer::LOGO_MAX_HEIGHT, $height);
        $this->assertEqualsWithDelta(10.0, $width, 0.0001);
    }

    public function testTheAspectRatioStays(): void
    {
        [$width, $height] = PdfRenderer::fitLogo(300, 200, 50.0);

        $this->assertEqualsWithDelta(300 / 200, $width / $height, 0.0001);
        $this->assertLessThanOrEqual(PdfRenderer::LOGO_MAX_HEIGHT, $height);
    }
}
