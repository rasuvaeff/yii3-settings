<?php

declare(strict_types=1);

namespace Rasuvaeff\Yii3Settings\Tests;

use Rasuvaeff\PropertyTesting\Sim\Faults;
use Rasuvaeff\PropertyTesting\Sim\FaultSweep;
use Rasuvaeff\PropertyTesting\Sim\SimulationViolation;
use Rasuvaeff\Yii3Settings\CachedSettingsProvider;
use Rasuvaeff\Yii3Settings\SettingDefinition;
use Rasuvaeff\Yii3Settings\SettingType;
use Rasuvaeff\Yii3Settings\Tests\Support\FaultyCache;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Test;
use Yiisoft\Test\Support\SimpleCache\MemorySimpleCache;

/**
 * Fails every cache call in turn, before and after its effect.
 */
#[Test]
#[Covers(CachedSettingsProvider::class)]
final class CachedSettingsProviderFaultSweepTest
{
    public function aCacheFailureBreaksNeitherReadsNorWrites(): void
    {
        $report = (new FaultSweep(depth: 2))->run(static function (Faults $faults): void {
            $inner = new FakeWritableSettingsProvider(values: ['mail.from' => 'old@example.com']);
            $provider = new CachedSettingsProvider(
                inner: $inner,
                cache: new FaultyCache(new MemorySimpleCache(), $faults),
                definitions: ['mail.from' => new SettingDefinition(key: 'mail.from', type: SettingType::String)],
            );

            self::check($provider->get('mail.from') === 'old@example.com', 'the first read is wrong');
            self::check($provider->get('mail.from') === 'old@example.com', 'the cached read is wrong');

            $provider->set('mail.from', 'new@example.com');
            self::check($inner->values() === ['mail.from' => 'new@example.com'], 'the write is lost');

            // an entry the cache failed to delete may be served until its TTL expires
            $stale = \in_array('cache.delete', $faults->fired(), strict: true);
            $value = $provider->get('mail.from');
            self::check($value === 'new@example.com' || $stale, 'a stale value after a write');

            $provider->remove('mail.from');
            self::check($inner->values() === [], 'the removal is lost');
        });

        Assert::same($report->operations, ['cache.get', 'cache.set', 'cache.delete']);
    }

    private static function check(bool $holds, string $violation): void
    {
        if (!$holds) {
            throw new SimulationViolation($violation);
        }
    }
}
