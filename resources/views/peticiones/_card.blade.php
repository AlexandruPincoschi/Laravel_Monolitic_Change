@php $file = $peticion->files->first(); @endphp
<div class="col">
    <article class="pt-card">
        <a href="{{ route('peticiones.show', $peticion->id) }}" class="pt-card-media {{ $file ? '' : 'pt-noimg' }}" aria-hidden="true" tabindex="-1">
            @if ($file)
            <img src="{{ asset('peticiones/'.$file->name) }}" alt="">
            @else
            <span class="pt-c">c.</span>
            @endif
            <span class="pt-arrow"><i class="bi bi-arrow-right"></i></span>
        </a>
        <div class="pt-card-body">
            <a href="{{ route('peticiones.show', $peticion->id) }}" class="pt-by">Patrocinada por {{ $peticion->user->name ?? 'un usuario' }}</a>
            @if (!empty($mostrarEstado))
                <p class="mb-1"><span class="badge {{ $peticion->estado === 'aceptada' ? 'text-bg-success' : 'text-bg-warning' }}">{{ ucfirst($peticion->estado) }}</span></p>
            @endif
            <h3><a href="{{ route('peticiones.show', $peticion->id) }}">{{ $peticion->titulo }}</a></h3>
            @if (!empty($peticion->categoria?->nombre))
            <p class="pt-loc">{{ $peticion->categoria->nombre }}</p>
            @endif
            <p class="pt-sign"><i class="bi bi-pen"></i> <strong>{{ number_format($peticion->firmantes, 0, ',', '.') }} firmas</strong></p>
            <a href="{{ route('peticiones.show', $peticion->id) }}" class="btn cc-btn-outline w-100">Firma esta petición</a>
        </div>
    </article>
</div>
