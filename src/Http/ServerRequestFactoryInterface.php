<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Http;

use Psr\Http\Message\ServerRequestFactoryInterface as PsrServerRequestFactoryInterface;

/**
 * PSR-17's server request factory under a Waffle name: it declares nothing of its own.
 *
 * @deprecated since 0.1.0-beta8: an empty extension of its PSR-17 parent, which nothing types against; use
 *             \Psr\Http\Message\ServerRequestFactoryInterface; removed in 1.0.0-RC1.
 */
interface ServerRequestFactoryInterface extends PsrServerRequestFactoryInterface {}
