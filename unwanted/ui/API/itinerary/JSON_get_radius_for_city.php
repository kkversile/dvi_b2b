<?php

include_once('../../../jackus.php');

echo "{";
echo '"data":[';

$select_gstSETTINGLIST_query = sqlQUERY_LABEL("SELECT `city_id`, `city_name`, `city_state`, `city_country` FROM `dvi_smart_city_district_itinerary`") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());

$counter = 0;
$batchSize = 20;
$datas = [];
$batch = [];

while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_gstSETTINGLIST_query)) {
    $counter++;
    $city_id = $fetch_list_data['city_id'];
    $city_name = $fetch_list_data['city_name'];
    $city_state = $fetch_list_data['city_state'];
    $city_country = $fetch_list_data['city_country'];

    $batch[] = '"' . $city_name . ', ' . $city_state . ', ' . $city_country . '"';

    if ($counter % $batchSize === 0) {
		$count++;
        // Output the batch
        //$datas[] = '{"'. $count .'":[' . implode(',', $batch) . ']}';
        $datas[] = '[' . implode(',', $batch) . ']';
        // Reset $batch
        $batch = [];
    }
}

// Output the remaining data
//$datas[] = '{"'. $count .'":[' . implode(',', $batch) . ']}';
$datas[] = '[' . implode(',', $batch) . ']';
echo implode(",", $datas);

echo "]}";
?>
