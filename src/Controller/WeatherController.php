<?php

namespace App\Controller;

use App\Entity\Location;
use App\Repository\LocationRepository;
use App\Repository\MeasurementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    #[Route('/weather/{city}/{country?}', name: 'app_weather_city')]
    public function city(
        string $city,
        ?string $country,
        MeasurementRepository $repository,
        LocationRepository $locationRepository
    ): Response {
        // Wyszukaj po mieście i (jeśli podano) kraju
        $criteria = ['city' => $city];
        if ($country) {
            $criteria['country'] = $country;
        }

        $location = $locationRepository->findOneBy($criteria);

        if (!$location) {
            throw $this->createNotFoundException("Location not found: $city" . ($country ? ", $country" : ""));
        }

        $measurements = $repository->findByLocation($location);

        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'measurements' => $measurements,
        ]);
    }

}
