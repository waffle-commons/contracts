[![demo](https://img.shields.io/discord/755288001592033391?logo=discord)](https://discord.gg/eKgywnfXr2)
[![PHP Version Require](http://poser.pugx.org/waffle-commons/contracts/require/php)](https://packagist.org/packages/waffle-commons/contracts)
[![PHP CI](https://github.com/waffle-commons/contracts/actions/workflows/main.yml/badge.svg)](https://github.com/waffle-commons/contracts/actions/workflows/main.yml)
[![codecov](https://codecov.io/gh/waffle-commons/contracts/graph/badge.svg?token=d74ac62a-7872-4035-8b8b-bcc3af1991e0)](https://codecov.io/gh/waffle-commons/contracts)
[![Latest Stable Version](http://poser.pugx.org/waffle-commons/contracts/v)](https://packagist.org/packages/waffle-commons/contracts)
[![Latest Unstable Version](http://poser.pugx.org/waffle-commons/contracts/v/unstable)](https://packagist.org/packages/waffle-commons/contracts)
[![Total Downloads](https://img.shields.io/packagist/dt/waffle-commons/contracts.svg)](https://packagist.org/packages/waffle-commons/contracts)
[![Packagist License](https://img.shields.io/packagist/l/waffle-commons/contracts)](https://github.com/waffle-commons/contracts/blob/main/LICENSE.md)

Waffle Contracts Component
==========================

> **Release:** `0.1.0-beta7` &nbsp;|&nbsp; [`CHANGELOG.md`](./CHANGELOG.md)

The Waffle Framework's central contract package. Every other `waffle-commons/*` component depends **only** on this package and on its declared PSR interfaces. No component may depend on a sibling's concrete implementation — `contracts` is the line that keeps the ecosystem decoupled.

This package contains interfaces, attributes, enums, exception interfaces, typed constants, and the small set of concrete routing exceptions (`RouteNotFoundException`, `MethodNotAllowedException`) shared across components. No business logic ever ships from here.

## 🆕 Beta-7 highlights — the production surface contracts

- **NEW namespaces** — `Queue\` and `Mailer\` (QUEUE-01/03), `Serializer\` (API-02), `OpenApi\Attribute\` (API-01), `Health\` (OPS-01), `RateLimit\` (NET-01) and `CircuitBreaker\` (NET-03). Also new: `HttpClient\TimeoutPolicy`, `RetryPolicy` and `SettlingClientInterface` (NET-02/03), `Http\ClientIpResolverInterface` (NET-01), `Attribute\ListOf`, and `Data\Migration\MigrationRunnerInterface::rollback()` / `status()` (OPS-03).
- **BREAKING** — `Core\KernelInterface` gains a readable `public ContainerInterface $container { get; }`, so the testing bridge can swap in test doubles between `boot()` and `configure()`. A kernel that implements the interface itself must expose it.
- `psr/clock` (PSR-20) joins the requirements, so the ecosystem shares one clock contract (`waffle-commons/utils` ships `SystemClock`); `psr/http-factory` is now declared, where it was only installed through a development tool.

## 🆕 Beta-2 highlights — HTTP method correctness

- **NEW** — `Waffle\Commons\Contracts\Routing\Exception\MethodNotAllowedException` (concrete `final` class) and its `MethodNotAllowedExceptionInterface` marker. Carries the allowed-methods list so downstream renderers can emit the RFC 7231 `Allow` header on `405` responses.
- **NEW** — `Waffle\Commons\Contracts\Routing\Constant`: HTTP-method string constants (`METHOD_GET`, `METHOD_POST`, `METHOD_PUT`, `METHOD_PATCH`, `METHOD_DELETE`, `METHOD_HEAD`, `METHOD_OPTIONS`).
- **CHANGED** — `Waffle\Commons\Contracts\Routing\Attribute\Route` (relocated from `waffle-commons/routing` in Beta-2): gained the `array $methods = ['GET']` parameter for method filtering and route overloading. Constructor argument order normalised so `$path` precedes `$methods`. Empty `methods` array means "any method".
- **NEW** — `Waffle\Commons\Contracts\Exception\WaffleExceptionInterface`: explicit base interface for the framework's exception hierarchy.

## Beta-1 inheritance

The Beta-1 line introduced the security and HTTP-correctness foundations this package still carries:

- **BREAKING (Beta-1)** — `CsrfTokenManagerInterface::issue()` and `validate()` take a binding argument (named `$binding` since Beta-8). The HMAC binds a token to `auth:<subject>` for an authenticated request, else to `anon:<session id>`, the per-browser `WAFFLE_SID` cookie issued by `AnonymousSessionMiddleware`.
- **NEW (Beta-1)** — `Waffle\Commons\Contracts\Security\Attribute\PublicAccess` — explicit opt-out for the fail-closed ABAC default. Without `#[Voter]` and without `#[PublicAccess]`, `SecureContainer::analyze()` denies with HTTP `403`.
- **NEW (Beta-1)** — `Waffle\Commons\Contracts\Routing\Exception\RouteNotFoundException` — concrete `final` class implementing `RouteNotFoundExceptionInterface`. Thrown by `CoreRoutingMiddleware` so missing routes render as `404` instead of `500`.
- **NEW (Beta-1)** — CSRF binding constants on `Waffle\Commons\Contracts\Security\Csrf\Constant`: `SESSION_COOKIE_NAME` (`WAFFLE_SID`), `SESSION_ID_BYTES` (`32`), `SESSION_REQUEST_ATTRIBUTE` (`_anon_sid`), `SESSION_COOKIE_MAX_AGE` (`2_592_000`), plus `MIN_SECRET_BYTES` (`32`) and `SECRET_ENV_KEY` (`WAFFLE_CSRF_SECRET`).

## 📦 Installation

```bash
composer require waffle-commons/contracts
```

## 🧱 What's inside

| Namespace | Purpose |
| :--- | :--- |
| `Waffle\Commons\Contracts\Async` | Finish-request deferral (RFC-015): `DeferredTaskInterface`, `TaskRunnerInterface` and the deferral-budget exceptions. |
| `Waffle\Commons\Contracts\Attribute` | DTO attributes: `#[Dto]`, consumed by the framework's argument resolver, and `#[ListOf]` (*Beta-7*), the element type of a list-typed member. |
| `Waffle\Commons\Contracts\Auth` | The Universal Authentication Bridge (RFC-021): `AuthenticatorInterface`, `AuthenticationBridgeInterface`, token validation and key resolution, OAuth2/OIDC, signed identity assertions, `CredentialsProviderInterface`, WebAuthn, `SecurityContextInterface`. |
| `Waffle\Commons\Contracts\Cache` | PSR-6 + PSR-16 extension interfaces (`CacheInterface`, `CacheItemPoolInterface`, `StampedeProtectionInterface`). |
| `Waffle\Commons\Contracts\CircuitBreaker` | *Beta-7* (NET-03): `CircuitBreakerPolicy`, `CircuitDecision`, `CircuitStateStorageInterface`, `Enum\CircuitState`, `Event\CircuitStateChanged`, `Exception\CircuitOpenExceptionInterface`. |
| `Waffle\Commons\Contracts\Config` | `ConfigInterface` typed getters (`getInt`, `getString`, `getArray`, `getBool`). |
| `Waffle\Commons\Contracts\Console` | `CommandInterface`, `InputInterface`, `OutputInterface`. `ConsoleApplicationInterface` and `Console\Constant` are `@internal` since Beta-8. |
| `Waffle\Commons\Contracts\Constant\Constant` | Ecosystem-wide typed constants (request attribute keys, environment names). |
| `Waffle\Commons\Contracts\Container` | `ContainerInterface` extending PSR-11 + `ResettableInterface` for worker-mode resets, and `LockableContainerInterface` (*Beta-8*), which the kernel locks at the end of `configure()`. |
| `Waffle\Commons\Contracts\Controller` | `BaseControllerInterface`, deprecated in Beta-8 and removed in `1.0.0-RC1` with the namespace. |
| `Waffle\Commons\Contracts\Core` | `KernelInterface` — the heart of the request lifecycle; a readable `$container` since Beta-7. |
| `Waffle\Commons\Contracts\Data` | Connection pools (`RelationalConnectionPoolInterface`, `RedisConnectionPoolInterface`, `ConnectionTrackerInterface`), the query AST (`QueryInterface`, `Operator`, `Direction`), repositories and `DataMapperInterface`, `MigrationRunnerInterface` (`rollback()` / `status()` since Beta-7), `DataWarmerInterface`. |
| `Waffle\Commons\Contracts\Enum` | Framework-wide enums (e.g. `Failsafe`). |
| `Waffle\Commons\Contracts\ErrorHandler` | `ErrorRendererInterface` for content-negotiated error rendering. |
| `Waffle\Commons\Contracts\EventDispatcher` | `EventDispatcherInterface` (PSR-14 extension) and `EventListenerInterface`. Listener providers implement PSR-14's own `ListenerProviderInterface`. |
| `Waffle\Commons\Contracts\Exception` | `WaffleExceptionInterface`, the one root every contracts exception interface extends, and `Validation\ValidationExceptionInterface`. |
| `Waffle\Commons\Contracts\Handler` | `ArgumentResolverInterface`, `ResponseConverterInterface`. |
| `Waffle\Commons\Contracts\Health` | *Beta-7* (OPS-01): `HealthCheckInterface` (`name()`, `isCritical()`, `check()`), `HealthResult`, `Enum\HealthStatus`. |
| `Waffle\Commons\Contracts\Http` | Framework-specific HTTP factories on top of PSR-7/17 (`GlobalsFactoryInterface`, `ResponseEmitterInterface`; `ServerRequestFactoryInterface` is deprecated in Beta-8, type against PSR-17's), and `ClientIpResolverInterface` (*Beta-7*), the client address behind trusted proxies. |
| `Waffle\Commons\Contracts\HttpClient` | Outbound HTTP beyond PSR-18: `ConcurrentClientInterface` and `PromiseInterface`, then (*Beta-7*) `SettlingClientInterface`, `TimeoutPolicy` and `RetryPolicy`. |
| `Waffle\Commons\Contracts\Mailer` | *Beta-7* (QUEUE-03): `MailerInterface`, the `Email` DTO, `Exception\MailerExceptionInterface`. |
| `Waffle\Commons\Contracts\OpenApi` | *Beta-7* (API-01): `Attribute\Operation`, `Attribute\Response`, `Attribute\Property` — what `openapi:generate` cannot read from a signature. |
| `Waffle\Commons\Contracts\Pipeline` | `MiddlewareStackInterface` (PSR-15 stack). |
| `Waffle\Commons\Contracts\Queue` | *Beta-7* (QUEUE-01/02): `QueueDispatcherInterface`, `QueueConsumerInterface`, `MessageInterface`, `MessageHandlerInterface`, `Envelope`, `FailedMessage`, `FailedMessageStoreInterface`, `Exception\QueueExceptionInterface`. |
| `Waffle\Commons\Contracts\RateLimit` | *Beta-7* (NET-01): `RateLimiterInterface`, `LimiterStateStorageInterface`, `TokenBucket`, `RateLimitDecision`, `Exception\StateStorageExceptionInterface`. |
| `Waffle\Commons\Contracts\Reactive` | Reactive broadcasting (RFC-018): the `#[Broadcast]` attribute, `BroadcastBufferInterface`, `BroadcastTransportInterface`, `MutationRecord`. Deprecated in Beta-8 (SPK-02 no-go) and removed in `1.0.0-RC1`; dispatch an explicit event instead. |
| `Waffle\Commons\Contracts\Routing` | `RouterInterface` + routing exception interfaces. |
| `Waffle\Commons\Contracts\Runtime` | `RuntimeInterface` for FrankenPHP / classic SAPI bootstrap. |
| `Waffle\Commons\Contracts\Security` | `SecurityInterface`, `VoterInterface`, `SubjectResolverInterface` + the `#[Voter]` and `#[PublicAccess]` attributes + CSRF attributes. `SecurityRuleInterface` is `@internal` since Beta-8. |
| `Waffle\Commons\Contracts\Serializer` | *Beta-7* (API-02): `DtoSerializerInterface`, `Exception\SerializerExceptionInterface`. |
| `Waffle\Commons\Contracts\Service` | `ResettableInterface` — implemented by any service that needs reset between FrankenPHP worker requests. |
| `Waffle\Commons\Contracts\Telemetry` | Contract-first observability (RFC-005): `TracerInterface`, `SpanInterface`, `TextMapPropagatorInterface`, `MetricsRegistryInterface`, `MetricsCollectorInterface`, and the `Null*` implementations. |
| `Waffle\Commons\Contracts\Validation` | `ValidatorInterface`, `ValidationResultInterface`, `ViolationInterface`. |

## 🐘 PHP 8.5 surface

The contracts package is the canonical reference for the framework's PHP 8.5 contract style:

- **Typed constants** everywhere — `public const string EVENT_NAME = '...';`, `public const int MAX_ATTEMPTS = 10;`.
- **Marker attributes** with `Attribute::TARGET_*` declarations (`#[Dto]`, `#[ListOf]`, `#[Voter]`, `#[PublicAccess]`).
- **`final readonly class`** for value-object attributes.
- All return types and parameter types are explicit; no `mixed` in the public surface except where PSR-16 and PSR-6 declare it natively (`Cache\CacheInterface` and the items of `Cache\CacheItemPoolInterface`), and `Reactive\MutationRecord::$value`, which leaves with the deprecated class at `1.0.0-RC1`. `ContainerInterface::get()` returns `object` since Beta-8.

## 📐 Sample interfaces

`KernelInterface` — the heart of the framework:

```php
namespace Waffle\Commons\Contracts\Core;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

interface KernelInterface
{
    public function boot(): static;
    public function configure(): void;
    public function handle(ServerRequestInterface $request): ResponseInterface;
    public function reset(): void;
}
```

`ConfigInterface` — typed config access:

```php
namespace Waffle\Commons\Contracts\Config;

interface ConfigInterface
{
    public function getInt(string $key, ?int $default = null): ?int;
    public function getString(string $key, ?string $default = null): ?string;
    public function getArray(string $key, ?array $default = null): ?array;
    public function getBool(string $key, ?bool $default = null): ?bool;
}
```

`#[Dto]` — marker attribute for auto-hydrated DTOs:

```php
namespace Waffle\Commons\Contracts\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class Dto {}
```

A DTO consumer in your controller:

```php
use Waffle\Commons\Contracts\Attribute\Dto;
use Waffle\Commons\Contracts\Exception\Validation\ValidationExceptionInterface;

#[Dto]
final readonly class UserLoginDto
{
    public string $email {
        set(string $value) {
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                throw new \DomainException('Invalid email');
            }
            $this->email = $value;
        }
    }
}
```

## 🤝 Decoupling rule

Every concrete waffle-commons component **must** depend on `waffle-commons/contracts` and on nothing else from the `waffle-commons/*` namespace, unless explicitly declared in its own `composer.json require`. This rule is enforced at build time by `mago guard` perimeters in every component.

## 🧭 Architectural boundary (`mago guard`)

`contracts` is the **root** of the ecosystem, so its own perimeter (enforced by `vendor/bin/mago guard`, bundled into `composer mago`, zero baselines — see [`mago.toml`](./mago.toml) `[guard.perimeter]`) is the strictest of all: production code under `Waffle\Commons\Contracts` may depend **only** on:

- `Waffle\Commons\Contracts\**` — itself
- `Psr\**` — PSR interfaces
- `@global` + `Psl\**` — PHP core and the PHP Standard Library

It depends on **no other `waffle-commons/*` package** — that is what lets every other component depend on it without creating a cycle. Test code under `WaffleTests\Commons\Contracts` is unrestricted (`@all`).

Structural rules are guarded too: interfaces must be named `*Interface`, `Exception\**` classes must end in `*Exception`, and any `Enum\**` namespace may hold only `enum` declarations (see the [Decoupling rule](#-decoupling-rule) above for the ecosystem-wide counterpart).

## 🧪 Testing

```bash
docker exec -w /waffle-commons/contracts waffle-dev composer tests
```

## 📚 Documentation

Full guides live in the central Diátaxis documentation tree:

- [Reference — `waffle-commons/contracts`](https://github.com/waffle-commons/documentation/blob/main/reference/contracts.md)
- [Documentation home](https://github.com/waffle-commons/documentation)

## 📄 License

MIT — see [LICENSE.md](./LICENSE.md).
