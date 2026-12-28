<?php
session_start();
function fail($message, $status=400) { http_response_code($status); header('Content-Type: text/html; charset=utf-8'); echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Inquiry not sent | FixPro</title><link rel="stylesheet" href="assets/css/style.css"><main class="section"><div class="wrap"><h1>We could not send your inquiry</h1><p>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</p><p><a href="contact.html">Return to contact form</a> or call <a href="tel:+18774893824">1(877) 489-3824</a>.</p></div></main></html>'; exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: contact.html', true, 303); exit; }
if (!empty($_POST['website'])) fail('The form could not be accepted.');
$name=trim($_POST['name'] ?? ''); $email=trim($_POST['email'] ?? ''); $phone=trim($_POST['phone'] ?? ''); $service=trim($_POST['service'] ?? ''); $brand=trim($_POST['brand'] ?? ''); $problem=trim($_POST['problem'] ?? '');
if (mb_strlen($name)>100 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254 || strlen($phone)>30 || strlen($brand)>80 || mb_strlen($problem)<5 || mb_strlen($problem)>3000 || $service==='') fail('Please check the required fields and try again.');
if (($_POST['privacy'] ?? '') !== 'yes') fail('Please confirm the privacy notice before submitting.');
$allowed=['Network & Wi-Fi','Printer & Copier','POS Systems','CCTV & Security','Refrigerator Repair','Other technical inquiry']; if (!in_array($service,$allowed,true)) fail('Please select a listed service category.');
$to='info@fixproonsiteservices.com'; $subject='New FixPro website inquiry: '.$service;
$body="Name: $name
Phone: $phone
Email: $email
Service: $service
Equipment brand: $brand

Problem:
$problem
";
$headers="From: website@fixproonsiteservices.com
Reply-To: ".str_replace(["
","
"],'',$email)."
Content-Type: text/plain; charset=UTF-8";
if (!mail($to, '=?UTF-8?B?'.base64_encode($subject).'?=', $body, $headers)) fail('The mail service is unavailable right now. Please call or email FixPro directly.', 503);
header('Location: contact-confirmation.html', true, 303); exit;
?>