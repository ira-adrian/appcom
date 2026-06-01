<div {{ attributes }} class="container mt-5">
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <img src="https://placehold.co/600x500?text={{ producto.nombre|url_encode }}" class="img-fluid rounded shadow-sm">
        </div>
        
        <div class="col-md-6">
            <h1 class="display-5 fw-bold mb-3">{{ producto.nombre }}</h1>
            <h2 class="text-success fw-bold mb-4">${{ producto.precio|number_format(2, ',', '.') }}</h2>
            <p class="fs-5 text-muted mb-4">{{ producto.descripcion }}</p>

            {# Botón de añadir al carrito conectado al componente global del carrito #}
            <button type="button" 
                    data-action="live#action" 
                    data-action-name="document->Cart#add(id={{ producto.id }})" 
                    class="btn btn-primary btn-lg w-100 py-3">
                <i class="fas fa-shopping-cart me-2"></i> Agregar al Carrito (Live)
            </button>
        </div>
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-md-7 mb-4">
            <h3 class="mb-4">Opiniones de los Clientes</h3>
            {% if producto.comentarios|length > 0 %}
                {% for r in producto.comentarios %}
                    <div class="card mb-3 border-0 bg-light animate__animated animate__fadeIn">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold text-primary">{{ r.usuario.email }}</span>
                                <span class="text-muted small">{{ r.fechaCreacion|date('d/m/Y') }}</span>
                            </div>
                            <div class="text-warning mb-2">
                                {% for i in 1..5 %}
                                    <i class="{{ i <= r.calificacion ? 'fas' : 'far' }} fa-star"></i>
                                {% endfor %}
                            </div>
                            <p class="card-text mb-0">{{ r.comentario }}</p>
                        </div>
                    </div>
                {% endfor %}
            {% else %}
                <p class="text-muted italic">Aún no hay opiniones. ¡Sé el primero!</p>
            {% endif %}
        </div>

        <div class="col-md-5">
            <div class="card p-4 shadow-sm">
                <h4 class="mb-3">Dejar una Reseña</h4>
                
                {% if app.user %}
                    {# data-action="live#action:prevent" intercepta el submit clásico #}
                    <form data-action="live#action:prevent" data-action-name="saveReview" method="post">
                        
                        {# Si usas un FormType mapeado en el componente, se renderiza con ComponentView #}
                        <div class="mb-3">
                            {{ form_row(form.calificacion, { 'attr': { 'data-model': 'calificacion' } }) }}
                        </div>
                        <div class="mb-3">
                            {{ form_row(form.comentario, { 'attr': { 'data-model': 'comentario' } }) }}
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                            <span class="loading-indicator spinner-border spinner-border-sm d-none" role="status"></span>
                            Publicar Reseña
                        </button>
                    </form>
                {% else %}
                    <div class="text-center py-3">
                        <p class="text-muted">Iniciá sesión para opinar.</p>
                        <a href="{{ path('app_login') }}" class="btn btn-outline-primary btn-sm">Iniciar Sesión</a>
                    </div>
                {% endif %}
            </div>
        </div>
    </div>
</div>