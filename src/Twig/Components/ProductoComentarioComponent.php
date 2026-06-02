<?php

namespace App\Twig\Components;

use App\Entity\Producto;
use App\Entity\Comentario;
use App\Form\ComentarioType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use App\Service\CartService;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\ComponentWithFormTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('ProductoComentario')]
class ProductoComentarioComponent extends AbstractController
{
    use DefaultActionTrait;
    use ComponentWithFormTrait; // VITAL: Habilita el manejo reactivo de formularios

    #[LiveProp]
    public Producto $producto;
    #[LiveProp]
    public bool $agregado = false;

    public function __construct(private EntityManagerInterface $entityManager) {}

    /**
     * Este método es obligatorio al usar ComponentWithFormTrait.
     * Define qué formulario se va a renderizar en el HTML.
     */
    protected function instantiateForm(): FormInterface
    {
        return $this->createForm(ComentarioType::class, new Comentario());
    }

    #[LiveAction]
    public function saveComentario(): void
    {
        // Intercepta los datos enviados por AJAX y los procesa en el formulario
        $this->submitForm();

        // Si el usuario escribió algo inválido, el componente se recarga mostrando los errores
        if (!$this->getForm()->isValid()) {
            return;
        }

        /** @var Comentario $comentario */
        $comentario = $this->getForm()->getData();
        
        // Asignamos las relaciones obligatorias en el backend
        $comentario->setProducto($this->producto);
        $comentario->setUsuario($this->getUser());
        $comentario->setFechaCreacion(new \DateTimeImmutable());

        // Guardamos en la base de datos de XAMPP
        $this->entityManager->persist($comentario);
        $this->entityManager->flush();

        // Limpiamos el formulario para que quede vacío y listo para una nueva reseña
        $this->resetForm();
    }

    #[LiveAction]
    public function agregarAlCarrito(CartService $cartService): void
    {
        // Agregamos el producto actual directamente a la sesión
        $cartService->add($this->producto->getId());
        
        // Activamos el mensaje de éxito en la interfaz
        $this->agregado = true;
    }
}