<?php
namespace App\Twig\Components;

use App\Service\CartService;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\Attribute\LiveListener;

#[AsLiveComponent('Cart')]
class CartComponent
{
    use DefaultActionTrait;

    public function __construct(private CartService $cartService) {}

    /**
     * Retorna los datos frescos del carrito. 
     * Cada vez que se ejecuta una acción, este método se vuelve a llamar automáticamente.
     */
    public function getCartData(): array
    {
        return $this->cartService->getTotal();
    }

    #[LiveAction]
    #[LiveListener('cart:add')]
    public function add(int $id): void
    {
        $this->cartService->add($id);
    }

    #[LiveAction]
    public function remove(int $id): void
    {
        $this->cartService->remove($id);
    }

    #[LiveAction]
    public function delete(int $id): void
    {
        $this->cartService->delete($id);
    }
}