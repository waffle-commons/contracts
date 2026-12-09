<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Security\Attribute;

use ReflectionMethod;
use ReflectionObject;
use Waffle\Commons\Contracts\Security\Attribute\Voter;
use WaffleTests\Commons\Contracts\AbstractTestCase;
use WaffleTests\Commons\Contracts\Security\Fixture\GrantingVoter;

final class VoterTest extends AbstractTestCase
{
    public function testConstructorExposesTheVoterClass(): void
    {
        $voter = new Voter(name: GrantingVoter::class);

        static::assertSame(GrantingVoter::class, $voter->name);
    }

    public function testAppliesOnTheClassAndRepeatsOnTheMethod(): void
    {
        $controller = new
            #[Voter(GrantingVoter::class)]
            class {
                #[Voter(GrantingVoter::class)]
                #[Voter(name: GrantingVoter::class)]
                public function action(): void {}
            };

        $onClass = new ReflectionObject($controller)->getAttributes(Voter::class);
        $onMethod = new ReflectionMethod($controller, 'action')->getAttributes(Voter::class);

        static::assertCount(1, $onClass);
        static::assertCount(2, $onMethod);
        foreach ([...$onClass, ...$onMethod] as $attribute) {
            static::assertSame(GrantingVoter::class, $attribute->newInstance()->name);
        }
    }
}
