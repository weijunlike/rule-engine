<?php

namespace Mcjy\RuleEngine;

use Mcjy\RuleEngine\Contracts\PromotionCalculatorInterface;
use Mcjy\RuleEngine\Contracts\PromotionRuleInterface;
use Mcjy\RuleEngine\Models\Cart;
use Mcjy\RuleEngine\Models\User;
use Mcjy\RuleEngine\Calculators\IndependentCalculator;
use Mcjy\RuleEngine\Calculators\SequentialCalculator;
use Mcjy\RuleEngine\Calculators\LockCalculator;

/**
 * 促销引擎类
 * @package Mcjy\RuleEngine
 */
class PromotionEngine
{

    protected array $rules = [];

    protected PromotionCalculatorInterface $calculator;

    public function __construct()
    {
        $this->calculator = new IndependentCalculator();
    }

    public function setMode(string $mode): PromotionCalculatorInterface
    {
        switch ($mode) {
            case 'independent':
                $this->calculator = new IndependentCalculator();
                return $this->calculator;
            case 'sequential':
                $this->calculator = new SequentialCalculator();
                return $this->calculator;
            case 'lock':
                $this->calculator = new LockCalculator();
                return $this->calculator;
            default:
                throw new \InvalidArgumentException("未知模式: $mode");
        }
    }

    public function addRule(PromotionRuleInterface $rule): self
    {
        $this->rules[] = $rule;
        return $this;
    }

    public function calculate(Cart $cart, User $user): array
    {
        return $this->calculator->calculate($cart, $user, $this->rules);
    }
}
