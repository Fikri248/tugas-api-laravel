<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Stichoza\GoogleTranslate\GoogleTranslate;

class CatFactsController extends Controller
{
    private $translator;

    public function __construct()
    {
        $this->translator = new GoogleTranslate('id');
    }

    public function index()
    {
        try {
            $response = Http::get('https://catfact.ninja/facts', [
                'limit' => 10,
                'max_length' => 300
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $catFacts = $data['data'] ?? [];

                foreach ($catFacts as &$fact) {
                    try {
                        $fact['fact_original'] = $fact['fact'];
                        $fact['fact_indonesian'] = $this->translator->translate($fact['fact']);
                        $fact['fact'] = $fact['fact_indonesian'];
                    } catch (\Exception $e) {
                        $fact['fact_indonesian'] = $fact['fact'];
                        $fact['fact_original'] = $fact['fact'];
                    }
                }

                return view('cat-facts.index', compact('catFacts'));
            } else {
                return view('cat-facts.index')->with('error', 'Gagal mengambil data dari API');
            }
        } catch (\Exception $e) {
            return view('cat-facts.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function random()
    {
        try {
            $response = Http::get('https://catfact.ninja/fact');

            if ($response->successful()) {
                $randomFact = $response->json();

                try {
                    $randomFact['fact_original'] = $randomFact['fact'];
                    $randomFact['fact_indonesian'] = $this->translator->translate($randomFact['fact']);
                    $randomFact['fact'] = $randomFact['fact_indonesian'];
                } catch (\Exception $e) {
                    $randomFact['fact_indonesian'] = $randomFact['fact'];
                    $randomFact['fact_original'] = $randomFact['fact'];
                }

                return view('cat-facts.random', compact('randomFact'));
            } else {
                return view('cat-facts.random')->with('error', 'Gagal mengambil data random');
            }
        } catch (\Exception $e) {
            return view('cat-facts.random')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function unique()
    {
        try {
            $shortResponse = Http::get('https://catfact.ninja/facts', [
                'limit' => 5,
                'max_length' => 100
            ]);

            $longResponse = Http::get('https://catfact.ninja/facts', [
                'limit' => 5,
                'min_length' => 150
            ]);

            $uniqueFacts = [];

            if ($shortResponse->successful()) {
                $shortData = $shortResponse->json();
                $shortFacts = $shortData['data'] ?? [];
                $uniqueFacts = array_merge($uniqueFacts, $shortFacts);
            }

            if ($longResponse->successful()) {
                $longData = $longResponse->json();
                $longFacts = $longData['data'] ?? [];
                $uniqueFacts = array_merge($uniqueFacts, $longFacts);
            }

            shuffle($uniqueFacts);
            $uniqueFacts = array_slice($uniqueFacts, 0, 8);

            foreach ($uniqueFacts as &$fact) {
                try {
                    $fact['fact_original'] = $fact['fact'];
                    $fact['fact_indonesian'] = $this->translator->translate($fact['fact']);
                    $fact['fact'] = $fact['fact_indonesian'];
                } catch (\Exception $e) {
                    $fact['fact_indonesian'] = $fact['fact'];
                    $fact['fact_original'] = $fact['fact'];
                }
            }

            return view('cat-facts.unique', compact('uniqueFacts'));
        } catch (\Exception $e) {
            return view('cat-facts.unique')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function meow()
    {
        try {
            $response = Http::get('https://meowfacts.herokuapp.com/', [
                'count' => 5
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $rawFacts = $data['data'] ?? [];

                $meowFacts = [];
                foreach ($rawFacts as $index => $fact) {
                    try {
                        $meowFacts[$index] = [
                            'fact_original' => $fact,
                            'fact_indonesian' => $this->translator->translate($fact),
                            'fact' => $this->translator->translate($fact),
                            'length' => strlen($fact),
                            'source' => 'MeowFacts'
                        ];
                    } catch (\Exception $e) {
                        $meowFacts[$index] = [
                            'fact_original' => $fact,
                            'fact_indonesian' => $fact,
                            'fact' => $fact,
                            'length' => strlen($fact),
                            'source' => 'MeowFacts'
                        ];
                    }
                }

                return view('cat-facts.meow', compact('meowFacts'));
            } else {
                return view('cat-facts.meow')->with('error', 'Gagal mengambil data dari MeowFacts API');
            }
        } catch (\Exception $e) {
            return view('cat-facts.meow')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
