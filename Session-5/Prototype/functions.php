<?php

function getProjects()
{
	$fichier = __DIR__ . '/data/projects.json';

	if (!file_exists($fichier))
	{
		return [];
	}

	$json = file_get_contents($fichier);
	$projects = json_decode($json, true);

	return is_array($projects) ? $projects : [];
}

function countProjects($projects)
{
	return count($projects);
}

function countCompletedProjects($projects)
{
	$count = 0;
	foreach ($projects as $project)
	{
		if ($project['status'] === 'Terminé')
		{
			$count++;
		}
	}
	return $count;
}

function getProjectsByCategory($projects, $category)
{
	$result = [];
	foreach ($projects as $project)
	{
		if ($project['category'] === $category)
		{
			$result[] = $project;
		}
	}
	return $result;
}
