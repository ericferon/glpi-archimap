<?php
/*
 -------------------------------------------------------------------------
 Archimap plugin for GLPI
 Copyright (C) 2009-2021 by Eric Feron.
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

$DB = new DB;
$tablefields = file_get_contents('php://input');
if (isset($tablefields)) {
	$tablefields = json_decode($tablefields);
} else {
    die("No 'tablefields' contained in body of POST request 'showcolumns'");
}
$datas = [];
foreach($tablefields as $id => $criteria) {
	$table = $criteria->table;
	$where = $criteria->where;
	$query = "SHOW COLUMNS FROM $table";
	if ($where)
		$query .= " WHERE ".$where;
	$query = preg_replace('/;/', '', $query); // remove ';' to mitigate sql injection
//Toolbox::logInFile("showcolumns", $query."\n");
//echo $query;
	if ($result=$DB->doQuery($query)) {
		while ($data=$DB->fetchAssoc($result)) {
			$datas[$id]=$data;
		}
	}
}
//var_dump($datas);
echo json_encode($datas);
?>
