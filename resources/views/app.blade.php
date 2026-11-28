<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#04161c">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="HospitalOS">
    <title>Fera HospitalOS — Hospital ERP, EHR & Emergency in one</title>
    <meta name="description" content="Fera HospitalOS — hospital management software with EHR, appointments, emergency triage, inpatients, eMAR, lab, pharmacy, billing, insurance claims, store, HR, finance and reports.">
    <meta property="og:title" content="Fera HospitalOS">
    <meta property="og:description" content="Fera HospitalOS — hospital management software with EHR, appointments, emergency triage, inpatients, eMAR, lab, pharmacy, billing, insurance claims, store, HR, finance and reports.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="/icon-512.png">
    <meta name="twitter:card" content="summary">
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
    <div id="app"></div>
</body>
</html>
