<?php
use CodeIgniter\CLI\CLI;

CLI::error('404 - ' . ($message ?? 'Not Found'));
