<?php

declare(strict_types=1);

namespace ShlinkioTest\Shlink\Core\RedirectRule\Model;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Shlinkio\Shlink\Core\RedirectRule\Model\RedirectConditionType;

class RedirectConditionTypeTest extends TestCase
{
    #[Test]
    #[TestWith([RedirectConditionType::QUERY_PARAM, '', false])]
    #[TestWith([RedirectConditionType::QUERY_PARAM, 'foo', true])]
    #[TestWith([RedirectConditionType::ANY_VALUE_QUERY_PARAM, '', true])]
    #[TestWith([RedirectConditionType::ANY_VALUE_QUERY_PARAM, 'foo', true])]
    #[TestWith([RedirectConditionType::VALUELESS_QUERY_PARAM, '', true])]
    #[TestWith([RedirectConditionType::VALUELESS_QUERY_PARAM, 'foo', true])]
    public function isValidFailsForEmptyQueryParams(
        RedirectConditionType $conditionType,
        string $value,
        bool $expectedIsValid,
    ): void {
        self::assertEquals($expectedIsValid, $conditionType->isValid($value));
    }

    #[Test]
    #[TestWith([RedirectConditionType::BEFORE_DATE, '2025-01-01T00:00:00+00:00', true])]
    #[TestWith([RedirectConditionType::BEFORE_DATE, '2025-01-01T00:00:00Z', true])]
    #[TestWith([RedirectConditionType::BEFORE_DATE, '2025-01-01', true])]
    #[TestWith([RedirectConditionType::BEFORE_DATE, 'not-a-date', false])]
    #[TestWith([RedirectConditionType::BEFORE_DATE, '2030-13-45', false])]
    #[TestWith([RedirectConditionType::BEFORE_DATE, '2025-02-30', false])]
    #[TestWith([RedirectConditionType::BEFORE_DATE, '', false])]
    #[TestWith([RedirectConditionType::BEFORE_DATE, '   ', false])]
    #[TestWith([RedirectConditionType::AFTER_DATE, '2025-01-01T00:00:00+00:00', true])]
    #[TestWith([RedirectConditionType::AFTER_DATE, '2025-01-01', true])]
    #[TestWith([RedirectConditionType::AFTER_DATE, 'not-a-date', false])]
    #[TestWith([RedirectConditionType::AFTER_DATE, '2030-13-45', false])]
    #[TestWith([RedirectConditionType::AFTER_DATE, '2025-02-30', false])]
    #[TestWith([RedirectConditionType::AFTER_DATE, '', false])]
    public function isValidValidatesDateConditions(
        RedirectConditionType $conditionType,
        string $value,
        bool $expectedIsValid,
    ): void {
        self::assertEquals($expectedIsValid, $conditionType->isValid($value));
    }
}
