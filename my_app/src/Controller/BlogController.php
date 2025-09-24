<?php

namespace App\Controller;

use App\Entity\Post;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/blog')]
final class BlogController extends AbstractController
{
    #[Route('/', name: 'app_blog')]
    public function index(PostRepository $postRepository): Response
    {
        return $this->render('blog/index.html.twig', [
            'posts' => $postRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_blog_new')]
    public function new(EntityManagerInterface $entityManager): Response
    {
        // Crear algunos posts de ejemplo
        $post1 = new Post();
        $post1->setTitle('Mi primer post');
        $post1->setContent('Este es el contenido de mi primer post en el blog.');

        $post2 = new Post();
        $post2->setTitle('Aprendiendo Symfony');
        $post2->setContent('Symfony es un framework PHP muy potente y fácil de usar.');

        $entityManager->persist($post1);
        $entityManager->persist($post2);
        $entityManager->flush();

        return $this->redirectToRoute('app_blog');
    }

    #[Route('/{id}', name: 'app_blog_show')]
    public function show(Post $post): Response
    {
        return $this->render('blog/show.html.twig', [
            'post' => $post,
        ]);
    }
}
