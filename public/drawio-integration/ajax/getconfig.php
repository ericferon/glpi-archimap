<?php
/*
 -------------------------------------------------------------------------
 Archimap plugin for GLPI
 Copyright (C) 2009-2018 by Eric Feron.
 -------------------------------------------------------------------------

 LICENSE
      
 This file is part of Archimap.

 Archimap is free software; you can redistribute it and/or modify
 it under the terms of the GNU General Public License as published by
 the Free Software Foundation; either version 2 of the License, or
 at your option any later version.

 Archimap is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 GNU General Public License for more details.

 You should have received a copy of the GNU General Public License
 along with Archimap. If not, see <http://www.gnu.org/licenses/>.
 --------------------------------------------------------------------------
 */
 
$AJAX_INCLUDE = 1;
if (!defined('GLPI_ROOT')) 
   include_once ('../../../../../inc/includes.php');
else
   include_once (GLPI_ROOT.'/inc/includes.php');

header("Content-Type: application/json; charset=UTF-8");
// Authentification : session GLPI valide obligatoire
Session::checkLoginUser();

// Droits
if (!Session::haveRight('plugin_archimap', READ)) {
    http_response_code(403);
    echo json_encode(['error' => 'Archimap : Read access denied']);
    exit;
}

$forbidden_tables = ['glpi_users', 'glpi_authldaps', 'glpi_authmails', 'glpi_certificates'];
$DB = new DB;
$tables = file_get_contents('php://input');
if (isset($tables)) {
	$tables = json_decode($tables);
} else {
    die("No query parameters contained in body of POST request 'getconfig'");
}
$datas = [];
foreach($tables as $key => $tablecolumn) {
	$columns = explode(",", str_replace(' ', '', $tablecolumn->column)); // suppress spaces and split on comma
	$query = [
            'SELECT' => ['glpi_plugin_archimap_configs' => $columns
						 ],
            'FROM' => 'glpi_plugin_archimap_configs',
            'WHERE' => [],
			'ORDER' => $columns
			];
	if (isset($tablecolumn->type))
		$query['WHERE'] = ['type' => strtok($tablecolumn->type, " (\t")]; // take only first word
	if (isset($tablecolumn->key)) 
		$query['WHERE'] = ['key' => strtok($tablecolumn->key, " (\t")]; // take only first word
//Toolbox::logInFile("debug", "getconfig.php:".$query."\n");
//var_dump($query);
		if ($result=$DB->request($query)) {
			if (count($result)>0)
			{	foreach ($result as $data) {
//Toolbox::logInFile("gettables", print_r($datas,TRUE)."\n");
					$datas[$key][$data[$columns[0]]]=$data;
				}
			}
			else
				$datas[$key]["error"]["msg"]="No data found";
		}
		else {
			$datas[$key]["error"]["msg"]="SQL error";
		}
}
//var_dump($datas);
//Toolbox::logInFile("gettables", print_r($datas,TRUE)."\n");
echo json_encode($datas);
?>
