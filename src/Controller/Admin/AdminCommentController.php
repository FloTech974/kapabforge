<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AdminCommentController extends AbstractController
{
    #[Route('/admin/comments', name: 'app_admin_comments')]
    public function comments(CommentRepository $repository): Response
    {
        $comments = $repository->findBy(
            [],
            ['createdAt' => 'DESC']
        );

        return $this->render('admin/comments/comments.html.twig', [
            'comments' => $comments,
        ]);
    }

    #[Route('/admin/comments/view/{id}', name: 'app_admin_viewcomment')]
    public function viewComment(Comment $comment, EntityManagerInterface $manager): Response
    {
        $comment->setIsPublished(!$comment->isPublished());
        $manager->flush();
        $this->addFlash('info', $comment->isPublished() ? 'Le commentaire est maintenant visible.' : 'Le commentaire est maintenant masqué. L\'auteur sera invité à le reformuler.');

        return $this->redirectToRoute('app_admin_comments');
    }
}
