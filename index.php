<?php

defined('ABSPATH') || exit;

echo view(app('sage.view'), app('sage.data'))->render();
