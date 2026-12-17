<?php

namespace App\Controller\Admin;

use App\Entity\Genre;
use App\Repository\GenreRepository;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class GenreCrudController extends AbstractCrudController
{
    public function __construct(
        private GenreRepository $genreRepository
    ) {}

    public static function getEntityFqcn(): string
    {
        return Genre::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('name', 'Назва жанру')
            ->setFormTypeOption('trim', true);
        yield TextareaField::new('description', 'Опис')->setRequired(false);
    }

    public function persistEntity(
        EntityManagerInterface $entityManager,
        $entityInstance
    ): void {
        if ($this->isDuplicate($entityInstance)) {
            $this->addFlash('danger', 'Жанр з такою назвою вже існує!');
            return;
        }

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(
        EntityManagerInterface $entityManager,
        $entityInstance
    ): void {
        if ($this->isDuplicate($entityInstance)) {
            $this->addFlash('danger', 'Жанр з такою назвою вже існує!');
            return;
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    private function isDuplicate(Genre $genre): bool
    {
        $existing = $this->genreRepository->findOneBy([
            'name' => trim($genre->getName())
        ]);

        return $existing !== null
            && $existing->getId() !== $genre->getId();
    }
}