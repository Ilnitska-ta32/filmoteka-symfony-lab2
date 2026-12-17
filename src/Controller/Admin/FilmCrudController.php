<?php

namespace App\Controller\Admin;

use App\Entity\Film;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class FilmCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Film::class; }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title', 'Назва');
        yield TextField::new('director', 'Режисер');
        yield NumberField::new('year', 'Рік');
        yield AssociationField::new('genre', 'Жанр');
        yield NumberField::new('rating', 'Рейтинг')->setNumDecimals(1)->setRequired(false);
        yield TextareaField::new('description', 'Опис')->hideOnIndex();
        yield TextField::new('posterUrl', 'URL постера')->hideOnIndex()->setRequired(false);
        yield BooleanField::new('available', 'Доступний');
    }
}
