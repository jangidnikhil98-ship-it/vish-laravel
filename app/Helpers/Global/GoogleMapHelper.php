<?php

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;

if (!function_exists('getLatLong')) {
    /**
     * Get latitude and longitude for a given location
     *
     * @param string $location
     * @return array|null
     */
    function getLatLong(string $location): ?array
    {

        $apiGkey =env('GOOGLE_MAP_API_KEY');
        $apiUrl=env('GOOGLE_MAP_API_URL');
        $client =new Client();
        try {
            $response = $client->get($apiUrl, [
                'query' => [
                    'address' => $location,
                    'key' => $apiGkey,
                ],
                'verify' => false,
            ]);

            $data = json_decode($response->getBody(), true);

            if (!empty($data['results'])) {
                $geometry = $data['results'][0]['geometry']['location'];
                return [
                    'lat' => $geometry['lat'],
                    'lng' => $geometry['lng'],
                ];
            }else{
                return [];
            }

        } catch (\Exception $e) {
            \Log::error('Google Maps API error: ' . $e->getMessage());
            return [];
        }
    }

    function countryName($id){
       // $countryList = DB::table('countries')->pluck('name', 'id')->toArray();
        $countryName = DB::table('countries')->where('id', $id)->value('name');
       // $cityName = DB::table('cities')->where('id', $user->city)->value('name');
       return $countryName;
    }
}


?>
