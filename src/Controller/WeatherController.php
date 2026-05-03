<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherController extends AbstractController
{
    public function __construct(private HttpClientInterface $httpClient)
    {
    }

    #[Route('/', name: 'weather_home')]
    public function index(Request $request): Response
    {
        $meteo  = null;
        $erreur = null;
        $ville  = $request->query->get('ville', '');

        if ($ville !== '') {
            $cleApi = $this->getParameter('openweather_api_key');

            $reponse = $this->httpClient->request('GET', 'https://api.openweathermap.org/data/2.5/weather', [
                'query' => [
                    'q'     => $ville,
                    'appid' => $cleApi,
                    'units' => 'metric',
                    'lang'  => 'fr',
                ],
            ]);

            if ($reponse->getStatusCode() === 200) {
                $data = $reponse->toArray();

                $meteo = [
                    'ville'       => $data['name'],
                    'pays'        => $data['sys']['country'],
                    'temperature' => round($data['main']['temp']),
                    'ressenti'    => round($data['main']['feels_like']),
                    'humidite'    => $data['main']['humidity'],
                    'vent'        => $data['wind']['speed'],
                    'description' => $data['weather'][0]['description'],
                    'icone'       => 'https://openweathermap.org/img/wn/' . $data['weather'][0]['icon'] . '@2x.png',
                ];
            } else {
                $erreur = 'Ville introuvable. Vérifiez le nom et réessayez.';
            }
        }

        return $this->render('meteo/index.html.twig', [
            'meteo'  => $meteo,
            'erreur' => $erreur,
            'ville'  => $ville,
        ]);
    }
}