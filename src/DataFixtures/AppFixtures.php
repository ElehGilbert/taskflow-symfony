<?php

namespace App\DataFixtures;

use App\Entity\Task;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AppFixtures extends Fixture
{
public function __construct(
private UserPasswordHasherInterface $hasher,
) {}


public function load(ObjectManager $manager): void
{
    foreach ([
                ['gilbert@example.test', []],
                ['bob@example.test', []],
                ['admin@example.test', ['ROLE_ADMIN']],

            ] as [$email, $roles]) {
                $user = new User();
                $user->setEmail($email);
                $user->setRoles($roles);
                $user->setPassword($this->hasher->hashPassword(
                $user, 'DevOnly-password-123!'
));
    $manager->persist($user);
    $task = (new Task())->setTitle('First task for ' . $email)->setOwner($user);
    $manager->persist($task);
}
$manager->flush();
}
}  