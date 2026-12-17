<?php
session_start();
require_once __DIR__ . '/../classes/Utilisateur.php';

Utilisateur::seDeconnecter();
header('Location: connexion.php');
exit;
