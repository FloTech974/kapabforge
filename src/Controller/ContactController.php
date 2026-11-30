<?php

namespace App\Controller;

use App\Class\Contact;
use App\Form\ContactType;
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
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $email = new Email()
                ->from($contact->getEmail())
                ->to('noreply@kapabforge.com')
                ->subject($contact->getSubject())
                ->text($contact->getMessage());

        $mailer->send($email);
        $this->addFlash('success', 'Votre message a bien été envoyé');

        return $this->redirectToRoute('app_contact');
        };

        return $this ->render('contact/contact.html.twig', [
            'form' => $form,
        ]);
    }
}
