<?php

namespace App\Controller;

use App\Repository\ProductoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route(path: '/inicio', name: 'app_home')]
    public function index(ProductoRepository $productRepository): Response
    {
     // Traemos los últimos 6 productos cargados en el panel de administración
        $productos = $productRepository->findBy([], ['id' => 'DESC'], 6);

        return $this->render('home/index.html.twig', [
            'productos' => $productos,
        ]);
    }

}