<?php

require_once __DIR__ . '/../classroom-data.php';
require_once __DIR__ . '/students.php';

class StudentGenerator
{
    public function createList(): array
    {
        $result = [];
        $counter = 1;

        foreach (DATA['classes'] as $group) {
            $studentCount = random_int(10, 15);

            for ($j = 0; $j < $studentCount; $j++) {
                $isMale = random_int(0, 1) === 0;
                $gender = $isMale ? 'fiú' : 'lány';

                $lastNamePool = DATA['lastnames'];
                $lastName = $lastNamePool[array_rand($lastNamePool)];

                $firstNamePool = $isMale
                    ? DATA['firstnames']['men']
                    : DATA['firstnames']['women'];

                $firstName = $firstNamePool[array_rand($firstNamePool)];

                $result[] = new Student(
                    $counter++,
                    $lastName,
                    $firstName,
                    $gender,
                    $group,
                    $this->generateGrades()
                );
            }



        }

        return $result;
    }
    private function generateGrades(): array
    {
        $grades = [];

        foreach (DATA['subjects'] as $subject) {
            $count = random_int(0, 5); 
            $grades[$subject] = [];

            for ($i = 0; $i < $count; $i++) {
                $grades[$subject][] = random_int(1, 5); 
            }
        }
        

        return $grades;
    }
    


}
