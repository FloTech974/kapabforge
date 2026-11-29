<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Comment;
use App\Form\CommentType;
use App\Repository\CourseRepository;
use App\Repository\CategoryRepository;
use App\Repository\CommentRepository;

final class CourseController extends AbstractController
{
    #[Route('/courses', name: 'app_courses')]
    public function courses(CourseRepository $repository): Response
    {
        $courses = $repository->findBy(
            ['isPublished' => true],
            ['createdAt' => 'DESC'],
        );

        return $this->render('course/courses.html.twig', [
            'courses' => $courses,
        ]);
    }

    #[Route('/course/{slug}', name: 'app_course')]
    public function course(string $slug, Request $request, CourseRepository $repository, CommentRepository $commentRepository, EntityManagerInterface $manager): Response
    {
        $course = $repository->findOneBy([
            'slug' => $slug,
            'isPublished' => true,
        ]);

        $comments = $commentRepository->findBy(
            ['course' => $course, 'isPublished' => true],
            ['createdAt' => 'DESC']
        );

        $userComment = $commentRepository->findOneBy([
            'course' => $course,
            'user' => $this->getUser(),
        ]);

        // Formulaire pour nouveau commentaire ou modification 
        $comment = $userComment ?? new Comment();
        $comment->setCourse($course);
        $comment->setUser($this->getUser());
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $comment->setCreatedAt(new \DateTimeImmutable());
            $comment->setIsPublished(true);
            $manager->persist($comment);
            $manager->flush();
            $this->addFlash('success', $userComment ? 'Votre commentaire a été modifié.' : 'Merci, votre commentaire a été publié.');

            return $this->redirectToRoute('app_course', ['slug' => $course->getSlug()]);
        }

        return $this->render('course/course.html.twig', [
            'course' => $course,
            'comments' => $comments,
            'form' => $form,
            'userComment' => $userComment,
        ]);
    }

    #[Route('/courses/{slug}', name: 'app_courses_cat')]
    public function courseCat(string $slug, CourseRepository $repository, CategoryRepository $categoryRepository): Response
    {
        $category = $categoryRepository->findOneBy(['slug' => $slug]);

        $courses = $repository->findByCategory($slug);

        return $this->render('course/courses.html.twig', [
            'courses' => $courses,
            'category' => $category,
        ]);
    }
}
