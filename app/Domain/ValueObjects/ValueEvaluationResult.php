<?php

namespace App\Domain\ValueObjects;

readonly class ValueEvaluationResult
{
    /**
     * @param array<string> $topics
     */
    public function __construct(
        private bool $hasValue,
        private float $score,
        private string $reason,
        private array $topics = [],
        private bool $containsActionableInfo = false
    ) {
        if ($this->score < 0 || $this->score > 1) {
            throw new \InvalidArgumentException('Score must be between 0 and 1');
        }
    }

    public function hasValue(): bool
    {
        return $this->hasValue;
    }

    public function score(): float
    {
        return $this->score;
    }

    public function reason(): string
    {
        return $this->reason;
    }

    /**
     * @return array<string>
     */
    public function topics(): array
    {
        return $this->topics;
    }

    public function containsActionableInfo(): bool
    {
        return $this->containsActionableInfo;
    }

    public static function noValue(string $reason): self
    {
        return new self(
            hasValue: false,
            score: 0.0,
            reason: $reason,
            topics: [],
            containsActionableInfo: false
        );
    }

    public static function withValue(float $score, string $reason, array $topics = [], bool $containsActionableInfo = false): self
    {
        return new self(
            hasValue: true,
            score: $score,
            reason: $reason,
            topics: $topics,
            containsActionableInfo: $containsActionableInfo
        );
    }
}
