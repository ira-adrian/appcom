<?php

namespace App\Controller\Admin;

use App\Controller\Admin\ProductoCrudController;
use App\Controller\Admin\ComentarioCrudController;
use App\Controller\Admin\UsuarioCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class AdminController extends AbstractDashboardController
{

    #[IsGranted('ROLE_ADMIN')]
    public function index(): Response
    {
        // Puedes redirigir a una página principal del admin o dejarlo como está
         return $this->render('admin/panel.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Comercio Catamarca - Admin');
    }

    public function configureMenuItems(): iterable
    {
        // Sección principal
        yield MenuItem::linkToDashboard('Panel Principal', 'fa fa-home');

        // Sección de Catálogo
        yield MenuItem::section('Catálogo de Productos');
        yield MenuItem::linkTo(ProductoCrudController::class, 'Productos', 'fas fa-list');
        yield MenuItem::linkTo(ComentarioCrudController::class, 'Comentarios', 'fas fa-list');

        yield MenuItem::section('Usuarios');
        yield MenuItem::linkTo(UsuarioCrudController::class, 'Usuarios', 'fas fa-list');
    }

}
