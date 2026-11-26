<?php declare(strict_types=1);
/**
 * @link https://github.com/lav45/yii2-activity-logger
 * @copyright Copyright (c) 2017 LAV45
 * @author Aleksey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace lav45\activityLogger\storage;

final class MessageData
{
    /** Alias a name target object */
    public string $entityName;
    /** ID target object */
    public string|null $entityId = null;
    /** Creation date of the action */
    public int $createdAt;
    /** ID user who performed the action */
    public string|null $userId = null;
    /** UserName, who performed the action */
    public string|null $userName = null;
    /** Action performed on the object */
    public string|null $action = null;
    /** Environment, which produced the effect */
    public string|null $env = null;

    public array|string|null $data = null;
}
