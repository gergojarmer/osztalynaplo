<?php

class Student
{
    public function __construct(
        public int $id,
        public string $lastname,
        public string $firstname,
        public string $gender,
        public string $className,
        public array $grades = []
    ) {}
}
