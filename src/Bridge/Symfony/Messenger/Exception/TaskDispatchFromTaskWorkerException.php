<?php

declare(strict_types=1);

namespace SwooleBundle\SwooleBundle\Bridge\Symfony\Messenger\Exception;

use Symfony\Component\Messenger\Exception\TransportException;

final class TaskWorkerException extends TransportException
{
    public static function make(): self
    {
        return new self(
            'Cannot dispatch a Messenger message over the Swoole server task transport from inside a task worker. '
            . 'Swoole only allows Server::task() from event workers. '
            . 'Route this message to another transport or handle it synchronously instead.'
        );
    }
}
