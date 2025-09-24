<?php

namespace App\Controller;

use App\Entity\Post;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/blog')]
final class BlogController extends AbstractController
{
    public function __construct(
        private readonly PostRepository $postRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly SluggerInterface $slugger
    ) {}

    #[Route('/', name: 'app_blog')]
    public function index(Request $request): Response
    {
        $searchTerm = $request->query->get('search');
        
        $posts = $searchTerm 
            ? $this->postRepository->searchPosts($searchTerm)
            : $this->postRepository->findLatestPosts();

        return $this->render('blog/index.html.twig', [
            'posts' => $posts,
            'searchTerm' => $searchTerm,
        ]);
    }

    #[Route('/new', name: 'app_blog_new')]
    #[IsGranted('ROLE_USER')]
    public function new(): Response
    {
        try {
            // Crear algunos posts de ejemplo con contenido más interesante
            $posts = [
                [
                    'title' => 'Bienvenidos a mi Blog',
                    'content' => "¡Hola a todos! Este es mi primer post en el blog.\n\nAquí compartiré mis experiencias y aprendizajes sobre desarrollo web, especialmente con Symfony."
                ],
                [
                    'title' => 'Aprendiendo Symfony',
                    'content' => "Symfony es un framework PHP moderno y potente.\n\nAlgunas de sus características más destacadas son:\n- Arquitectura MVC\n- Sistema de bundles\n- Doctrine ORM\n- Twig templating\n- Symfony Flex"
                ],
                [
                    'title' => 'Buenas Prácticas en PHP',
                    'content' => "Es importante seguir las mejores prácticas al programar en PHP:\n\n1. Usar tipado estricto\n2. Seguir los estándares PSR\n3. Escribir pruebas unitarias\n4. Documentar el código\n5. Mantener el código limpio y DRY"
                ]
            ];

            foreach ($posts as $postData) {
                $post = new Post();
                $post->setTitle($postData['title']);
                $post->setContent($postData['content']);
                $post->setAuthor($this->getUser());
                $post->computeSlug($this->slugger);
                $this->entityManager->persist($post);
            }

            $this->entityManager->flush();
            $this->addFlash('success', '¡Posts de ejemplo creados con éxito!');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Ocurrió un error al crear los posts.');
        }

        return $this->redirectToRoute('app_blog');
    }

    #[Route('/{id}', name: 'app_blog_show', requirements: ['id' => '\d+'])]
    public function show(Post $post): Response
    {
        return $this->render('blog/show.html.twig', [
            'post' => $post,
            'recentPosts' => $this->postRepository->findLatestPosts(5)
        ]);
    }
}
