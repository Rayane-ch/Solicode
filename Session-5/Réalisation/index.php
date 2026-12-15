<?php

require_once __DIR__ . '/functions.php';

$categories = getCategories();
$models = getModels();
$totalModels = countModels($models);
$freeModels = countFreeModels($models);

require __DIR__ . '/index-template.php';
