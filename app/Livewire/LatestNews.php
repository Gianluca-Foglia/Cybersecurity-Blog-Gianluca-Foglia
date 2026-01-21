<?php

namespace App\Livewire;

use GuzzleHttp\Client;
use Livewire\Component;
use App\Services\HttpService;

class LatestNews extends Component
{
    // public $selectedApi;
    public string $selectedApi = 'news_it';

    public $news;
    protected $httpService;
    private const API_MAP = [
    'news_it' => 'https://newsapi.org/v2/top-headlines?country=it',
    'news_us' => 'https://newsapi.org/v2/top-headlines?country=us',
    'news_uk' => 'https://newsapi.org/v2/top-headlines?country=uk',
];

    public function __construct()
    {
        $this->httpService = app(HttpService::class);

}

//     public function fetchNews()
//     {
//         if (filter_var($this->selectedApi, FILTER_VALIDATE_URL) === FALSE) {
//             $this->news = 'Invalid URL';
//             return;
//         }

//         $this->news = json_decode($this->httpService->getRequest($this->selectedApi), true);
        
// }

public function fetchNews()
{
    // 1️⃣ Validazione: l’input DEVE essere una chiave
    if (!array_key_exists($this->selectedApi, self::API_MAP)) {
        $this->news = 'Source not allowed';
        return;
    }

    // 2️⃣ L’URL è deciso SOLO dal backend
    $url = self::API_MAP[$this->selectedApi];

    // 3️⃣ Chiamata HTTP centralizzata
    $this->news = json_decode(
        $this->httpService->getRequest($url),
        true
    );
}



    public function render()
    {
        return view('livewire.latest-news');
    }
}
