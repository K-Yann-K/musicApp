<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Artiste;
use App\Entity\Album;
use App\Entity\Playlist;
use App\Entity\Commentaire;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        // $product = new Product();
        // $manager->persist($product);

        $users = [];

        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('User');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin'));

        $manager->persist($admin);
        $users[] = $admin;

        //user 
        for ($i = 1; $i <= 20; $i++) {
            $u = new User();
            $u->setEmail(sprintf('user%d@example.com', $i));
            $u->setFirstName($faker->firstName());
            $u->setLastName($faker->lastName());
            $u->setRoles( ['ROLE_USER']);
            $u->setPassword($this->passwordHasher->hashPassword($u, 'user'));

            $manager->persist($u);
            $users[] = $u;
        }


        // vous me le bannez celui-là
        $banned = new User();
        $banned->setEmail('BigFlo@example.com')
                ->setFirstName('Flo')
                ->setLastName('Big')
                ->setRoles(['ROLE_BANNED'])
                ->setPassword($this->passwordHasher->hashPassword($banned, 'banned'));

        $manager->persist($banned);
        $users[] = $banned;

        //artiste
        $artistes = [];
        for ($i = 0; $i < 15; $i++) {
            $artiste = new Artiste();
            $artiste->setName($faker->name())
                    ->setBio($faker->paragraph());
            if ($faker->boolean(85)) {
                $randomUser = $faker->randomElement($users);
                $artiste->setOwner($randomUser);
                $randomUser->setArtiste($artiste);
            }

            $manager->persist($artiste);
            $artistes[] = $artiste;
        }

        $albums = [];
        for ($i = 0; $i < 10; $i++) {
            $releaseDateMutable = $faker->dateTimeBetween('-30 years', 'now');
            $releaseDate = \DateTimeImmutable::createFromMutable($releaseDateMutable);

            $album = new Album();
            $album->setTitle($faker->sentence(3))
                  ->setReleaseDate($releaseDate)
                  ->setArtiste($faker->randomElement($artistes));

            $manager->persist($album);
            $albums[] = $album;
        }

        $playlists = [];
        for ($i = 0; $i < 5; $i++) {
            $owner = $faker->randomElement($users);

            $playlist = new Playlist();
            $playlist->setTitle($faker->sentence(5))
                     ->setDescription($faker->paragraph())
                     ->setIsPublic($faker->boolean())
                     ->setOwner($owner);
            foreach ($faker->randomElements($albums, rand(1, 5)) as $alb) {
                $playlist->addAlbum($alb);
            }

            $manager->persist($playlist);
            $playlists[] = $playlist;
        }

        //commentaire
        for ($i = 0; $i < 20; $i++) {
            $createdAtMutable = $faker->dateTimeBetween('-2 years', 'now');
            $createdAt = \DateTimeImmutable::createFromMutable($createdAtMutable);

            $comment = new Commentaire();
            $comment->setContent($faker->sentence(10))
                    ->setCreatedAt($createdAt)
                    ->setOwner($faker->randomElement($users)) 
                    ->setAlbum($faker->randomElement($albums));

            $manager->persist($comment);
        }

        $manager->flush();
    }
}
