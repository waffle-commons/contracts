# Backward-compatibility policy: `waffle-commons/contracts`

`waffle-commons/contracts` holds the interfaces, value objects, enums, attributes, constants and
exception interfaces that every Waffle component depends on, and that applications implement or call.
This file says what stays compatible, from which version, and how a symbol leaves.

The promise protects code that uses contracts as documented: implementing an interface, calling its
methods (with positional or named arguments), catching its exception interfaces, constructing its value
objects, reading its constants and enums, and placing its attributes.

## 1. Versions

- **Before 0.1.0-beta8**, contracts carried no compatibility promise.
- **0.1.0-beta8 is the API freeze.** Its tag freezes the surface described in §2. Between 0.1.0-beta8
  and 1.0.0, only bug fixes, security fixes, documentation and the removal of what 0.1.0-beta8
  deprecated ship.
- **1.0.0-RC1** removes every symbol deprecated in 0.1.0-beta8 (§8), so 1.0.0 ships no deprecated
  symbol. 1.0.0 is the code of the last release candidate, unchanged.
- **From 1.0.0**, Semantic Versioning 2.0.0 applies, as §5 spells out.

## 2. What the promise covers

Every public symbol under `Waffle\Commons\Contracts\` that is not marked `@internal` (§3):

- **Interfaces.** The fully qualified name; the parent interfaces; every method's name, parameter names,
  parameter types, default values and return type; the interface's constants and properties; and the
  semantics its docblocks state: preconditions, side effects, failure modes (`@throws`) and the
  obligations placed on implementers. A docblock obligation is part of the contract, not a comment.
  Every interface is closed for growth (§5).
- **DTO, value-object and event shapes.** Classes such as `Queue\Envelope`, `Mailer\Email`,
  `Routing\MatchedRoute`, `HttpClient\RetryPolicy` or `RateLimit\RateLimitDecision`: the class name, its
  `final` and `readonly` modifiers, the constructor's parameters (names, order, types, defaults), the
  public properties and their types, the named constructors and withers, and what the property hooks
  accept and refuse, ceilings included (below).
- **Enums.** The name, the backing type, every case and its backing value, and whether the enum is open
  or closed (§6).
- **Attributes.** The name, the targets, whether it is repeatable, and the constructor's parameters
  (names, order, types, defaults). Attributes are found by name: a renamed or moved attribute is not
  found, even through `class_alias()`.
- **Exception interfaces.** The name and the hierarchy, that is, which `catch` blocks catch which
  failures. Every other exception interface extends `Exception\WaffleExceptionInterface`, directly or
  through its domain's root, so `catch (WaffleExceptionInterface $e)` catches every failure a component
  reports through a contract. Catch the contract interface, never a component's concrete exception class:
  several components define their own classes for the same interface. PHP and PSR built-ins thrown for a
  caller error, or required by a PSR, stay outside this hierarchy (a value object's hook throws
  `\InvalidArgumentException`, for instance).
- **Constants.** Name, type and value. The holders `Auth\Constant`, `Cache\Constant`,
  `Constant\Constant`, `Routing\Constant` and `Security\Csrf\Constant` are final classes, and the two
  constants of `Queue\QueueDispatcherInterface` are final. Values follow three rules:
  - the wire names in `Auth\Constant` and `Security\Csrf\Constant` (header, cookie and form-field names,
    request attributes, environment keys, claim names, key-derivation labels) never change;
  - a security floor, such as `MIN_SECRET_BYTES` in either holder, may only rise, and only as an
    announced security fix;
  - every other value, a TTL such as `Auth\Constant::ASSERTION_TTL` or
    `Security\Csrf\Constant::DEFAULT_TTL` included, changes only in a major release.
- **The concrete classes contracts ships.** The null objects (`Telemetry\NullTracer`,
  `Telemetry\NullSpan`, `Telemetry\NullSpanContext`, `Telemetry\NullTextMapPropagator`,
  `Telemetry\Metrics\NullMetricsRegistry`): class name, no-argument constructor, inert behaviour. The
  routing exceptions (`Routing\Exception\RouteNotFoundException`,
  `Routing\Exception\MethodNotAllowedException`): name, constructor, the interfaces they implement and
  their default code.
- **PSR-bound signatures.** Where a contract extends a PSR interface (PSR-6, PSR-11, PSR-14, PSR-16,
  PSR-17 and PSR-18), it keeps the PSR's signatures, narrowed only where PHP's variance allows and the
  contract says so: `Container\ContainerInterface::get()` returns `object`. 1.x never changes them.

**Ceilings.** The resilience policies publish their bounds as typed constants, which their hooks and
constructors enforce:

| Policy | Bounds |
|---|---|
| `HttpClient\TimeoutPolicy` | `MAX_CONNECT_MS` = 30 000, `MAX_TOTAL_MS` = 120 000 |
| `HttpClient\RetryPolicy` | `MAX_ATTEMPTS` = 10; `MAX_DELAY_MS` = 60 000 for the base delay and the cap; `MAX_BUDGET_MS` = 120 000; base delay ≤ cap ≤ budget |
| `CircuitBreaker\CircuitBreakerPolicy` | `MAX_HALF_OPEN_TRIALS` = 10; `MAX_WINDOW_SECONDS` = 3 600; `MAX_COOL_DOWN_SECONDS` = 3 600; `minimumCalls` has no ceiling |

A value outside its bounds makes the constructor throw an `\InvalidArgumentException`, so an application
that builds its policies from configuration at boot refuses to boot.

**`mixed`.** No contract declares `mixed`, with one exception that an external standard forces:
`Cache\CacheInterface` extends PSR-16 and `Cache\CacheItemPoolInterface` returns PSR-6 items, and both
standards type a cached value as `mixed`. Until 1.0.0-RC1 removes it, the deprecated
`Reactive\MutationRecord::$value` also carries `mixed` (§8.1).

## 3. What it does not cover

- **Symbols marked `@internal`**, even when PHP makes them public. They serve the framework's own
  components and may change in any release:
  - `Console\ConsoleApplicationInterface` and `Console\Constant`;
  - `Constant\Constant::CURRENT_DIR`, `PREVIOUS_DIR`, `PHPEXT`, `EMPTY_STRING`, `ARRAY_SEPARATOR_ALL`,
    `TYPE_MIXED` and `TYPE_VOID`;
  - `Container\CompiledContainerInterface` and `Container\CompilableContainerInterface`, the seams of
    the ahead-of-time container compiler;
  - `Security\SecurityRuleInterface`.
- **Component classes**, unless this file or the component's own documentation says otherwise: the
  concrete classes of every `waffle-commons/*` package other than contracts, the test doubles of
  `waffle-commons/testing` included. Each component's CHANGELOG lists their changes, and the freeze
  applies to them too: after the 0.1.0-beta8 tag, bug fixes only.
- Exception messages and log messages.
- Generated artefacts (the compiled container, the route trie, compiled normalizers): regenerate them
  after an upgrade.
- Behaviour that no docblock or reference page states.
- **WebAuthn Level 3 backup flags.** 1.0 does not model backup eligibility or backup state:
  `Auth\WebAuthn\RegisteredCredentialInterface` does not carry them and
  `Auth\WebAuthn\CredentialRepositoryInterface` does not store them, so verification skips the Level 3
  check that a credential's backup eligibility is unchanged. 1.1 may add them through an optional
  interface on the stored credential.

## 4. Deprecation

- **How a symbol is marked.** Where PHP allows it, with the native attribute
  `#[\Deprecated(message: '<reason>; use <replacement>', since: '<version>')]`: on functions, methods,
  class constants, enum cases, global constants and traits. The attribute is a fatal error on classes,
  interfaces, enums and properties: those take a docblock tag,
  `@deprecated since <version>: <reason>; use <replacement>; removed in <version>`. On an interface method the attribute
  compiles but never fires, because every call reaches the implementation: the interface method takes
  the docblock tag, and the implementing method in the component takes the attribute.
  One exception: a method the framework itself still calls until its removal has the docblock tag alone, because
  the attribute would fire on the framework's own calls. The caller tells the user instead: `container:compile` on
  its error output, the kernel in its log when it loads a compiled container.
- **Where it is announced.** In the CHANGELOG of the package that holds the symbol and in this file
  (§8), with the version that deprecated it and its replacement. Before a release that removes
  deprecated symbols, the removal pass searches for both markers, the attribute and the docblock tag.
- **The 0.1.0-beta8 deprecations** are removed at 1.0.0-RC1, so 1.0.0 ships none.
- **From 1.0.0**, a symbol is deprecated in a minor release, keeps working until the end of that major
  version, and is removed only in the next major. Deprecating a symbol never changes its behaviour.

## 5. Semantic Versioning from 1.0.0

**Every interface is closed for growth.** Applications implement contract interfaces, if only as test
doubles, so no interface gains a method, a property, a constant or a parent interface in 1.x, and no
interface is "call-only", the auth and WebAuthn interfaces included. A new capability arrives as a
separate interface that implementations may add and callers check with `instanceof`, as
`Core\TerminableInterface` does beside `Core\KernelInterface` and `HttpClient\SettlingClientInterface`
beside `HttpClient\ConcurrentClientInterface`; OAuth `refresh()` and `userinfo()`, for instance, can
only arrive that way. `Config\ConfigInterface`, `Core\KernelInterface`, `Console\CommandInterface`,
`Container\ContainerInterface`, `Console\InputInterface`, `Cache\CacheItemPoolInterface`,
`Routing\RouterInterface`, `Telemetry\SpanInterface` and `Telemetry\Metrics\MetricsRegistryInterface`
are examples, not a complete list.

**A patch release (1.0.x)** may ship bug fixes, security fixes and documentation. It adds no public
symbol and changes no signature. A fix brings behaviour back to what the documentation states. A
security fix may raise a security floor (§2), and says so.

**A minor release (1.x.0)** may also:

- add interfaces, classes, enums, attributes and constants, a new constant on an existing holder
  included;
- add a capability interface, as above;
- add an optional parameter at the end of the constructor of a final DTO, value object or attribute,
  whose default keeps the previous behaviour;
- add a case to an open enum (§6);
- deprecate a symbol (§4);
- clarify a docblock without adding an obligation for implementers or a precondition for callers;
- raise the minimum PHP version (contracts requires `^8.5.14` today) or require a new PHP extension,
  when the CHANGELOG announces it.

**Only a major release (x.0.0)** may:

- add a member or a parent interface to an existing interface;
- change a signature: a parameter's name, type or default, a return type, by-reference passing, an
  enum's backing value;
- change a constant's type or value, other than a security floor that rises (§2); a wire name never
  changes;
- remove or rename a symbol, a parameter, a case or a constant, or move a symbol to another namespace;
- add a case to a closed enum;
- add a constructor parameter without a default, or reorder the parameters, on a DTO, value object or
  attribute;
- tighten a documented obligation, precondition or accepted range (a new ceiling, a stricter validation
  hook), or weaken a documented guarantee;
- change the exception hierarchy, other than adding a new exception interface below an existing one;
- remove a deprecated symbol.

An implementation may still accept a wider parameter type or return a narrower type than the contract
(PHP's variance rules); that is not a contract change.

## 6. Open and closed enums

- **Open enums** may gain a case in a minor release: `Data\Enum\Operator`,
  `Data\Connection\ConnectionKind`, `Console\Enum\ExitCode` and `Telemetry\Metrics\Enum\MetricType`.
  Code that matches on them keeps a default arm, and a component that cannot handle a case rejects it
  explicitly (a query compiler rejects an `Operator` it does not support with
  `\InvalidArgumentException`).
- **Closed enums** are frozen for the major version: `Data\Enum\Direction`,
  `Data\Migration\Enum\MigrationStatus`, `Console\Enum\Verbosity`, `HttpClient\Enum\PromiseState`,
  `CircuitBreaker\Enum\CircuitState` (its values are stored in Redis), `Health\Enum\HealthStatus`,
  `Telemetry\Enum\SpanKind` and `Telemetry\Enum\SpanStatus` (the complete OpenTelemetry sets), and
  `Enum\Failsafe`.
- An enum not listed here is closed.

## 7. Names kept as they are

Contracts are organised as `Waffle\Commons\Contracts\<Domain>\`, and components as
`Waffle\Commons\<Component>\`. The names below depart from those conventions and are kept on purpose:
moving them would break every consumer for no behavioural gain.

In contracts:

- the namespaces named by kind: `Attribute`, `Constant` and `Enum`, and `Controller` until 1.0.0-RC1
  removes it with `Controller\BaseControllerInterface` (§8.1);
- `Exception\Validation\ValidationExceptionInterface`, the catch type of every validation failure (an
  HTTP 422), rather than `Validation\Exception\…`;
- `RateLimit\Exception\StateStorageExceptionInterface`, which the circuit breaker's state storage also
  throws;
- `HttpClient\ConcurrentClientInterface::promise()`, rather than HTTPlug's `sendAsyncRequest()`;
- `Data\Connection\ConnectionKind`, in the data namespace although http's streams use it too;
- `Data\Connection\RelationalConnectionPoolInterface`, which names the family where its lease,
  `Data\Connection\PdoConnectionInterface`, names the handle;
- `Routing\MatchedRoute`, both the route-table entry and the match result;
- `Queue\MessageInterface`, which shares PSR-7's short name.

Outside contracts, stated here so that 1.x keeps them:

- the three spellings of the data layer: the `data` component and `data:warmup`, the `db:migrate`,
  `db:rollback` and `db:status` commands, and the `waffle.database.migrations_path` key;
- `igor:audit`, named after a tool rather than a domain;
- `waffle.trusted_hosts`, at the root of `waffle.*`;
- the root namespace of the waffle component, `Waffle\` (outside `Waffle\Commons\`), which holds
  `Waffle\Kernel`;
- both header prefixes: `X-Waffle-` (`X-Waffle-Time`, `X-Waffle-Memory`, `X-Waffle-Queries`) and
  `X-Wfl-` (`X-Wfl-Assert-User`, `X-Wfl-Webauthn-Ceremony`);
- the environment variables `APP_ENV` and `APP_DEBUG`, without the `WAFFLE_` prefix;
- `waffle.body_error`, a public request attribute: http's `GlobalsFactory` sets it to `malformed_json`
  when a JSON body cannot be decoded, and to `too_large` when it is longer than the factory decodes
  (utils' `Http\RequestBodyError` holds the names);
- the global `APP_ROOT` constant, which the waffle kernel reads when `waffle.paths.root` is not set,
  kept through 1.x; `waffle.paths.root` is the preferred key.

## 8. Changes in 0.1.0-beta8

The contracts CHANGELOG records each change of 0.1.0-beta8. This section lists what an application has
to plan for. Symbols are relative to `Waffle\Commons\Contracts\` in §8.1, and to the named component's
root namespace in §8.2 and §8.3 (`Waffle\Commons\<Component>\`, or `Waffle\` for waffle) unless they
say "from contracts".

### 8.1 Contracts

**Deprecated in 0.1.0-beta8, removed at 1.0.0-RC1:**

| Symbol | Use instead, or why it goes |
|---|---|
| `Cache\Constant::DEFAULT_TTL` | Nothing applies it: an omitted TTL means the adapter's configured `default_ttl`, else no expiry. |
| `Constant\Constant::SECURITY_LEVEL0` to `SECURITY_LEVEL10` | Unused: the security level is the integer configuration key `waffle.security.level`. |
| `Constant\Constant::ENV_DEFAULT`, `ENV_EXCEPTION`, `FAILSAFE_DEFAULT` | Nothing applies these defaults, and `exception` is not an environment the framework accepts. |
| `Constant\Constant::QUESTIONMARK`, `DEFAULT`, `DEFAULT_DATA`, `WEB`, `REQUEST_URI`, `TYPE_STRING`, `TYPE_INT`, `DS_STORE` | Generic literals that nothing reads. |
| `Constant\Constant::METHOD_GET`, `METHOD_POST` | `Routing\Constant::METHOD_GET` and `Routing\Constant::METHOD_POST`. |
| `Constant\Constant::ATTR_CONTROLLER`, `CONTROLLER` | Nothing writes a `_controller` attribute: routing publishes `ATTR_CLASSNAME` (`_classname`). |
| `Container\CompilableContainerInterface`, `Container\CompiledContainerInterface` | Both `@internal`: the compiled container is retired (§8.2), and nothing replaces it. |
| `Controller\BaseControllerInterface` | An empty marker that nothing reads; the `Controller` namespace goes with it. |
| `Http\ServerRequestFactoryInterface` | PSR-17's `Psr\Http\Message\ServerRequestFactoryInterface`. |
| `Reactive\Attribute\Broadcast`, `Reactive\BroadcastBufferInterface`, `Reactive\BroadcastTransportInterface`, `Reactive\MutationRecord` | The write-hook broadcast (REACTIVE-01) does not ship in 1.0; a hub-tested design is planned for 1.1. Until then, push server-sent events from an explicitly dispatched event. |
| `Routing\Attribute\Route::$arguments` | Nothing reads it: discovery builds the argument table by reflection. At 1.0.0-RC1, a `#[Route]` that still passes `arguments:` fails with an unknown named parameter. |
| `Routing\RouterInterface::boot()` | Boot the concrete router, which keeps its own `boot()`. At 1.0.0-RC1, an implementation drops `#[\Override]` from `boot()`. |
| `Security\Csrf\CsrfTokenManagerInterface::refresh()` | `issue()`. |
| `Security\Csrf\CsrfTokenManagerInterface::revoke()` | Rotate the signing secret to invalidate tokens. |
| `Security\Csrf\CsrfTokenManagerInterface::hasValid()` | Call `issue()`. |
| `Security\Exception\SecurityExceptionInterface::serialize()` | `getMessage()` and `getCode()`. At 1.0.0-RC1, an implementation drops the method or its `#[\Override]`. |

**Removed before the 0.1.0-beta8 tag:**

- `Auth\Constant::OAUTH_TRANSACTION_COOKIE`;
- `Console\Constant::COMMAND_NAME_SEPARATOR`;
- `Console\Enum\ExitCode::isSuccess()` and `isFailure()`;
- `Data\Connection\ConnectionInterface::kind()` and `id()`, so an implementation drops both methods or
  their `#[\Override]`; `Data\Connection\ConnectionKind` stays, for
  `Data\Connection\ConnectionTrackerInterface`;
- `EventDispatcher\ListenerProviderInterface`: use PSR-14's
  `Psr\EventDispatcher\ListenerProviderInterface`;
- `Parser\YamlParserInterface`, and with it the `Parser` namespace;
- `System\SystemInterface`, and with it the `System` namespace;
- `Telemetry\Metrics\Enum\MetricType::Histogram`; a bucketed histogram may return in a minor release as a
  new case (§6).

**Clarified (docblock only, signature unchanged):**
`Auth\WebAuthn\CredentialRepositoryInterface::updateSignCount()`. An implementation must never store a
sign count lower than or equal to the stored one, except 0 over a stored 0 (an authenticator without a
counter). Concurrent assertions need an atomic compare-and-set, offered by also implementing
`Auth\WebAuthn\SignCountCompareAndSetInterface`, which auth's `WebAuthnAuthenticator` prefers.
Implementations that already advance the counter monotonically are unaffected. 0.1.0-beta8 also
completes the other docblocks (preconditions, failure modes, obligations on implementers) and changes
some signatures before the tag; the contracts CHANGELOG lists them.

### 8.2 Deprecated in components, removed at 1.0.0-RC1

These are component symbols, outside the promise of §2, listed so that applications can plan:

- async: `Exception\InvalidBudgetException::budget()`; read its `$budget` property.
- auth: `WebAuthn\WebAuthnChallengeStoreInterface`, now an empty extension of the contract
  `Waffle\Commons\Contracts\Auth\WebAuthn\WebAuthnChallengeStoreInterface`; type against the contract.
  `WebAuthn\WebAuthnCeremony::finishRegistration()`; use `completeRegistration()`, which replays the
  options the server kept. `Codec\Base64Url`; use utils' `Codec\Base64Url`.
- config: `Trait\ParserTrait`; `DotEnv`'s handling of the unprefixed `DEBUG` variable (use `APP_DEBUG`).
- console: `Input\ArgvInput::bindArgumentNames()`; use `Console\InputInterface::withArgumentNames()`
  from contracts, which returns a bound copy. The `container:compile` and `route:compile` commands
  (`Command\ContainerCompileCommand`, `Command\RouteCompileCommand`), with
  `Compiler\ContainerCompiler` and `Exception\CompilerException`: see below.
- container: `Container::classDefinitions()` and `Container::memoise()`.
- http-client: `Client::CONNECT_TIMEOUT_MS` and `Client::TIMEOUT_MS` (use
  `HttpClient\TimeoutPolicy::DEFAULT_CONNECT_MS` and `DEFAULT_TOTAL_MS` from contracts);
  `Resilience\RetryingClient::MAX_BUDGET_MS` (use `HttpClient\RetryPolicy::MAX_BUDGET_MS` from
  contracts).
- routing: `Trait\RequestTrait`, `Router::$directory`, `Router::$files`, the `$cache` parameter of
  `Router::__construct()`, no longer used (pass `tracer:` by name), the `$_container` parameter of
  `RouteDiscoverer::discover()`, `Attribute\Argument`, and the export of the route trie:
  `Trie\RouteTrie::toArray()`, `fromArray()`, `isCompatible()` and `FORMAT`, with
  `Exception\IncompatibleRouteTrieException`.
- runtime: `Audit\ProcessAuditRunner::openProcess()`, which the runner no longer calls, so an override
  is ignored (override `startProcess()` instead); `Exception\ValidationException`.
- security: `Csrf\CsrfTokenManager::refresh()`, `revoke()` and `hasValid()`, with their interface methods
  (§8.1); `Container\SecureContainer::classDefinitions()`.
- telemetry: `Support\Coerce`.
- waffle: `Exception\ValidationException`, `Exception\RouteNotFoundException`,
  `Exception\Container\NotFoundException`, `Exception\WaffleException::serialize()`, the broadcast
  implementation (`Reactive\RequestBroadcastBuffer`, `Reactive\Sse\SseBroadcastTransport`,
  `Event\Listener\BroadcastFlushListener`), `Factory\CompiledContainerLoader` and the
  `waffle.paths.compiled_container` key.

The compiled container and the exported route table go without a replacement. Behind the
`SecureContainer` the kernel boots with, the compiled container handed every service back to the runtime
container, and the router never read the exported table. Drop both commands from `bin/waffle` and from
the image build, then delete the two files they wrote. `serializer:compile` and `WAFFLE_AOT=1` stay.

For the two `ValidationException` copies, throw utils'
`Waffle\Commons\Utils\Exception\ValidationException` and catch
`Exception\Validation\ValidationExceptionInterface` from contracts; data keeps its own class. For
waffle's `RouteNotFoundException`, catch `Routing\Exception\RouteNotFoundExceptionInterface` from
contracts.

### 8.3 Behaviour changes in components

- **Every component** requires PHP `^8.5.14` (was `^8.5`), the security release of December 2026: Composer
  refuses to install beta8 on an older one.
- **async.** `DeferredTaskRunner::run()` drains in rounds: a task deferred while a round runs goes to the
  next round, for at most `MAX_ROUNDS` (8) rounds, and a task still pending after the last round is
  logged and dropped at reset. The budget (`DEFAULT_BUDGET`, 64 tasks) counts every task accepted since
  the last reset, across the rounds, so one request runs at most that many deferred tasks.
- **auth.** `BasicAuthenticator` bounds the hashes it is given (bcrypt cost 4 to 14, SHA-crypt rounds
  up to 1,000,000, Argon2 memory ≤ 262144 KiB, time ≤ 8, threads ≤ 16): an out-of-range hash throws
  `InvalidCredentialConfigurationException` at construction, so re-hash a credential above a cap
  before upgrading. Every secret auth is given (the JWT HS keys, the bridge signer and verifier, the
  OAuth transaction codec, the WebAuthn decoy secret, each API key) must pass the key-material rule of
  utils' `Security\KeyMaterial::isStrong()`: at least 32 bytes of key material once hex or base64 is
  decoded, at least 10 distinct bytes, no repeated 8-byte sequence and no `changeme`. A weaker one
  throws `MissingAuthSecretException` at construction, and so does an `RS256` key given to
  `StaticKeyResolver` that is not an RSA key of at least 2048 bits. While a JWKS provider is down,
  `JwksKeyResolver` asks it again once every 10 seconds. `WebAuthnLibAdapter` refuses a passkey ceremony
  run in a cross-origin iframe (`crossOrigin` set to true, or a `topOrigin`) at registration and at
  login.
- **cache.** One JSON codec for every backend; a TTL of 0 or less deletes the entry; `compute()` on Redis
  needs the EVAL command, and a `compute()` callback that returns an object fails.
- **console.** Usage errors and unknown commands exit 64; `security:audit` and `security:compare-audit`
  exit 1 on findings, as `igor:audit` does; `help <command>` prints a command's synopsis and help.
- **container.** `Container::get()` refuses a factory result that is not an object. A container compiled by
  0.1.0-beta7 stops a worker started with `WAFFLE_AOT=1`: delete it (§8.2).
- **data.** `save()` persists whether or not the record exists: SQL compiles an upsert per dialect, and
  GraphQL inserts with `on_conflict`.
- **http.** The `AbstractMessage` constructor is protected; `Uri` refuses numeric IPv4 shorthand hosts,
  and a `Host` header that holds one leaves the request without a host. The reason phrases of 413 and
  422 are RFC 9110's (`Content Too Large`, `Unprocessable Content`).
  `GlobalsFactory` decodes a posted JSON body only up to 1 MiB and 64 levels, both its constructor's to
  change; past them, the parsed body is `null` and `waffle.body_error` is set (§7).
- **http-client.** The SSRF guard is on by default; proxies set in the environment are ignored; only 502,
  503 and 504 open the circuit breaker; numeric IPv4 shorthands are refused; the retry and breaker
  ceilings are the contract's (§2). `Resilience\Settlement` is `@internal`.
- **openapi.** `ApiDocsMiddleware` takes an `enabled` flag, false by default: unless it is true, both
  documentation paths fall through to the pipeline. The template apps pass `enabled: $debug`.
  `PropertyAttributes` is `@internal`.
- **queue.** `acknowledge()` and `release()` return false for a delivery that is no longer in flight,
  which `queue:work` reports as settled elsewhere; testing's `InMemoryQueue` returns false instead of
  throwing. A queue name keeps to letters, digits, `.`, `_` and `-`, at most 200, and `failed` is
  reserved: any other name throws `InvalidQueueNameException`. `EnvelopeCodec`'s optional signing key
  must pass the key-material rule (see auth).
- **routing.** Paths match exactly; a duplicate route stops the boot, and so does a method that carries
  `#[Route]` in a class that does not (`MissingClassRouteException`; the route was ignored); the router
  reads its routes from the code at every worker boot and uses no cache; `Router::$routes` is read-only
  from outside (`public private(set)`).
- **runtime.** `WaffleRuntime` catches a throw from `emit()` or `terminate()`, reports it to an optional
  PSR-3 logger and keeps serving; a failed `reset()` still ends the worker.
- **security.** CSRF tokens issued before 0.1.0-beta8 stop validating. `CsrfTokenManager`'s secret must
  pass the key-material rule (see auth), else `InvalidArgumentException` at construction.
- **serializer.** `CompiledNormalizerLoader` loads only the files that `serializer-manifest.json` names,
  each matching its digest: a build from 0.1.0-beta7 has no manifest, so regenerate it
  (`serializer:compile`). It also refuses a build the worker could rewrite, unless it is built with
  `requireWriteProtected: false` (the parameter defaults to true). A build it does not load leaves the
  interpreted serializer in place, with a warning.
- **waffle.** `AbstractKernel::boot()` reads the environment from `waffle.env`, then `APP_ENV`, then falls
  back to `prod`. Without a serializer, a `#[Dto]` parameter answers 400 for a malformed JSON body, where
  it answered 422, and 413 for one the request factory found too long.
- **Boot refusals.** The boot stops on a metrics or probe token that fails the key-material rule (see
  auth), an `#[AsEventListener]` the provider cannot resolve, or a container the kernel cannot lock (one
  that does not implement `Container\LockableContainerInterface` from contracts). Pipeline's
  `TrustedHostMiddleware` refuses an empty trusted-hosts list unless it is built with `allowEmpty: true`
  (the parameter defaults to false), which the template apps pass in the dev and test environments
  only. Outside them, they also refuse an unusable `app.yaml`, and the kernel does not load a compiled
  container the worker could rewrite: it logs a warning and boots on the reflection container.
- **Error responses.** Every 401 carries a `WWW-Authenticate` challenge, while a voter's denial of an
  anonymous caller stays 403. The 422 title is `Unprocessable Content`, and 506 and 510 have titles. The
  rate limiter's 429 and 503 bodies are complete `application/problem+json` documents. The metrics
  endpoint hands a request it refuses to the application, so its path answers as any unknown path does.
  The CORS 403, the probe JSON and the runtime's last-resort `text/plain` stay as they are, on purpose.
