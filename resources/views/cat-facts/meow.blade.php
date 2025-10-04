@extends('layouts.app')

@section('title', 'MeowFacts - Fakta Kucing Indonesia')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>🐾 MeowFacts - Fakta Kucing</h1>

        <div class="text-center mb-4">
            <div class="btn-group" role="group">
                <a href="{{ route('cat-facts.unique') }}" class="btn btn-outline-primary">Fakta Unik</a>
                <a href="{{ route('cat-facts.random') }}" class="btn btn-outline-primary">Fakta Random</a>
                <a href="{{ route('cat-facts.meow') }}" class="btn btn-primary">MeowFacts</a>
            </div>
        </div>

        <div class="text-center mb-4">
            <a href="{{ route('cat-facts.meow') }}" class="btn btn-success btn-lg">
                Muat Fakta MeowFacts Baru
            </a>
        </div>

        @if(isset($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        @if(isset($meowFacts) && count($meowFacts) > 0)
            <div class="row">
                @foreach($meowFacts as $index => $fact)
                    <div class="col-md-6 mb-3">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0">😸 MeowFacts #{{ $index + 1 }}</h6>
                            </div>
                            <div class="card-body">
                                <p class="card-text">{{ $fact['fact_indonesian'] }}</p>

                                <div class="text-end">
                                    <button class="btn btn-sm btn-outline-info toggle-meow-original"
                                            data-bs-toggle="tooltip" title="Lihat teks asli">
                                        Original
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @elseif(isset($meowFacts))
            <div class="alert alert-warning">Tidak ada fakta kucing MeowFacts yang ditemukan.</div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.toggle-meow-original').forEach(button => {
        button.addEventListener('click', function() {
            const card = this.closest('.card');
            const currentText = card.querySelector('.card-text');

            if (this.textContent === 'Original') {
                const originalData = @json($meowFacts ?? []);
                const cardIndex = Array.from(card.parentNode.parentNode.children).indexOf(card.parentNode);
                if (originalData[cardIndex]) {
                    currentText.innerHTML = '<em>' + originalData[cardIndex].fact_original + '</em>';
                    this.textContent = 'Terjemahan';
                    this.setAttribute('title', 'Lihat terjemahan');
                }
            } else {
                const originalData = @json($meowFacts ?? []);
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
