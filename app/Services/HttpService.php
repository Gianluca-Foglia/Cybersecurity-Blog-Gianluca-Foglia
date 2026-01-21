<?php

namespace App\Services;
// CODICE AGGIUNTO
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;
// CODICE GIA' PRESENTE
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class HttpService
{
    protected $client;
    // protected $allowedDomains = ['internal.finance','newsapi.org'];
    protected $publicDomains = ['newsapi.org'];
    protected $internalDomains = ['internal.finance'];
    
    protected $allowedProtocols = ['http', 'https'];
    protected $refererHeader; // Intestazione Referer

    public function __construct()
    {
        $this->refererHeader = config('app.url');
        $this->client = new Client();
    }

    public function getRequest($url)
{
    $parsedUrl = parse_url($url);

    if (!$parsedUrl || !isset($parsedUrl['scheme'], $parsedUrl['host'])) {
        throw new HttpException(400, 'Invalid URL');
    }

    // 🔒 Protocol validation
    if (!in_array($parsedUrl['scheme'], $this->allowedProtocols, true)) {
        throw new HttpException(403, 'Protocol not allowed');
    }

    $host = $parsedUrl['host'];

    // 🔒 INTERNAL DOMAIN → SOLO ADMIN
    if (in_array($host, $this->internalDomains, true)) {
        if (!Auth::check() || !Auth::user()->is_admin) {
            throw new HttpException(403, 'Access to internal resources denied');
        }
    }

    // 🔒 PUBLIC DOMAIN WHITELIST
    if (
        !in_array($host, $this->publicDomains, true) &&
        !in_array($host, $this->internalDomains, true)
    ) {
        throw new HttpException(403, 'Domain not allowed');
    }

    $options = [
        'headers' => [
            'Referer' => $this->refererHeader,
        ],
        'timeout' => 3,
    ];

    try {
        $response = $this->client->request('GET', $url, $options);
        return $response->getBody()->getContents();
    } catch (RequestException $e) {
        throw new HttpException(502, 'External request failed');
    }
}





    // public function getRequest($url)
    // {
    //     $parsedUrl = parse_url($url);

    //     // Validate protocol
    //     if (!in_array($parsedUrl['scheme'], $this->allowedProtocols)) {
    //         return 'Protocol not allowed';
    //     }
       
    //     // Validate domain
    //     if (!isset($parsedUrl['host']) || !in_array($parsedUrl['host'], $this->allowedDomains)) {
    //         return 'Domain not allowed';
    //     }

    //     // Aggiungi l'intestazione Referer per le richieste al server locale
    //     $options['headers'] = ['Referer' => $this->refererHeader];

    //     try {
    //         $response = $this->client->request('GET', $url, $options);
    //         return $response->getBody()->getContents();
    //     } catch (RequestException $e) {
    //         return 'Something went wrong: ' . $e->getMessage();
    //     }
    // }

}
