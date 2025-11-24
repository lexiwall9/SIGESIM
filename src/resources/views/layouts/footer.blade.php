<footer class="bg-white border-t mt-4 py-4 text-center text-sm text-gray-500">
    <p>&copy; {{ date('Y') }} SIGECIM-PC. Todos los derechos reservados.</p>
</footer>

<!-- Scripts comunes -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Opcional: Alpine.js para interactividad liviana -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<!-- Scripts adicionales (usando stack para insertar desde otras vistas) -->
@stack('scripts')

<script>
    // Manejo simple del modal (si no usas Alpine o Bootstrap modals)
    function cerrarModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>
