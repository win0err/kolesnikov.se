<?php

if (!isset($IS_WINTER)) require __DIR__ . '/is_winter.php';

$DEFAULT_THEME_CLASS = $IS_WINTER ? "_theme--winter-{$WINTER_CURRENT_YEAR}" : '_theme--black';
