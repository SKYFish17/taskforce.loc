<?php

namespace taskforce\classes;

use DateTime;
use taskforce\classes\actions\CancelAction;
use taskforce\classes\actions\CompleteAction;
use taskforce\classes\actions\DeclineAction;
use taskforce\classes\actions\ResponseAction;
use taskforce\classes\exceptions\StatusNotExistException;

class AvailableActions
{
    const STATUS_NEW = 'status_new';
    const STATUS_CANCELED = 'status_canceled';
    const STATUS_IN_PROGRESS = 'status_in_progress';
    const STATUS_COMPLETED = 'status_completed';
    const STATUS_FAILED = 'status_failed';

    const ROLE_EXECUTOR = 'executor';
    const ROLE_OWNER = 'owner';

    private int $ownerId;
    private int|null $executorId;
    private string $status;
    private DateTime $finishDate;

    /**
     * @param int $ownerId
     * @param int|null $executorId
     * @param string $status
     */
    public function __construct(int $ownerId, int $executorId = null, string $status = self::STATUS_NEW)
    {
        $this->ownerId = $ownerId;
        $this->executorId = $executorId;

        try {
            $this->setStatus($status);
        } catch (StatusNotExistException $e) {
            echo 'Смена статуса невозможна. ' . $e->getMessage();
        }
    }

    /**
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @param string $status
     * @throws StatusNotExistException
     */
    public function setStatus(string $status): void
    {
        if (!in_array($status, $this->getStatusMap())) {
            throw new StatusNotExistException('Статус не зарегистрирован в системе: ' . $status);
        }

        $this->status = $status;
    }

    /**
     * Получает карту статусов задачи
     * @return array
     */
    private function getStatusTransitionMap(): array
    {
        return [
            self::STATUS_NEW => [self::STATUS_IN_PROGRESS, self::STATUS_CANCELED],
            self::STATUS_IN_PROGRESS => [self::STATUS_FAILED, self::STATUS_COMPLETED],
        ];
    }


    /**
     * Возвращает список всех доступных статусов
     * @return string[]
     */
    private function getStatusMap(): array
    {
        return [
            self::STATUS_NEW,
            self::STATUS_CANCELED,
            self::STATUS_IN_PROGRESS,
            self::STATUS_COMPLETED,
            self::STATUS_FAILED
        ];
    }

    /**
     * Получает статус, в которой перейдёт задача после выполнения указанного действия
     * @param string $action
     * @return string|null
     */
    public function getNextStatus(string $action): ?string
    {
        $map = [
            CancelAction::class => self::STATUS_CANCELED,
            CompleteAction::class => self::STATUS_COMPLETED,
            DeclineAction::class => self::STATUS_FAILED,
        ];

        return $map[$action] ?? null;
    }

    /**
     * Возвращает действия, доступные для каждого статуса
     * @param string $status
     * @return array|null
     */
    private function getStatusAllowedActions(string $status): ?array
    {
        $map = [
            self::STATUS_NEW => [CancelAction::class, ResponseAction::class],
            self::STATUS_IN_PROGRESS => [DeclineAction::class, CompleteAction::class],
        ];

        return $map[$status] ?? [];
    }


    /**
     * Возвращает доступные действия для текущего статуса, роли и прав пользователя
     * @param string $role
     * @param int $id
     * @return array
     */
    public function getAvailableActions(string $role, int $id): array
    {
        $statusActions = $this->getStatusAllowedActions($this->status);
        $roleActions = $this->getRoleAllowedActions($role);

        $allowedActions = array_intersect($statusActions, $roleActions);

        $allowedActions = array_filter($allowedActions, function ($action) use ($id) {
            return $action::checkRights($id, $this->ownerId, $this->executorId);
        });

        return array_values($allowedActions);
    }

    /**
     * Возвращает действия, доступные для каждой роли
     * @param string $role
     * @return array|null
     */
    private function getRoleAllowedActions(string $role): ?array
    {
        $actions = [
            self::ROLE_OWNER => [CancelAction::class, CompleteAction::class],
            self::ROLE_EXECUTOR => [ResponseAction::class, DeclineAction::class]
        ];

        return $actions[$role] ?? [];
    }

    /**
     * @param DateTime $dt
     */
    public function setFinishDate(DateTime $dt) {
        $curDate = new DateTime();

        if ($dt > $curDate) {
            $this->finishDate = $dt;
        }
    }
}