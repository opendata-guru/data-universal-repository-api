<?php
	function get_contents($url){
		$headers = [
			'User-Agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
		];

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		$data = curl_exec($ch);

		curl_close($ch);

		return $data;
	}

	function get_contents_30sec($url){
		$headers = [
			'User-Agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
		];

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);

		$data = curl_exec($ch);

		curl_close($ch);

		return $data;
	}

	function unparse_url($parsedURL) {
		$scheme = isset($parsedURL['scheme']) ? $parsedURL['scheme'] . '://' : '';
		$host = isset($parsedURL['host']) ? $parsedURL['host'] : '';
		$port = isset($parsedURL['port']) ? ':' . $parsedURL['port'] : '';
		$user = isset($parsedURL['user']) ? $parsedURL['user'] : '';
		$pass = isset($parsedURL['pass']) ? ':' . $parsedURL['pass']  : '';
		$pass = ($user || $pass) ? $pass . '@' : '';
		$path = isset($parsedURL['path']) ? $parsedURL['path'] : '';
		$query = isset($parsedURL['query']) ? '?' . $parsedURL['query'] : '';
		$fragment = isset($parsedURL['fragment']) ? '#' . $parsedURL['fragment'] : '';

		return "$scheme$user$pass$host$port$path$query$fragment";
	}

	function getLink() {
		$parameterLink = htmlspecialchars($_GET['link']);

		return getLinkWithParam($parameterLink);
	}

	function getLinkWithParam($parameterLink) {
		$system = 'unknown';
		$error = null;
		$link = '';
		$url = '';

		if ($parameterLink == '') {
			$error = (object) array(
				'error' => 400,
				'header' => 'HTTP/1.0 400 Bad Request',
				'message' => 'Bad Request. Parameter \'link\' is not set',
				'parameter' => $parameterLink,
			);
		}

		if (!$error && ($system === 'unknown')) {
			$link = parse_url($parameterLink);
			if ($link === false) {
				$error = (object) array(
					'error' => 400,
					'header' => 'HTTP/1.0 400 Bad Request',
					'message' => 'Bad Request. Parameter \'link\' contains a malformed URL',
					'parameter' => $parameterLink,
				);
			}
		}

// ---------------------------------------------------------
// analyze url
// ---------------------------------------------------------

		if (!$error && ($system === 'unknown')) {
			$CKAN_CURRENT_PACKAGE_LIST = '/api/3/action/current_package_list_with_resources';
			$CKAN_ORGANIZATION_LIST = '/api/3/action/organization_list';
			$CKAN_PACKAGE_SEARCH_3 = '/api/3/action/package_search';
			$CKAN_PACKAGE_SEARCH = '/api/action/package_search';
			$CKAN_PACKAGE_SHOW = '/api/3/action/package_show';
			$CKAN_PACKAGE_LIST = '/api/3/action/package_list';
			$CKAN_STATUS_SHOW = '/api/3/action/status_show';
			$CKAN_GROUP_LIST = '/api/3/action/group_list';
			$CKAN_ACTION = '/api/3/action';
			$found = null;

			if ($CKAN_ORGANIZATION_LIST == substr($link['path'], -strlen($CKAN_ORGANIZATION_LIST))) {
				$found = substr($link['path'], 0, -strlen($CKAN_ORGANIZATION_LIST));
			} else if ($CKAN_GROUP_LIST == substr($link['path'], -strlen($CKAN_GROUP_LIST))) {
				$found = substr($link['path'], 0, -strlen($CKAN_GROUP_LIST));
			} else if ($CKAN_CURRENT_PACKAGE_LIST == substr($link['path'], -strlen($CKAN_CURRENT_PACKAGE_LIST))) {
				$found = substr($link['path'], 0, -strlen($CKAN_CURRENT_PACKAGE_LIST));
			} else if ($CKAN_PACKAGE_SEARCH_3 == substr($link['path'], -strlen($CKAN_PACKAGE_SEARCH_3))) {
				$found = substr($link['path'], 0, -strlen($CKAN_PACKAGE_SEARCH_3));
			} else if ($CKAN_PACKAGE_SEARCH == substr($link['path'], -strlen($CKAN_PACKAGE_SEARCH))) {
				$found = substr($link['path'], 0, -strlen($CKAN_PACKAGE_SEARCH));
			} else if ($CKAN_PACKAGE_SHOW == substr($link['path'], -strlen($CKAN_PACKAGE_SHOW))) {
				$found = substr($link['path'], 0, -strlen($CKAN_PACKAGE_SHOW));
			} else if ($CKAN_PACKAGE_LIST == substr($link['path'], -strlen($CKAN_PACKAGE_LIST))) {
				$found = substr($link['path'], 0, -strlen($CKAN_PACKAGE_LIST));
			} else if ($CKAN_STATUS_SHOW == substr($link['path'], -strlen($CKAN_STATUS_SHOW))) {
				$found = substr($link['path'], 0, -strlen($CKAN_STATUS_SHOW));
			} else if ($CKAN_ACTION == substr($link['path'], -strlen($CKAN_ACTION))) {
				$found = substr($link['path'], 0, -strlen($CKAN_ACTION));
			} else if (!$link['path'] && ('ckan' === explode('.', $link['host'])[0])) {
				$found = '';
			}

			if ($found !== null) {
				$link['path'] = $found;
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'ckan';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$PIVEAU_SEARCH_CATALOGUES_ = '/api/hub/search/catalogues/';
			$PIVEAU_SEARCH_CATALOGUES = '/api/hub/search/catalogues';
			$PIVEAU_SEARCH_DATASETS = '/api/hub/search/datasets';
			$PIVEAU_SEARCH_SCROLL = '/api/hub/search/scroll';
			$PIVEAU_SEARCH_SEARCH = '/api/hub/search/search';
			$PIVEAU_SEARCH_ = '/api/hub/search/';
			$PIVEAU_SEARCH = '/api/hub/search';
			$PIVEAU_REPO_DATASETS = '/api/hub/repo/datasets';
			$PIVEAU_REPO_ = '/api/hub/repo/';
			$PIVEAU_REPO = '/api/hub/repo';
			$PIVEAU_HOST_SEARCH_PIVEAU1 = 'search.piveau.';
			$PIVEAU_HOST_SEARCH_PIVEAU2 = 'piveau-search.';
			$PIVEAU_HOST_REPO_PIVEAU = 'piveau-repo.';
			$PIVEAU_HOST_UI_PIVEAU = 'ui.piveau.';
			$found = null;

			if ($PIVEAU_SEARCH_CATALOGUES_ == substr($link['path'], -strlen($PIVEAU_SEARCH_CATALOGUES_))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_SEARCH_CATALOGUES_));
			} else if ($PIVEAU_SEARCH_CATALOGUES == substr($link['path'], -strlen($PIVEAU_SEARCH_CATALOGUES))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_SEARCH_CATALOGUES));
			} else if ($PIVEAU_SEARCH_DATASETS == substr($link['path'], -strlen($PIVEAU_SEARCH_DATASETS))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_SEARCH_DATASETS));
			} else if ($PIVEAU_SEARCH_SCROLL == substr($link['path'], -strlen($PIVEAU_SEARCH_SCROLL))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_SEARCH_SCROLL));
			} else if ($PIVEAU_SEARCH_SEARCH == substr($link['path'], -strlen($PIVEAU_SEARCH_SEARCH))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_SEARCH_SEARCH));
			} else if ($PIVEAU_SEARCH_ == substr($link['path'], -strlen($PIVEAU_SEARCH_))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_SEARCH_));
			} else if ($PIVEAU_SEARCH == substr($link['path'], -strlen($PIVEAU_SEARCH))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_SEARCH));
			} else if ($PIVEAU_REPO_DATASETS == substr($link['path'], -strlen($PIVEAU_REPO_DATASETS))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_REPO_DATASETS));
			} else if ($PIVEAU_REPO_ == substr($link['path'], -strlen($PIVEAU_REPO_))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_REPO_));
			} else if ($PIVEAU_REPO == substr($link['path'], -strlen($PIVEAU_REPO))) {
				$found = substr($link['path'], 0, -strlen($PIVEAU_REPO));
			} else if (str_starts_with($link['host'], $PIVEAU_HOST_SEARCH_PIVEAU1)) {
				$found = '';
			} else if (str_starts_with($link['host'], $PIVEAU_HOST_SEARCH_PIVEAU2)) {
				$found = '';
			} else if (str_starts_with($link['host'], $PIVEAU_HOST_REPO_PIVEAU)) {
				$found = '';
			} else if (str_starts_with($link['host'], $PIVEAU_HOST_UI_PIVEAU)) {
				$found = '';
			}

			if ($found !== null) {
				$link['path'] = $found;
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'piveau';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$host = explode('.', $link['host']);
			$found = (count($host) >= 2) && ('arcgis.com' === ($host[count($host) - 2] . '.' . $host[count($host) - 1]));

			if ($found) {
				unset($link['path']);
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'ArcGIS';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$DUVA_CATALOG = '/duva2dcat/dcat/catalog';
			$DUVA_2DCAT_ = '/duva2dcat/';
			$DUVA_2DCAT = '/duva2dcat';
			$found = null;

			if ($DUVA_CATALOG == substr($link['path'], -strlen($DUVA_CATALOG))) {
				$found = substr($link['path'], 0, -strlen($DUVA_CATALOG));
			} else if ($DUVA_2DCAT_ == substr($link['path'], -strlen($DUVA_2DCAT_))) {
				$found = substr($link['path'], 0, -strlen($DUVA_2DCAT_));
			} else if ($DUVA_2DCAT == substr($link['path'], -strlen($DUVA_2DCAT))) {
				$found = substr($link['path'], 0, -strlen($DUVA_2DCAT));
			}

			if ($found !== null) {
				$link['path'] = $found;
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'DUVA';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$ENTRYSTORE_MANAGEMENT_STATUS = '/store/management/status';
			$ENTRYSTORE_SEARCH = '/store/search';
			$ENTRYSTORE_STORE_ = '/store/';
			$ENTRYSTORE_STORE = '/store';
			$found = null;

			if ($ENTRYSTORE_MANAGEMENT_STATUS == substr($link['path'], -strlen($ENTRYSTORE_MANAGEMENT_STATUS))) {
				$found = substr($link['path'], 0, -strlen($ENTRYSTORE_MANAGEMENT_STATUS));
			} else if ($ENTRYSTORE_SEARCH == substr($link['path'], -strlen($ENTRYSTORE_SEARCH))) {
				$found = substr($link['path'], 0, -strlen($ENTRYSTORE_SEARCH));
			} else if ($ENTRYSTORE_STORE_ == substr($link['path'], -strlen($ENTRYSTORE_STORE_))) {
				$found = substr($link['path'], 0, -strlen($ENTRYSTORE_STORE_));
			} else if ($ENTRYSTORE_STORE == substr($link['path'], -strlen($ENTRYSTORE_STORE))) {
				$found = substr($link['path'], 0, -strlen($ENTRYSTORE_STORE));
			}

			if ($found !== null) {
				$link['path'] = $found;
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'EntryStore';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$ODS_20_CATALOG_METADATA_TEMPLATES = '/api/explore/v2.0/catalog/metadata_templates';
			$ODS_21_CATALOG_METADATA_TEMPLATES = '/api/explore/v2.1/catalog/metadata_templates';
			$ODS_20_CATALOG_DATASETS = '/api/explore/v2.0/catalog/datasets';
			$ODS_21_CATALOG_DATASETS = '/api/explore/v2.1/catalog/datasets';
			$ODS_20_CATALOG_EXPORTS = '/api/explore/v2.0/catalog/exports';
			$ODS_21_CATALOG_EXPORTS = '/api/explore/v2.1/catalog/exports';
			$ODS_20_CATALOG_FACETS = '/api/explore/v2.0/catalog/facets';
			$ODS_21_CATALOG_FACETS = '/api/explore/v2.1/catalog/facets';
			$ODS_2_CATALOG_FACETS = '/api/v2/catalog/facets';
			$ODS_20_MONITORING = '/api/explore/v2.0/monitoring';
			$ODS_21_MONITORING = '/api/explore/v2.1/monitoring';
			$ODS_20_CATALOG = '/api/explore/v2.0/catalog';
			$ODS_21_CATALOG = '/api/explore/v2.1/catalog';
			$ODS_20_ODS = '/api/explore/v2.0/opendatasoft';
			$ODS_21_ODS = '/api/explore/v2.1/opendatasoft';
			$ODS_20_ = '/api/explore/v2.0/';
			$ODS_21_ = '/api/explore/v2.1/';
			$ODS_20 = '/api/explore/v2.0';
			$ODS_21 = '/api/explore/v2.1';
			$found = null;

			if ($ODS_20_CATALOG_METADATA_TEMPLATES == substr($link['path'], -strlen($ODS_20_CATALOG_METADATA_TEMPLATES))) {
				$found = substr($link['path'], 0, -strlen($ODS_20_CATALOG_METADATA_TEMPLATES));
			} else if ($ODS_21_CATALOG_METADATA_TEMPLATES == substr($link['path'], -strlen($ODS_21_CATALOG_METADATA_TEMPLATES))) {
				$found = substr($link['path'], 0, -strlen($ODS_21_CATALOG_METADATA_TEMPLATES));
			} else if ($ODS_20_CATALOG_DATASETS == substr($link['path'], -strlen($ODS_20_CATALOG_DATASETS))) {
				$found = substr($link['path'], 0, -strlen($ODS_20_CATALOG_DATASETS));
			} else if ($ODS_21_CATALOG_DATASETS == substr($link['path'], -strlen($ODS_21_CATALOG_DATASETS))) {
				$found = substr($link['path'], 0, -strlen($ODS_21_CATALOG_DATASETS));
			} else if ($ODS_20_CATALOG_EXPORTS == substr($link['path'], -strlen($ODS_20_CATALOG_EXPORTS))) {
				$found = substr($link['path'], 0, -strlen($ODS_20_CATALOG_EXPORTS));
			} else if ($ODS_21_CATALOG_EXPORTS == substr($link['path'], -strlen($ODS_21_CATALOG_EXPORTS))) {
				$found = substr($link['path'], 0, -strlen($ODS_21_CATALOG_EXPORTS));
			} else if ($ODS_20_CATALOG_FACETS == substr($link['path'], -strlen($ODS_20_CATALOG_FACETS))) {
				$found = substr($link['path'], 0, -strlen($ODS_20_CATALOG_FACETS));
			} else if ($ODS_21_CATALOG_FACETS == substr($link['path'], -strlen($ODS_21_CATALOG_FACETS))) {
				$found = substr($link['path'], 0, -strlen($ODS_21_CATALOG_FACETS));
			} else if ($ODS_2_CATALOG_FACETS == substr($link['path'], -strlen($ODS_2_CATALOG_FACETS))) {
				$found = substr($link['path'], 0, -strlen($ODS_2_CATALOG_FACETS));
			} else if ($ODS_20_MONITORING == substr($link['path'], -strlen($ODS_20_MONITORING))) {
				$found = substr($link['path'], 0, -strlen($ODS_20_MONITORING));
			} else if ($ODS_21_MONITORING == substr($link['path'], -strlen($ODS_21_MONITORING))) {
				$found = substr($link['path'], 0, -strlen($ODS_21_MONITORING));
			} else if ($ODS_20_CATALOG == substr($link['path'], -strlen($ODS_20_CATALOG))) {
				$found = substr($link['path'], 0, -strlen($ODS_20_CATALOG));
			} else if ($ODS_21_CATALOG == substr($link['path'], -strlen($ODS_21_CATALOG))) {
				$found = substr($link['path'], 0, -strlen($ODS_21_CATALOG));
			} else if ($ODS_20_ODS == substr($link['path'], -strlen($ODS_20_ODS))) {
				$found = substr($link['path'], 0, -strlen($ODS_20_ODS));
			} else if ($ODS_21_ODS == substr($link['path'], -strlen($ODS_21_ODS))) {
				$found = substr($link['path'], 0, -strlen($ODS_21_ODS));
			} else if ($ODS_20_ == substr($link['path'], -strlen($ODS_20_))) {
				$found = substr($link['path'], 0, -strlen($ODS_20_));
			} else if ($ODS_21_ == substr($link['path'], -strlen($ODS_21_))) {
				$found = substr($link['path'], 0, -strlen($ODS_21_));
			} else if ($ODS_20 == substr($link['path'], -strlen($ODS_20))) {
				$found = substr($link['path'], 0, -strlen($ODS_20));
			} else if ($ODS_21 == substr($link['path'], -strlen($ODS_21))) {
				$found = substr($link['path'], 0, -strlen($ODS_21));
			}

			if ($found !== null) {
				$link['path'] = $found;
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'Opendatasoft';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$host = explode('.', $link['host']);
			$found = (count($host) >= 2) && ('mcloud.de' === ($host[count($host) - 2] . '.' . $host[count($host) - 1]));

			if ($found) {
				unset($link['path']);
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'mcloud';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$host = explode('.', $link['host']);
			$found = (count($host) >= 2) && ('geoportal.de' === ($host[count($host) - 2] . '.' . $host[count($host) - 1]));

			if ($found) {
				unset($link['path']);
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'geoportal.de';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$SPARQL = '/sparql';
			$found = null;

			if ($SPARQL == substr($link['path'], -strlen($SPARQL))) {
				$found = substr($link['path'], 0, -strlen($SPARQL));
			}

			if (!is_null($found)) {
				$link['path'] = $found . $SPARQL;
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'sparql';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$found = 'datenadler.de' === $link['host'];

			if ($found) {
				unset($link['path']);
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'datenadler';
			}
		}

		if (!$error && ($system === 'unknown')) {
			$MOBILITHEK_V1 = '/mobilithek/api/v1.0';
			$MOBILITHEK_V2 = '/mdp-api/mdp-msa-metadata/v2';
			$found = null;

			$path = explode('/', $link['path']);
			$path = array_slice($path, 0, 4);
			$path = implode('/', $path);

			if ($MOBILITHEK_V1 == $path) {
				$found = true;
			} else if ($MOBILITHEK_V2 == $path) {
				$found = true;
			}

			if ($found !== null) {
				$link['path'] = '';
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'mobilithek';
			}
		}

		if (!$error && ($system === 'unknown')) {
			if ('data.gov.cz' == $link['host']) {
				unset($link['path']);
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'Czech';
			}
		}

		if (!$error && ($system === 'unknown')) {
			if ('datos.gob.es' == $link['host']) {
				unset($link['path']);
				unset($link['query']);
				unset($link['fragment']);
				$url = unparse_url($link);
				$system = 'Spain';
			}
		}

// ---------------------------------------------------------
// parse source code
// ---------------------------------------------------------

		if (!$error && ($system === 'unknown')) {
			$url = unparse_url($link);
			$content = get_contents_30sec($url);

			// analyse the page source code

			if (!$error && ($system === 'unknown')) {
				$odsHeader = stripos($content, 'ods-front-header');
				$odsFooter = stripos($content, 'ods-front-footer');
				if (($odsHeader !== false) && ($odsFooter !== false)) {
					unset($link['query']);
					unset($link['fragment']);
					$link['path'] = '/api/explore/v2.1';

					$url = unparse_url($link);
					$json = json_decode(get_contents_30sec($url));

					if ($json && $json->links) {
						$system = 'Opendatasoft';
					}
				}
			}

			if (!$error && ($system === 'unknown')) {
				$posXML = stripos($content, '<?xml ');

				if ((false !== $posXML) && ($posXML < 10)) {
					$posRDF = stripos($content, '<rdf:rdf');
					$posCatalog = stripos($content, '<dcat:Catalog ');

					if ((false !== $posRDF) && (false !== $posCatalog)) {
						$system = 'rdf';
					}
				}
			}

			if (!$error && ($system === 'unknown')) {
				$spaDiv = stripos($content, '<div id="app">');
				$spinnerContainer = stripos($content, 'class="spinner-container"');
				$spinnerDiv = stripos($content, 'class="spinner"');
				$faderContainer = stripos($content, 'class="fader-container"');
				$faderDiv = stripos($content, 'class="fader"');

				if ($spaDiv !== false) {
					$system = 'single-page-application';

					if ((false !== $spinnerContainer) && (false !== $spinnerDiv) && (($spinnerContainer - $spaDiv) < 100) && (($spinnerDiv - $spinnerContainer) < 100)) {
						$link['path'] = '';
						unset($link['query']);
						unset($link['fragment']);
						$url = unparse_url($link);
						$system = 'Piveau';
					} else if ((false !== $faderContainer) && (false !== $faderDiv) && (($faderContainer - $spaDiv) < 100) && (($faderDiv - $faderContainer) < 100)) {
						$link['path'] = '';
						unset($link['query']);
						unset($link['fragment']);
						$url = unparse_url($link);
						$system = 'Piveau';
					}
				}
			}

			if (!$error && ($system === 'unknown')) {
				$posTheme = stripos($content, '/themes/ingrid/');
				$posJS = stripos($content, '/ingrid.js');

				if ((false !== $posTheme) || (false !== $posJS)) {
					$link['path'] = '';
					unset($link['query']);
					unset($link['fragment']);
					$url = unparse_url($link);
					$system = 'ingrid';
				}
			}

			if (!$error && ($system === 'unknown')) {
				$posAppRuntime = stripos($content, '$apprt.startApp');

				if (false !== $posAppRuntime) {
					unset($link['query']);
					unset($link['fragment']);
					$url = unparse_url($link);
					$system = 'conterra';
				}
			}

			if (!$error && ($system === 'unknown')) {
				$posRefresh = stripos($content, 'http-equiv="refresh"');

				if (false !== $posRefresh) {
					$start = strripos(substr($content, 0, $posRefresh), '<');
					$end = stripos($content, '>', $start) + 1;
					$length = $end - $start;
					$tag = trim(substr($content, $start, $length));

					$start = stripos($tag, 'url=') + 4;
					$end = stripos($tag, '"', $start);
					$length = $end - $start;
					$refreshURL = trim(substr($tag, $start, $length));

					unset($link['query']);
					unset($link['fragment']);
					$link['path'] = $refreshURL;
					$url = unparse_url($link);

// ---------------------------------------------------------
// follow refresh redirection
// ---------------------------------------------------------

					if (!$error && ($system === 'unknown')) {
						$DUVA_PORTAL = '/informationsportal/';
						$found = null;

						if ($DUVA_PORTAL == substr($link['path'], 0, strlen($DUVA_PORTAL))) {
							$found = '';
						}

						if ($found !== null) {
							$link['path'] = $found;
							unset($link['query']);
							unset($link['fragment']);
							$url = unparse_url($link);
							$system = 'DUVA';
						}
					}
				}
			}
		}

		if (!$error && ($system === 'unknown')) {
			$url = $link;
		}

		return (object) array(
			'error' => $error,
			'parameter' => $parameterLink,
			'system' => $system,
			'url' => $url,
		);
	}
?>