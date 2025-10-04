@extends('layouts.app')

@section('title', 'Fakta Kucing dalam Bahasa Indonesia')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>🐱 Fakta-Fakta Menarik Tentang Kucing</h1>

        <div class="text-center mb-4">
            <div class="btn-group" role="group">
                <a href="{{ route('cat-facts.random') }}" class="btn btn-outline-primary">Fakta Random</a>
                <a href="{{ route('cat-facts.unique') }}" class="btn btn-outline-primary">Fakta Unik</a>
                <a href="{{ route('cat-facts.meow') }}" class="btn btn-outline-primary">MeowFacts</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(isset($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        @if(isset($catFacts) && count($catFacts) > 0)
            <div class="row">
                @foreach($catFacts as $index => $fact)
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">🐾 Fakta #{{ $index + 1 }}</h5>
                                <p class="card-text">{{ $fact['fact_indonesian'] ?? $fact['fact'] }}</p>

                                <div class="text-end">
                                    <button class="btn btn-sm btn-outline-info toggle-original" data-bs-toggle="tooltip" title="Lihat teks asli">
                                        Original
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @elseif(isset($catFacts))
            <div class="alert alert-warning">Tidak ada fakta kucing yang ditemukan.</div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.toggle-original').forEach(button => {
        button.addEventListener('click', function() {
            const card = this.closest('.card');
            const currentText = card.querySelector('.card-text');

            if (this.textContent === 'Original') {
                const originalData = @json($catFacts ?? []);
                const cardIndex = Array.from(card.parentNode.parentNode.children).indexOf(card.parentNode);
                if (originalData[cardIndex]) {
                    currentText.innerHTML = '<em>' + originalData[cardIndex].fact_original + '</em>';
                    this.textContent = 'Terjemahan';
                    this.setAttribute('title', 'Lihat terjemahan');
                }
            } else {
                const originalData = @json($catFacts ?? []);
                const cardIndex = Array.from(card.parentNode.parentNode.children).indexOf(card.parentNode);
                if (originalData[cardIndex]) {
                    currentText.textContent = originalData[cardIndex].fact_indonesian;
                    this.textContent = 'Original';
                    this.setAttribute('title', 'Lihat teks asli');
                }
            }
        });
    });
});
</script>
@endsection
