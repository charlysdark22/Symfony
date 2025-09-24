<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\SluggerInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly SluggerInterface $slugger
    ) {}

    public function load(ObjectManager $manager): void
    {
        // Crear usuario admin
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setName('Administrador');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // Crear usuario normal
        $user = new User();
        $user->setEmail('user@example.com');
        $user->setName('Usuario Normal');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'user123'));
        $manager->persist($user);

        // Crear posts de ejemplo
        $posts = [
            [
                'title' => 'Bienvenidos a mi Blog',
                'content' => "¡Hola a todos! Este es mi primer post en el blog.\n\nAquí compartiré mis experiencias y aprendizajes sobre desarrollo web, especialmente con Symfony.",
                'author' => $admin
            ],
            [
                'title' => 'Aprendiendo Symfony',
                'content' => "Symfony es un framework PHP moderno y potente.\n\nAlgunas de sus características más destacadas son:\n- Arquitectura MVC\n- Sistema de bundles\n- Doctrine ORM\n- Twig templating\n- Symfony Flex",
                'author' => $admin
            ],
            [
                'title' => 'Buenas Prácticas en PHP',
                'content' => "Es importante seguir las mejores prácticas al programar en PHP:\n\n1. Usar tipado estricto\n2. Seguir los estándares PSR\n3. Escribir pruebas unitarias\n4. Documentar el código\n5. Mantener el código limpio y DRY",
                'author' => $user
            ]
        ];

        foreach ($posts as $postData) {
            $post = new Post();
            $post->setTitle($postData['title']);
            $post->setContent($postData['content']);
            $post->setAuthor($postData['author']);
            $post->setSlug($this->slugger->slug($postData['title'])->lower());
            $manager->persist($post);
        }

        $manager->flush();
    }
}