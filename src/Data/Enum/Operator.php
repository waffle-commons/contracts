<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Data\Enum;

/**
 * Comparison operators understood by the Semantic Query Representation (SQR,
 * RFC-022 §3.1) — the shared vocabulary between repositories and every driver
 * compiler.
 *
 * The backing value is the canonical SQL token; non-relational compilers (such
 * as Firestore, MongoDB, or GraphQL) translate the case into their own dialect
 * rather than reusing this string verbatim.
 *
 * Open set: a minor release may add a case; a compiler rejects a case it does
 * not support with \InvalidArgumentException, as data's KeyValueCompiler does.
 * Like takes an SQL LIKE pattern (`%` any run, `_` one character); case
 * sensitivity follows the backend.
 */
enum Operator: string
{
    case Equal = '=';
    case NotEqual = '<>';
    case GreaterThan = '>';
    case GreaterThanOrEqual = '>=';
    case LessThan = '<';
    case LessThanOrEqual = '<=';
    case In = 'IN';
    case NotIn = 'NOT IN';
    case Like = 'LIKE';

    /**
     * Whether the operator compares a field against a *set* of values (IN /
     * NOT IN) rather than a single scalar. Compilers use this to decide how many
     * bound parameters a predicate expands to.
     */
    public function isSetOperator(): bool
    {
        return $this === self::In || $this === self::NotIn;
    }
}
