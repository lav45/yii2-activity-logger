<?php declare(strict_types=1);
/**
 * @link https://github.com/lav45/yii2-activity-logger
 * @copyright Copyright (c) 2017 LAV45
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace lav45\activityLogger\storage;

use yii\base\BaseObject;

final class DeleteCommand extends BaseObject
{
    public string|null $entityName = null;

    public string|null $entityId = null;

    public string|null $userId = null;

    public string|null $action = null;

    public string|null $env = null;

    public string|null $oldThan = null;
}
