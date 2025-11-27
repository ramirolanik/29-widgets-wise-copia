<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class WiseService
{
    private $baseUrl;
    private $api_key;       
    
    public function __construct()
    {
        $this->baseUrl = config('services.wise.url', 'https://api.wcx.cloud/core/v1/');
        $this->api_key = config('services.wise.apikey');       
    }   

    public function getTypes(): array
    {    
        $token = $this->getToken();
        dd($token); 

        if (!$token) {            
            return ['error' => 'Authentication failed or token not received.'];
        }       
         
        $url = $this->baseUrl . "cases/types?fields=id%2Cname%2Cparent_id"; 
        //dd($url);            
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'x-api-key' => $this->api_key,
        ])->get($url);        

        if ($response->successful()) {            
            return $response->json();
        } else {            
            Log::error('Wise API: Error al obtener tipos de casos.', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);
            return ['error' => 'Failed to fetch case types.'];
    
        }
    }     

    private function getToken(): ?string {
        
        $cacheKey = 'wise_service_auth_token';
     
        if (Cache::has($cacheKey)) {
            Log::info('Wise API: Token recuperado de la caché.');
            return Cache::get($cacheKey);
        }
    
        $url = $this->baseUrl . "authenticate?user=svc_chat"; 
        
        $response = Http::withHeaders(['x-api-key' => $this->api_key])->get($url);

        if ($response->successful()) {           
                
            return $response->json('token') ?? null;
        } else {
            
            Log::error('Wise API: Error al obtener token de autenticación.', [
                'status' => $response->status(),
                'response' => $response->body()
                
            ]);
            return null;           
            
            }
    }

}
