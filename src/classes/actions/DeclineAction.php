<?php

namespace taskforce\classes\actions;

class DeclineAction extends Action
{
    public static function getName(): string
    {
        return 'Отказаться';
    }

    public static function getCodeName(): string
    {
        return 'action_decline';
    }

    public static function checkRights($userId, $ownerId, $executorId): bool
    {
        return $executorId === $userId;
    }
}