<?php 

require_once "model/directus.php";

function getMenuData() {
    $data = directusGetData('/items/menu', [
        'filter[parent][_null]' => 'true',
        'sort' => 'sort',
        'fields' => '*,children.*,children.children.*,children.children.children.*'
    ]);

    return $data['data'];
}