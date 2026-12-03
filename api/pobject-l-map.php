<?php
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET');
    header('Access-Control-Allow-Headers: X-Requested-With');
	header('Content-Type: application/json; charset=utf-8');

	$pObject = null;

	if ('GET' !== $_SERVER['REQUEST_METHOD']) {
		header('HTTP/1.0 405 Method Not Allowed');
		echo json_encode((object) array(
			'error' => 405,
			'message' => 'Method Not Allowed. HTTP verb used to access this page is not allowed',
		));
		return;
	} else {
		include('helper/_provider.php');
		include('helper/_sobject.php');
		include('helper/_lobject.php');

		$provider = getProvider();
		$pid = $provider->parameter;

		if ($pid === 'random') {
			$index = rand(0, count($loadedProviders) - 1);
			$pObject = $loadedProviders[$index];
		} else if ($provider->error) {
			header($provider->error->header);
			echo json_encode((object) array(
				'error' => $provider->error->error,
				'message' => $provider->error->message,
			));
			exit;
		} else {
			$pObject = findPObjectByPID($pid);
		}
	}

	$pID = providerGetPID($pObject);
	$lObjects = getLObjectChildren($pID);

	$germanRegionalKeys = [];
	foreach($lObjects as $lObject) {
		$lObj = (object)$lObject;

		if ($lObj->sobject && $lObj->sobject->geocoding) {
			$geo = (object)$lObj->sobject->geocoding;

			if ($geo->germanRegionalKey) {
				$germanRegionalKeys[] = $geo->germanRegionalKey;
			}
		}
	};
	$germanRegionalKeys = array_values(array_unique($germanRegionalKeys));
	sort($germanRegionalKeys);

	if (count($germanRegionalKeys) === 0) {
		$obj = [];
		$obj['type'] = 'FeatureCollection';
		$obj['features'] = [];

		echo json_encode($obj);
	} else {
		$keys = implode(',', $germanRegionalKeys);
		$_GET['ars'] = $keys;

		include('convert-ars.php');
	}
?>