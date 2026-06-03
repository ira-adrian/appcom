<?php
namespace App\Twig\Components;

use App\Service\CartService;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg; // <--- 1. IMPORTA ESTO
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('Cart')]
class CartComponent
{
    use DefaultActionTrait;

    public function __construct(private CartService $cartService) {}

    public function getCartData(): array
    {
        return $this->cartService->getTotal();
    }

    #[LiveAction]
    public function add(#[LiveArg] int $id): void // <--- 2. AGREGA #[LiveArg] AQUÍ
    {
        $this->cartService->add($id);
    }

    #[LiveAction]
    public function remove(#[LiveArg] int $id): void // <--- Y AQUÍ
    {
        $this->cartService->remove($id);
    }

    #[LiveAction]
    public function delete(#[LiveArg] int $id): void // <--- Y AQUÍ
    {
        $this->cartService->delete($id);
    }
}