<?php
$site_name = "TGV Manofacturacion";
$site_tagline = "Construimos el Futuro";
$site_description = "Constructora de confianza con más de 20 años de experiencia en proyectos residenciales, comerciales e industriales.";
$site_email = "contacto@construcciones-tgv-imaginario.mx";
$site_phone = "+52 (981) 892-4460";
$site_phone_tel = "+529818924460";
$site_address = "Guadalajara, Jalisco, México";
$site_whatsapp = "+529818924460";

$host = $_SERVER['HTTP_HOST'] ?? '';
$is_local = ($host === 'localhost' || $host === '127.0.0.1' || str_starts_with($host, 'localhost:'));
$base_url = $is_local ? '/tgv' : '';
?>
