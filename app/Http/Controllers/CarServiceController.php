<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;

class CarServiceController extends Controller
{

    public function clients(Request $request) {
        $this->loadDataIfNeeded();
        return Client::all();
    }

    public function carsForClient(Request $request, $clientId) {
        // return response()->json(Car::where('client_id', $clientId));
        return Car::where('client_id', $clientId)->get();

        // $client = Client::where('id', $clientId)->get()->first();
        // return response()->json($client->cars());
    }

    public function searchByName(Request $request, $search) {
        $results = Client::where('name', 'LIKE', '%'.$search.'%')->get();

        return $this->processResults($results);
    }

    public function searchByIdCard(Request $request, $search) {
        $results = Client::where('idcard', $search)->get();

        return $this->processResults($results);
    }

    private function processResults($results) {
        if (count($results) == 1) {
            $client = $results[0];
            $cars = $client->cars()->get();
            $services = $client->services()->get();

            return response()->json([
                'client' => $client,
                'cars' => count($cars),
                'services' => count($services)
            ]);
        } else if(count($results) > 1) {
            return response()->json([
                'error' => 'More than one results'
            ]);
        } else {
            return response()->json([
                'error' => 'Client not found'
            ]);
        }
    }


    private function loadDataIfNeeded() {
        if (Client::all()->count() == 0) {

            $clients = json_decode(
                file_get_contents(database_path('data/clients.json')),
                true
            );

            foreach($clients as $someClient) {
                Client::create($someClient);
            }

            $cars = json_decode(
                file_get_contents(database_path('data/cars.json')),
                true
            );

            foreach($cars as $someCar) {
                Car::create($someCar);
            }

            $services = json_decode(
                file_get_contents(database_path('data/services.json')),
                true
            );

            foreach($services as $someService) {
                Service::create($someService);
            }
        }
    }

}
