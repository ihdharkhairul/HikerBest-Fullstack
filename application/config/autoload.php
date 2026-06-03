<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| HikerBest — Autoload Configuration
|--------------------------------------------------------------------------
*/

// HMVC Modular Extensions — WAJIB dimuat pertama
$autoload['packages'] = array(APPPATH.'third_party/MX');

// Libraries yang dipakai global
$autoload['libraries'] = array('database', 'session', 'form_validation');

// Helpers yang dipakai global
$autoload['helper'] = array('url', 'form', 'auth', 'security');

// Model global (tidak ada — dimuat per modul)
$autoload['model'] = array();

// Config tambahan
$autoload['config'] = array();

// Language
$autoload['language'] = array();

// Plugin (tidak dipakai di CI3)
$autoload['plugin'] = array();
