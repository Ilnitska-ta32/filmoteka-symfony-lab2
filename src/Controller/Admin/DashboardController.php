<?php

namespace App\Controller\Admin;

use App\Entity\Film;
use App\Entity\Genre;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractDashboardController
{
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        $url = $this->container->get(AdminUrlGenerator::class)
            ->setController(FilmCrudController::class)
            ->generateUrl();
        return $this->redirect($url);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()->setTitle('Filmoteca | Адмін-панель');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Головна', 'fa fa-home');
        yield MenuItem::linkToCrud('Фільми', 'fas fa-film', Film::class);
        yield MenuItem::linkToCrud('Жанри', 'fas fa-tags', Genre::class);
        yield MenuItem::linkToRoute('На сайт', 'fas fa-globe', 'app_home');
        yield MenuItem::linkToRoute('Вийти', 'fas fa-sign-out-alt', 'app_logout');
    }
}
