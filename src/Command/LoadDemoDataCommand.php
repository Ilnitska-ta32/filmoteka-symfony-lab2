<?php

namespace App\Command;

use App\Entity\Film;
use App\Entity\Genre;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:load-demo-data', description: 'Додати демонстраційні жанри та фільми')]
class LoadDemoDataCommand extends Command
{
    public function __construct(private EntityManagerInterface $em) { parent::__construct(); }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if ($this->em->getRepository(Film::class)->count([]) > 0) {
            $io->warning('У каталозі вже є фільми. Імпорт пропущено, щоб не створювати дублікати.');
            return Command::SUCCESS;
        }

        $data = [
            ['Початок', 'Крістофер Нолан', 2010, 'Фантастика', true, 'Сновидіння, багаторівневі сни та складна місія.'],
            ['Інтерстеллар', 'Крістофер Нолан', 2014, 'Фантастика', false, 'Подорож крізь космос у пошуках нового дому для людства.'],
            ['Темний лицар', 'Крістофер Нолан', 2008, 'Бойовик', true, 'Бетмен протистоїть Джокеру у Ґотемі.'],
            ['Престиж', 'Крістофер Нолан', 2006, 'Трилер', true, 'Суперництво двох ілюзіоністів.'],
            ['Кримінальне чтиво', 'Квентін Тарантіно', 1994, 'Кримінал', true, 'Переплетені історії злочинного світу Лос-Анджелеса.'],
            ['Джанго вільний', 'Квентін Тарантіно', 2012, 'Вестерн', false, 'Історія мисливця за головами та визволеного раба.'],
            ['Безславні виродки', 'Квентін Тарантіно', 2009, 'Воєнний', true, 'Альтернативна історія Другої світової війни.'],
            ['Прибуття', 'Дені Вільнев', 2016, 'Фантастика', true, 'Лінгвістка намагається встановити контакт із прибульцями.'],
            ['Дюна', 'Дені Вільнев', 2021, 'Фантастика', false, 'Епічна боротьба за пустельну планету Арракіс.'],
            ['Полонянки', 'Дені Вільнев', 2013, 'Трилер', true, 'Батько шукає зниклу доньку.'],
            ['Віднесені привидами', 'Хаяо Міядзакі', 2001, 'Анімація', true, 'Дівчинка потрапляє до загадкового світу духів.'],
            ['Мій сусід Тоторо', 'Хаяо Міядзакі', 1988, 'Анімація', true, 'Сестри знайомляться з лісовими духами.'],
            ['Мандрівний замок Хаула', 'Хаяо Міядзакі', 2004, 'Анімація', false, 'Чарівна подорож дівчини та мандрівного замку.'],
            ['Тіні забутих предків', 'Сергій Параджанов', 1964, 'Драма', true, 'Історія кохання на тлі карпатських традицій.'],
            ['Колір граната', 'Сергій Параджанов', 1969, 'Драма', false, 'Поетична кінематографічна біографія Саят-Нови.'],
        ];

        $genres = [];
        foreach ($data as [$title, $director, $year, $genreName, $available, $description]) {
            if (!isset($genres[$genreName])) {
                $genre = (new Genre())->setName($genreName)->setDescription('Фільми жанру «'.$genreName.'».');
                $this->em->persist($genre);
                $genres[$genreName] = $genre;
            }
            $film = (new Film())
                ->setTitle($title)->setDirector($director)->setYear($year)
                ->setGenre($genres[$genreName])->setAvailable($available)
                ->setDescription($description);
            $this->em->persist($film);
        }
        $this->em->flush();
        $io->success('Додано 15 фільмів і '.count($genres).' жанрів.');
        return Command::SUCCESS;
    }
}
