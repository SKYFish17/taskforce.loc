<?php

namespace taskforce\classes\actions;

class CancelAction extends Action
{
    public static function getName(): string
    {
        return 'Отменить';
    }

    public static function getCodeName(): string
    {
        return 'action_cancel';
    }

    public static function checkRights($userId, $ownerId, $executorId): bool
    {
        return $ownerId === $userId;
    }
}