<?php
use CodeIgniter\CLI\CLI;

CLI::error(($title ?? 'Whoops!') . ': ' . ($message ?? 'An error occurred.'));
