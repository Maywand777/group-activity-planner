<?php
// deze code is van google maps places api documentatie
$API_KEY = 'YOUR_GOOGLE_MAPS_API_KEY';

function google_places_text_search($API_KEY, $query = 'restaurants in new york city')
{
    global $API_KEY;

    $request = "https://maps.googleapis.com/maps/api/place/textsearch/json?";
    $params = array(
        "query" => $query,
        "key" => $API_KEY,
    );

    $request .= http_build_query($params);

    $json = file_get_contents($request);
    $data = json_decode($json, true);

    return $data;

}

// deze code is van google maps places api documentatie
function get_place_details($API_KEY, $place_id = '###########')
{
    global $API_KEY;

    sleep(1);

    $request = "https://maps.googleapis.com/maps/api/place/details/json?";
    $params = array(
        "place_id" => $place_id,
        "key" => $API_KEY,
        "fields" => array('website', 'formatted_phone_number'),
    );

    $request .= http_build_query($params);

    $json = file_get_contents($request);
    $data = json_decode($json, true);

    return $data;
}