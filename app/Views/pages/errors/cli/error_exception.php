<?php
use CodeIgniter\CLI\CLI;

/** @var \Throwable $exception */
CLI::error('[' . $exception::class . '] ' . $exception->getMessage());
CLI::write('at ' . $exception->getFile() . ':' . $exception->getLine());
CLI::write($exception->getTraceAsString());
