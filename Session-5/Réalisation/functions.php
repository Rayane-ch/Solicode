<?php

function getModels()
{
	$fichier = __DIR__ . '/data/models.json';
	if (!file_exists($fichier))
	{
		return [];
	}

	$json = file_get_contents($fichier);
	$models = json_decode($json, true);
	return is_array($models) ? $models : [];
}

function getCategories()
{
	$fichier = __DIR__ . '/data/categories.json';
	if (!file_exists($fichier))
	{
		return [];
	}

	$json = file_get_contents($fichier);
	$categories = json_decode($json, true);
	return is_array($categories) ? $categories : [];
}

function countModels($models)
{
	return count($models);
}

function countFreeModels($models)
{
	$count = 0;
	foreach ($models as $model)
	{
		if ($model['price'] === 0)
		{
			$count++;
		}
	}
	return $count;
}

function getModelsByCategory($models, $category)
{
	$result = [];
	foreach ($models as $model)
	{
		if ($model['category'] === $category)
		{
			$result[] = $model;
		}
	}
	return $result;
}
