# Changelog — waffle-commons/contracts

All notable changes to this component are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and the project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).
Released in lockstep with the Waffle Commons umbrella tag.

## [0.1.0-beta8] — 2026-12

**Theme: the API freeze — the contracts BC review (FRZ-01): one exception root, no `mixed` outside what PSR-16 and PSR-6 declare (and the deprecated `Reactive\MutationRecord::$value`, until 1.0.0-RC1 removes it), the semantics of every contract written down, and the deprecations and removals that leave v1 a clean surface.**

### Upgrade notes
- **Rebuild a beta7 compiled container** with `container:compile` (D-074). `Container\ContainerInterface::get()` now returns `object`, so the `get()` of a container compiled by beta7 no longer matches the contract: loading it is a fatal error, which the loader's reflection fallback cannot catch.
- **Removed symbols**, with what replaces them:
  - `Auth\Constant::OAUTH_TRANSACTION_COOKIE`: an app names its own transaction cookie.
  - `Console\Constant::COMMAND_NAME_SEPARATOR`: no replacement.
  - `Console\Enum\ExitCode::isSuccess()` and `isFailure()`: `ExitCode::SUCCESS` (0) is the one success status.
  - `Data\Connection\ConnectionInterface::kind()` and `id()`: narrow a lease with `instanceof PdoConnectionInterface` or `RedisConnectionInterface`. An implementation deletes both methods: their `#[\Override]` is now a fatal error.
  - `EventDispatcher\ListenerProviderInterface`: implement PSR-14's `Psr\EventDispatcher\ListenerProviderInterface`.
  - `Parser\YamlParserInterface`, with the `Parser` namespace: config's `YamlParser` stays a concrete class.
  - `System\SystemInterface`, with the `System` namespace: no replacement.
  - `Telemetry\Metrics\Enum\MetricType::Histogram`: `observe()` is exported as `<name>_sum` and `<name>_count`.
  - `Telemetry\Metrics\PoolStatsInterface::idle()`: renamed `idleConnections()`.
- Entries marked **BC** below change a signature that callers or direct implementers must follow. Deprecated symbols keep working until `1.0.0-RC1` removes them.

