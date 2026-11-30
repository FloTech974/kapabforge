<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
// Email
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;


final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function mail(MailerInterface $mailer, Request $request): Response
    {
        $email = new Email()
            ->from('expeditor@gmail.com')
            ->to('noreply@kapabforge.com')
            ->subject('Demande informations')
            ->text('Bonjour, je souhaite plus d\'informations.');

        $mailer->send($email);

        return $this->render('contact/contact.html.twig');
    }
}
