<?php

namespace taskforce\classes\actions;

class CompleteAction extends Action
{
    public static function getName(): string
    {
        return 'Завершить';
    }

    public static function getCodeName(): string
    {
        return 'action_complete';
    }

    public static function checkRights($userId, $ownerId, $executorId): bool
    {
        return $ownerId === $userId;
    }
}