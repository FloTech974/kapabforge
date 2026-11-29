<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;

final class AdminCommentController extends AbstractController
{
    #[Route('/admin/comments', name: 'app_admin_comments')]
    public function comments(CommentRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $comments = $repository->findForPaginationFilter();
        $pagination = $paginator->paginate($comments, $request->query->getInt('page', 1), 10);

        return $this->render('admin/comments/comments.html.twig', [
            'comments' => $pagination,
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
