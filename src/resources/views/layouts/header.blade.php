<nav class="bg-white shadow px-6 py-3 flex justify-between items-center">
    <span class="font-semibold text-lg text-indigo-600">SIGECIM-PC</span>

    @if(session('usuario'))
        <div class="flex items-center gap-4 text-sm text-gray-700">
            {{-- Mostrar rol y nombre --}}
            <div class="text-right">
                <div class="font-semibold capitalize text-indigo-700">
                    {{ session('usuario.rol') }}
                </div>
                <div class="text-gray-600">
                    {{ session('usuario.nombre') }} {{ session('usuario.apellido') }}
                </div>
            </div>

            {{-- Ícono de perfil --}}
            <button onclick="document.getElementById('profileModal').classList.remove('hidden')" class="hover:text-indigo-600 transition">
                <i class="bi bi-person-circle text-2xl"></i>
            </button>

            {{-- Botón de logout --}}
            <a href="{{ url('logout') }}" class="text-red-500 hover:underline text-sm">Salir</a>
        </div>
    @endif
</nav>

