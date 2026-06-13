# 🛒 mcjy/rule-engine

<div align="center">
  <a href="./README.md">English</a>｜<a href="./README.zh-CN.md">简体中文</a>
  <hr width="50%"/>
</div>

一个**灵活可扩展**的 PHP 促销规则引擎，专为购物车场景设计——支持满减、打折、阶梯优惠、会员折扣等，让复杂促销逻辑实现更优雅、更易维护。

---

## 📦 安装方式

使用 Composer 安装：

```bash
composer require mcjy/rule-engine
```

---

## 🚀 使用方式

```php
use Mcjy\RuleEngine\Models\Cart;
use Mcjy\RuleEngine\Models\User;
use Mcjy\RuleEngine\PromotionEngine;
use Mcjy\RuleEngine\Rules;

// 创建用户（VIP）
$user = new User(vip: true);

// 创建购物车
$cart = new Cart();
$cart->addItem('商品A', 50, 1, ['snacks']);
$cart->addItem('商品B', 60, 1, ['clothes']);
$cart->addItem('商品C', 40, 1, ['clothes']);
$cart->addItem('商品D', 100, 1, ['promo']);
$cart->addItem('商品E', 30, 3, ['snacks']);
$cart->addItem('商品F', 200, 1, ['electronics']);

// 初始化促销引擎
$engine = new PromotionEngine();

// 促销计算模式说明：
//
// independent（独立模式）：
//   每条规则基于「商品原价」单独计算优惠金额，
//   最后再统一汇总，总价不会受到其他规则的中间计算结果影响。
//
// sequential（折上折模式）：
//   每条规则基于「上一次计算后的价格」继续计算，形成"折上折"效果。
//   当一条规则涉及多个商品时，会按商品原价在组合总价中的比例分摊优惠金额。
//
// lock（锁定模式）：
//   每件商品最多只会被一条规则折扣，后续规则不会再对已锁定的商品重复优惠。
//   适用于"某件商品只能享受一次优惠"的业务场景（如秒杀、专属券等）。
$engine->setMode('independent');

// 注册所有规则
$engine->addRule(new Rules\FullDiscountRule(200, 0.9));           // 满200打9折
$engine->addRule(new Rules\FullQuantityReductionRule(3, 20));     // 买满3件减20
$engine->addRule(new Rules\NthItemDiscountRule(3, 0.5));          // 第三件5折
$engine->addRule(new Rules\VipDiscountRule(0.95));                // VIP 95折
$engine->addRule(new Rules\FullQuantityDiscountRule(5, 0.9));     // 买满5件打9折
$engine->addRule(new Rules\FullReductionRule(100, 20));           // 满100减20
$engine->addRule(new Rules\VipReductionRule(5));                  // VIP 立减5元

// 执行计算
$result = $engine->calculate($cart, $user);

// 打印结果
echo "\n=== 测试结果 ===\n";
echo "原价: ¥{$result['original']}\n";
echo "优惠: -¥{$result['discount']}\n";
echo "应付: ¥{$result['final']}\n";
echo "优惠明细:\n";
foreach ($result['details'] as $detail) {
    echo "- {$detail}\n";
}
```

---

## 🛠️ 内置规则类型

| 规则类 | 说明 |
|:-------|:-----|
| `FullDiscountRule` | 满 X 元打 Z 折（例：满 200 打 8 折） |
| `FullReductionRule` | 满 X 元减 Y 元（例：满 100 减 20） |
| `FullQuantityDiscountRule` | 买满 X 件打 Z 折（例：买 3 件打 9 折） |
| `FullQuantityReductionRule` | 买满 X 件减 Y 元（例：买 3 件减 20 元） |
| `TieredDiscountRule` | 阶梯满 X 元打 Z 折，取最高档 |
| `TieredReductionRule` | 阶梯满 X 元减 Y 元，取最高档 |
| `NthItemDiscountRule` | 第 N 件打 Z 折（例：第 3 件 5 折） |
| `NthItemReductionRule` | 第 N 件特价（例：第 3 件 9.9 元） |
| `VipDiscountRule` | VIP 用户享受折扣 |
| `VipReductionRule` | VIP 用户享受立减 |

---

## 🧩 扩展自定义规则

实现 `PromotionRuleInterface` 接口即可添加自定义规则：

```php
use Mcjy\RuleEngine\Contracts\PromotionRuleInterface;
use Mcjy\RuleEngine\Models\Cart;
use Mcjy\RuleEngine\Models\User;
use Mcjy\RuleEngine\PromotionResult;

class MyCustomRule implements PromotionRuleInterface
{
    public function apply(Cart $cart, User $user, array $eligibleIndexes = []): PromotionResult
    {
        // 在这里实现你的折扣逻辑
    }

    public function getApplicableItems(Cart $cart): array { /* ... */ }
    public function getPriority(): int { return 1; }
    public function getApplicableTags(): array { return []; }
}
```

---

## 📄 许可协议

MIT
