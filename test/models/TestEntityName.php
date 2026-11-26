<?php declare(strict_types=1);

namespace lav45\activityLogger\test\models;

use lav45\activityLogger\ActiveLogBehavior;
use yii\db\ActiveRecord;

/**
 * Class TestEntityName
 * @package lav45\activityLogger\test\models
 * @mixin ActiveLogBehavior
 */
class TestEntityName extends ActiveRecord
{
    /**
     * @return array<string, array{__class: class-string, ...}>
     */
    public function behaviors()
    {
        return [
            'logger' => [
                '__class' => ActiveLogBehavior::class,
            ],
        ];
    }
}
