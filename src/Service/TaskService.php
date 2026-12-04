<?php
declare(strict_types=1);
namespace App\Service;

use App\Dto\TaskInput;
use App\Entity\Task;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class TaskService
{
    public function __construct(private EntityManagerInterface $em) {}

    public function create(User $owner, TaskInput $input): Task
{
        $task = (new Task())->setOwner($owner)->setTitle($input->title);
        $this->em->persist($task);
        $this->em->flush();
        return $task;
}


public function rename(Task $task, TaskInput $input): void
{
    $task->setTitle($input->title);
    $this->em->flush();
    }

public function complete(Task $task): void
{
        $task->complete();
        $this->em->flush();
}

///<summary>This is the delete method</summary>
public function delete(Task $task): void
{
        $this->em->remove($task);
        $this->em->flush();
}
}