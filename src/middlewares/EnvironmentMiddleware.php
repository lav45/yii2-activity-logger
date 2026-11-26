<?php declare(strict_types=1);
/**
 * @link https://github.com/lav45/yii2-activity-logger
 * @copyright Copyright (c) 2017 LAV45
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace lav45\activityLogger\middlewares;

use lav45\activityLogger\MessageBuilderInterface;

final class EnvironmentMiddleware implements Middleware
{
    public function __construct(
        private readonly string $env,
    ) {}

    public function handle(MessageBuilderInterface $builder, \Closure $next): MessageBuilderInterface
    {
        $builder = $builder->withEnv($this->env);
        return $next($builder);
    }
}
