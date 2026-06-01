<?php

namespace App\Twig\Components;

use App\Service\CartService;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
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