<?php

namespace App\Controller;

use App\Repository\NewsRepository;
use Symfony\Component\HttpFoundation\Request;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NewsController extends AbstractController
{
    #[Route('/news', name: 'app_news')]
    public function news(NewsRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $news = $repository->findPublishedForPagination();
        $pagination = $paginator->paginate($news, $request->query->getInt('page', 1), 6);

        return $this->render('news/news.html.twig', [
            'news' => $pagination,
        ]);
    }
}
