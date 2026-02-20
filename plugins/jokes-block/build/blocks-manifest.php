<?php
// This file is generated. Do not modify it manually.
return array(
	'jokes-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/jokes-block',
		'version' => '0.1.0',
		'title' => 'Jokes Block',
		'category' => 'widgets',
		'icon' => 'smiley',
		'description' => 'Example block scaffolded with Create Block tool.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'jokes-block',
		'attributes' => array(
			'buttonColor' => array(
				'type' => 'string',
				'default' => '#ff5722'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '#ffffff'
			),
			'buttonPaddingHorizontal' => array(
				'type' => 'number',
				'default' => 20
			),
			'buttonPaddingVertical' => array(
				'type' => 'number',
				'default' => 10
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
