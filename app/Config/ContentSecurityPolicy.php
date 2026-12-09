<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class ContentSecurityPolicy extends BaseConfig
{
    public bool $reportOnly = false;
    public ?string $reportURI = null;
    public bool $upgradeInsecureRequests = false;
    public string $defaultSrc = 'self';
    public string $scriptSrc = 'self';
    public string $styleSrc = 'self';
    public ?string $imageSrc = 'self';
    public ?string $baseURI = null;
    public ?string $childSrc = null;
    public string $connectSrc = 'self';
    public ?string $fontSrc = null;
    public string $formAction = 'self';
    public ?string $frameAncestors = null;
    public ?string $frameSrc = null;
    public ?string $mediaSrc = null;
    public ?string $objectSrc = null;
    public ?string $manifestSrc = null;
    public string $scriptNonceTag = '{csp-script-nonce}';
    public string $styleNonceTag = '{csp-style-nonce}';
    public bool $autoNonce = true;
}
