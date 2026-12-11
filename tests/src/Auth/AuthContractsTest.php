<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Auth;

use ReflectionMethod;
use ReflectionType;
use RuntimeException;
use SensitiveParameter;
use Waffle\Commons\Contracts\Auth\Exception\AuthenticationChallengeExceptionInterface;
use Waffle\Commons\Contracts\Auth\Exception\AuthExceptionInterface;
use Waffle\Commons\Contracts\Auth\Oauth\OauthClientInterface;
use Waffle\Commons\Contracts\Auth\Token\TokenSetInterface;
use Waffle\Commons\Contracts\Auth\WebAuthn\AssertionOptionsInterface;
use Waffle\Commons\Contracts\Auth\WebAuthn\RegistrationOptionsInterface;
use Waffle\Commons\Contracts\Auth\WebAuthn\SignCountCompareAndSetInterface;
use Waffle\Commons\Contracts\Auth\WebAuthn\WebAuthnChallengeStoreInterface;
use Waffle\Commons\Contracts\Auth\WebAuthn\WebAuthnRegistrationStoreInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * Pins the Auth signatures the beta8 freeze decided (FRZ-01, SPK-03). Parameter
 * names belong to the API, since a caller may pass them as named arguments.
 */
final class AuthContractsTest extends AbstractTestCase
{
    public function testTheCompareAndSetSeamKeepsTheSignatureAuthShipped(): void
    {
        $method = new ReflectionMethod(SignCountCompareAndSetInterface::class, 'compareAndSetSignCount');

        static::assertSame(
            ['string $credentialId', 'int $expectedSignCount', 'int $signCount'],
            self::parameters($method),
        );
        static::assertSame('bool', self::typeName($method->getReturnType()));
    }

    public function testBothCeremonyStoresTakeTheIssuedOptionsByCeremonyId(): void
    {
        $challenges = new ReflectionMethod(WebAuthnChallengeStoreInterface::class, 'take');
        $registrations = new ReflectionMethod(WebAuthnRegistrationStoreInterface::class, 'take');

        static::assertSame(['string $ceremonyId'], self::parameters($challenges));
        static::assertSame('?' . AssertionOptionsInterface::class, self::typeName($challenges->getReturnType()));
        static::assertSame(['string $ceremonyId'], self::parameters($registrations));
        static::assertSame('?' . RegistrationOptionsInterface::class, self::typeName($registrations->getReturnType()));
    }

    public function testTheChallengeFailureIsAnAuthFailureCarryingItsChallenge(): void
    {
        $failure = new class('Invalid bearer token.', 401) extends RuntimeException implements
            AuthenticationChallengeExceptionInterface {
            #[\Override]
            public function challenge(): string
            {
                return 'Bearer realm="api", error="invalid_token"';
            }
        };

        static::assertInstanceOf(AuthExceptionInterface::class, $failure);
        static::assertInstanceOf(WaffleExceptionInterface::class, $failure);
        static::assertSame('Bearer realm="api", error="invalid_token"', $failure->challenge());
        static::assertSame(401, $failure->getCode());
    }

    public function testATokenSetIsJudgedAtARequiredTime(): void
    {
        $method = new ReflectionMethod(TokenSetInterface::class, 'isExpired');

        static::assertSame(['int $now'], self::parameters($method));
        static::assertSame('bool', self::typeName($method->getReturnType()));
    }

    public function testTheCodeExchangeKeepsItsSecretsOutOfStackTraces(): void
    {
        $parameters = new ReflectionMethod(OauthClientInterface::class, 'exchangeCode')->getParameters();

        static::assertCount(2, $parameters);
        foreach ($parameters as $parameter) {
            static::assertCount(1, $parameter->getAttributes(SensitiveParameter::class), $parameter->getName());
        }
    }

    /**
     * @return list<string> Each parameter as `type $name`, suffixed ` = default` when optional.
     */
    private static function parameters(ReflectionMethod $method): array
    {
        $parameters = [];
        foreach ($method->getParameters() as $parameter) {
            $parameters[] = sprintf(
                '%s $%s%s',
                self::typeName($parameter->getType()),
                $parameter->getName(),
                $parameter->isOptional() ? ' = default' : '',
            );
        }

        return $parameters;
    }

    private static function typeName(?ReflectionType $type): string
    {
        return $type === null ? 'untyped' : (string) $type;
    }
}
