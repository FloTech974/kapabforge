<?php

namespace App\DataFixtures;

use App\Entity\Comment;
use App\Entity\Course;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class CommentFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Instanciation de phpFaker
        $faker = Factory::create('fr_FR');
        // Récupère les formations et les utilisateurs
        $courses = $manager->getRepository(Course::class)->findAll();
        $users = $manager->getRepository(User::class)->findAll();

        // Pour chaque formation, entre 2 et 6 auteurs aléatoire
        foreach ($courses as $course) {
            $authors = $faker->randomElements($users, rand(2, 6)); //  randomElement(s) à rand(2) pour l'unicité du commentaire par user dans une formation
            foreach ($authors as $user) {
                $comment = new Comment()
                    ->setContent($faker->paragraph(rand(2, 4)))
                    ->setRating($faker->numberBetween(1, 5))
                    ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-6 months', 'now')))
                    ->setIsPublished($faker->boolean(90))
                    ->setCourse($course)
                    ->setUser($user);
                $manager->persist($comment);
            }
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CourseFixtures::class,
            UserFixtures::class,
        ];
    }
}
