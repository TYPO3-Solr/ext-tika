<?php

declare(strict_types=1);

namespace ApacheSolrForTypo3\Tika\Tests\Integration\Service\Extractor;

/*
 * This file is part of the TYPO3 CMS project.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * The TYPO3 project - inspiring people to share!
 */

use ApacheSolrForTypo3\Tika\Service\Extractor\LanguageDetector;
use ApacheSolrForTypo3\Tika\Service\Extractor\MetaDataExtractor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Resource\Index\ExtractorRegistry;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * TYPO3 takes the metadata extractors from the container, which sets the logger of autowired services only.
 *
 * @see https://github.com/TYPO3-Solr/ext-tika/issues/272
 */
class ExtractorLoggerTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'typo3conf/ext/tika',
    ];

    protected array $coreExtensionsToLoad = [
        'typo3/cms-filemetadata',
        'typo3/cms-reports',
    ];

    public static function extractorsDataProvider(): iterable
    {
        yield 'MetaDataExtractor' => [MetaDataExtractor::class];
        yield 'LanguageDetector' => [LanguageDetector::class];
    }

    #[Test]
    #[DataProvider('extractorsDataProvider')]
    public function extractorRegisteredInTypo3HasLogger(string $extractorClass): void
    {
        $extractors = array_values(array_filter(
            $this->get(ExtractorRegistry::class)->getExtractors(),
            static fn(object $extractor): bool => $extractor::class === $extractorClass,
        ));
        self::assertCount(1, $extractors, $extractorClass . ' must be registered as metadata extractor.');

        $logger = (fn(): ?LoggerInterface => $this->logger)->call($extractors[0]);

        self::assertInstanceOf(LoggerInterface::class, $logger);
    }
}
