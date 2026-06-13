<?php

namespace Mcjy\RuleEngine\Contracts;

use Mcjy\RuleEngine\Models\Cart;
use Mcjy\RuleEngine\Models\User;

interface PromotionCalculatorInterface
{
    /**
     * 计算优惠
     * 
     * @param Cart $cart
     * @param User $user
     * @param PromotionRuleInterface[] $rules
     * 
     * @return array
     */
    public function calculate(Cart $cart, User $user, array $rules): array;
}
