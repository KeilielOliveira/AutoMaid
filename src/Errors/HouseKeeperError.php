<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Errors;

class HouseKeeperError extends \Exception {
    /**
     * @param string[] $fails;
     */
    public function __construct( string $message, private readonly array $fails = [], int $code = 0 ) {
        parent::__construct( $message, $code );
    }

    public function getFails(): string {
        $message = '';

        foreach ( $this->fails as $f ) {
            $message .= $f."\n";
        }

        return $message;
    }
}
