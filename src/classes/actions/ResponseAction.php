<?php

namespace taskforce\classes\actions;

class ResponseAction extends Action
{
    public static function getName(): string
    {
        return 'Откликнуться';
    }

    public static function getCodeName(): string
    {
        return 'action_respond';
    }

    public static function checkRights($userId, $ownerId, $executorId): bool
    {
        return $ownerId !== $userId;
    }
}