### Added
- `Auth\Constant::ASSERTION_KEY_INFO` (`waffle-commons/auth/assertion/v1`), `JWT_KEY_INFO` (`waffle-commons/auth/jwt-hs256/v1`) and `OAUTH_TRANSACTION_KEY_INFO` (`waffle-commons/auth/oauth-transaction/v1`). These HKDF-SHA256 info labels (no salt, 32 bytes of output) derive each bridge key from the root secret `WAFFLE_AUTH_SECRET`, so a bridge peer can derive the same keys. Until now they existed only in the templates (D-007, S-A04-03).
- `Auth\Constant::WEBAUTHN_CEREMONY_HEADER` (`X-Wfl-Webauthn-Ceremony`), the header that names the pending WebAuthn login ceremony. Until now it existed only on auth's `WebAuthnAuthenticator` (SPK-03).
- `Auth\Exception\AuthenticationChallengeExceptionInterface`, an auth failure that carries the `WWW-Authenticate` challenge of its response. `challenge(): string` returns one `Bearer` challenge, or `Basic` with its realm, so a 401 can send the header that RFC 9110 §11.6.1 requires.
- `Auth\WebAuthn\SignCountCompareAndSetInterface`, `Auth\WebAuthn\WebAuthnRegistrationStoreInterface` and `Auth\WebAuthn\WebAuthnChallengeStoreInterface`, the WebAuthn seams an app implements, promoted from the auth component with their signatures unchanged (SPK-03 go). Both stores read and remove in one atomic step.
- `CircuitBreaker\CircuitBreakerPolicy::MAX_WINDOW_SECONDS` and `MAX_COOL_DOWN_SECONDS` (3600, the hooks' former literals made public) and `MAX_HALF_OPEN_TRIALS` (10); the hooks and their messages use them (D-044).
- `Console\InputInterface::withArgumentNames(array $names): static` returns a copy whose positional values are bound, in order, to `$names`; the instance itself is unchanged, so commands in any component can read arguments by name without the console's argv parser (D-061). **BC for direct implementers:** a class that implements `InputInterface` itself must add the method; `waffle-commons/console`'s `ArgvInput` does.
- `Constant\Constant::ATTR_ARGUMENTS` (`'_arguments'`), `ATTR_PATH` (`'_path'`) and `ATTR_NAME` (`'_name'`): the request attributes under which the routing middleware publishes the matched route's argument table, path pattern and name. Until now they were written as literals (D-070, M-kernel-18).
- `Container\LockableContainerInterface` (`lock(): void`): a container whose registrations close at the end of the kernel's `configure()`. After that, `set()` throws a `ContainerExceptionInterface` while `get()`, `has()` and `reset()` keep working, and `reset()` never unlocks. The kernel refuses a container that does not implement it (D-076, M-kernel-20).
- `Container\CompilableContainerInterface` (`classDefinitions(): array<string, string>`), marked `@internal`: the build-time seam the AOT compiler reads instead of reflecting a container's private definitions (D-077, M-console-ops-11).
- `HttpClient\RetryPolicy::MAX_ATTEMPTS` (10, the existing literal made public), `MAX_DELAY_MS` (60 000) and `MAX_BUDGET_MS` (120 000), the ceilings the policy's hooks enforce on the attempts, the backoff base delay and cap, and the retry budget (D-112, X-RETRY-CEILING).
- `Queue\QueueDispatcherInterface::QUEUE_NAME_PATTERN`, a `final` constant: the portable queue name (letters, digits, `.`, `_` and `-`, at most 200), which the queue drivers, `queue:work` and the testing queue apply (S-B1-06).

### Changed
- `Auth\WebAuthn\WebAuthnVerifierInterface::verifyAssertion()` states one more obligation of an implementation: the user handle the client asserts is compared with the credential's once the signature holds. Its signature is unchanged.
- **One exception root (D-102).** `Exception\WaffleExceptionInterface` is the root of the contracts exception hierarchy: every contracts exception interface extends it, directly or through its domain's root marker, so `catch (WaffleExceptionInterface)` catches every failure a contracts marker describes. It declares nothing beyond `Throwable`, so no implementer changes; a catch on it widens. The domain roots that now extend it: `Async\Exception\AsyncExceptionInterface`, `Cache\Exception\CacheExceptionInterface`, `CircuitBreaker\Exception\CircuitOpenExceptionInterface` (D-046), `Config\Exception\InvalidConfigurationExceptionInterface` (D-049, a `Throwable` for the first time), `Console\Exception\ConsoleExceptionInterface`, `Container\Exception\ContainerExceptionInterface`, `Data\Exception\DatabaseExceptionInterface` and `Exception\Validation\ValidationExceptionInterface` (D-101 c), `HttpClient\Exception\HttpClientExceptionInterface`, `Mailer\Exception\MailerExceptionInterface`, `Queue\Exception\QueueExceptionInterface`, `RateLimit\Exception\StateStorageExceptionInterface` (D-126), `Routing\Exception\RouteNotFoundExceptionInterface` (D-136, like its sibling `MethodNotAllowedExceptionInterface`), `Security\Exception\SecurityExceptionInterface` (D-147, so the root also catches security and CSRF denials) and `Serializer\Exception\SerializerExceptionInterface`. `Auth\Exception\AuthExceptionInterface` and `Routing\Exception\MethodNotAllowedExceptionInterface` already did.
- `Async\DeferredTaskInterface` and `Async\TaskRunnerInterface` document the drain rounds, the per-request task-count budget across rounds and the failure rule. They drop the 'isolated Fiber' wording, since containment is the runner's catch, not an isolation boundary (M-api-async-09, M-api-async-10).
- **BC:** `Auth\Token\TokenSetInterface::isExpired()` takes a required `int $now` (Unix seconds from the caller's PSR-20 clock) instead of `?int $now = null`. An implementation may keep the optional parameter; a caller must pass the time (D-024).
- `Auth\Oauth\OauthClientInterface::exchangeCode()` marks `$code` and `$codeVerifier` `#[\SensitiveParameter]` (M-security-04).
- `Auth\UserIdentityInterface::$claims` is typed `array<string, scalar|array|null>` instead of `array<string, mixed>`. Both WebAuthn options' `toArray()` return `array<string, scalar|array|null>` and declare `@throws WebAuthnExceptionInterface`. The Auth namespace no longer carries `mixed` (M-foundation-01).
- The Auth docblocks use 'peer address (`REMOTE_ADDR`)' for the bridge, the security context and the `iph` claim, as distinct from the client address `Http\ClientIpResolverInterface` resolves (S-A07-05). The signer and verifier name the derived assertion key and the key-material floor (S-A04-03, S-A04-07). `CredentialsProviderInterface` declares PSR-18 `@throws` on both methods (S-A04-01). `SecurityContextInterface` states its invariants. The exception markers state their default statuses and triggers. `ProviderMetadataInterface` requires https endpoints (S-A04-02). `Bearer`/`Basic` prefixes are documented as canonical outbound forms parsed case-insensitively.
- `Auth\WebAuthn\WebAuthnVerifierInterface` names no vendor library and documents that v1.0 does not model the WebAuthn Level 3 backup flags, so the 'backup eligibility unchanged' check is skipped. `CredentialRepositoryInterface::save()` and `updateSignCount()` declare their failure markers (SPK-03).
- `Auth\WebAuthn\CredentialRepositoryInterface::updateSignCount()` documents its contract: the stored counter never moves to a value lower than or equal to the stored one, except 0 over a stored 0 for an authenticator without a counter, and concurrent assertions need an atomic compare-and-set (`Auth\WebAuthn\SignCountCompareAndSetInterface`, which auth's `WebAuthnAuthenticator` prefers). The signature is unchanged.
- **BC for implementers:** `Cache\StampedeProtectionInterface::compute()` returns `string|int|float|bool|array|null` instead of an untyped value. The template moves from the interface to the method (`callable(): T`, `@return T`, bounded by the cache's JSON value set). `$beta` defaults to `Constant::DEFAULT_BETA`. `@throws` names the invalid-key and backend-unavailable markers. The docblock no longer promises a single callback run: XFetch does not lock, and an implementation MAY. Narrow the native return; a callback returning an object now fails the return type (D-043).
- `Cache\CacheItemPoolInterface` never gains a method in v1.x; a Waffle capability over PSR-6 comes as a separate optional interface (D-041).
- `CircuitBreaker\CircuitBreakerPolicy::$halfOpenTrials` is capped at `MAX_HALF_OPEN_TRIALS` (10), so a breaker configured above it fails at boot; `$minimumCalls` keeps a floor of 1 and no ceiling (D-044, §8.1).
- `CircuitBreaker\CircuitStateStorageInterface::acquire()` is documented as not idempotent: a half-open trial slot whose outcome is never recorded is released after one cool-down; pass the same policy on every call for one circuit (D-045). `CircuitOpenExceptionInterface` stays transport-neutral and documents how an HTTP client's breaker reports a refusal (D-046).
- `Config\ConfigInterface` documents its rules. The configuration is read-only, loaded at boot, never request-scoped. Keys are dot paths. A missing path or a null value returns the default. A value of another type throws `InvalidConfigurationExceptionInterface` (now on all four getters). Floats have no getter in v1. `getArray()` types its default and its result as the YAML value set `array<array-key, string|int|float|bool|array|null>|null` (D-047, D-048).
- `Console\InputInterface::getOptions()` returns `array<string, string|true>`: a flag given without a value maps to true. `getOption()` documents that such a flag returns the default, so flags are tested with `hasOption()` (D-062, D-063).
- Console docblocks. `CommandInterface::execute()` gains `@throws` and the exit-code mapping (D-050). `getHelp()`, `getSynopsis()` and `Constant::COMMAND_HELP` describe the reserved `help <command>` built-in (D-051, D-052, D-056). `CommandNotFoundExceptionInterface` and `ConsoleExceptionInterface` state that an unknown command and invalid input exit `ExitCode::USAGE` (64) and anything else exits `ExitCode::FAILURE` (1) (D-059, D-060). `OutputInterface` documents newlines and verbosity gating, with `writeError()` written at every verbosity, QUIET included (D-064). `ExitCode` is an open enum: keep a default arm when matching.
- `Console\ConsoleApplicationInterface` and `Console\Constant` are marked `@internal` and fall outside the BC promise (BC-POLICY.md) (D-053, D-054).
- `Constant\Constant::CURRENT_DIR`, `PREVIOUS_DIR`, `PHPEXT`, `EMPTY_STRING`, `ARRAY_SEPARATOR_ALL`, `TYPE_MIXED` and `TYPE_VOID`, and `Container\CompiledContainerInterface`, are marked `@internal`. They are framework literals and the AOT artefact's marker, outside the BC promise (D-071, D-072).
- **BC:** `Container\ContainerInterface::get()` returns `object` instead of PSR-11's untyped entry, and a container refuses a factory result that is not an object with a `ContainerExceptionInterface`. **BC for direct implementers:** declare `get(string $id): object`. Rebuild a beta7 compiled container (see the upgrade notes) (D-074).
- `Container\ContainerInterface::set()` takes `object|string`: a Closure factory, a shared instance, or a class name to autowire. The `callable` arm, which no container could run, is gone. Implementations may keep the wider parameter (D-075).
- `Container\Exception\NotFoundExceptionInterface` extends `ContainerExceptionInterface` as well as PSR-11's not-found marker, so one catch on the container's failures takes both. Catch the contract interface, never a component's concrete (D-078, D-079, M-kernel-23).
- `Container\ContainerInterface`, `Core\KernelInterface` and `Core\TerminableInterface` now write down their contracts. The container covers the has() rule, the isolated reset() cascade that rethrows the first failure, and locking. The kernel covers its lifecycle (`boot()` -> `configure()` -> `handle()` per request, `reset()` after each), its idempotence and its `@throws`, and a throwing `reset()` ends the worker. `terminate()` must not throw; the runtime catches a throw and keeps serving (D-073, D-081, D-082, D-083).
- **BC for direct implementers:** `Data\Connection\ConnectionPoolInterface` extends `Service\ResettableInterface`: `reset()` returns every borrowed lease to the idle set, rolls back any open transaction and ends any request scope. A pool declares `reset()`; data's two pools already do (D-087).
- `Data\Repository\WritableRepositoryInterface::save()` upserts an entity with a non-null identity and never returns without persisting. An implementation that cannot upsert throws `DatabaseExceptionInterface` when nothing was written. A backend-assigned identity is not reported. `Data\Mapper\DataMapperInterface::identify()` agrees: a non-null identity makes `save()` upsert (D-095).
- Data docblocks now state the obligations on implementers; signatures are unchanged. `ConnectionInterface::isAlive()` performs one round-trip and never throws (D-084). `ConnectionPoolInterface::acquire()` throws `DatabaseExceptionInterface` when the pool is saturated, as do the narrowed pools' `acquire()` and `beginRequestScope()` (D-088), and `release()` states the caller's preconditions (D-089). `ConnectionTrackerInterface` ids are kind-prefixed (D-090). `RelationalConnectionPoolInterface::endRequestScope()` expects a settled transaction (D-091). `Enum\Operator` is an open set, and `Like` takes an SQL LIKE pattern (D-092). `MigrationRunnerInterface` runs once per deploy, and every operation creates the log table (D-093). `ComparisonInterface::$values` takes null only with `Equal` and `NotEqual` (D-094). `DataWarmerInterface::warmUp()` declares `DatabaseExceptionInterface` (D-096).
- `EventDispatcher\EventDispatcherInterface::dispatch()` carries `#[\Override]` and the PSR-14 rules: listeners called in order, the same event returned, a stoppable event checked before each listener, a listener's exception propagated (D-098).
- `Handler\ArgumentResolverInterface::resolve()` takes `object $controller` (the resolved instance, never a class-string). It documents `$routeParams` as `array<string, string>` and returns `list<string|int|float|bool|array<array-key, string|int|float|bool|array|object|null>|object|null>`, without `mixed`. It declares `ValidationExceptionInterface` when a route value or a `#[Dto]` body cannot be coerced or hydrated (422), and `\RuntimeException` when a parameter has no source (D-103).
- `Handler\ResponseConverterInterface::convert()` takes `int|float|string|bool|array|object|null` instead of `mixed`, with arrays documented as `array<array-key, string|int|float|bool|array|object|null>`, so a resource is no longer a controller result. It documents the `ResponseInterface` pass-through, `\RuntimeException` when no strategy accepts the value, and `\JsonException` when JSON encoding fails. The 'inherent mixed' exception of 2026-11-22 is withdrawn.
- Docblocks now state the rules implementers follow; signatures are unchanged. `ErrorHandler\ErrorRendererInterface::render()` never throws and documents its status rule and message masking (D-097). `EventDispatcher\EventListenerInterface` states the discovery rule (D-099). `Exception\Validation\ValidationExceptionInterface` states the catching rule (D-101 a). `Health\HealthCheckInterface` states unique and stable names, the criticality rule and the probe timeout (D-104). `Handler\ResponseFactoryAwareInterface::setResponseFactory()` is idempotent and keeps no per-request state.
- `Http\ClientIpResolverInterface` states the form of the client address: a valid IP literal, spelled as the request carried it, not normalized. `Http\GlobalsFactoryInterface` and `Http\ResponseEmitterInterface` document their failures and when they are called (D-105, D-106, D-107).
- **BC:** `HttpClient\RetryPolicy` refuses (`\InvalidArgumentException`) a backoff base delay or cap above `MAX_DELAY_MS`, a retry budget above `MAX_BUDGET_MS`, a base delay above the cap, and a cap above the budget, so a configuration asking for one fails at boot. The shipped defaults (100, 2 000 and 15 000 ms) fit (D-112).
- `HttpClient\PromiseInterface::catch()` takes `callable(\Psr\Http\Client\ClientExceptionInterface): void`, the type both implementations already pass. The interface documents callback order, the callbacks that never run, a throwing callback, and that a promise lives within one request (D-111).
- `HttpClient\ConcurrentClientInterface` documents that `sendRequests()` returns [] for an empty batch, throws the first failure in key order and loses the other outcomes, and that `promise()` may refuse a request before any transfer starts (D-109).
- `Mailer\MailerInterface::send()` is documented as not idempotent; the queue handler that calls it de-duplicates on the envelope id (D-113).
- `Pipeline\MiddlewareStackInterface` documents that the stack is assembled at boot and may refuse later changes (`\RuntimeException`); `getMiddlewares()` returns `list<MiddlewareInterface>` in execution order (D-115).
- **BC for implementers:** `Queue\QueueConsumerInterface::acknowledge()` and `release()` return `bool`. True means this call settled the delivery. False means its receipt was no longer in flight (another worker reclaimed and settled it) and nothing changed. An envelope without a receipt still throws (D-117, D-118, D-119, S-B3-04).
- `Queue\QueueDispatcherInterface::DEFAULT_QUEUE` is `final`, like `QUEUE_NAME_PATTERN`, so an implementation can no longer redefine them (D-121, D-122, D-123).
- `Queue\QueueDispatcherInterface::dispatch()` and `Queue\QueueConsumerInterface::receive()` route every failure through `QueueExceptionInterface`: a queue name that is not portable (the empty name included) or that the driver reserves, a message that cannot be encoded within the consumer's limits, and an unreachable queue. `receive()` also returns null after setting an unreadable entry aside and treats a negative timeout as 0 (D-120, D-124).
- `Queue\Exception\QueueExceptionInterface` covers any failure of a queue operation, caller errors included, not only transport failures (D-125).
- `Queue\FailedMessageStoreInterface` states its rules: records are keyed by envelope id; storing an id again replaces its record and makes it the newest; a limit below 1 lists nothing; an unreadable record is skipped; removing an unknown id does nothing (D-116).
- `Queue\Envelope::withNextAttempt()` saturates at `PHP_INT_MAX` instead of overflowing into a `TypeError` (S-B1-03).
- `RateLimit\Exception\StateStorageExceptionInterface`'s docblock covers both storages that throw it, the rate limiter's and the circuit breaker's: the limiter applies its `on_storage_failure` mode, the breaker behaves as closed (RFC-024 §5.2). Name and namespace are kept (D-126).
- `Routing\Constant` is `final`, like every constant holder in contracts: a constant may be added, never redefined by a subclass (D-135).
- `Routing\MatchedRoute` documents its two roles: a route-table entry from `getRoutes()` and a match result from `matchRequest()`. It also documents its types: `$arguments` is `array<string, string>` (parameter name to declared type name, read from the method signature), `$params` is `array<string, string>` (placeholder name to path segment, in the constructor and in `withParams()`), `$methods` is `list<string>`, and `$name` is the composed route name. Static analysis only; runtime is unchanged (D-137).
- `Routing\MatchedRoute::withParams()` copies the route with `clone()`, so a field added later keeps its value instead of falling back to its default (M-foundation-04).
- `Routing\Attribute\Route` documents `list<string> $methods` (discovery upper-cases and de-duplicates them; an empty list accepts every method). It also documents what a class-level `#[Route]` gives (path prefix, name prefix, default priority; its methods are ignored), and the composed route name `<class-level name or 'default'>_<method-level name or 'default'>` (D-133).
- `Routing\RouterInterface` documents `matchRequest()`: null when no route matches the path; `@throws MethodNotAllowedExceptionInterface` when the path matches but no route accepts the method; HEAD falls back to GET. It documents `getRoutes()`: match order (priority descending, declaration order within a priority), empty until the router is booted. Reverse routing would come as a separate interface.
- `Runtime\RuntimeInterface::loop()` documents the worker loop: boot once (`boot()`, then `configure()`); then, per request, build, handle and emit, call `terminate()` for a `TerminableInterface` kernel, and always call `reset()`. A boot failure propagates; a malformed request is answered 400, any other failure to build the request and a kernel that throws 500, each reported to the runtime's logger. A request that cannot be built, or a throwing kernel, gets a last-resort 400 or 500. A throw from `emit()` or `terminate()` is caught and the worker keeps serving. A failed `reset()` ends the worker. `$maxRequests` is a positive int (D-140).
- `Runtime\AuditRunnerInterface::run()` documents its preconditions: a readable script the implementation runs with its interpreter, started in argv form and never through a shell command string, and an existing working directory. A process failure never throws: it returns 127 when the script cannot be started and 124 when it is stopped at the deadline, each with an error line through `$onLine`; any other non-zero code is the script's or its interpreter's. A blank script path throws `ValidationExceptionInterface` (D-139, amended 2026-12-09).
- **The cache exception markers are PSR-6 markers too.** `Cache\Exception\CacheExceptionInterface` also extends `Psr\Cache\CacheException`, and `Cache\Exception\InvalidCacheKeyExceptionInterface` also extends `Psr\Cache\InvalidArgumentException`, which PSR-6 requires for an invalid key: `catch (\Psr\Cache\InvalidArgumentException)` now catches the PSR-6 pool's key errors. No method is added; catches only widen.
- `Auth\WebAuthn\SignCountCompareAndSetInterface::compareAndSetSignCount()` keeps the counter moving forward, as `updateSignCount()` does: it refuses a count lower than or equal to the expected one, except 0 over a stored 0.
- `Security\Csrf\CsrfTokenManagerInterface::issue()` throws `InvalidArgumentException` for a negative TTL, which was only a caller error.
- `Console\Exception\CommandNotFoundExceptionInterface`: exit code 64 answers a name that is not found at dispatch; one that escapes a command's own `execute()` is that command's failure (1), as `CommandInterface::execute()` states.
- `Security\Csrf\CsrfTokenInterface::isExpired()` takes a required `DateTimeImmutable $now`, the caller's clock (PSR-20) `now()`, so the value object never reads the system clock. An implementation that keeps an optional `$now` still satisfies the contract (D-142).
- `Security\Csrf\CsrfTokenManagerInterface::issue()`, `validate()` and `refresh()` name their second parameter `$binding` instead of `$sessionId`; a named-argument caller using `sessionId:` must rename. The docblock now gives the contract's promises, not one implementation's wire format: stateless; a token bound to (id, binding); `validate()` runs in constant time and never throws; `issue()` refuses an empty binding with `InvalidArgumentException`; `$ttlSeconds` is null (default), 0 (no expiry) or positive (D-143).
- `Security\Csrf\Attribute\RequiresCsrfToken`'s default id is written `Csrf\Constant::DEFAULT_TOKEN_ID`; the value is still `_default`.
- **BC for implementers:** `Security\SubjectResolverInterface::resolve()` returns `?object` instead of `mixed`. An implementation that declares `mixed`, an array or a scalar no longer loads: return the domain object, or a value object of your own that holds the route parameters (D-151).
- `Security\VoterInterface::decide()` takes `?object $subject = null` instead of `mixed`: the resolved domain object, else the PSR-7 request, else null. An implementation that still declares `mixed $subject` remains valid (D-152).
- `Security\SecurityInterface::analyze()` types `$expectations` as `list<class-string>` and documents `SecurityExceptionInterface` as its only exception; the `ReflectionException` it used to document could not occur (D-149).
- `Security\Attribute\Voter::$name` is documented as `class-string<VoterInterface>`, so static analysis flags a name that is not a voter class (D-141).
- `Security\SecurityRuleInterface` is marked `@internal` and leaves the BC promise; only the security component's level rules implement it (D-150).
- `Service\ReflectionServiceInterface::newInstance()` is generic (`@template T of object`, `class-string<T>` in, `T` out) and takes `array<string, scalar|array|object|null>` named arguments, with no `mixed` (D-154).
- **BC:** `Telemetry\Metrics\PoolStatsInterface::idle()` is renamed `idleConnections()`, a quantity like `activeLeases()` and `capacity()` (D-163).
- Each Telemetry enum now states the enum rule. `Metrics\Enum\MetricType` is open: a 1.x minor may add a case, so keep a default arm. `Enum\SpanKind` and `Enum\SpanStatus` are closed: they are OpenTelemetry's complete sets.
- **BC for implementers:** `Validation\ViolationInterface::getInvalidValue()` returns `object` instead of `mixed`: the validated object, with the failing value at `getPropertyPath()` when that is not empty (D-169).
- `Validation\ValidatorInterface::validate()` documents `list<string> $groups`, and `ValidationResultInterface::getViolations()` returns `list<ViolationInterface>` (D-165, D-167).
- Docblocks now give the semantics implementers and callers rely on: `#[Voter]` consensus and fail-closed configuration errors (D-141); `CsrfTokenInterface` (D-142); `ReflectionServiceInterface`'s failure rules (D-153); `ResettableInterface`'s reset rules, which are: after every request, idempotent, a throw does not stop the other resets, and `implements` is declared on the class itself (D-155); `TracerInterface`'s span lifecycle and worker-safety rule (D-157); `SpanInterface::end()` and the calls after it, plus capability interfaces for new features (D-158); `TextMapPropagatorInterface`'s carrier rules (D-159); `MetricsRegistryInterface`'s naming, sign and never-throw rules, with `observe()` exported as `<name>_sum` and `<name>_count` (D-161); `PoolStatsInterface`, which no shipped pool implements yet, and its invariant (D-162); `ValidatorInterface`, `ValidationResultInterface` and `ViolationInterface` (D-164, D-166, D-168).
- Documentation only for `Attribute\Dto` (the three things it drives: controller argument hydration, `serializer:compile`, the `openapi:generate` schema), for `Enum\Failsafe` (a closed set: no case is added in 1.x) and for `Constant\Constant` (members grouped by role).
- **Breaking:** requires PHP `^8.5.14` (was `^8.5`), the security release of December 2026.
- CI: TruffleHog v3.100.1 (pinned with its `version:` input), igor-php 0.11.0 (pinned for every step of the igor job), Composer 2.11.2 and the Codecov CLI v11.3.2, each a fixed release.
- Development dependencies: PHPUnit 12.5.45, psalm 6.21.4, igor-php `^0.11.0` and mago `^1.61`. `phpunit.xml` drops `cacheResult`, the PHPUnit 12.5 default.
- `composer igor` runs `scripts/igor-pinned.sh`: igor-php 0.11.0, the release pinned there, kept in `vendor/` after its first download.
- `composer mago` runs `scripts/mago-pinned.sh`: Mago 1.61.0, the release pinned there, checked against its SHA-256 before it runs, kept in `vendor/` after its first download.
- `igor.json`: `Psr\` is back among the safe namespaces, which igor's own defaults include.

### Deprecated
Each is removed in `1.0.0-RC1`. Class constants carry the native `#[\Deprecated]`; classes, interfaces, a promoted property and interface methods carry a `@deprecated` docblock, because PHP refuses the attribute on the first three and never fires it on an interface method.
- `Cache\Constant::DEFAULT_TTL`. Nothing applies it: an omitted TTL means the adapter's configured `default_ttl`, else no expiry (D-042).
- 26 `Constant\Constant` members that nothing reads: `SECURITY_LEVEL0` to `SECURITY_LEVEL10` (the level is the int key `waffle.security.level`), `ENV_DEFAULT`, `ENV_EXCEPTION`, `FAILSAFE_DEFAULT`, `QUESTIONMARK`, `DEFAULT`, `DEFAULT_DATA`, `WEB`, `REQUEST_URI`, `TYPE_STRING`, `TYPE_INT`, `DS_STORE`, `METHOD_GET` and `METHOD_POST` (use `Routing\Constant`), and `ATTR_CONTROLLER` and `CONTROLLER` (nothing publishes `_controller`; use `ATTR_CLASSNAME`) (D-065 to D-069).
- `Container\CompilableContainerInterface` and `Container\CompiledContainerInterface`, both `@internal`: the compiled container is retired (2026-12-28). Behind the `SecureContainer` the kernel boots with, it handed every service back to the runtime container. Nothing replaces them.
- `Controller\BaseControllerInterface`, an empty marker nothing reads, with the `Controller` namespace (D-080).
- `Http\ServerRequestFactoryInterface`, an empty extension of PSR-17's `ServerRequestFactoryInterface` that nothing types against. Type against `\Psr\Http\Message\ServerRequestFactoryInterface` (D-108).
- The `Reactive\` contracts, after SPK-02's no-go verdict of 2026-12-05: `Attribute\Broadcast`, `BroadcastBufferInterface`, `BroadcastTransportInterface` and `MutationRecord`. A hub-tested design returns in 1.1; until then, dispatch an explicit event. `MutationRecord::$value` keeps its native `mixed` until the removal (D-127 to D-132).
- `Routing\Attribute\Route::$arguments`. Discovery never reads it: each argument's name and type come from the method signature, so drop `arguments:`. Until then its documented type is `list<object>|null` (D-134).
- `Routing\RouterInterface::boot()`. Nothing boots a router through the contract; boot the concrete router through its own `boot()` (D-138).
- `Security\Csrf\CsrfTokenManagerInterface::refresh()` (it is `issue()` with the default TTL; use `issue()`), `revoke()` (a no-op; rotate the signing secret to invalidate tokens) and `hasValid()` (always false; call `issue()`) (D-144, D-145, D-146).
- `Security\Exception\SecurityExceptionInterface::serialize()`, now typed `array{message: string, code: int}`; read `getMessage()` and `getCode()` instead (D-148).

### Removed
- `Auth\Constant::OAUTH_TRANSACTION_COOKIE` (`WAFFLE_OAUTH_TX`), which no code used; an app names its own transaction cookie (D-010).
- `Console\Constant::COMMAND_NAME_SEPARATOR`, which nothing read (D-055).
- `Console\Enum\ExitCode::isSuccess()` and `isFailure()`, which no caller used. `ExitCode::from()` cannot classify a status outside the enum's cases; the rule stays `0` = success (D-057, D-058).
- **BC for implementers:** `Data\Connection\ConnectionInterface::kind()` and `::id()`, which no production code called. Narrow a lease with `instanceof PdoConnectionInterface` or `RedisConnectionInterface`. `ConnectionKind` stays, as the label `ConnectionTrackerInterface` takes. Delete both methods: their `#[\Override]` is now a fatal error (D-085, D-086).
- `EventDispatcher\ListenerProviderInterface`, a parallel abstraction that nothing implemented or used. Listener providers implement PSR-14's `Psr\EventDispatcher\ListenerProviderInterface` (D-100).
- **BC:** `Parser\YamlParserInterface` and with it the `Parser` namespace. Nothing typed against it; config's `YamlParser` stays a concrete class (D-114, M-console-ops-08).
- `System\SystemInterface`, and with it the `System` namespace. It had one implementer (waffle's `AbstractSystem`) and no caller (D-156).
- `Telemetry\Metrics\Enum\MetricType::Histogram`. Nothing emitted it, and `observe()` is recorded as the `<name>_sum` and `<name>_count` counters. A bucketed histogram can return in 1.x as an added case (D-160).

### Fixed
- Cache docblocks. `Cache\Constant::MAX_KEY_LENGTH`: 64 is the length PSR-16 requires support for, and the Waffle adapters refuse longer keys. `CacheExceptionInterface` calls its children sub-interfaces. `CacheBackendUnavailableExceptionInterface::getBackend()` names the `Cache\Constant::BACKEND_*` values instead of an unshipped memcached backend.
- `HttpClient\Exception\HttpClientExceptionInterface` calls `RequestExceptionInterface` and `NetworkExceptionInterface` its sub-interfaces, not concrete exceptions. `HttpClient\Exception\RequestExceptionInterface` no longer lists an unresolvable host (a network failure under PSR-18) and names a target the client's outbound policy refuses (D-110).
- `Routing` docblocks that misstated the shipped behaviour. `RouterInterface::getRoutes()` said declaration order; it is match order. `MatchedRoute::$arguments` said it came from `#[Argument]` attributes; discovery reads the method signature. `Route::$name` said the name was unique; it is one part of the composed name.
- `Security\Csrf\CsrfTokenManagerInterface` documented the binding as the `WAFFLE_SID` cookie value, but the CSRF middleware validates against `auth:<subject>` for an authenticated request, else `anon:<session id>`, so a token issued as documented was refused. The contract now documents the binding format (S-A04-08).
- `Security\Csrf\Constant::REQUEST_ATTRIBUTE` now documents what the middleware actually publishes: the validated token id (a string), not a token instance. `InvalidCsrfTokenExceptionInterface` no longer mentions an 'active token' that the stateless design does not keep.
- `Serializer\DtoSerializerInterface::serialize()` documents its failure on a value that cannot be encoded (a string that is not valid UTF-8).

### Security
- S-B1-02 (MEDIUM, queue).
- S-B1-07 (LOW, queue).
- S-B1-08 (LOW, queue).
- S-A04-07 (LOW, contracts).
- S-A03-04 (LOW, contracts).
- Second audit, S-A03-01 (MEDIUM, skeleton).

### Documentation
- `CircuitBreaker\Event\CircuitStateChanged::$circuit` is documented as the circuit's name: the upstream origin, followed by a space and a group when the breaker splits that origin into several circuits (`https://api.example.com:443 reports`). It read as the origin alone (GW-12, found by the EcoShield gateway's trial of circuit groups).
- The README's namespace table drops the removed `Parser` and `System` namespaces and `ListenerProviderInterface`, marks the deprecated and `@internal` surface, and states where `mixed` remains: PSR-16 and PSR-6, and `Reactive\MutationRecord::$value` until `1.0.0-RC1`.

## [0.1.0-beta7] — 2026-11

**Theme: production-surface contracts — queue, serializer, mailer, health, rate limiting, outbound resilience and reversible migrations.**

### Added
- `Core\KernelInterface::$container` — a readable `public ContainerInterface $container { get; }`, so a test bridge (`waffle-commons/testing`, TEST-01) can swap in test doubles between `boot()` and `configure()` without importing the kernel's concrete classes (CARRY-04). **BC for direct implementers:** a class that implements `KernelInterface` itself must now expose a public readable `$container`; `waffle`'s `AbstractKernel` already does, so kernels that extend it are unaffected.
- `psr/clock` (PSR-20) joins the requirements, so the whole ecosystem shares one clock contract; new beta7 code takes the clock by injection (CARRY-04).
- `Attribute\ListOf` — declares the element type of a list-typed DTO member: `#[ListOf(OrderLine::class)]` for a `#[Dto]` class or a backed enum, `#[ListOf('string')]` for a scalar. PHP has no generics, so the build-time DTO-shape reader in `waffle-commons/utils` reads it, and the serializer and the OpenAPI generator agree on what a list holds (API-01/API-02, RFC-016).
- **`OpenApi\Attribute\` — what `openapi:generate` cannot read from a signature (API-01, RFC-016):** `Operation` (summary, description, tags, deprecated; on a controller class it gives defaults to every route of the class), `Response` (repeatable: a status, its description and an optional `#[Dto]` body type; it rewrites a status the generator documents and adds any other) and `Property` (a description and an example on a DTO constructor parameter or property). Write them `#[OA\Operation(...)]` after `use Waffle\Commons\Contracts\OpenApi\Attribute as OA;`. Without them the generated document stays valid, only terse.
- **`Queue\` — background processing contracts (QUEUE-01, RFC-015):**
  - `MessageInterface` — a job: a strictly typed DTO that crosses the queue as JSON and is rebuilt through its constructor; delivery is at least once.
  - `Envelope` — the message plus what delivery needs: a stable id (handlers de-duplicate on it), the queue, `availableAt`, the failed `attempts`, the W3C trace context of the dispatcher, and the transport's receipt of the current delivery. Immutable from outside (`private(set)`, validating hooks); `withReceipt()` and `withNextAttempt()` return copies.
  - `QueueDispatcherInterface::dispatch()`, with an optional queue and `availableAt` for delayed work.
  - `QueueConsumerInterface` — `receive()` with a bounded wait, then `acknowledge()` or `release()`; an unsettled delivery is reclaimed, never lost.
  - `FailedMessageStoreInterface` and `FailedMessage` — the dead-letter store: the full envelope, the failure reason and the instant. The envelope is kept as it would be delivered again, so its attempts count every failed delivery, the last one included.
  - `Exception\QueueExceptionInterface` — transport failures.
- `Queue\MessageHandlerInterface` (QUEUE-02) — a worker's handler: `handles()` names the message class, `handle()`
  receives the message and its envelope; throwing fails the delivery. The handled classes double as the only
  classes a consumer rebuilds from a queue.
- **`Serializer\` — the serializer seam (API-02):** `DtoSerializerInterface` (`supports`, `denormalize`,
  `deserialize`, `serialize`) lets the controller argument resolver, the response converter and a queue driver
  use the serializer without importing it; `Exception\SerializerExceptionInterface` marks its failures (the
  exception code is the HTTP status).
- **`Mailer\` — the mailer contract (QUEUE-03):** `MailerInterface::send()`, the `Email` DTO and `Exception\MailerExceptionInterface`. `Email` is a `#[Dto]` and a queue message, so transactional mail is dispatched to a worker. Its hooks validate every address and keep CR/LF out of the subject (no header injection). SMTP and API transports stay post-v1.
- **`Health\` — health and readiness probes (OPS-01, RFC-023):** `HealthCheckInterface` (`name()`, `isCritical()`, `check()`), the binary `HealthResult` (`up()`, `down()`, a detail for the private report only) and `Enum\HealthStatus`. A probe never throws and does not time itself: the probe middleware measures every check and exports the durations to `/waffle-metrics` (RFC-023 §5).
- **`RateLimit\` — rate limiting (NET-01, RFC-017 §3.1):** `RateLimiterInterface::consume()` (a configured limiter; a storage outage never surfaces as an exception, the limiter applies its `on_storage_failure` mode), `LimiterStateStorageInterface` (an atomic refill-and-take on a shared token bucket, so concurrent workers never over-admit — a PSR-16 cache cannot do that), the `TokenBucket` and `RateLimitDecision` DTOs (the `RateLimit-*` and `Retry-After` values, validated by hooks) and `Exception\StateStorageExceptionInterface`.
- `HttpClient\TimeoutPolicy` and `HttpClient\RetryPolicy` (NET-02, RFC-024 §3.1) — immutable, hook-validated outbound policies: no infinite timeout can be built (`≤ 0` and values above the ceilings are refused; today's ceilings are the defaults), and retries are bounded by attempts, backoff cap and a total budget; only idempotent methods retry unless opted in.
- `HttpClient\SettlingClientInterface` (NET-02/03, RFC-024 §3.3) — extends `ConcurrentClientInterface` with `settleRequests()`: every request of a batch maps to its response or to the client exception it failed with, in key order, and nothing is thrown. The resilience decorators settle through it, and a decorator in another component (auth's outbound credentials) implements it to keep a batch concurrent below it.
- **`CircuitBreaker\` (NET-03, RFC-024 §3.2):** `CircuitBreakerPolicy`, `Enum\CircuitState`, `CircuitDecision`, `CircuitStateStorageInterface` (atomic shared state, same storage family as the rate limiter: it throws `RateLimit\Exception\StateStorageExceptionInterface`), the PSR-14 event `Event\CircuitStateChanged` and `Exception\CircuitOpenExceptionInterface` (code 503, never retried).
- `Http\ClientIpResolverInterface` (NET-01) — the client address behind trusted proxies: the right-most `X-Forwarded-For` hop that is not an allow-listed proxy, so a client cannot choose its own rate-limit key.
- `Constant\Constant::ATTR_PARAMS` (`'_params'`), the request attribute that carries the matched route's placeholder values, next to `ATTR_CLASSNAME`, `ATTR_CONTROLLER` and `ATTR_METHOD`. The routing middleware sets it and the controller dispatcher reads it under this name, which until now both spelled as a literal (CARRY-06).
- **`Data\Migration\` — reversible migrations (OPS-03, RFC-014):** `MigrationRunnerInterface` gains `rollback(int $steps = 1, ?Closure $onReverted = null)` (reverts the most recent versions through their `V.down.sql` scripts, checking every target before anything runs) and `status()` (a `list<MigrationState>`: version, `Enum\MigrationStatus` applied/pending/missing, whether a down script exists, the ledger instant). **BC for direct implementers:** a class that implements the interface itself must add both methods; `waffle-commons/data`'s `MigrationRunner` does.

### Fixed
- `psr/http-factory` ^1.1 is now a declared requirement. `Http\ServerRequestFactoryInterface` and `Handler\ResponseFactoryAwareInterface` use the PSR-17 interfaces, which were only installed through a development tool, so an install without development dependencies loaded interfaces whose parents were missing.

## [0.1.0-beta6] — 2026-09

**Theme: stabilisation — object-level ABAC seam.**

### Added
- `Security\SubjectResolverInterface` — resolves the domain subject a route parameter identifies, so voters can express object-level (anti-IDOR) rules. Resolution is lazy, voter-gated and fail-closed at the consumer (SEC-05).

### Fixed
- `#[PublicAccess]` is restricted to `Attribute::TARGET_METHOD`. Class-level placement silently exempted every method of a controller, including ones added later (Beta6 audit SEC-05).

### Changed
- **Worker-safety audit coverage.** This component was never audited by `wfl igor`: it had no `igor-php/igor-php` in `require-dev`, so the ecosystem runner silently skipped it for four releases. It now ships `igor.json`, the `composer igor` script, and the dev dependency, and is part of the 0-KO gate.

### Documentation
- The README now links into the central Diátaxis documentation tree (DOC-02).

## [0.1.0-beta5] — 2026-07-08

**Theme: Beta5 contract surface — telemetry, async & context-aware authorization.**

### Added
- **Telemetry / observability (OBS-01 · RFC-005)** — contract-first tracing surface, SDK-free: `Telemetry\TracerInterface` (start/activate a span, expose the active context), `Telemetry\SpanInterface`, `Telemetry\SpanContextInterface` (immutable W3C Trace Context — `traceId` / `spanId` / `traceFlags` / `traceState` / `toTraceparent`), `Telemetry\TextMapPropagatorInterface` (inject/extract across a header carrier), plus the `Telemetry\Enum\{SpanKind, SpanStatus}` enums. Ships zero-overhead no-op defaults so the core depends only on the contract: `Telemetry\{NullTracer, NullSpan, NullSpanContext, NullTextMapPropagator}`. The real OpenTelemetry binding lives in `waffle-commons/telemetry-otel` — the SDK never enters the contracts perimeter.
- **Metrics ports (OBS-01 · RFC-005)** — `Telemetry\Metrics\MetricsRegistryInterface` (`increment` / `observe` / `gauge`, worker-state-out-of-heap mandate), `Telemetry\Metrics\MetricsCollectorInterface` (stateless scrape-time sampling), `Telemetry\Metrics\PoolStatsInterface` (live connection-pool utilisation for `/waffle-metrics`), the `Telemetry\Metrics\MetricSample` value object and `Telemetry\Metrics\Enum\MetricType` enum (counter / gauge / histogram), plus the no-op `Telemetry\Metrics\NullMetricsRegistry` default.
- **Async finish-request deferral (ASYNC-01 · RFC-015)** — `Async\TaskRunnerInterface` (extends `ResettableInterface`: `defer` / `run` / `pending` — bounded per-request budget, Fiber-isolated drain at finish-request), `Async\DeferredTaskInterface` (a self-contained, bounded unit of post-response work), and the deferral exception markers `Async\Exception\AsyncExceptionInterface` and `Async\Exception\DeferralBudgetExceededExceptionInterface` (the explicit "move it to a real queue" signal, exposing `budget()`).
- **Concurrent HTTP client / promises (ASYNC-02)** — `HttpClient\ConcurrentClientInterface` (parallel `sendRequests` batch + non-blocking `promise`), `HttpClient\PromiseInterface` (`then` / `catch` settle callbacks + blocking `wait`), and the `HttpClient\Enum\PromiseState` enum (pending / fulfilled / rejected).
- **Connection-pool ports (DBAL-01/02 · RFC-022)** — backend-neutral pooling: `Data\Connection\ConnectionPoolInterface` (heal-on-lease `acquire` / `release`), `Data\Connection\ConnectionInterface` (`kind` / `isAlive` / `id`), the narrowed `Data\Connection\RelationalConnectionPoolInterface` (typed `PdoConnectionInterface` acquire + request-scoped `beginRequestScope` / `endRequestScope` for one-transaction-per-request) and `Data\Connection\RedisConnectionPoolInterface`, plus the typed handle accessors `Data\Connection\{PdoConnectionInterface, RedisConnectionInterface}`.
- **Reactive broadcast ports (REACTIVE-01 · RFC-018)** — the `#[Reactive\Attribute\Broadcast]` property attribute, `Reactive\BroadcastBufferInterface` (extends `ResettableInterface`: request-scoped, I/O-free `record` + finish-request `drain`), `Reactive\BroadcastTransportInterface` (SSE / Mercure sink — `push` / `pushBatch`), and the immutable `Reactive\MutationRecord` value object.
- **WebAuthn / passkeys (AUTH-01 · RFC-021)** — `Auth\WebAuthn\WebAuthnVerifierInterface` (stateless attestation/assertion verification wrapping `web-auth/webauthn-lib`) with its supporting surface: `Auth\WebAuthn\{WebAuthnUserInterface, CredentialRepositoryInterface, RegisteredCredentialInterface, RegistrationOptionsInterface, AssertionOptionsInterface}` and the exception markers `Auth\WebAuthn\Exception\{WebAuthnExceptionInterface, InvalidWebAuthnRegistrationExceptionInterface, InvalidWebAuthnAssertionExceptionInterface}`.
- **AOT container (AOT-01 · RFC-019)** — `Container\CompiledContainerInterface` (extends `ContainerInterface`): marker for the build-time, reflection-free compiled container that must produce a service graph identical to the runtime container and remains a drop-in fallback.

### Changed
- **Context-aware authorization (AUTHZ-01)** — `Security\VoterInterface::decide()` now takes a request-scoped `Auth\SecurityContextInterface $ctx` (identity, roles, client IP) plus an optional `mixed $subject` (the resource under decision, or the PSR-7 request), replacing the prior context-free signature. This unlocks ownership / IDOR / ABAC rules expressed against the authenticated identity. Voters MUST remain stateless — read everything from `$ctx` / `$subject` — and the fail-closed deny-by-default contract is preserved.

### Dependencies
- Lockstep version bump; `composer.lock` refreshed with the beta-5 dependency wave.

## [0.1.0-beta4] — 2026-06-13

**Theme: security hardening, worker-mode diagnostics & DX (RC-readiness groundwork).**

### Added
- `Validation\SelfValidatingInterface` — opt-in `assertValid()` contract behind the injectable, mockable validator (DX-05).
- `Data\Connection\ConnectionTrackerInterface` (extends `ResettableInterface`) and the `Data\Connection\ConnectionKind` enum — the orphaned-connection tracer port (DIAG-03).
- `Handler\ResponseFactoryAwareInterface` — interface-based response-factory injection for controllers (ARCH-05).
- `Http\GlobalsFactoryInterface` — the "build a PSR-7 request from the ambient SAPI/superglobals" port, letting `runtime` depend on the abstraction instead of `http`'s concrete `GlobalsFactory` (perimeter remediation).

### Changed
- Worker-safety migration to igor-php 0.7 (`#[WorkerSafe]`).

## [0.1.0-beta3] — 2026-06-07

**Theme: identity federation & stateless persistence (RFC-021 / RFC-022 contract surface).**

### Added
- **Auth (RFC-021)** — `Auth\Assertion\{UserAssertionInterface, AssertionSignerInterface, AssertionVerifierInterface}` formalising the Gateway Assertion Protocol (`X-Wfl-Assert-User`), plus the dedicated auth exception marker interfaces consumed by the RFC 7807 error handler.
- **Data / SQR (RFC-022)** — `Data\Enum\{Direction, Operator}`, the `Data\Query\{ComparisonInterface, OrderInterface}` predicate contracts, the repository surface — `Data\Repository\RepositoryInterface` (reads: `find` / `findOne` / `stream`) and `Data\Repository\WritableRepositoryInterface` (CRUD writes: `save` / `delete` / `findById`) — the pure `Data\Mapper\DataMapperInterface` (entity ⇄ storage-row mapping, no Active Record), and the data-layer exception interfaces (`DatabaseExceptionInterface`, `SecurityPathViolationExceptionInterface`, `UnauthenticatedAccessExceptionInterface`).
- `Data\Warmup\DataWarmerInterface` — CLI-side artifact warmer behind the new `data:warmup` console command: pre-compiles SQR trees / routing tables into OPcache shared memory; implementations must be stateless and idempotent.
- `Runtime\AuditRunnerInterface` — contract for running an external audit script and streaming its output line-by-line (`run(string $scriptPath, string $workingDirectory, array $arguments, Closure $onLine): int`). Backs the new `igor:audit` console command; the concrete `ProcessAuditRunner` lives in `waffle-commons/runtime`, so `console` gains no dependency edge (mirrors the `MigrationRunnerInterface` arrangement).
- `Core\TerminableInterface` — post-response teardown hook implemented by the kernel for FrankenPHP worker-loop hygiene.

### Changed
- Lockstep version bump; `composer.lock` refreshed with the beta-3 dependency wave.

## [0.1.0-beta2.1] — 2026-05-30

### Changed
- Lockstep re-tag of `0.1.0-beta2` (umbrella housekeeping patch) — no source changes in this component.

## [0.1.0-beta2] — 2026-05-29

**Theme: HTTP correctness — typed contracts for 405 Method Not Allowed.**

### Added
- `Waffle\Commons\Contracts\Routing\Exception\MethodNotAllowedException` (concrete `final` class) and its `MethodNotAllowedExceptionInterface` marker. Carries the list of allowed methods so downstream renderers can emit the RFC 7231 `Allow` header.
- `Waffle\Commons\Contracts\Routing\Attribute\Route`: gained a `$methods` array parameter (`['GET']` by default; empty array means "any"). Constructor parameter order normalised so `$path` precedes `$methods`.
- `Waffle\Commons\Contracts\Routing\Constant`: HTTP method string constants (`METHOD_GET`, `METHOD_POST`, `METHOD_PUT`, `METHOD_PATCH`, `METHOD_DELETE`, `METHOD_HEAD`, `METHOD_OPTIONS`).
- `Waffle\Commons\Contracts\Routing\MatchedRoute`: minor refinement (additional metadata fields).
- `Waffle\Commons\Contracts\Exception\WaffleExceptionInterface`: explicit base interface for the framework's exception hierarchy.

### Changed
- `Route` attribute constructor parameter order reordered (`$path` first, `$methods` second); pre-existing call sites already used named arguments, so no source-level breakage in the ecosystem.
- `MethodNotAllowedException`'s default English exception message (previous default was French — unified with the ecosystem language policy).

### Fixed
- Trailing-newline normalisation in `src/Security/Csrf/Constant.php`.

### Tests
- `RouteTest`: 56 lines added, covering new `methods` parameter shape and edge cases.
- `MethodNotAllowedExceptionTest`: 51 lines added, covering allowed-methods payload + 405 status code.

### Dependencies
- `composer.lock` refreshed (PHPUnit, Symfony polyfills).

## [0.1.0-beta1]

See the umbrella [CHANGELOG](../CHANGELOG.md#010-beta1) for the full Beta-1 narrative — the cross-component framing belongs there.
