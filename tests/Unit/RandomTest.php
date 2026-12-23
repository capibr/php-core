<?php

declare(strict_types=1);

use Capibr\Core\Support\Random;

afterEach(function () {
    Random::useSource(null);
});

describe(Random::class, function () {
    it('randomInt() stays in the inclusive range and reaches both ends', function () {
        $seen = [];
        for ($i = 0; $i < 2000; $i++) {
            $n = Random::randomInt(0, 9);
            expect($n)->toBeGreaterThanOrEqual(0)->toBeLessThanOrEqual(9);
            $seen[$n] = true;
        }

        expect(count($seen))->toBe(10);
    });

    it('randomInt() returns min when the range has one value', function () {
        expect(Random::randomInt(4, 4))->toBe(4);
    });

    it('randomInt() asks the source set by useSource()', function () {
        $calls = [];
        Random::useSource(function (int $min, int $max) use (&$calls): int {
            $calls[] = [$min, $max];

            return 42;
        });

        expect(Random::randomInt(3, 7))->toBe(42)
            ->and($calls)->toBe([[3, 7]]);
    });

    it('useSource(null) restores random_int()', function () {
        Random::useSource(fn (int $min, int $max): int => 42);
        Random::useSource(null);

        expect(Random::randomInt(0, 9))->toBeLessThanOrEqual(9);
    });

    it('randomDigits() returns exactly $length digits', function () {
        expect(Random::randomDigits(9))->toMatch('/^\d{9}$/')
            ->and(Random::randomDigits(1))->toMatch('/^\d$/')
            ->and(Random::randomDigits(0))->toBe('');
    });

    it('randomDigits() keeps the prefix and fills up to $length in total', function () {
        expect(Random::randomDigits(8, '78'))->toMatch('/^78\d{6}$/')
            ->and(Random::randomDigits(2, '78'))->toBe('78')
            ->and(Random::randomDigits(1, '78'))->toBe('78');
    });

    it('randomDigits() draws each digit with randomInt(0, 9)', function () {
        $calls = [];
        Random::useSource(function (int $min, int $max) use (&$calls): int {
            $calls[] = [$min, $max];

            return count($calls);
        });

        expect(Random::randomDigits(5, '7'))->toBe('71234')
            ->and($calls)->toBe([[0, 9], [0, 9], [0, 9], [0, 9]]);
    });
});
