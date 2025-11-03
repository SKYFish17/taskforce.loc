<?php

namespace taskforce\classes\actions;

abstract class Action
{
    abstract public static function getName():string;

    abstract public static function getCodeName():string;

    /**
     * @param int $userId
     * @param int|null $ownerId
     * @param int|null $executorId
     * @return bool
     */
    abstract public static function checkRights(int $userId, ?int $ownerId, ?int $executorId):bool;
}