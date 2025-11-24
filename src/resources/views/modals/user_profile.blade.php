<div id="profileModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded shadow-md w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold">Mi Perfil</h2>
        <button onclick="document.getElementById('profileModal').classList.add('hidden')">
            <i class="bi bi-x-lg text-red-600"></i>
        </button>

        </div>
            <p><strong>Nombre:</strong> {{ session('usuario.nombre') }} {{ session('usuario.apellido') }}</p>
            <p><strong>Email:</strong> {{ session('usuario.email') }}</p>
            <p><strong>Rol:</strong> {{ ucfirst(session('usuario.rol')) }}</p>
    </div>
</div>
