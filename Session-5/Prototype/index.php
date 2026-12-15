<?php

require_once __DIR__ . '/functions.php';

$projects = getProjects();
$total = countProjects($projects);
$termines = countCompletedProjects($projects);

require __DIR__ . '/index-template.php';
