@extends('layouts.app')

@section('title', 'Fakta Kucing Random - Indonesia')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <h1>Fakta Kucing Random</h1>

        <div class="text-center mb-4">
            <div class="btn-group" role="group">
                <a href="{{ route('cat-facts.unique') }}" class="btn btn-outline-primary">Fakta Unik</a>
                <a href="{{ route('cat-facts.random') }}" class="btn btn-primary">Fakta Random</a>
                <a href="{{ route('cat-facts.meow') }}" class="btn btn-outline-primary">MeowFacts</a>
            </div>
        </div>

        <div class="text-center mb-4">
            <a href="{{ route('cat-facts.random') }}" class="btn btn-success btn-lg">
                Fakta Baru
            </a>
        </div>

        @if(isset($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        @if(isset($randomFact))
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">🐾 Fakta Menarik</h5>
                </div>
                <div class="card-body">
                    <p class="card-text fs-4 text-center" id="random-fact-text">
                        "{{ $randomFact['fact_indonesian'] ?? $randomFact['fact'] }}"
                    </p>

                    <div class="text-center mt-3">
                        <button class="btn btn-sm btn-outline-info" id="toggle-random-original" data-bs-toggle="tooltip" title="Lihat teks asli">
                            Original
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggle-random-original');
    const factText = document.getElementById('random-fact-text');
    const randomFactData = @json($randomFact ?? []);

    if (toggleBtn && factText && randomFactData) {
        toggleBtn.addEventListener('click', function() {
            if (this.textContent === 'Original') {
                factText.innerHTML = '<em>"' + randomFactData.fact_original + '"</em>';
                this.textContent = 'Terjemahan';
                this.setAttribute('title', 'Lihat terjemahan');
            } else {
                factText.textContent = '"' + randomFactData.fact_indonesian + '"';
                this.textContent = 'Original';
                this.setAttribute('title', 'Lihat teks asli');
            }
        });
    }
});
</script>
@endsection
