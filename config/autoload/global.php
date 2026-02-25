<?php
return array (
	'doctrine' => array (
		'connection' => array (
			// default connection name
			'orm_default' => array (
				'driverClass' => 'Doctrine\DBAL\Driver\PDOMySql\Driver',
				'params' => array (
					'host' => 'localhost',
					'port' => '3306',
					'user' => 'root',
					'password' => '4dNahnL5cF9sbzJp',
					'dbname' => 'db_myhd',
					'charset' => 'utf8',
					'driverOptions' => array (
							1002 => 'SET NAMES utf8' 
					) 
				),
				'doctrine_type_mappings' => array (
					'enum' => 'string' 
				) 
			) 
		) 
	) 
);