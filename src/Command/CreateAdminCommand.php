<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:create-admin', description: 'Створити адміністратора фільмотеки')]
class CreateAdminCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher
    ) { parent::__construct(); }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $helper = $this->getHelper('question');

        $emailQuestion = new Question('Email адміністратора: ');
        $email = trim((string) $helper->ask($input, $output, $emailQuestion));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('Вкажіть коректну email-адресу.');
            return Command::FAILURE;
        }
        if ($this->em->getRepository(User::class)->findOneBy(['email' => mb_strtolower($email)])) {
            $io->error('Користувач із таким email вже існує.');
            return Command::FAILURE;
        }

        $passwordQuestion = new Question('Пароль (введення приховано): ');
        $passwordQuestion->setHidden(true);
        $passwordQuestion->setHiddenFallback(false);
        $password = (string) $helper->ask($input, $output, $passwordQuestion);
        if (mb_strlen($password) < 8) {
            $io->error('Пароль має містити щонайменше 8 символів.');
            return Command::FAILURE;
        }

        $user = (new User())->setEmail($email)->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->hasher->hashPassword($user, $password));
        $this->em->persist($user);
        $this->em->flush();

        $io->success('Адміністратора створено. Пароль не зберігається у вихідному коді.');
        return Command::SUCCESS;
    }
}
