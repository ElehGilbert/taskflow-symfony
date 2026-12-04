<?php
declare(strict_types=1);
namespace App\Dto;

use Symfony\Component\Validator\Contraints as Assert;

final readonly class TaskInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 200)]
    public string $title;

    public function __construct(string $title)
    {
        $this->title = trim($title);
    }

}